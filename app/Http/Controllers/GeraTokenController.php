<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\Registered;
use App\Models\UserToken;
use Carbon\Carbon;

class GeraTokenController extends Controller
{
    // Registrar usuário
    public function gerauser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'cpf' => 'required',
            'data_nascimento' => 'required',
            'password' => 'required'
        ]);

        // Criar usuário
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'cpf' => $request->cpf,
            'data_nascimento' => $request->data_nascimento,
            'password' => Hash::make($request->password),
            'validado'=> 'N',
            'codigo'=> str(rand(1000,max: 9999))
        ]);

        // Enviar email de boas-vindas
        Mail::to($user->email)->send(new WelcomeMail($user));

        // Criar token
        $usertoken = UserToken::updateOrCreate(
            ['user_id' => $user->id],
            [
                'token' => md5($request->password . $request->email . Carbon::now()),
                'valido_ate' => Carbon::now()->addDays(7)
            ]
        );

        return response()->json([
            'message' => 'Usuário registrado com sucesso.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'token' => $usertoken->token,
                'validado' => $user->validado,
                'codigo' => $user->codigo
            ],
        ], 201);
    }

    // Login
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Verifica se o usuário existe
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciais inválidas.'], 401);
        }

        // Deletar tokens antigos
        UserToken::where('user_id', $user->id)->delete();

        // Criar novo token
        $usertoken = new UserToken();
        $usertoken->user_id = $user->id;
        $usertoken->token = md5($request->password . $request->email . Carbon::now());
        $usertoken->valido_ate = Carbon::now()->addDays(7);
        $usertoken->save();

        return response()->json([
            'message' => 'Login realizado com sucesso.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'token' => $usertoken->token,
                'validado' => $user->validado,
                'codigo' => $user->codigo
            ],
        ], 200);
    }

    // Validar email pelo código
    public function validar_email($codigo)
    {
        $user = User::where('codigo', $codigo)->first();

        if($user) {
            $user->validado = 'S';
            $user->save();
            return view("mail.verificado")->with('usuario', $user)->with("achou", "S");
        } else {
            return view("mail.nao_verificado")->with('usuario', new User())->with("achou", "N");
        }
    }

    // Retornar dados do usuário logado
    public function getUser(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'guest' => true,
                'message' => 'Usuário não autenticado.'
            ], 200);
        }

        $userToken = UserToken::where('token', $token)
            ->where('valido_ate', '>=', Carbon::now())
            ->first();

        if (!$userToken) {
            return response()->json([
                'guest' => true,
                'message' => 'Token inválido ou expirado.'
            ], 200);
        }

        // Busca o usuário
        $user = User::find($userToken->user_id);

        if (!$user) {
            return response()->json([
                'guest' => true,
                'message' => 'Usuário não encontrado.'
            ], 200);
        }

        return response()->json([
            'id'     => $user->id,
            'name'   => $user->name,
            'email'  => $user->email,
            'foto' => $user->foto ?? null,
        ]);
    }


    // Logout
    public function destroy(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logout realizado com sucesso.'], 200);
    }
}
