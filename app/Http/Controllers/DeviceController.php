<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Service;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/register-device",
     *     summary="Enregistrer ou mettre à jour un device pour les notifications",
     *     tags={"Device"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="fcm_token", type="string", example="fcm_token_example_123"),
     *             @OA\Property(property="firebase_uid", type="string", example="firebase_uid_example_456"),
     *             @OA\Property(property="device_id", type="string", example="device_id_example_789")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Device enregistré ou mis à jour avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Device saved")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The fcm_token field is required."),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 example={"fcm_token": {"The fcm_token field is required."}}
     *             )
     *         )
     *     )
     * )
     */
    public function store(Request $request)
    {
        Device::updateOrCreate(
            [
                'fcm_token' => $request->fcm_token
            ],
            [
                'firebase_uid' => $request->firebase_uid,
                'device_id' => $request->device_id
            ]
        );

        return response()->json(['message' => 'Device saved']);
    }













    /**
     * @OA\Post(
     *     path="/api/admin/services/{id}/toggle-block",
     *     summary="Bloquer ou débloquer un service",
     *     tags={"Service"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID du service",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Service bloqué ou débloqué avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Service bloqué"),
     *             @OA\Property(property="status", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Service non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="No query results for model [App\\Models\\Service] 999")
     *         )
     *     )
     * )
     */
    public function toggleBlock($id)
    {
        $service = Service::findOrFail($id);

        $service->is_blocked = !$service->is_blocked;
        $service->save();

        return response()->json([
            'message' => $service->is_blocked ? 'Service bloqué' : 'Service débloqué',
            'status' => $service->is_blocked
        ]);
    }


    /**
     * @OA\Get(
     *     path="/api/services",
     *     summary="Récupérer tous les services non bloqués",
     *     tags={"Service"},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des services actifs",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Service A"),
     *                 @OA\Property(property="is_blocked", type="boolean", example=false)
     *             )
     *         )
     *     )
     * )
     */
    public function index()
    {
        return Service::where('is_blocked', false)->get();
    }

    /**
     * @OA\Get(
     *     path="/api/all_services",
     *     summary="Récupérer tous les services (bloqués et non bloqués)",
     *     tags={"Service"},
     *     @OA\Response(
     *         response=200,
     *         description="Liste complète des services",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Service A"),
     *                 @OA\Property(property="is_blocked", type="boolean", example=false)
     *             )
     *         )
     *     )
     * )
     */
    public function showAll()
    {
        return Service::all(); // avec is_blocked
    }
}
