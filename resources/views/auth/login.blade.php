@extends('layouts.layout')

@section('title', 'Вход')

@section('content')
    <section style="display:flex;justify-content: center; flex-direction: column">
        <h2>Вход</h2>
        <form  action="{{route('login')}}" method="post">
            @csrf
            <div>
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" placeholder="yxilyant93214@gmail.com" value="{{old('email')}}">
                @error('email')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" value="{{old('password')}}">
                @error('password')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="checkbox">
                    <input type="checkbox" name="remember" id="remember"> Запомни меня
                </label>
            </div>
            <button type="submit">Войти</button>
        </form>
        <p>Нет аккаунта? <a href="{{route('register')}}"> Зарегистрироваться</a></p>
    </section>
@endsection
