<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Caisse;
use App\Models\User;
use App\Models\Wilaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['role', 'wilaya'])->get();

        return response()->json([
            'status' => 200,
            'users'  => UserResource::collection($users),
        ], 200);
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json([
            'status'  => 201,
            'message' => 'Utilisateur créé avec succès',
        ], 201);
    }

    public function show(User $user)
    {
        $user->load(['role', 'wilaya']);

        return response()->json([
            'status' => 200,
            'user'   => new UserResource($user),
        ], 200);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'status'  => 200,
            'message' => 'Utilisateur mis à jour avec succès',
        ], 200);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'status'  => 200,
            'message' => 'Utilisateur supprimé avec succès',
        ], 200);
    }

    public function stats(Request $request)
    {
        // Nombre de wilayas
        $total_wilayas = Wilaya::count();

        // Nombre de caisses
        $total_caisses = Caisse::count();

        // Solde total de toutes les caisses
        $total_solde = Caisse::sum('current_solde');

        // Nombre total d'utilisateurs
        $total_users = User::count();

        // Optionnel : variation du solde (exemple simple : +5% fictif)
        // Tu peux calculer une vraie variation si tu as des données historiques
        $variation_solde = 5.2; // À remplacer par un vrai calcul si besoin

        return response()->json([
            'total_wilayas'   => (int) $total_wilayas,
            'total_caisses'   => (int) $total_caisses,
            'total_solde'     => (float) $total_solde,
            'total_users'     => (int) $total_users,
            'variation_solde' => $variation_solde,
        ]);
    }
}