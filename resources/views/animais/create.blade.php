<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de animais</title>
</head>
<body>
    <h1>Cadastro de animais</h1>
    <h4>Registro de resgate animal</h4>

    <form action="{{route('animals.store')}}" method="POST">
        <!-- para evitar o problema de page expired -->
        @csrf 
        <label for="nome">Nome:</label>
        <input type="text" name="nome">
        <label for="identificador">Código identificador:</label>
        <input type="text" name="identificador">
        <label for="data_resgate">Data:</label>
        <input type="date" name="data_resgate">
        <button>Cadastrar</button>
    </form>

    <a href="{{route('animals.index')}}">Listar Animais</a>
</body>
</html>