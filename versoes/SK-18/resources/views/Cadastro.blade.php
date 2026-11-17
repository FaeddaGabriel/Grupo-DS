<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sports Store</title>
    <link rel="stylesheet" href="/css/cadastro.css">
</head>
<body>

    <div class="page">
        <form class="formLogin" action="{{url('/Cadastro/inserir')}}" method="post">
            @csrf
            <h1>Crie sua Conta</h1>
            <p>Preencha os campos abaixo para se cadastrar</p>

            <label for="name">Nome Completo</label>
            <input type="text" name="txCadastro" placeholder="Digite seu nome" required>
            <br>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

            <label for="password">Senha</label>
            <input type="password" id="password" name="password" placeholder="Crie uma senha" required>

            <label for="password_confirmation">Confirme sua Senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirme sua senha" required>

            <button class="btn" type="submit" value="Salvar">Cadastrar</button>
        </form>

        <p>Já possui um cadastro? <a href="/Form" class="btn-secondary">Aperte aqui</a></p>
    </div>

</body>
</html>
