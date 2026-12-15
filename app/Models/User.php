<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'surname', 'birthday', 'email', 'phone', 'gender', 'password', 'role_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
/*
    // пиля для массового заполнения
    protected $fillable = [
        'name',
        'surname',
        'birthday',
        'email',
        'phone',
        'gender',
        'password',
        'role_id'
    ];

    // скрытие полей
    protected $hidden = [
        'password',
        'remember_token',
    ];
*/

    // настройка приведенеие типов (перед тем как сохранить данные в бд)
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'birthday' => 'datetime',
            'gender' => 'boolean',
            'password' => 'hashed',     // Автоматически перед сохранением применяет к данным Hash::make();
        ];
    }
    // Связь с моделью Role
    public function role(): BelongsTo {
        return $this->belongsTo(Role::class);
    }

}
