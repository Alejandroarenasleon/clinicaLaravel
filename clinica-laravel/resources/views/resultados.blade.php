<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2>Resultados de Clientes Registrados</h2>
    <h3>Posibles Clientes (Nuevos)</h3>
    @if(count($clientes['nuevos']) > 0)
        <table>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Edad</th>
            </tr>
            @foreach($clientes['nuevos'] as $cliente)
                <tr>
                    <td>{{ $cliente['nombre'] }}</td>
                    <td>{{ $cliente['telefono'] }}</td>
                    <td>{{ $cliente['edad'] }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No hay clientes nuevos registrados.</p>
    @endif

    <h3>Clientes de la Clínica (Existentes)</h3>
    @if(count($clientes['existentes']) > 0)
        <table>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Edad</th>
            </tr>
            @foreach($clientes['existentes'] as $cliente)
                <tr>
                    <td>{{ $cliente['nombre'] }}</td>
                    <td>{{ $cliente['telefono'] }}</td>
                    <td>{{ $cliente['edad'] }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No hay clientes existentes registrados.</p>
    @endif
</body>
</html>