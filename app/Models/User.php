<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable; // Isso são Traits, traits são uma espécie de classe que permite que vc use os métodos dela sem extender heranças adicionais pelo 'use'.

    // para fins de estudo: uma coisa interessante é que o PHP utiliza 'use' diferente dependendo do contexto.
    // fora de uma classe ele importa um namespace
    // dentro de uma classe ele permite usar um método de um trait
    // numa função anonima permite capturar variáveis externas;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class); // define relação one-to-many;
        // Todos os projetos pertencem ao mesmo usuário pela chave estrangeira user_id;
    }
}
