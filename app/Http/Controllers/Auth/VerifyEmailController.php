<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ActionMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class VerifyEmailController extends Controller
{
    public function resend()
    {
        $user = auth()->user();

        if ($user->email_verified_at) {
            return response()->json(['message' => 'Email déjà vérifié']);
        }

        $token = Str::random(64);

        $user->update([
            'email_verification_token' => $token
        ]);

        $verifyUrl = 'http://localhost:5173/verify-email/' . $token;

        Mail::to($user->email)->send(new ActionMail([
            'title' => 'Vérifiez votre email',
            'message' => 'Veuillez confirmer votre adresse email en cliquant sur le bouton ci-dessous.',
            'action_url' => $verifyUrl,
            'button_text' => 'Vérifier l\'email',
            'logo' => 'logo.png',
            'headerImage' => 'bg.jpg',
        ]));

        return response()->json(['message' => 'Email de vérification envoyé']);
    }

    public function verify($token)
    {
        $user = User::where('email_verification_token', $token)->firstOrFail();

        $user->update([
            'email_verified_at' => now(),
            'email_verification_token' => null
        ]);

        return response()->json(['message' => 'Email vérifié avec succès']);
    }
}
