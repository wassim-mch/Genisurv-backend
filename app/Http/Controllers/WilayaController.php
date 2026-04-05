<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWilayaRequest;
use App\Http\Requests\UpdateWilayaRequest;
use App\Http\Resources\WilayaResource;
use App\Models\Wilaya;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class WilayaController extends Controller
{
    private const CAISSE_DEFAULTS = [
        'total_encaissements' => 0,
        'total_decaissements' => 0,
        'total_alimentations' => 0,
        'current_solde'       => 0,
    ];

    public function index(): JsonResponse
    {
        return $this->successResponse(
            'Liste des wilayas récupérée avec succès',
            WilayaResource::collection(
                Wilaya::with(['caisse', 'user'])->get()
            ),
            'wilayas'
        );
    }

    public function store(StoreWilayaRequest $request): JsonResponse
    {
        $wilaya = DB::transaction(fn () => $this->createWilayaWithCaisse(
            $request->validated()
        ));

        return $this->successResponse(
            'Wilaya créée avec succès',
            new WilayaResource($wilaya),
            'wilaya',
            201
        );
    }

    public function show(Wilaya $wilaya): JsonResponse
    {
        return $this->successResponse(
            'Wilaya récupérée avec succès',
            new WilayaResource($wilaya->load('caisse')),
            'wilaya'
        );
    }

    public function update(UpdateWilayaRequest $request, Wilaya $wilaya): JsonResponse
    {
        $wilaya->update($request->validated());

        return $this->successResponse(
            'Wilaya mise à jour avec succès',
            new WilayaResource($wilaya->fresh('caisse')),
            'wilaya'
        );
    }

    public function destroy(Wilaya $wilaya): JsonResponse
    {
        $wilaya->caisse()->delete();
        $wilaya->delete();

        return response()->json([
            'message' => 'Wilaya supprimée avec succès',
        ]);
    }
    
    private function createWilayaWithCaisse(array $data): Wilaya
    {
        $wilaya = Wilaya::create($data);
        $wilaya->caisse()->create(self::CAISSE_DEFAULTS);

        return $wilaya->load('caisse');
    }

    private function successResponse(
        string $message,
        mixed $data,
        string $key,
        int $status = 200
    ): JsonResponse {
        return response()->json([
            'message' => $message,
            $key      => $data,
        ], $status);
    }
}
