<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [ //fillable é procurado pelo create, atribuidos em massa
        'user_id',
        'title',
        'description',
    ];
    //o create() do laravel vai usar esses elementos como atributos
    //por enquanto fica assim. Voltar e adicionar mais detalhes

    //apesar de proteger contra atribuição indevida devemos validar os dados
    public function user(): BelongsTo{
        return $this->belongsTo(User::class); 
    }
    public function tasks(): HasMany{
        return $this->hasMany(Task::class);
    }
    
}
