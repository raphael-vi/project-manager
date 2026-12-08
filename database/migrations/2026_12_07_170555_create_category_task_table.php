<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('category_task', function (Blueprint $table) {
            $table->foreignId('task_id') //fica atrelado a chave estrangeira da tarefa;
            ->constrained('tasks')
            ->cascadeOnDelete(); 
    
            $table->foreignId('category_id') 
                ->constrained('categories')
                ->cascadeOnDelete();
            
            $table->primary(['task_id','category_id']);
            //acima estamos determinando que a chave primaria é composta
            //do id de task + category e que ela seja única;

            //que daí uma categoria nao pode ser associada duas vezes
            //a uma mesma tarefa;
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_task');
    }
};
