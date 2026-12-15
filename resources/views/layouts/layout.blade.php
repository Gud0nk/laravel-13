<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> @yield('title')</title>
    <link rel="stylesheet" href="/resources/css/style.css">
    <style>
        * {
            margin: 0 auto;
        }
        header {
            background-color: #555555;

        }
        header button {
            background-color: cadetblue;
            font-size: 20px;
            display: flex;
            justify-content: right;
            padding-right: 20px;
        }
        header a {
            color: aquamarine;
            font-size: 20px;
            display: flex;
            justify-content: right;
            padding-right: 20px;
        }
    </style>
</head>
<body>

<header>
    @guest()
            <button><a href="{{route('register')}}">Регистрация</a></button>
            <button><a href="{{route('login')}}">Вход</a></button>
    @endguest
    @auth()
        <ul>
            <li><a href="{{route('dashboard')}}">Личный кабинет</a></li>
            <li>
                <form action="{{route('logout')}}" method="post">
                    @csrf
                    <button type="submit">Exit</button>
                </form>
            </li>
        </ul>
    @endauth
</header>
<main>
    @yield('content')
</main>
<footer></footer>

</body>
</html>
