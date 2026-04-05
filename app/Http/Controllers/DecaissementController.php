<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDecaissementRequest;
use App\Http\Requests\UpdateDecaissementRequest;
use App\Http\Resources\DecaissementResource;
use App\Models\Caisse;
use App\Models\Decaissement;
use App\Models\Justificatif;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DecaissementController extends Controller
{
    /**
     * Display a listing of decaissements (optionally filtered by caisse)
     */
    public function indexAdmin(): JsonResponse
    {
        $decaissements = Decaissement::with(['caisse.wilaya', 'user', 'justificatif'])
            ->latest()
            ->get();

        return response()->json([
            'status'        => 200,
            'message'       => 'Liste des décaissements récupérée avec succès',
            'decaissements' => DecaissementResource::collection($decaissements),
        ]);
    }
    public function index($caisseId): JsonResponse
    {
        $query = Decaissement::with(['caisse.wilaya', 'user', 'justificatif']);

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

        $decaissements = $query->latest()->get();

        return response()->json([
            'status'       => 200,
            'message'      => 'Liste des décaissements récupérée avec succès',
            'decaissements' => DecaissementResource::collection($decaissements),
        ]);
    }

    /**
     * Store a newly created decaissement
     */
    public function store(StoreDecaissementRequest $request): JsonResponse
    {
        return DB::transaction(function () use ($request) {

            $validated = $request->validated();

            $decaissement = Decaissement::create([
                ...$validated,
                'user_id' => Auth::id(),
            ]);

            $this->handleJustificatif($request, $decaissement);

            $this->updateCaisseSolde($decaissement->caisse_id, $decaissement->montant);

            $decaissement->load(['caisse.wilaya', 'user', 'justificatif']);

            $caisse = $decaissement->caisse;
            $user = Auth::user();

            $this->notifySuperAdmins(
                'decaissement',
                'Décaissement créé',
                "Nouveau décaissement de " . number_format($decaissement->montant, 2) . " DZD " .
                ($decaissement->designation ?? 'sans désignation') .
                "dans la caisse " . ($caisse->wilaya->name ?? $caisse->wilaya->nom ?? 'non définie') .
                " par " . $user->name,
                'create_decaissement',
                $decaissement->id,
                'decaissement',
                $caisse->wilaya_id
            );

            if ($caisse->current_solde < 5000) {
                $this->notifySuperAdmins(
                    'Seuil de solde',
                    'Seuil de solde atteint !',
                    "Attention ! Solde de la caisse dans la wilaya {$caisse->wilaya->name} est devenu " .
                    number_format($caisse->current_solde, 2) . " DZD seulement (Moins de 5000 DZD)",
                    'seuil_solde',
                    $caisse->id,
                    'caisse',
                    $caisse->wilaya_id
                );
            }

            return response()->json([
                'status' => 201,
                'message' => 'Décaissement créé avec succès',
                'data'    => new DecaissementResource($decaissement),
            ], 201);
        });
    }

    public function update(UpdateDecaissementRequest $request, Decaissement $decaissement): JsonResponse
    {
        return DB::transaction(function () use ($request, $decaissement) {

            $oldMontant = $decaissement->montant;
            $validated = $request->validated();

            $decaissement->update($validated);
            $this->handleJustificatif($request, $decaissement);

            $difference = $decaissement->montant - $oldMontant;
            $this->updateCaisseSolde($decaissement->caisse_id, $difference);

            $decaissement->load(['caisse.wilaya', 'user', 'justificatif']);

            $caisse = $decaissement->caisse;
            $user = Auth::user();

            $this->notifySuperAdmins(
                'decaissement',
                'Décaissement modifié',
                "Décaissement modifié - montant: " .
                number_format($decaissement->montant, 2) . " DZD par " . $user->name .
                 " dans la caisse " . ($caisse->wilaya->name ?? $caisse->wilaya->nom ?? 'non définie'),
                'update_decaissement',
                $decaissement->id,
                'decaissement',
                $caisse->wilaya_id
            );

            if ($caisse->current_solde < 5000) {
                $this->notifySuperAdmins(
                    'Seuil de solde',
                    'Seuil de solde atteint !',
                    "Attention ! Solde de la caisse '{$caisse->nom}' est devenu " .
                    number_format($caisse->current_solde, 2) . " DZD (Moins de 5000 DZD)",
                    'seuil_solde',
                    $caisse->id,
                    'caisse',
                    $caisse->wilaya_id
                );
            }

            return response()->json([
                'status' => 200,
                'message' => 'Décaissement mis à jour avec succès',
                'data'    => new DecaissementResource($decaissement),
            ]);
        });
    }

    public function destroy(Decaissement $decaissement): JsonResponse
    {
        return DB::transaction(function () use ($decaissement) {

            $montant = $decaissement->montant;
            $caisseId = $decaissement->caisse_id;
            $caisse = Caisse::findOrFail($caisseId);

            $decaissement->delete();
            $this->updateCaisseSolde($caisseId, -$montant);

            $decaissement->load(['caisse.wilaya', 'user']);
            $caisse = $decaissement->caisse;
            $user = Auth::user();

            $this->notifySuperAdmins(
                'decaissement',
                'Décaissement supprimé',
                "Décaissement de " .
                number_format($montant, 2) . " DZD supprimé par " . $user->name .
                " dans la caisse " . ($caisse->wilaya->name ?? $caisse->wilaya->nom ?? 'non définie'),
                'delete_decaissement',
                $decaissement->id,
                'decaissement',
                $caisse->wilaya_id
            );

            if ($caisse->current_solde < 5000) {
                $this->notifySuperAdmins(
                    'Seuil de solde atteint !',
                    "Attention ! Solde de la caisse '{$caisse->nom}' est devenu " .
                    number_format($caisse->current_solde, 2) . " DZD (Moins de 5000 DZD)",
                    'seuil_solde',
                    $caisse->id,
                    'caisse',
                    $caisse->wilaya_id
                );
            }

            return response()->json([
                'status'  => 200,
                'message' => 'Décaissement supprimé avec succès',
            ]);
        });
    }

    // ────────────────────────────────────────────────
    //                  Méthodes privées
    // ────────────────────────────────────────────────

    private function notifySuperAdmins(
        string $type,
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
                'type'        => $type,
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

    private function handleJustificatif(Request $request, Decaissement $decaissement): void
    {
        if (!$request->hasFile('file_path')) {
            return;
        }

        $file = $request->file('file_path');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('justificatifs', $filename, 'public');

        $typeJustif = $request->input('type_justif', 'autre');
        $montant = (float) $request->input('montant', 0);

        // المنطق الجديد حسب طلبك
        $etatJustif = 'justifie'; // الافتراضي

        if ($montant > 5000 && in_array($typeJustif, ['autre', 'reçu'])) {
            $etatJustif = 'necessite une facture';
        }

        $justificatif = Justificatif::create([
            'file_path'   => $path,
            'type_justif' => $typeJustif,
            'etat_justif' => $etatJustif,
        ]);

        $decaissement->update(['justificatif_id' => $justificatif->id]);
    }

    private function updateCaisseSolde(int $caisseId, float $difference): void
    {
        $caisse = Caisse::findOrFail($caisseId);

        if ($difference != 0) {
            $caisse->increment('total_decaissements', $difference);
        }

        $caisse->current_solde = $caisse->total_encaissements
            + $caisse->total_alimentations
            - $caisse->total_decaissements;

        $caisse->save();
    }
}