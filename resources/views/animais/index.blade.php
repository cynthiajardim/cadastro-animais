<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Animais</title>
</head>
<body>
    <h1>Animais Resgatados</h1>
    
    <x-alerts/>

    <a href="{{route('animals.create')}}">Registrar animal:</a>

    <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nome</th>
                <th>Código identificador</th>
                <th>Data Resgate</th>
                <th colspan="2">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($animais as $animal)
                <tr>
                    <td>{{$animal->id}}</td>
                    <td>{{$animal->nome}}</td>
                    <td>{{$animal->identificador}}</td>
                    <td>{{$animal->data_resgate}}</td>
                    <td><button><a href="{{route('animals.edit', $animal->id)}}">Editar</a></button></td>
                    <td>
                        <form method="POST" action="{{route('animals.delete', $animal->id)}}">
                            @csrf
                            @method('delete')
                            <button>Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Nenhum animal encontrado :(</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>