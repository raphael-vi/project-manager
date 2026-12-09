<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase; //preparar o banco de testes e separa-los

    /**
     * A basic feature test example.
     */
    public function test_user_can_register(): void
    {

        $response = $this->postJson('/api/register', [
            'name' => 'Raphael',
            'email' => 'teste@example.com',
            'password' => 'teste123456',
            'password_confirmation' => 'teste123456'
        ]); //simula um POST

        //AAA -  Arrange, Act, Assert

        $response->assertCreated(); //201?

        $this ->assertDatabaseHas('users',[ //Checa se foi criado no banco de dados mesmo
            'email'=> 'teste@example.com'
        ]);
    }
    public function test_user_cannot_login_with_wrong_password(): void
    {
        $user=User::factory()->create([
            'password'=>bcrypt('teste123456'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'=> $user->email,
            'password'=> "teste54321"
        ]);

        $response->assertUnauthorized();
    }
    
   

        public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('teste123456')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'teste123456'
        ]);

        $response->assertOk();

        $response->assertJsonStructure([
            'user',
            'token'
        ]);
    }

        public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token')
                    ->plainTextToken;

        $response = $this->withToken($token)
                        ->postJson('/api/logout');

        $response->assertNoContent();

        $this->assertDatabaseMissing(
            'personal_access_tokens',
            [
                'tokenable_id' => $user->id,
                'name' => 'test-token'
            ]
        );
    }
}
