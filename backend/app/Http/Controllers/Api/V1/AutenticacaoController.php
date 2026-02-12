<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AutenticacaoController extends Controller
{
    public function entrar(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Credenciais invalidas'], 401);
        }

        $token = $user->createToken('api', [
            'vendas:escrever',
            'relatorios:ler',
        ])->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }
}