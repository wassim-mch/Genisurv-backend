<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEncaissementRequest;
use App\Http\Requests\UpdateEncaissementRequest;
use App\Http\Resources\EncaissementResource;
use App\Models\Caisse;
use App\Models\Encaissement;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EncaissementController extends Controller
{
    /**
     * Display a listing of encaissements (optionally filtered by caisse)
     */
    Public function indexAdmin(): JsonResponse
    {
        $query = Encaissement::with(['caisse.wilaya', 'user']);

        $encaissements = $query->latest()->get();

        return response()->json([
            'status'        => 200,
            'message'       => 'Liste des encaissements récupérée avec succès',
            'encaissements' => EncaissementResource::collection($encaissements),
        ]);
    }
    public function index($caisseId): JsonResponse
    {
        $query = Encaissement::with(['caisse.wilaya', 'user']);

        if ($caisseId) {
            $caisse = Caisse::find($caisseId);

            if (!$caisse) {
                return response()->json([
                    'status'  => 404,
                    'message' => 'Caisse non trouvée'
                ], 404);
            }

            if ($caisse->wilaya_id !== Auth::user()->wilaya_id) {
                return response()->json([
                    'status'  => 403,
                    'message' => 'Accès interdit à cette caisse'
                ], 403);
            }

            $query->where('caisse_id', $caisse->id);
        }

        $encaissements = $query->latest()->get();

        return response()->json([
            'status'        => 200,
            'message'       => 'Liste des encaissements récupérée avec succès',
            'encaissements' => EncaissementResource::collection($encaissements),
        ]);
    }

    /**
     * Store a newly created encaissement
     */
    public function store(StoreEncaissementRequest $request): JsonResponse
    {
        return DB::transaction(function () use ($request) {

            $validated = $request->validated();

            $encaissement = Encaissement::create([
                ...$validated,
                'user_id' => Auth::id(),
            ]);

            $this->updateCaisseSolde($encaissement->caisse_id, $encaissement->montant);

            $encaissement->load(['caisse.wilaya', 'user']);

            $caisse = $encaissement->caisse;
            $user = Auth::user();

            // Notification aux superadmins
            $this->notifySuperAdmins(
                'Encaissement créé',
                "Nouvel encaissement de " . number_format($encaissement->montant, 2) . " DZD " .
                "dans la caisse " . ($caisse->wilaya->name ?? $caisse->wilaya->nom ?? 'non définie') .
                " par " . ($user->name ?? $user->nom ?? 'Utilisateur inconnu'),
                'create_encaissement',
                $encaissement->id,
                'encaissement',
                $caisse->wilaya_id ?? null
            );
            return response()->json([
                'status'      => 201,
                'message'     => 'Encaissement créé avec succès',
                'encaissement' => new EncaissementResource($encaissement),
            ], 201);
        });
    }

    /**
     * Display the specified encaissement
     */
    public function show(Encaissement $encaissement): JsonResponse
    {
        $encaissement->load(['caisse.wilaya', 'user']);

        return response()->json([
            'status'      => 200,
            'message'     => 'Encaissement récupéré avec succès',
            'encaissement' => new EncaissementResource($encaissement),
        ]);
    }

    /**
     * Update the specified encaissement
     */
    public function update(UpdateEncaissementRequest $request, Encaissement $encaissement): JsonResponse
    {
        return DB::transaction(function () use ($request, $encaissement) {

            $oldMontant = $encaissement->montant;

            $validated = $request->validated();

            $encaissement->update([
                ...$validated,
                'user_id' => Auth::id(),
            ]);

            $difference = $encaissement->montant - $oldMontant;
            $this->updateCaisseSolde($encaissement->caisse_id, $difference);

            $encaissement->load(['caisse.wilaya', 'user']);
            $user = Auth::user();
            $caisse = $encaissement->caisse;

            // Notification aux superadmins
            $this->notifySuperAdmins(
                'Encaissement modifié',
                "Encaissement de " . number_format($encaissement->montant, 2) . " DZD est modifié " .
                "dans la caisse " . ($caisse->wilaya->name ?? $caisse->wilaya->nom ?? 'non définie') .
                " par " . ($user->name ?? $user->nom ?? 'Utilisateur inconnu'),
                'update_encaissement',
                $encaissement->id,
                'encaissement'
            );

            return response()->json([
                'status'      => 200,
                'message'     => 'Encaissement mis à jour avec succès',
                'encaissement' => new EncaissementResource($encaissement),
            ]);
        });
    }

    /**
     * Remove the specified encaissement
     */
    public function destroy(Encaissement $encaissement): JsonResponse
    {
        return DB::transaction(function () use ($encaissement) {

            $montant = $encaissement->montant;
            $caisseId = $encaissement->caisse_id;

            $encaissement->delete();

            $this->updateCaisseSolde($caisseId, -$montant);

                $encaissement->load(['caisse.wilaya', 'user']);
                $caisse = $encaissement->caisse;
                $user = Auth::user();

            // Notification aux superadmins
            $this->notifySuperAdmins(
                'Encaissement supprimé',
                "Encaissement de " . number_format($encaissement->montant, 2) . " DZD est supprimé " .
                "dans la caisse " . ($caisse->wilaya->name ?? $caisse->wilaya->nom ?? 'non définie') .
                " par " . ($user->name ?? $user->nom ?? 'Utilisateur inconnu'),
                'delete_encaissement',
                $encaissement->id,
                'encaissement'
            );

            return response()->json([
                'status'  => 200,
                'message' => 'Encaissement supprimé avec succès',
            ]);
        });
    }

    // ────────────────────────────────────────────────
    //                  Méthodes privées
    // ────────────────────────────────────────────────

    private function updateCaisseSolde(int $caisseId, float $montant): void
    {
        $caisse = Caisse::findOrFail($caisseId);

        $caisse->increment('total_encaissements', $montant);

        $caisse->current_solde = $caisse->total_encaissements
            + $caisse->total_alimentations
            - $caisse->total_decaissements;

        $caisse->save();
    }

    private function notifySuperAdmins(
        string $title,
        string $message,
        string $actionType,
        ?int $targetId = null,
        ?string $targetType = null,
        ?int $wilayaId = null
    ): void {
        $superAdmins = User::whereHas('role', function ($query) {
            $query->where('name', 'superadmin');
        })->get();

        foreach ($superAdmins as $admin) {
            Notification::create([
                'user_id'     => $admin->id,
                'wilaya_id'   => $wilayaId,           
                'type'        => 'encaissement',
                'title'       => $title,
                'message'     => $message,
                'action_type' => $actionType,
                'target_id'   => $targetId,
                'target_type' => $targetType,
                'is_read'     => false,
                'created_at'  => now(),
            ]);
        }
    }
}