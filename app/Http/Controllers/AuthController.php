<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Méthode pour afficher le formulaire de connexion
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        // Validation des données
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.required' => 'L\'email est requis',
            'password.required' => 'Le mot de passe est requis'
        ]);
    
        // Recherche de l'administrateur dans la base de données
        $admin = User::where('email', $request->email)->first();
    
        // Vérification si l'utilisateur existe et si le mot de passe est correct
        if ($admin && Hash::check($request->password, $admin->password) && $admin->is_admin) {
            // Authentifier l'utilisateur
            Auth::login($admin);
    
            // Redirection vers le tableau de bord
            return redirect()->route('admin.dashboard');
        }
    
        // Si l'authentification échoue, retour avec message d'erreur
        return redirect()->route('admin.login.form')
                         ->with('error', 'Email ou mot de passe invalide');
    }
    
    public function contactAdmin(Request $request)
    {
        // Validation des données
        $request->validate([
            'nom' => ['required', 'string'],
            'message' => ['required', 'string'],
        ], [
            'nom.required' => 'Le nom est requis',
            'message.required' => 'Le message de passe est requis'
        ]);
    
        // Recherche de l'administrateur dans la base de données
        $admin = User::where('email', $request->email)->first();
    
        // Vérification si l'utilisateur existe et si le mot de passe est correct
        if ($admin && Hash::check($request->password, $admin->password) && $admin->is_admin) {
            // Authentifier l'utilisateur
            Auth::login($admin);
    
            // Redirection vers le tableau de bord
            return redirect()->route('admin.dashboard');
        }
    
        // Si l'authentification échoue, retour avec message d'erreur
        return redirect()->route('admin.login.form')
                         ->with('error', 'Email ou mot de passe invalide');
    }

    // Méthode de déconnexion
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
