<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mogitate - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    @yield('css')
</head>

<body>
    <div class="app">
        <header>
            <h1><a href="{{ route('products.index') }}">mogitate</a></h1>
            <nav>
                <ul>
                    <li><a href="{{ route('products.index') }}">商品一覧</a></li>
                    <li><a href="{{ route('products.register') }}">商品登録</a></li>
                    <li><a href="{{ route('products.search') }}">検索</a></li>
                </ul>
            </nav>
        </header>

        <main>
        @yield('content')
        </main>
    </div>
    
    
</body>
</html>
