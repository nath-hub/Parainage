<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use App\Models\Notifications;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Support\Facades\Notification;
use Exception;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{





    /**
     * @OA\Get(
     *     path="/api/notifications",
     *     summary="Récupérer les notifications d'un utilisateur",
     *     tags={"Notification"},
     *     @OA\Parameter(
     *         name="firebase_uid",
     *         in="query",
     *         description="UID Firebase de l'utilisateur",
     *         required=true,
     *         @OA\Schema(type="string", example="abc123XYZ")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des notifications récupérées avec succès",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="firebase_uid", type="string", example="abc123XYZ"),
     *                 @OA\Property(property="title", type="string", example="Nouvelle annonce"),
     *                 @OA\Property(property="body", type="string", example="Une nouvelle annonce a été publiée"),
     *                 @OA\Property(property="created_at", type="string", format="date-time", example="2026-04-03T14:00:00Z"),
     *                 @OA\Property(property="updated_at", type="string", format="date-time", example="2026-04-03T14:00:00Z")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation échouée (firebase_uid manquant ou incorrect)",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The firebase_uid field is required.")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $request->validate([
            'firebase_uid' => 'required|string',
        ]);


        return Notifications::where('firebase_uid', $request->firebase_uid)
            ->latest()
            ->get();
    }




    /**
     * @OA\Post(
     *      path="/api/notifications/{notification_id}/markAsRead",
     *      tags={"Notification"},
     *      summary="notify when the user has read the message (for dashboard and mobile. token required)",
     *      @OA\Parameter(
     *          name="notification_id",
     *          description="notification id",
     *          required=true,
     *          in="path",
     *          @OA\Schema(
     *              type="integer"
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Notification marked as read",
     *
     * )
     *       ),
     *
     *      @OA\Response(
     *          response=400,
     *          description="Not found",
     *          @OA\JsonContent(
     *                  @OA\Property(property="code", type="number", example=400),
     *                  @OA\Property(property="status", type="string", example=" Not found."),
     *                  @OA\Property(property="message", type="string", example="data does not exist."),
     *
     *          )
     *  ),
     * )
     */
    public function markAsRead(Request $request)
    {

        $id = $request->validate([
            'notification_id' => 'required|string',
        ]);

        $notification = Notifications::findOrFail($id['notification_id']);
        $notification->update(['read_at' => now()]);

        return response()->json(['message' => 'Notification marked as read']);
    }


    /**
     * @OA\Post(
     *      path="/api/notifications/{notification_id}/markAsUnread",
     *      tags={"Notification"},
     *      summary="marked when the user has unread the message (for dashboard and mobile. token required)",
     *      @OA\Response(
     *          response=200,
     *          description="Notification marked as unread",
     *
     *       ),
     *
     *      @OA\Response(
     *          response=404,
     *          description="Not found",
     *          @OA\JsonContent(
     *                  @OA\Property(property="code", type="number", example=404),
     *                  @OA\Property(property="status", type="string", example=" Not found."),
     *                  @OA\Property(property="message", type="string", example="data does not exist."),
     *
     *          )
     *  ),
     *    @OA\Response(response="500", description="Internal Server Error",
     *          @OA\JsonContent(
     *                  @OA\Property(property="code", type="number", example=500),
     *                  @OA\Property(property="status", type="string", example="error server"),
     *                  @OA\Property(property="message", type="string", example="Internal Server Error"),
     *
     *          )),
     * )
     */
    public function markAsUnread($id)
    {
        $notification = Notifications::findOrFail($id);
        $notification->update(['read_at' => null]);

        return response()->json(['message' => 'Notification marked as unread']);
    }

    /**
     * @OA\Post(
     *      path="/api/notifications/markAllAsRead",
     *      tags={"Notification"},
     *      summary="notify when the user has read all the messages (for dashboard and mobile. token required)",
     *      @OA\Response(
     *          response=200,
     *          description="Notification marked as read for all",
     *
     *       ),
     *
     *      @OA\Response(
     *          response=404,
     *          description="Not found",
     *          @OA\JsonContent(
     *                  @OA\Property(property="code", type="number", example=404),
     *                  @OA\Property(property="status", type="string", example=" Not found."),
     *                  @OA\Property(property="message", type="string", example="data does not exist."),
     *
     *          )
     *  ),
     *    @OA\Response(response="500", description="Internal Server Error",
     *          @OA\JsonContent(
     *                  @OA\Property(property="code", type="number", example=500),
     *                  @OA\Property(property="status", type="string", example="error server"),
     *                  @OA\Property(property="message", type="string", example="Internal Server Error"),
     *
     *          )),
     * )
     */
    public function markAllAsRead(Request $request)
    {

        $request->validate([
            'firebase_uid' => 'required|string',
        ]);

        Notifications::where('firebase_uid', $request->firebase_uid)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['message' => 'All Notification marked as read']);
    }





    /**
     * @OA\Post(
     *     path="/api/notifications/send",
     *     summary="Register and send a new notification of the admin for email of user (for mobile. token required)",
     *     tags={"Notification"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 example={
     *                        "firebase_uid": "texte",
     *                        "title": "Titre de la notification",
     *                        "body": "Contenu de la notification"
     *                  },
     *             )
     *         )
     *      ),
     *    @OA\Response(response="500", description="Internal Server Error",
     *          @OA\JsonContent(
     *                  @OA\Property(property="code", type="number", example=500),
     *                  @OA\Property(property="status", type="string", example="error server"),
     *                  @OA\Property(property="message", type="string", example="Internal Server Error"),
     *
     *          )),
     *     @OA\Response(response="201", description="successfully send",
     *          @OA\JsonContent(
     *
     *                  @OA\Property(property="code", type="number", example=201),
     *                  @OA\Property(property="status", type="string", example="successfully send"),
     *                  @OA\Property(property="message", type="string", example="notification successfully send"),
     *
     *          )),
     * )
     */
    public function sendToUser(Request $request)
    {

        $request->validate([
            'firebase_uid' => 'required|string',
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        $devices = Device::where('firebase_uid', $request->firebase_uid)->get();

        $messaging = app('firebase.messaging');

        foreach ($devices as $device) {
            if (!$device->fcm_token)
                continue;

            $message = CloudMessage::withTarget('token', $device->fcm_token)
                ->withNotification(Notification::create($request->title, $request->body));

            try {
                $messaging->send($message);
            } catch (\Exception $e) {
                Log::error("Error sending notification: " . $e->getMessage());
            }
        }

        // Sauvegarde en base
        Notifications::create([
            'firebase_uid' => $request->firebase_uid,
            'title' => $request->title,
            'body' => $request->body,
        ]);
    }


    /**
     * @OA\delete(
     *      path="/api/notifications/delete",
     *      tags={"Notification"},
     *      summary="delete one or many notify",
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 example={
     *                        "id": {"hdkhfdilfjodiflj"},
     *                  },
     *             )
     *         )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="successfully deleted Notification",
     *       ),
     *
     *      @OA\Response(
     *          response=404,
     *          description="Not found",
     *          @OA\JsonContent(
     *                  @OA\Property(property="code", type="number", example=404),
     *                  @OA\Property(property="status", type="string", example=" Not found."),
     *                  @OA\Property(property="message", type="string", example="data does not exist."),
     *
     *          )
     *  ),
     *    @OA\Response(response="500", description="Internal Server Error",
     *          @OA\JsonContent(
     *                  @OA\Property(property="code", type="number", example=500),
     *                  @OA\Property(property="status", type="string", example="error server"),
     *                  @OA\Property(property="message", type="string", example="Internal Server Error"),
     *
     *          )),
     * )
     */
    public function delete(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required|array',
            'id.*' => 'string'
        ]);

        $ids = $validatedData['id'];

        // Supprimer les Notification avec les IDs spécifiés
        Notifications::whereIn('id', $ids)->delete();

        return response()->json(['status' => "200", 'message' => 'successfully deleted Notification.']);
    }


}
