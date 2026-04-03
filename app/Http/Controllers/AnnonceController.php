<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnonceController extends Controller
{
    /**
     * @OA\Get(
     *     path="/annonces",
     *     operationId="getAnnonces",
     *     tags={"Annonces"},
     *     summary="Récupère toutes les annonces",
     *     description="Retourne la liste complète des annonces.",
     *     @OA\Response(
     *         response=200,
     *         description="Succès, liste des annonces",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="titre", type="string", example="Annonce spéciale"),
     *                 @OA\Property(property="description", type="string", example="Ceci est une annonce."),
     *                 @OA\Property(property="created_at", type="string", format="date-time", example="2026-04-03T12:00:00Z"),
     *                 @OA\Property(property="updated_at", type="string", format="date-time", example="2026-04-03T12:00:00Z")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="Non autorisé"),
     *     @OA\Response(response=500, description="Erreur serveur")
     * )
     */
    public function index()
    {
        $annonces = Annonce::all();
        return response()->json($annonces);
    }

    /**
     * @OA\Post(
     *     path="/api/annonces",
     *     summary="Créer une nouvelle annonce",
     *     tags={"Annonces"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"title","texte"},
     *                 @OA\Property(
     *                     property="title",
     *                     type="string",
     *                     description="Le titre de l'annonce"
     *                 ),
     *                 @OA\Property(
     *                     property="texte",
     *                     type="string",
     *                     description="Le texte de l'annonce"
     *                 ),
     *                 @OA\Property(
     *                     property="image",
     *                     type="file",
     *                     description="Image de l'annonce (optionnelle)"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Annonce créée avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="string"),
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="texte", type="string"),
     *             @OA\Property(property="image", type="string", nullable=true),
     *             @OA\Property(property="created_at", type="string"),
     *             @OA\Property(property="updated_at", type="string")
     *         )
     *     ),
     *
     * )
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'texte' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $annonce = new Annonce();
        $annonce->title = $request->input('title');
        $annonce->texte = $request->input('texte');
        $annonce->image = $request->file('image') ? $request->file('image')->store('annonces', 'public') : null;
        $annonce->save();

        return redirect()->back()->with('success', 'Annonce created successfully.');
    }

    /**
     * @OA\Get(
     *     path="/api/annonces/{id}",
     *     summary="Afficher une annonce spécifique",
     *     tags={"Annonces"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de l'annonce à récupérer",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Annonce récupérée avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="string"),
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="texte", type="string"),
     *             @OA\Property(property="image", type="string", nullable=true),
     *             @OA\Property(property="created_at", type="string"),
     *             @OA\Property(property="updated_at", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Annonce non trouvée",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     */
    public function show(string $id)
    {
        $annonce = Annonce::findOrFail($id);
        return response()->json($annonce);
    }




    /**
     * @OA\Put(
     *     path="/api/annonces/{id}",
     *     summary="Mettre à jour une annonce",
     *     tags={"Annonces"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de l'annonce à mettre à jour",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"title","texte"},
     *                 @OA\Property(property="title", type="string", description="Le titre de l'annonce"),
     *                 @OA\Property(property="texte", type="string", description="Le texte de l'annonce"),
     *                 @OA\Property(property="image", type="file", description="Image de l'annonce (optionnelle)")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Annonce mise à jour avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="string"),
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="texte", type="string"),
     *             @OA\Property(property="image", type="string", nullable=true),
     *             @OA\Property(property="created_at", type="string"),
     *             @OA\Property(property="updated_at", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Annonce non trouvée",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'texte' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $annonce = Annonce::findOrFail($id);
        $annonce->title = $request->input('title');
        $annonce->texte = $request->input('texte');
        if ($request->hasFile('image')) {
            $annonce->image = $request->file('image')->store('annonces', 'public');
        }
        $annonce->save();

        return redirect()->back()->with('success', 'Annonce updated successfully.');
    }

    /**
     * @OA\Delete(
     *     path="/api/annonces/{id}",
     *     summary="Supprimer une annonce",
     *     tags={"Annonces"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de l'annonce à supprimer",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Annonce supprimée avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Annonce deleted successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Annonce non trouvée",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Annonce not found.")
     *         )
     *     )
     * )
     */
    public function destroy(string $id)
    {
        $annonce = Annonce::findOrFail($id);

        if ($annonce->image) {
            Storage::disk('public')->delete($annonce->image);
        }

        if (!$annonce) {
            return response()->json(['message' => 'Annonce not found.'], 404);
        }

        $annonce->delete();

        return response()->json(['message' => 'Annonce deleted successfully.']);
    }
}
