<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="{{asset('browser@4.js')}}"></script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="#">Logo</a></li>
                <li><a href="{{ route('product') }}">Products</a></li>
            </ul>
        </nav>
    </header>
    <main>
        {{ $slot }}
    </main>
</body>
</html>