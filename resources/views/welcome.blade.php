<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite("resources/css/app.css")
</head>

<body class="text-center px-8 py-12">
    <h1>Bem vindo ao Ninja Network</h1>
    <p>Clique no botão abaixo para ver a lista de ninjas</p>

    <a href="/ninjas" class="btn mt-4 inline-block">
        Encontre os Ninjas!
    </a>
</body>

</html>