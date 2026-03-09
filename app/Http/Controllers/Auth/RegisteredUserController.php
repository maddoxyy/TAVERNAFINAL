<?php
//Controller não está mais sendo usada
//namespace App\Http\Controllers\Auth;

//use App\Http\Controllers\Controller;
//use App\Models\User;
//use Illuminate\Auth\Events\Registered;
//use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\Hash;
//use Illuminate\Validation\Rules;
//.
//class RegisteredUserController extends Controller
//{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
   /*
public function registrinho(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required',
        'cpf' => 'required',
        'data_nascimento' => 'required',
        'password' => 'required'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'cpf' => $request->cpf,
        'data_nascimento' => $request->data_nascimento,
        'password' => Hash::make($request->password),
    ]);

    // event(new Registered($user));

    //Mail::to('testreceiver@gmail.com')->send(new WelcomeMail($user->id));

    Auth::login($user);

    return response()->json([
        'mensagem' => 'Usuario salvo com sucesso',
        'usuario' => $user,
    ], 200);
}
*/
