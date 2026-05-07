<!DOCTYPE html>
<html>
<head>
    <title>Struk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        body {
            background: white;
            font-family: Arial;
        }

        @media print {
            button { display: none !important; }
        }
    </style>
</head>
<body>

@yield('content')

</body>
</html>