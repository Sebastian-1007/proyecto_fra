<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del Análisis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container">
        <h2 class="mb-4">Campos Detectados por IA</h2>

        @if(is_array($campos))
            <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>Campo</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($campos as $campo => $valor)
                        <tr>
                            <td>{{ $campo }}</td>
                            <td>{{ is_array($valor) ? json_encode($valor) : $valor }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <pre class="bg-white p-3 border rounded">{{ $campos }}</pre>
        @endif

        <a href="{{ route('contracts.analyze.form') }}" class="btn btn-secondary mt-3">Analizar Otro</a>
    </div>
</body>
</html>
