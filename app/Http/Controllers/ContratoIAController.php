<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory;

class ContratoIAController extends Controller
{
    public function form()
    {
        return view('contracts.analyze');
    }

    public function process(Request $request)
    {
        $request->validate([
            'contrato_vacio' => 'required|file',
            'contrato_lleno' => 'required|file',
        ]);

        $vacioText = $this->extractText($request->file('contrato_vacio'));
        $llenoText = $this->extractText($request->file('contrato_lleno'));

        $vacioText = mb_convert_encoding($vacioText, 'UTF-8', 'auto');
        $llenoText = mb_convert_encoding($llenoText, 'UTF-8', 'auto');

        $apiKey = env('OPENROUTER_API_KEY');

        if (!$apiKey) {
            return response()->json(['error' => 'API Key no configurada en .env'], 500);
        }

        $prompt = "Compara estos dos contratos y detecta todos los campos que cambiaron entre uno y otro. 
Devuélveme un único objeto JSON con las claves y sus valores nuevos, incluyendo todos los campos aunque algunos no cambien.

Si un campo no cambió, pon su valor como \"SIN CAMBIO\".

Contrato vacío:
----------------
{$vacioText}

Contrato lleno:
----------------
{$llenoText}

Solo devuelve el JSON, sin texto adicional.";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
            'HTTP-Referer' => 'http://localhost',
            'X-Title' => 'LaravelContratoIA',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'mistralai/mistral-7b-instruct',
            'messages' => [
                ['role' => 'system', 'content' => 'Eres un experto legal en análisis de contratos.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'max_tokens' => 1000,
        ]);

        if (!$response->successful()) {
            return response()->json([
                'error' => 'Error al conectarse con OpenRouter',
                'details' => $response->json()
            ], $response->status());
        }

        $camposRaw = $response->json()['choices'][0]['message']['content'] ?? '{}';

        $campos = json_decode($camposRaw, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            // Si no es JSON válido, enviamos el texto tal cual para mostrarlo
            return view('contracts.result', ['campos' => $camposRaw]);
        }

        return view('contracts.result', ['campos' => $campos]);
    }

    private function extractText($file)
    {
        $path = $file->getRealPath();
        $extension = $file->getClientOriginalExtension();

        if ($extension === 'pdf') {
            $parser = new PdfParser();
            $pdf = $parser->parseFile($path);
            return $pdf->getText();
        }

        if (in_array($extension, ['docx', 'doc'])) {
            $phpWord = IOFactory::load($path);
            $text = '';
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getText')) {
                        $text .= $element->getText() . "\n";
                    }
                }
            }
            return $text;
        }

        return file_get_contents($path); // fallback para txt u otros planos
    }
}
