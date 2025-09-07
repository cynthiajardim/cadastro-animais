<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de animais</title>
</head>
<body>
    <h1>Edição de animal</h1>

    <form action="{{route('animals.update', $animal->id)}}" method="POST">
        @csrf 
        @method('PUT')
        <label for="nome">Nome:</label>
        <input type="text" name="nome" value="{{$animal->nome}}">
        <label for="identificador">Código identificador:</label>
        <input type="text" name="identificador" value="{{$animal->identificador}}">
        <label for="data_resgate">Data:</label>
        <input type="date" name="data_resgate" value="{{ \Carbon\Carbon::parse($animal->data_resgate)->format('Y-m-d') }}">
        <button>Cadastrar</button>
    </form>
</body>
</html>