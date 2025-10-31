@extends('layouts.app')

@section('title', 'Nouveau Mot de Passe')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center mb-2">
                <a href="{{ route('passwords.index') }}" 
                   class="text-blue-500 hover:text-blue-700 mr-3 transition duration-150">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-plus-circle mr-2 text-green-500"></i>Nouveau Mot de Passe
                </h2>
            </div>
            <p class="text-gray-600 ml-8">Ajoutez un nouveau mot de passe à votre gestionnaire</p>
        </div>

        <!-- Formulaire -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <form action="{{ route('passwords.store') }}" method="POST">
                @csrf
                
                <div class="p-6 space-y-6">
                    
                    <!-- Nom -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-tag mr-1 text-gray-400"></i>Nom du mot de passe *
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               value="{{ old('name') }}"
                               required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                               placeholder="Ex: PC-Bureau-01, Office365-Direction, WiFi-Siege...">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Donnez un nom clair et identifiable</p>
                    </div>

                    <!-- Type de ressource -->
                    <div>
                        <label for="resource_type_id" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-folder mr-1 text-gray-400"></i>Type de ressource *
                        </label>
                        <select name="resource_type_id" 
                                id="resource_type_id"
                                required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('resource_type_id') border-red-500 @enderror">
                            <option value="">Sélectionnez un type...</option>
                            @foreach($resourceTypes as $type)
                                <option value="{{ $type->id }}" {{ old('resource_type_id') == $type->id ? 'selected' : '' }}>
                                    @switch($type->name)
                                        @case('ordinateur') 🖥️ @break
                                        @case('compte') 👤 @break
                                        @case('wifi') 📡 @break
                                        @case('serrure') 🔒 @break
                                        @case('serveur') 💾 @break
                                        @case('application') 📱 @break
                                        @default 💻
                                    @endswitch
                                    {{ $type->name }} - {{ $type->description }}
                                </option>
                            @endforeach
                        </select>
                        @error('resource_type_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Identifiant -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-user mr-1 text-gray-400"></i>Identifiant / Nom d'utilisateur *
                        </label>
                        <input type="text" 
                               name="username" 
                               id="username"
                               value="{{ old('username') }}"
                               required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('username') border-red-500 @enderror"
                               placeholder="Ex: admin, user@entreprise.com, wifi-siege...">
                        @error('username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div>
                        <label for="encrypted_password" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-key mr-1 text-gray-400"></i>Mot de passe *
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   name="encrypted_password" 
                                   id="encrypted_password"
                                   required
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('encrypted_password') border-red-500 @enderror"
                                   placeholder="Saisissez le mot de passe...">
                            <button type="button" 
                                    onclick="togglePasswordVisibility()"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition duration-150">
                                <i class="fas fa-eye" id="passwordToggleIcon"></i>
                            </button>
                        </div>
                        @error('encrypted_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <div class="mt-2 flex space-x-2">
                            <button type="button" 
                                    onclick="generatePassword()"
                                    class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 py-1 px-3 rounded transition duration-150">
                                <i class="fas fa-dice mr-1"></i>Générer un mot de passe fort
                            </button>
                            <button type="button" 
                                    onclick="clearPassword()"
                                    class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 py-1 px-3 rounded transition duration-150">
                                <i class="fas fa-times mr-1"></i>Effacer
                            </button>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-align-left mr-1 text-gray-400"></i>Description
                        </label>
                        <textarea name="description" 
                                  id="description"
                                  rows="3"
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                                  placeholder="Informations complémentaires (optionnel)...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Localisation, usage spécifique, remarques...</p>
                    </div>

                </div>

                <!-- Actions du formulaire -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                    <a href="{{ route('passwords.index') }}" 
                       class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-medium py-2 px-6 rounded transition duration-150">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded transition duration-150">
                        <i class="fas fa-save mr-2"></i>Enregistrer le mot de passe
                    </button>
                </div>
            </form>
        </div>

        <!-- Aide -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="text-sm font-medium text-blue-800 mb-2">
                <i class="fas fa-info-circle mr-1"></i>Conseils de sécurité
            </h3>
            <ul class="text-sm text-blue-700 list-disc list-inside space-y-1">
                <li>Utilisez des mots de passe uniques pour chaque service</li>
                <li>Privilégiez les mots de passe longs avec chiffres, lettres et caractères spéciaux</li>
                <li>Ne réutilisez pas vos mots de passe personnels</li>
                <li>Changez régulièrement les mots de passe sensibles</li>
            </ul>
        </div>

    </div>
</div>

<script>
// Afficher/Masquer le mot de passe
function togglePasswordVisibility() {
    const passwordField = document.getElementById('encrypted_password');
    const icon = document.getElementById('passwordToggleIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Générer un mot de passe fort
function generatePassword() {
    const length = 16;
    const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
    let password = "";
    
    for (let i = 0; i < length; i++) {
        password += charset.charAt(Math.floor(Math.random() * charset.length));
    }
    
    document.getElementById('encrypted_password').value = password;
    
    // Afficher un message temporaire
    showTempMessage('Mot de passe fort généré !', 'success');
}

// Effacer le mot de passe
function clearPassword() {
    document.getElementById('encrypted_password').value = '';
}

// Message temporaire
function showTempMessage(message, type) {
    const alert = document.createElement('div');
    alert.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    alert.textContent = message;
    
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.remove();
    }, 3000);
}

// Validation côté client basique
document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.getElementById('encrypted_password').value;
    
    if (password.length < 4) {
        e.preventDefault();
        showTempMessage('Le mot de passe doit contenir au moins 4 caractères', 'error');
        return false;
    }
});
</script>

<style>
/* Animation douce pour les transitions */
.transition {
    transition: all 0.2s ease-in-out;
}

/* Style pour les champs en focus */
input:focus, select:focus, textarea:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}
</style>
@endsection