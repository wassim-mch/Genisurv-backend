<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ActionMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'Utilisateur introuvable'], 404);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetUrl = 'http://localhost:5173/reset-password?token=' . $token . '&email=' . $user->email;

        Mail::to($user->email)->send(new ActionMail([
            'title' => 'Réinitialisez votre mot de passe',
            'message' => 'Cliquez sur le bouton ci-dessous pour réinitialiser votre mot de passe.',
            'action_url' => $resetUrl,
            'button_text' => 'Réinitialiser le mot de passe',
            'logo' => 'logo.png',
            'headerImage' => 'bg.jpg',
        ]));

        return response()->json(['message' => 'Email de réinitialisation envoyé']);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->delete();

        return response()->json(['message' => 'Mot de passe réinitialisé avec succès']);
    }
}
