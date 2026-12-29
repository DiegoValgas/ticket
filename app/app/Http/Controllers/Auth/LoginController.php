<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Handle basic login.
     *
     * @param LoginRequest $request The login request validations.
     */
    public function __invoke(LoginRequest $request): JsonResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);

        if (
            Auth::validate($credentials) &&
            !User::where('email', $credentials['email'])->value('active')
        ) {
            return $this->generalError('Seu usuário precisa estar ativo para acessar o sistema.');
        } elseif (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return $this->generalError('E-mail ou senha inválidos.');
        }

        $request->session()->regenerate();
        $request->user()->accessLogs()->create([
            'ip_address' => $request->ip(),
            'accessed_at' => now(),
        ]);

        return response()->json(['redirect' => route('app.dashboard')]);
    }
}
