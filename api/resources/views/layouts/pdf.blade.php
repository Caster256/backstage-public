<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <title>@yield('title', '匯出PDF')</title>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    @vite('resources/css/pdf/main.css')
    @yield('css')
</head>

<body>
    <div class="container-fluid">
        @yield('content')
    </div>
</body>

</html>
