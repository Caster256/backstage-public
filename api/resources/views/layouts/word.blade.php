<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Microsoft JhengHei', sans-serif; }
        h1 { text-align: center; font-size: 24px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #999; padding: 8px; }
        .footer { text-align: center; font-size: 12px; margin-top: 30px; }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')
</body>
</html>