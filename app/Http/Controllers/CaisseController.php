<?php

namespace App\Http\Controllers;

use App\Http\Resources\CaisseResource;
use App\Models\Caisse;

class CaisseController extends Controller
{
    public function index()
    {
        $caisses = Caisse::with(['wilaya.user', 'wilaya'])->get();

        return response()->json([
            'status' => 200,
            'data' => CaisseResource::collection($caisses),
        ], 200);
    }

    public function show()
    {
        $caisse = Caisse::where('wilaya_id', auth()->user()->wilaya_id)->first();
        
        if (!$caisse) {
            return response()->json([
                'status' => 404,
                'message' => 'Caisse non trouvée pour la wilaya de l\'utilisateur'
            ], 404);
        }

        $caisse->load('wilaya');

        return response()->json([
            'status' => 200,
            'data' => new CaisseResource($caisse),
        ], 200);
    }
}
