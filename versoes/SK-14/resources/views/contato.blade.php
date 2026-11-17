<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sports Store</title>
    <link rel="stylesheet" href="{{ asset('css/Contato.css') }}">
    <link rel="stylesheet" href="{{ asset('css/NavBar.css') }}">
    
</head>

<body>


    <div class="page">
        <form class="formLogin" action="/Cadastro" method="POST">
            <h1>Contate-nos</h1>
            <p>Entre em contato com nossa agência</p>

            <label for="name">Nome do usuario</label>
            <input type="text" id="name" name="name" placeholder="Digite seu nome de Usuario" required>
            <br>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

            <label for="password">Fale conosco</label>
            <input type="password" id="password" name="password" placeholder="Escreva seu Feedback aqui" required>

            <br>

            <button class="btn" type="submit">Enviar</button>
            <p>
            <button class="btn" a href="/">Voltar</button>
</p>
        </form>

    </div>
    
</body>
</html>
