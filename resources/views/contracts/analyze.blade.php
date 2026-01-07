<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Analizar Contratos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container">
        <h2 class="mb-4">Subir Contratos para Análisis</h2>
        <form method="POST" action="{{ route('contracts.analyze.process') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="contrato_vacio" class="form-label">Contrato Vacío</label>
                <input type="file" class="form-control" name="contrato_vacio" required>
            </div>
            <div class="mb-3">
                <label for="contrato_lleno" class="form-label">Contrato Lleno</label>
                <input type="file" class="form-control" name="contrato_lleno" required>
            </div>
            <button type="submit" class="btn btn-primary">Analizar</button>
        </form>
    </div>
</body>
</html>
