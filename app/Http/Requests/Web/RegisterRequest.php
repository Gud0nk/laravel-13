<?php

namespace App\Http\Requests\Web;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'surname' => 'required|string|max:64',
            'name' => 'required|string|max:64',
            'birthday' => 'required|date|before:today',
            'gender' => 'required|boolean',
            'phone' => ['nullable','string','regex:/^(\+7|8)[0-9]{10}$/'],
            'email' => 'required|string|email|max:64|unique:users,email',
            'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],

        ];
    }

    public function messages(): array {
        return [
            '*.required' => 'Это поле обязательное для заполнения',
            '*.max' => 'Превышен лимит символов',

            'email.unique' => 'Это поле должно быть уникальным',
            'email.email' => 'Поле емаил должно соответствовать шаблону email',

            'birthday.date' => 'Введите корректную дату рождения',
            'birthday.before' => 'Дата рождения должна быть раньше сегодняшнего дня',

            'phone.regex' => 'Номер телефона должен начинаться с +7 или 8 и содержать 11 цифр ( пример: +79508784858)',
            'gender.boolean' => 'Некорректное значение поля',

            'password.min' => 'Поле должно содержать минимум 8 символов',
            'password.confirmed' => 'Пароли не совпадают',
            'password.mixed' => 'Пароль должен содержать одну заглавную и одну строчную букву',
            'password.symbols' => 'Пароль должен содержать хоть один символ',
            'password.numbers' => 'Пароль должен содержать хотя бы одну цифру',

        ];
    }
}
