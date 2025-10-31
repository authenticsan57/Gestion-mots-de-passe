@extends('layouts.app')

@section('title', 'Liste des Mots de Passe')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-list mr-2"></i>Liste des Mots de Passe
                </h2>
                <p class="text-gray-600 mt-1">Gérez tous vos mots de passe en un seul endroit</p>
            </div>
            
            @auth
                @if(Auth::user()->isAdmin())
                <a href="{{ route('passwords.create') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Nouveau Mot de Passe
                </a>
                @endif
            @endauth
        </div>

        <!-- Filtres et Recherche -->
        <div class="bg-white p-4 rounded-lg shadow-sm mb-6">
            <form action="{{ route('passwords.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                <!-- Filtre par type -->
                <div class="flex-1">
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Filtrer par type</label>
                    <select name="type" id="type" onchange="this.form.submit()" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>Tous les types</option>
                        @foreach($resourceTypes as $type)
                            <option value="{{ $type->name }}" {{ request('type') == $type->name ? 'selected' : '' }}>
                                {{ ucfirst($type->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Recherche -->
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Rechercher</label>
                    <div class="flex">
                        <input type="text" name="search" id="search" 
                               value="{{ request('search') }}"
                               placeholder="Nom du mot de passe..."
                               class="flex-1 border-gray-300 rounded-l-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <button type="submit" 
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 rounded-r-md transition duration-200">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Bouton reset -->
                @if(request()->hasAny(['type', 'search']))
                <div class="sm:self-end">
                    <a href="{{ route('passwords.index') }}" 
                       class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded transition duration-200">
                        <i class="fas fa-times mr-1"></i>Effacer
                    </a>
                </div>
                @endif
            </form>
        </div>

        <!-- Tableau des mots de passe -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                @if($passwords->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nom
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Type
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Identifiant
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Créé par
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Dernière modification
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($passwords as $password)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $password->name }}</div>
                                        @if($password->description)
                                            <div class="text-sm text-gray-500 mt-1">{{ Str::limit($password->description, 50) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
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
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $password->username }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $password->creator->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $password->updated_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('passwords.show', $password) }}" 
                                               class="text-blue-600 hover:text-blue-900 transition duration-150"
                                               title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @auth
                                                @if(Auth::user()->isAdmin() || Auth::user()->canEditPassword($password))
                                                <a href="{{ route('passwords.edit', $password) }}" 
                                                   class="text-green-600 hover:text-green-900 transition duration-150"
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('passwords.destroy', $password) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="text-red-600 hover:text-red-900 transition duration-150"
                                                            title="Supprimer"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce mot de passe ?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($passwords->hasPages())
                    <div class="mt-6">
                        {{ $passwords->links() }}
                    </div>
                    @endif

                @else
                    <div class="text-center py-12">
                        <i class="fas fa-lock text-gray-400 text-5xl mb-4"></i>
                        <p class="text-gray-500 text-lg mb-2">Aucun mot de passe trouvé</p>
                        <p class="text-gray-400 text-sm mb-4">
                            @if(request()->hasAny(['type', 'search']))
                                Aucun résultat pour vos critères de recherche.
                            @else
                                Commencez par créer votre premier mot de passe.
                            @endif
                        </p>
                        @auth
                            @if(Auth::user()->isAdmin())
                            <a href="{{ route('passwords.create') }}" 
                               class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                                <i class="fas fa-plus mr-2"></i>Créer le premier mot de passe
                            </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection