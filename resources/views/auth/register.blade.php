@extends('layouts.layout')

@section('title', 'Регистрация')

@section('content')
    <section>
        <h2>Регистрация</h2>
        <form action="{{route('register')}}" method="post">
            @csrf
            <div>
                <label for="surname">Фамилия:</label>
                <input type="text" name="surname" id="surname" value="{{old('surname')}}" required maxlength="64">
                @error('surname')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="name">Имя:</label>
                <input type="text" name="name" id="name" value="{{old('name')}}" required maxlength="64">
                @error('name')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="birthday">Дата рождения:</label>
                <input type="date" name="birthday" id="birthday" value="{{old('birthday')}}" required>
                @error('birthday')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="phone">Номер телефона:</label>
                <input type="tel" name="phone" id="phone" value="{{old('phone')}}">
                @error('phone')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <span>Пол:</span>
                <label>
                    <input type="radio" name="gender" id="gender" value="1" @checked(old('gender')==='1') required> Мужской
                </label>
                <label>
                    <input type="radio" name="gender" id="gender" value="0" @checked(old('gender')==='0') required> Женский
                </label>
                @error('gender')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="{{old('email')}}" required maxlength="255">
                @error('email')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="password">Пароль:</label>
                <input type="password" name="password" id="password" value="{{old('password')}}">
                @error('password')
                <div>{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="password_confirmation">Подтверждение пароля:</label>
                <input type="password" name="password_confirmation" id="password_confirmation" value="{{old('password_confirmation')}}">

            </div>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <p>Есть аккаунт? <a href="{{route('login')}}"> Войти</a></p>
    </section>
@endsection
