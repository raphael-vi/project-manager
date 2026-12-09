<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tasks = Task::whereHas('project', function ($query) use ($request) { // Consultar as tarefas cujo PROJETO pertence ao usuário autenticado e carregue suas categorias;
            $query->where('user_id', $request->user()->id);

        })->with('categories')->get();

        // $tasks =$request->user()
        //            ->projects()
        //              ->tasks()->with('categories')
        //            ->get(); isso não funciona porque o relacionamento projects é HasMany tasks, funcionaria HasManyThrough, mas não sei se é certo. Revisar

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|integer|exists:projects,id', // id existe em projects?
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:pendente,em_andamento,concluida', // tem que estar em um desses 3 status
            'priority' => 'sometimes|required|in:baixa,media,alta',
            'due_date' => 'nullable|date_format:Y-m-d',
            'category_ids' => 'sometimes|array',
            'category_ids.*' => 'integer|distinct|exists:categories,id', // distinct impede que o cliente insira duas vezes  mesma categoria
            // o asterisco implica que essas regras recairão sobre todos os elementos do array;
        ]);

        $project = Project::findOrFail($validated['project_id']);

        Gate::authorize('update', $project);

        $categoryIds = $validated['category_ids'] ?? [];

        unset($validated['category_ids']); // removendo as informações da tabela pivô dos dados validados da task

        $task = DB::transaction(function () use ($validated, $categoryIds) { // aparentemente o php não acessa variaveis externas automaticamente na função anonima, tem que usar o use

            // Ok, essa função é uma transaction, sem a *transaction* uma tarefa pode ser criada mas haver uma falha nas categorias
            // mas quando usamos o transaction ele só passa se ambos funcionarem, se não ele reverte os dois;

            $task = Task::create($validated);
            $task->categories()->sync($categoryIds); // e associamos a categoria com sync;

            return $task;
        });

        return response()->json(
            $task->refresh()->load('categories'), // refresh pra atualizar com banco+migration; load carrega as categorias que relacionamos
            201
        );

    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        return response()->json($task->load('categories'));
    }

    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'priority' => 'sometimes|required|in:baixa,media,alta',
            'due_date' => 'sometimes|nullable|date_format:Y-m-d',
            'status' => 'sometimes|required|in:pendente,em_andamento,concluida',
            'category_ids' => 'sometimes|array',
            'category_ids.*' => 'integer|distinct|exists:categories,id',
        ]);

        $hasCategories = array_key_exists('category_ids', $validated); // Caso o usuario nao queira alterar as categorias eu preciso pular o SYNC se não ele deleta as categorias

        $categoryIds = $validated['category_ids'] ?? [];

        unset($validated['category_ids']);

        $updatedTask = DB::transaction(function () use ($validated, $hasCategories, $categoryIds, $task) {
            $task->update($validated);

            if ($hasCategories) {
                $task->categories()->sync($categoryIds);
            }

            return $task;
        });

        return response()->json($updatedTask->refresh()->load('categories'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        Gate::authorize('update', $task);

        $task->delete();

        return response()->noContent();
    }
}

// checar se tá tudo certo com as autorizações.
