<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Empresa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h1>Editar Empresa</h1>
    <form action="{{ route('empresas.update', $empresa) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nombre Empresa</label>
            <input type="text" name="nombre_empresa" value="{{ $empresa->nombre_empresa }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Número de Empleados</label>
            <input type="number" name="numero_empleados" value="{{ $empresa->numero_empleados }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Ubicación</label>
            <input type="text" name="ubicacion" value="{{ $empresa->ubicacion }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('empresas.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
