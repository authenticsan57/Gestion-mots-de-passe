@extends('layouts.app')

@section('title', $password->name . ' - Détails')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        
        <!-- En-tête avec navigation -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <a href="{{ route('passwords.index') }}" 
                       class="text-blue-500 hover:text-blue-700 mr-4 transition duration-150"
                       title="Retour à la liste">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-lock mr-2 text-green-500"></i>Détails du Mot de Passe
                    </h2>
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('passwords.edit', $password) }}" 
                       class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded transition duration-150">
                        <i class="fas fa-edit mr-2"></i>Modifier
                    </a>
                    <form action="{{ route('passwords.destroy', $password) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded transition duration-150"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce mot de passe ?')">
                            <i class="fas fa-trash mr-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Nom du mot de passe -->
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <h1 class="text-3xl font-bold text-gray-900">{{ $password->name }}</h1>
                <div class="flex items-center mt-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                        @if($password->resourceType->name == 'compte') bg-purple-100 text-purple-800
                        @elseif($password->resourceType->name == 'serveur') bg-red-100 text-red-800
                        @elseif($password->resourceType->name == 'wifi') bg-green-100 text-green-800
                        @elseif($password->resourceType->name == 'serrure') bg-yellow-100 text-yellow-800
                        @elseif($password->resourceType->name == 'application') bg-indigo-100 text-indigo-800
                        @else bg-blue-100 text-blue-800 @endif">
                        @switch($password->resourceType->name)
                            @case('compte') 👤 @break
                            @case('serveur') 🖥️ @break
                            @case('wifi') 📡 @break
                            @case('serrure') 🔒 @break
                            @case('application') 📱 @break
                            @default 💻
                        @endswitch
                        {{ $password->resourceType->name }}
                    </span>
                    <span class="ml-3 text-sm text-gray-500">
                        Créé {{ $password->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Informations Générales -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>Informations Générales
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Nom</label>
                        <p class="mt-1 text-sm text-gray-900 font-medium">{{ $password->name }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Type de ressource</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $password->resourceType->name }}</p>
                        @if($password->resourceType->description)
                            <p class="mt-1 text-xs text-gray-500">{{ $password->resourceType->description }}</p>
                        @endif
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Identifiant / Nom d'utilisateur</label>
                        <div class="mt-1 flex items-center">
                            <p id="usernameText" class="text-sm text-gray-900 font-mono bg-gray-100 px-3 py-1 rounded">{{ $password->username }}</p>
                            <button onclick="copyUsername()" 
                                    class="ml-2 text-gray-400 hover:text-gray-600 transition duration-150"
                                    title="Copier l'identifiant">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Mot de passe</label>
                        <div class="mt-1 flex items-center">
                            <span id="passwordText" class="text-sm font-mono bg-gray-100 px-3 py-1 rounded flex-1">••••••••••</span>
                            <button onclick="togglePassword()" 
                                    class="ml-2 text-gray-400 hover:text-gray-600 transition duration-150"
                                    title="Afficher/Masquer">
                                <i class="fas fa-eye" id="passwordToggleIcon"></i>
                            </button>
                            <button onclick="copyPassword()" 
                                    class="ml-2 text-gray-400 hover:text-gray-600 transition duration-150"
                                    title="Copier le mot de passe">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    
                    @if($password->description)
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Description</label>
                        <p class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $password->description }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Métadonnées -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-database mr-2 text-purple-500"></i>Métadonnées
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Créé par</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $password->creator->name ?? 'Utilisateur ' . $password->created_by }}</p>
                        <p class="mt-1 text-xs text-gray-500">Le {{ $password->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Dernière modification</label>
                        <p class="mt-1 text-sm text-gray-900">
                            @if($password->updated_by && $password->updater)
                                {{ $password->updater->name }}
                            @elseif($password->updated_by)
                                Utilisateur {{ $password->updated_by }}
                            @else
                                Aucune modification
                            @endif
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            @if($password->updated_at)
                                Le {{ $password->updated_at->format('d/m/Y à H:i') }}
                                ({{ $password->updated_at->diffForHumans() }})
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Version de chiffrement</label>
                        <p class="mt-1 text-sm text-gray-900 font-mono">{{ $password->encryption_version }}</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Actions Rapides -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="text-sm font-medium text-blue-800 mb-3">
                <i class="fas fa-bolt mr-1"></i>Actions Rapides
            </h3>
            <div class="flex flex-wrap gap-2">
                <button onclick="copyUsername()" 
                        class="bg-white hover:bg-blue-100 text-blue-700 text-sm font-medium py-2 px-4 rounded border border-blue-300 transition duration-150">
                    <i class="fas fa-copy mr-1"></i>Copier l'identifiant
                </button>
                <button onclick="copyPassword()" 
                        class="bg-white hover:bg-blue-100 text-blue-700 text-sm font-medium py-2 px-4 rounded border border-blue-300 transition duration-150">
                    <i class="fas fa-copy mr-1"></i>Copier le mot de passe
                </button>
                <button onclick="copyBoth()" 
                        class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium py-2 px-4 rounded transition duration-150">
                    <i class="fas fa-copy mr-1"></i>Copier identifiant + mot de passe
                </button>
            </div>
        </div>

    </div>
</div>

<script>
// Stocker le mot de passe réel (passé depuis le contrôleur)
const realPassword = @json($decryptedPassword);
let isPasswordVisible = false;
let autoHideTimeout = null;

// Afficher/Masquer le mot de passe
function togglePassword() {
    const passwordElement = document.getElementById('passwordText');
    const icon = document.getElementById('passwordToggleIcon');
    
    // Annuler le masquage automatique précédent
    if (autoHideTimeout) {
        clearTimeout(autoHideTimeout);
        autoHideTimeout = null;
    }
    
    if (!isPasswordVisible) {
        // Afficher le mot de passe
        passwordElement.textContent = realPassword;
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
        isPasswordVisible = true;
        
        showTempMessage('Mot de passe affiché - Masquage automatique dans 30 secondes', 'info');
        
        // Masquer automatiquement après 30 secondes
        autoHideTimeout = setTimeout(() => {
            if (isPasswordVisible) {
                passwordElement.textContent = '••••••••••';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                isPasswordVisible = false;
                showTempMessage('Mot de passe masqué automatiquement', 'info');
            }
        }, 30000);
        
    } else {
        // Masquer le mot de passe
        passwordElement.textContent = '••••••••••';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
        isPasswordVisible = false;
        showTempMessage('Mot de passe masqué', 'info');
    }
}

// Copier l'identifiant
function copyUsername() {
    const username = "{{ $password->username }}";
    copyToClipboard(username);
}

// Copier le mot de passe
function copyPassword() {
    // S'assurer que le mot de passe est disponible
    if (!realPassword) {
        showTempMessage('Erreur: Mot de passe non disponible', 'error');
        return;
    }
    copyToClipboard(realPassword);
}

// Copier identifiant et mot de passe
function copyBoth() {
    const username = "{{ $password->username }}";
    if (!realPassword) {
        showTempMessage('Erreur: Mot de passe non disponible', 'error');
        return;
    }
    const text = `Identifiant: ${username}\nMot de passe: ${realPassword}`;
    copyToClipboard(text);
}

// Fonction générique de copie
function copyToClipboard(text) {
    // Méthode moderne avec l'API Clipboard
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function() {
            showTempMessage('Copié dans le presse-papier !', 'success');
        }).catch(function(err) {
            console.error('Erreur clipboard API:', err);
            fallbackCopyToClipboard(text);
        });
    } else {
        // Fallback pour HTTP ou anciens navigateurs
        fallbackCopyToClipboard(text);
    }
}

// Fallback pour la copie
function fallbackCopyToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    
    // Éviter le défilement vers le bas
    textArea.style.top = "0";
    textArea.style.left = "0";
    textArea.style.position = "fixed";
    textArea.style.opacity = "0";
    
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        const successful = document.execCommand('copy');
        document.body.removeChild(textArea);
        
        if (successful) {
            showTempMessage('Copié dans le presse-papier !', 'success');
        } else {
            showTempMessage('Échec de la copie', 'error');
        }
    } catch (err) {
        document.body.removeChild(textArea);
        showTempMessage('Erreur lors de la copie', 'error');
    }
}

// Message temporaire
function showTempMessage(message, type) {
    // Couleurs selon le type
    const colors = {
        'success': 'bg-green-500 text-white',
        'error': 'bg-red-500 text-white',
        'info': 'bg-blue-500 text-white'
    };
    
    // Supprimer les messages existants
    const existingAlerts = document.querySelectorAll('.temp-alert');
    existingAlerts.forEach(alert => alert.remove());
    
    // Créer l'élément de message
    const alert = document.createElement('div');
    alert.className = `temp-alert fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${colors[type] || colors.info}`;
    alert.style.transform = 'translateX(100%)';
    alert.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation-triangle' : 'info-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(alert);
    
    // Animation d'entrée
    setTimeout(() => {
        alert.style.transform = 'translateX(0)';
        alert.style.transition = 'transform 0.3s ease-out';
    }, 10);
    
    // Supprimer après 3 secondes
    setTimeout(() => {
        alert.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (alert.parentNode) {
                alert.parentNode.removeChild(alert);
            }
        }, 300);
    }, 3000);
}

// Debug: Vérifier que le mot de passe est bien chargé
console.log('Mot de passe déchiffré:', realPassword);
</script>

<style>
/* Style pour les transitions */
.transition {
    transition: all 0.3s ease-in-out;
}

/* Style pour le mot de passe masqué */
#passwordText {
    font-family: 'Courier New', monospace;
    letter-spacing: 2px;
    user-select: none;
    cursor: default;
    min-width: 120px;
}

/* Empêcher la sélection */
#passwordText, #usernameText {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
</style>
@endsection