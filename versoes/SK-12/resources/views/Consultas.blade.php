<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas</title>
    <link rel="stylesheet" href="{{ asset('css/consulta.css') }}">
</head>
<body>

<!--Consultas estão todas linkada no Controller do Cadastro-->
    <section>
        
        <h1>Consulta de Cadastros</h1>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Senha</th>
            </tr>
            @foreach ($cadastros as $cadastro)
            <tr>
                <td>{{ $cadastro->idLogin }}</td>
                <td>{{ $cadastro->NomeCadastro }}</td>
                <td>{{ $cadastro->emailCadastro }}</td>
                <td>{{ $cadastro->senhaCadastro }}</td>
            </tr>
            @endforeach
        </table>
    </section>

<br>

    <section>
        
        <h1>Consulta de Contatos</h1>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Mensagem</th>
            </tr>
            @foreach ($contatos as $contato)
            <tr>
                <td>{{ $contato->idContato }}</td>
                <td>{{ $contato->nome }}</td>
                <td>{{ $contato->email }}</td>
                <td>{{ $contato->mensagem }}</td>
            </tr>
            @endforeach
        </table>
    </section>

    <p><a href="{{ url('/') }}">Voltar</a></p>
</body>
</html>
