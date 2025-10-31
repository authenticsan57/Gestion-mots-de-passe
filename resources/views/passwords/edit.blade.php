@extends('layouts.app')

@section('title', 'Modifier le Mot de Passe - ' . $password->name)

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center mb-2">
                <a href="{{ route('passwords.show', $password) }}" 
                   class="text-blue-500 hover:text-blue-700 mr-3 transition duration-150">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-edit mr-2 text-yellow-500"></i>Modifier le Mot de Passe
                </h2>
            </div>
            <p class="text-gray-600 ml-8">
                Modification de <strong>"{{ $password->name }}"</strong>
            </p>
        </div>

        <!-- Formulaire -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <form action="{{ route('passwords.update', $password) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="p-6 space-y-6">
                    
                    <!-- Nom -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-tag mr-1 text-gray-400"></i>Nom du mot de passe *
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               value="{{ old('name', $password->name) }}"
                               required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                               placeholder="Ex: PC-Bureau-01, Office365-Direction...">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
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
                                <option value="{{ $type->id }}" 
                                    {{ (old('resource_type_id', $password->resource_type_id) == $type->id) ? 'selected' : '' }}>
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
                               value="{{ old('username', $password->username) }}"
                               required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('username') border-red-500 @enderror"
                               placeholder="Ex: admin, user@entreprise.com...">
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
                                   value="{{ old('encrypted_password', $password->getDecryptedPassword()) }}"
                                   required
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('encrypted_password') border-red-500 @enderror"
                                   placeholder="Saisissez le nouveau mot de passe...">
                            <button type="button" 
                                    onclick="togglePasswordVisibility('encrypted_password', 'passwordToggleIcon')"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition duration-150">
                                <i class="fas fa-eye" id="passwordToggleIcon"></i>
                            </button>
                        </div>
                        @error('encrypted_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <div class="mt-2 flex space-x-2">
                            <button type="button" 
                                    onclick="generatePassword('encrypted_password')"
                                    class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 py-1 px-3 rounded transition duration-150">
                                <i class="fas fa-dice mr-1"></i>Générer un mot de passe fort
                            </button>
                            <button type="button" 
                                    onclick="clearPassword('encrypted_password')"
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
                                  placeholder="Informations complémentaires...">{{ old('description', $password->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Actions du formulaire -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                    <a href="{{ route('passwords.show', $password) }}" 
                       class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-medium py-2 px-6 rounded transition duration-150">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="submit" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-6 rounded transition duration-150">
                        <i class="fas fa-save mr-2"></i>Mettre à jour
                    </button>
                </div>
            </form>
        </div>

        <!-- Métadonnées -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="text-sm font-medium text-blue-800 mb-2">
                <i class="fas fa-info-circle mr-1"></i>Informations de création
            </h3>
            <div class="text-sm text-blue-700 space-y-1">
                <p>Créé par : <strong>{{ $password->creator->name ?? 'Utilisateur ' . $password->created_by }}</strong></p>
                <p>Le : <strong>{{ $password->created_at->format('d/m/Y à H:i') }}</strong></p>
                @if($password->updated_at && $password->updated_at != $password->created_at)
                    <p>Dernière modification : <strong>{{ $password->updated_at->format('d/m/Y à H:i') }}</strong></p>
                @endif
            </div>
        </div>

    </div>
</div>

<script>
// Afficher/Masquer le mot de passe
function togglePasswordVisibility(fieldId, iconId) {
    const passwordField = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    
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
function generatePassword(fieldId) {
    const length = 16;
    const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
    let password = "";
    
    for (let i = 0; i < length; i++) {
        password += charset.charAt(Math.floor(Math.random() * charset.length));
    }
    
    document.getElementById(fieldId).value = password;
    showTempMessage('Mot de passe fort généré !', 'success');
}

// Effacer le mot de passe
function clearPassword(fieldId) {
    document.getElementById(fieldId).value = '';
}

// Message temporaire
function showTempMessage(message, type) {
    const alert = document.createElement('div');
    alert.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    alert.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.remove();
    }, 3000);
}
</script>
@endsection