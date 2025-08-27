<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Empresa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h1>Nueva Empresa</h1>
    <form action="{{ route('empresas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nombre Empresa</label>
            <input type="text" name="nombre_empresa" class="form-control">
        </div>
        <div class="mb-3">
            <label>Número de Empleados</label>
            <input type="number" name="numero_empleados" class="form-control">
        </div>
        <div class="mb-3">
            <label>Ubicación</label>
            <input type="text" name="ubicacion" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('empresas.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
