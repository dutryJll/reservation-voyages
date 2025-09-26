<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserRoleController extends Controller
{
    /**
     * Affiche le formulaire de modification du rôle d'un utilisateur.
     */
    public function edit($id)
    {
        // On récupère l'utilisateur ou on déclenche une 404
        $user = User::findOrFail($id);

        // On retourne la vue avec l'utilisateur
        return view('user_role_edit', compact('user'));
    }

    /**
     * Met à jour le rôle de l'utilisateur.
     */
    public function update(Request $request, $id)
    {
        // Validation des données reçues
        $request->validate([
            'role' => 'required|in:admin,user,guest',
        ]);

        // On récupère l'utilisateur
        $user = User::findOrFail($id);

        // Mise à jour du rôle
        $user->role = $request->input('role');
        $user->save();

        // Redirection avec message de succès
        return redirect()
            ->route('user.role.edit', $user->id)
            ->with('success', 'Rôle mis à jour avec succès !');
    }
}
