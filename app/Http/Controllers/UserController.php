<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Affiche tous les utilisateurs non administrateurs.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Récupère tous les utilisateurs non administrateurs avec pagination
        $users = User::where('is_admin', false)->paginate(10);

        // Retourne la vue avec les utilisateurs
        return view('admin.users.index', compact('users'));
    }

    /**
     * Affiche le formulaire de création d'un utilisateur.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Stocke un nouvel utilisateur.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->is_admin = false; 
        $user->save();

        // Redirection avec message de succès
        return redirect()->route('users.index')->with('success', 'Utilisateur ajouté avec succès.');
    }

    /**
     * Affiche les détails d'un utilisateur.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Recherche l'utilisateur avec l'ID donné et qui n'est pas administrateur
        $user = User::where('id', $id)->where('is_admin', false)->first();

        // Si l'utilisateur n'est pas trouvé, retourne une erreur 404
        if (!$user) {
            return redirect()->route('users.index')->with('error', 'Utilisateur non trouvé.');
        }

        // Retourne la vue avec l'utilisateur
        return view('admin.users.show', compact('user'));
    }

    /**
     * Affiche le formulaire d'édition d'un utilisateur.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // Recherche l'utilisateur
        $user = User::where('id', $id)->where('is_admin', false)->first();

        // Si l'utilisateur n'est pas trouvé, retourne une erreur 404
        if (!$user) {
            return redirect()->route('users.index')->with('error', 'Utilisateur non trouvé.');
        }

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Met à jour les informations d'un utilisateur.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Validation des données de la requête
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Recherche l'utilisateur
        $user = User::where('id', $id)->where('is_admin', false)->first();

        // Si l'utilisateur n'est pas trouvé, retourne une erreur 404
        if (!$user) {
            return redirect()->route('users.index')->with('error', 'Utilisateur non trouvé.');
        }

        // Mise à jour des informations de l'utilisateur
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        // Redirection avec message de succès
        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Supprime un utilisateur.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Recherche l'utilisateur
        $user = User::where('id', $id)->where('is_admin', false)->first();

        // Si l'utilisateur n'est pas trouvé, retourne une erreur 404
        if (!$user) {
            return redirect()->route('users.index')->with('error', 'Utilisateur non trouvé.');
        }

        // Suppression de l'utilisateur
        $user->delete();

        // Redirection avec message de succès
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }
<<<<<<< HEAD
=======

    public function toggleStatus($id)
{
    $user = User::where('id', $id)->where('is_admin', false)->first();

    if (!$user) {
        return redirect()->route('users.index')->with('error', 'Utilisateur non trouvé.');
    }

    $user->is_active = !$user->is_active;
    $user->save();

    return redirect()->route('users.index')->with('success', 'Statut de l\'utilisateur mis à jour.');
}

>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
}

