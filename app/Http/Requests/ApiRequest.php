<?php

namespace App\Http\Requests;

use App\Exceptions\ApiException;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
// Родительский класс для всех requestoв
class ApiRequest extends FormRequest
{
    // Вызов исключения при провале авторизации пользователя
    public function failedAuthorization()
    {
        throw new ApiException('Unauthorized',401 );
    }

    // Вызов используется при провале валидации данных
    public function failedValidation(Validator $validator)
    {
        throw new ApiException('Validation failed',422, $validator->errors());
    }
}
