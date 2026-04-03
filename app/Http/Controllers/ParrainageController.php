<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Filleul;
use Illuminate\Http\Request;

class ParrainageController extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/parrainage/historique",
     *     summary="Obtenir l'historique des filleuls et de leurs parrains",
     *     tags={"Parrainage"},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des filleuls avec leurs parrains",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Jean Dupont"),
     *                     @OA\Property(property="points", type="integer", example=50),
     *                     @OA\Property(
     *                         property="parrain",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=10),
     *                         @OA\Property(property="name", type="string", example="Marie Curie"),
     *                         @OA\Property(property="points", type="integer", example=120),
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function historique()
    {
        $filleuls = Filleul::with('parrain')->get();

        return response()->json([
            'success' => true,
            'data' => $filleuls
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/parrainage/points/{filleulId}",
     *     summary="Mettre à jour les points du parrain et du filleul",
     *     tags={"Parrainage"},
     *     @OA\Parameter(
     *         name="filleulId",
     *         in="path",
     *         description="ID du filleul",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="points_parrain", type="integer", example=100),
     *             @OA\Property(property="points_filleul", type="integer", example=50)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Points mis à jour",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Points mis à jour"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="filleul",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="points", type="integer", example=50)
     *                 ),
     *                 @OA\Property(
     *                     property="parrain",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=10),
     *                     @OA\Property(property="points", type="integer", example=100)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Filleul non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="No query results for model [App\\Models\\Filleul] 999")
     *         )
     *     )
     * )
     */
    public function updatePoints(Request $request, $filleulId)
    {
        $request->validate([
            'points_parrain' => 'nullable|integer|min:0',
            'points_filleul' => 'nullable|integer|min:0',
        ]);

        $filleul = Filleul::findOrFail($filleulId);
        $parrain = $filleul->parrain;

        if ($request->points_filleul !== null) {
            $filleul->points = $request->points_filleul;
            $filleul->save();
        }

        if ($request->points_parrain !== null && $parrain) {
            $parrain->points = $request->points_parrain;
            $parrain->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Points mis à jour',
            'data' => [
                'filleul' => $filleul,
                'parrain' => $parrain
            ]
        ]);
    }
}
