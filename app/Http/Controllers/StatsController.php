<?php

namespace App\Http\Controllers;

use App\Models\Alimentation;
use App\Models\Caisse;
use App\Models\Decaissement;
use App\Models\Encaissement;

class StatsController extends Controller
{
    public function mensuel()
    {
        $months = range(1, 12);
        $year = now()->year;

        $data = [];

        foreach ($months as $month) {
            $encaissements = Encaissement::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->sum('montant');

            $decaissements = Decaissement::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->sum('montant');

            $alimentations = Alimentation::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->sum('montant');

            $data[] = [
                'month' => now()->month($month)->format('M'),
                'encaissements' => (float) $encaissements,
                'decaissements' => (float) $decaissements,
                'alimentations' => (float) $alimentations,
            ];
        }

        return response()->json(['data' => $data]);
    }

    public function monthlyForGestionnaire($caisseId)
    {
        $caisse = Caisse::where('id', $caisseId)->first();

        if (!$caisse) {
            return response()->json(['error' => 'Aucune caisse trouvée'], 404);
        }

        $months = range(1, 12);
        $year = now()->year;

        $data = [];

        foreach ($months as $month) {
            $encaissements = Encaissement::where('caisse_id', $caisse->id)
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->sum('montant');

            $decaissements = Decaissement::where('caisse_id', $caisse->id)
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->sum('montant');

            $data[] = [
                'month' => now()->month($month)->format('M'),
                'encaissements' => (float) $encaissements,
                'decaissements' => (float) $decaissements,
            ];
        }

        return response()->json(['data' => $data]);
    }
}
