<?php

namespace App\Http\Controllers;

use App\Models\Password;
use App\Models\ResourceType;
use App\Models\AccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PasswordController extends Controller
{
    /**
     * Afficher la liste des mots de passe
     */
    public function index(Request $request)
    {
        $query = Password::with(['resourceType', 'creator']);
        
        if ($request->has('type') && $request->type != 'all') {
            $query->whereHas('resourceType', function($q) use ($request) {
                $q->where('name', $request->type);
            });
        }
        
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $passwords = $query->latest()->paginate(10);
        $resourceTypes = ResourceType::all();
        
        return view('passwords.index', compact('passwords', 'resourceTypes'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $resourceTypes = ResourceType::all();
        return view('passwords.create', compact('resourceTypes'));
    }

    /**
     * Stocker un nouveau mot de passe
     */
    /**
 * Stocker un nouveau mot de passe
 */
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'resource_type_id' => 'required|exists:resource_types,id',
        'username' => 'required|string|max:255',
        'encrypted_password' => 'required|string|min:1', // Assure qu'il y a un mot de passe
        'description' => 'nullable|string'
    ]);

    // Créer le mot de passe - le mutateur chiffrera automatiquement
    $password = Password::create([
        'name' => $validated['name'],
        'resource_type_id' => $validated['resource_type_id'],
        'username' => $validated['username'],
        'encrypted_password' => $validated['encrypted_password'], // Sera chiffré par le mutateur
        'description' => $validated['description'],
        // created_by sera automatiquement défini par les événements du modèle
    ]);

    // Logger l'action
    AccessLog::logAction('create', $password, [
        'note' => 'Création du mot de passe'
    ]);

    return redirect()->route('passwords.index')
        ->with('success', 'Mot de passe créé avec succès!');
}

    /**
     * Afficher un mot de passe spécifique
     */
    public function show(Password $password)
    {
        // ✅ LOG SIMPLE ET DIRECT
        AccessLog::create([
            'user_id' => Auth::id(),
            'action_type' => 'view',
            'resource_id' => $password->id,
            'details' => [],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);

        $decryptedPassword = $password->getDecryptedPassword();
        
        return view('passwords.show', compact('password', 'decryptedPassword'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Password $password)
    {
        $resourceTypes = ResourceType::all();
        return view('passwords.edit', compact('password', 'resourceTypes'));
    }

    /**
     * Mettre à jour un mot de passe
     */
    public function update(Request $request, Password $password)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'resource_type_id' => 'required|exists:resource_types,id',
            'username' => 'required|string|max:255',
            'encrypted_password' => 'required|string|min:4',
            'description' => 'nullable|string'
        ]);

        $validated['updated_by'] = Auth::id();

        $password->update($validated);

        // ✅ LOG SIMPLE ET DIRECT
        AccessLog::create([
            'user_id' => Auth::id(),
            'action_type' => 'update',
            'resource_id' => $password->id,
            'details' => ['note' => 'Modification via formulaire'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return redirect()->route('passwords.index')
            ->with('success', 'Mot de passe modifié avec succès!');
    }

    /**
     * Supprimer un mot de passe
     */
    public function destroy(Password $password)
{
    // Sauvegarder les informations importantes avant suppression
    AccessLog::create([
        'user_id' => Auth::id(),
        'action_type' => 'delete',
        'resource_id' => null,
        'details' => [
            'name' => $password->name,
            'username' => $password->username,
            'resource_type' => $password->resourceType->name, 
            'resource_type_id' => $password->resource_type_id, 
            'description' => $password->description,
            'deleted_at' => now()->toDateTimeString()
        ],
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent()
    ]);

    $password->delete();

    return redirect()->route('passwords.index')
        ->with('success', 'Mot de passe supprimé avec succès!');
}
}