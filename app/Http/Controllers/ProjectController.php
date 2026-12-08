<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $projects =$request->user()
                    ->projects()
                    ->get();

        return response()->json($projects);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'nullable|string'
        ]);
        //Não foi instanciado objeto "Request", o laravel recebe http
        // e fornece automaticamente um objeto pra atender (dependecy injection)

        $project = $request->user()->projects()->create($validated); //o relacionamento vai preencher o id;
        return response()->json($project, 201);
    }

    public function show(Project $project)
    {
        
        // o laravel pega o ID de parametro e busca antes de chamar esse método, e associa pelo nome
        // é tipo isso $project = Project::findOrFail(42); $controller->show($project);
        //a variável project ja contem o projeto carregado do banco.

        return response()->json($project);

    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title'=>'sometimes|required|string|max:255',
            //sometimes, pra não obrigar a enviar novamente o titulo
            'description'=>'sometimes|nullable|string'
        ]);
        $project->update($validated);

        return response()->json($project);

        //ela chama a ela mesma?
    }

    public function destroy(Project $project)
    {
        $project ->delete();
        return response()->noContent(); //204 bem sucedida
        //Nosso migrations tem o cascadeOnDelete, então quando
        // for excluido um projeto também serão excluidas as tarefas
        // e as categorias associadas.

    }
}
