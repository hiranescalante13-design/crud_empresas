<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Empresas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h1>Lista de Empresas</h1>
    <a href="{{ route('empresas.create') }}" class="btn btn-primary mb-3">Nueva Empresa</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Número de Empleados</th>
                <th>Ubicación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($empresas as $empresa)
            <tr>
                <td>{{ $empresa->id }}</td>
                <td>{{ $empresa->nombre_empresa }}</td>
                <td>{{ $empresa->numero_empleados }}</td>
                <td>{{ $empresa->ubicacion }}</td>
                <td>
                    <a href="{{ route('empresas.edit', $empresa) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('empresas.destroy', $empresa) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
