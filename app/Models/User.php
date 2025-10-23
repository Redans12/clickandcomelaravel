<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     *
     *
     * @var string
     */
    protected $table = 'usuarios';

    /**
     *
     *
     * @var string
     */
    protected $primaryKey = 'id_usuario';

    /**
     *
     *
     *
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     *
     *
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'email',
        'password_hash',
        'rol',
        'esta_bloqueado',
    ];

    /**
     *
     *
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    /**
     *
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'esta_bloqueado' => 'boolean',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
