<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Store</title>
    <link rel="stylesheet" href="{{ url('laravel\aula\resources\css\style.css') }}">
</head>
<body>

    @include('NavBar')

    <header>
        <h1>Bem-vindo à Sports Store</h1>
        <p>Suplementos, Roupas e Acessórios Esportivos</p>
    </header>

    <section class="produtos">
        <div class="produto">
            <img src="{{ url('https://product-data.raiadrogasil.io/images/3446808.webp') }}" alt="Suplemento">
            <h2>Suplemento Whey</h2>
            <p>R$ 150,00</p>
            <button>Comprar</button>
        </div>
        <div class="produto">
            <img src="{{ url('https://ph-cdn3.ecosweb.com.br/imagens01/foto/mkp146/moda-masculina/camiseta/camisa-esporte-legal-poliamida-lisa-uv45-masculina-vermelho_2293443_600_1.jpg') }}" alt="Camisa de Time">
            <h2>Camisa Oficial</h2>
            <p>R$ 250,00</p>
            <button>Comprar</button>
        </div>
    </section>

    @include('footer')

</body>
</html>