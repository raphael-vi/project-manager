<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Dessa forma agora sabemos a tipagem da relação como belongs to

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
        //

    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
        // Relação de uma tarefa à multiplas categorias as quais ela pode pertencer;
    }
    //
}
