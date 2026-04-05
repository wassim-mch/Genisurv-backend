<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlimentationRequest;
use App\Http\Requests\UpdateAlimentationRequest;
use App\Http\Resources\AlimentationResource;
use App\Models\Alimentation;
use App\Models\Caisse;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AlimentationController extends Controller
{
    /**
     * Display a listing of alimentations
     */
    public function index(): JsonResponse
    {
        $alimentations = Alimentation::with(['caisse.wilaya', 'user'])
            ->latest()
            ->get();

        return response()->json([
            'status'       => 200,
            'message'      => 'Liste des alimentations récupérée avec succès',
            'alimentations' => AlimentationResource::collection($alimentations),
        ]);
    }

    /**
     * Store a newly created alimentation
     */
    public function store(StoreAlimentationRequest $request): JsonResponse
    {
        return DB::transaction(function () use ($request) {

            $validated = $request->validated();

            $alimentation = Alimentation::create([
                ...$validated,
                'user_id' => Auth::id(),
            ]);

            $caisse = Caisse::findOrFail($validated['caisse_id']);

            $caisse->increment('total_alimentations', $alimentation->montant);

            $this->updateSolde($caisse);

            $alimentation->load(['caisse.wilaya', 'user']);
            $caisse = $alimentation->caisse;
            $user = Auth::user();


            // Notification aux gestionnaires de la même wilaya
            $this->notifyGestionnairesDeWilaya(
                $caisse,
                'Alimentation créée',
                "Nouvelle alimentation de " . number_format($alimentation->montant, 2) . " DZD " .
                "dans la caisse " . ($alimentation->caisse->wilaya->name ?? 'sans nom') .
                " par " . $user->name,
                'create_alimentation',
                $alimentation->id,
                'alimentation'
            );

            return response()->json([
                'status'       => 201,
                'message'      => 'Alimentation créée avec succès',
                'alimentation' => new AlimentationResource($alimentation),
            ], 201);
        });
    }

    /**
     * Update the specified alimentation
     */
    public function update(UpdateAlimentationRequest $request, Alimentation $alimentation): JsonResponse
    {
        return DB::transaction(function () use ($request, $alimentation) {

            $oldMontant = $alimentation->montant;
            $validated = $request->validated();

            $newMontant = $validated['montant'] ?? $oldMontant;
            $newCaisseId = $validated['caisse_id'] ?? $alimentation->caisse_id;

            $difference = $newMontant - $oldMontant;

            // Si la caisse a changé, il faut ajuster les deux caisses
            if ($newCaisseId !== $alimentation->caisse_id) {
                $oldCaisse = Caisse::findOrFail($alimentation->caisse_id);
                $oldCaisse->total_alimentations -= $oldMontant;
                $this->updateSolde($oldCaisse);

                $newCaisse = Caisse::findOrFail($newCaisseId);
                $newCaisse->total_alimentations += $newMontant;
                $this->updateSolde($newCaisse);
            } else {
                $caisse = Caisse::findOrFail($alimentation->caisse_id);
                $caisse->total_alimentations += $difference;
                $this->updateSolde($caisse);
            }

            $alimentation->update([
                'montant'   => $newMontant,
                'caisse_id' => $newCaisseId,
                'user_id'   => Auth::id(),
            ]);

            $alimentation->load(['caisse.wilaya', 'user']);

            // Notification aux gestionnaires de la (nouvelle) wilaya
            $caisseFinale = $alimentation->caisse;
            $this->notifyGestionnairesDeWilaya(
                $caisseFinale,
                'Alimentation modifiée',
                "Alimentation (ID: {$alimentation->id}) modifiée - montant: " .
                number_format($newMontant, 2) . " DZD par " . Auth::user()->nom,
                'update_alimentation',
                $alimentation->id,
                'alimentation'
            );

            return response()->json([
                'status'       => 200,
                'message'      => 'Alimentation mise à jour avec succès',
                'alimentation' => new AlimentationResource($alimentation),
            ]);
        });
    }

    // ────────────────────────────────────────────────
    //                  Méthodes privées
    // ────────────────────────────────────────────────

    private function updateSolde(Caisse $caisse): void
    {
        $caisse->current_solde = $caisse->total_encaissements
            + $caisse->total_alimentations
            - $caisse->total_decaissements;

        $caisse->save();
    }

    private function notifyGestionnairesDeWilaya(
        Caisse $caisse,
        string $title,
        string $message,
        string $actionType,
        ?int $targetId = null,
        ?string $targetType = null
    ): void {
        $gestionnaires = User::where('wilaya_id', $caisse->wilaya_id)
            ->whereHas('role', function ($query) {
                $query->where('name', 'gestionnaire');
            })
            ->get();

        foreach ($gestionnaires as $gestionnaire) {
            Notification::create([
                'user_id'     => $gestionnaire->id,
                'type'        => 'alimentation',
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