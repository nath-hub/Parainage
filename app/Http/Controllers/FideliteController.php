<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PointsFidelite;
use App\Models\ProgrammeAffiliation;
use Illuminate\Http\Request;

class FideliteController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/fidelite/historique/{userId}",
     *     summary="Récupérer l'historique des points pour un utilisateur",
     *     tags={"Fidélité"},
     *     @OA\Parameter(
     *         name="userId",
     *         in="path",
     *         description="ID de l'utilisateur",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Historique des points récupéré avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="user_parrain_reference", type="integer", example=2),
     *                     @OA\Property(property="filleul_id", type="integer", example=3),
     *                     @OA\Property(property="points", type="integer", example=50),
     *                     @OA\Property(property="parrain", type="object",
     *                         @OA\Property(property="id", type="integer", example=2),
     *                         @OA\Property(property="name", type="string", example="Jean")
     *                     ),
     *                     @OA\Property(property="filleul", type="object",
     *                         @OA\Property(property="id", type="integer", example=3),
     *                         @OA\Property(property="name", type="string", example="Marie")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Utilisateur non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Utilisateur introuvable")
     *         )
     *     )
     * )
     */
    public function historique($userId)
    {
        $points = PointsFidelite::with(['parrain', 'filleul'])
            ->where('user_parrain_reference', $userId)
            ->orWhere('filleul_id', $userId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $points
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/fidelite/ratio/{programmeId}",
     *     summary="Mettre à jour le ratio des points pour un programme de fidélité",
     *     tags={"Fidélité"},
     *     @OA\Parameter(
     *         name="programmeId",
     *         in="path",
     *         description="ID du programme",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="ratio", type="number", format="float", example=5)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Ratio mis à jour avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Ratio mis à jour"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="type", type="number", example=5)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Programme introuvable",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Programme introuvable")
     *         )
     *     )
     * )
     */
    public function updateRatio(Request $request, $programmeId)
    {
        $request->validate([
            'ratio' => 'required|numeric|min:0|max:100',
        ]);

        $programme = ProgrammeAffiliation::findOrFail($programmeId);
        $programme->type = $request->ratio; // ici on peut stocker le ratio
        $programme->save();

        return response()->json([
            'success' => true,
            'message' => 'Ratio mis à jour',
            'data' => $programme
        ]);
    }
}
