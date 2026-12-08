<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

//register, login, logout - cadastrar, emitir token, descartar token;

//lembrar do $hidden;
class AuthController extends Controller
{
    public function register(Request $request){
        $validated = $request->validate([
            'name'=>'required|string|max:255',
            "email"=> "required|email|max:255|unique:users,email",  //ele vai procurar na coluna users
            'password'=> 'required|string|min:8|confirmed' //confirmed pede pra confirmar rs;
        ]);

        $user = User::create([
            'name'=> $validated['name'],
            'email'=>$validated['email'],
            'password'=> Hash::make($validated['password']), //armazena como hash  
        ]);

        return response()->json($user,201);
    }
    public function login(Request $request){
        $validated = $request->validate([
            'email'=> 'required|email',
            'password'=>'required|string',
        ]);
        $user = User::where('email', $validated['email'])->first(); //na coluna e-mail, procure o email requisitado, me retorne o primeiro encontrado ou null;
        if(!$user || !Hash::check($validated['password'],$user->password)){ 
            return response()->json([
                'message'=> 'Credenciais inválidas'
            ], 401);
        }
        $token = $user->createToken('api-token') //da trait hasApiTokens que eu botei no api.php - cria um token para validar as operações do usuario logado na api
                    ->plainTextToken;           //ele armazena um hash na table criada automaticamente pela migration create_personal_acess_tokens_table;

        return response()->json([
            'user'=>$user,
            'token'=>$token
        ]);

    }

    public function logout(Request $request){
        $request->user()->currentAcessToken()->delete(); 
        return response()->noContent();
    }

}
//    "token": "1|WX5WhKn7u3BSqcBYg7VOPbBrJqAPzcuPxa9L77r7edc3ed8c"
