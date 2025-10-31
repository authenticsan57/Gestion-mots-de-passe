@extends('layouts.app')

@section('title', 'Tableau de Bord - Gestion des Mots de Passe')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-tachometer-alt mr-3"></i>Tableau de Bord
            </h1>
            <p class="text-gray-600 mt-2">
                Bienvenue, <strong>{{ Auth::user()->name }}</strong> 
                <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                    {{ Auth::user()->role }}
                </span>
            </p>
        </div>

        <!-- Cartes de Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total des mots de passe -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-lock text-blue-500 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Mots de passe total</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_passwords'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Comptes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user text-purple-500 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Comptes</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $passwordByType['compte'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Ordinateurs -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-desktop text-green-500 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Ordinateurs</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $passwordByType['ordinateur'] ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- WiFi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-orange-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-wifi text-orange-500 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Réseaux WiFi</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $passwordByType['wifi'] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Rapides -->
        @if(Auth::user()->isAdmin())
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Actions Rapides</h2>
            <div class="flex space-x-4">
                <a href="{{ route('passwords.create') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Nouveau Mot de Passe
                </a>
                <a href="{{ route('passwords.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                    <i class="fas fa-list mr-2"></i>Voir Tous les Mots de Passe
                </a>
                <a href="{{ route('logs.index') }}" 
                   class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                    <i class="fas fa-history mr-2"></i>Journal Complet
                </a>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Mots de passe récents -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-clock mr-2"></i>Mots de passe récents
                    </h3>
                </div>
                <div class="p-6">
                    @if($recentPasswords->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentPasswords as $password)
                            <div class="flex items-center justify-between py-3 border-b border-gray-100">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $password->name }}</p>
                                    <p class="text-sm text-gray-500">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $password->resourceType->name }}
                                        </span>
                                        <span class="ml-2">{{ $password->username }}</span>
                                    </p>
                                </div>
                                <div class="text-sm text-gray-400">
                                    {{ $password->created_at->diffForHumans() }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('passwords.index') }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm font-medium transition duration-150">
                                <i class="fas fa-list mr-1"></i>Voir tous les mots de passe
                            </a>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-lock text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500 text-lg mb-2">Aucun mot de passe enregistré</p>
                            @auth
                                @if(Auth::user()->isAdmin())
                                <a href="{{ route('passwords.create') }}" 
                                   class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                    Créer le premier mot de passe
                                </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>

            <!-- Activités récentes - MODIFIÉ : 3 activités seulement -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-history mr-2"></i>3 Dernières Activités
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">Les actions les plus récentes sur le système</p>
                </div>
                <div class="p-6">
                    @if($recentActivities->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentActivities as $log)
                            <div class="py-3 border-b border-gray-100 last:border-b-0">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-1">
                                            <span class="font-medium text-gray-900 text-sm">{{ $log->user->name }}</span>
                                            <span class="mx-2 text-gray-400">•</span>
                                            <span class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-sm text-gray-600">
                                            @switch($log->action_type)
                                                @case('create')
                                                    <span class="inline-flex items-center text-green-600">
                                                        <i class="fas fa-plus-circle mr-1"></i>
                                                        a créé 
                                                    </span>
                                                    @break
                                                @case('view')
                                                    <span class="inline-flex items-center text-blue-600">
                                                        <i class="fas fa-eye mr-1"></i>
                                                        a consulté 
                                                    </span>
                                                    @break
                                                @case('update')
                                                    <span class="inline-flex items-center text-yellow-600">
                                                        <i class="fas fa-edit mr-1"></i>
                                                        a modifié 
                                                    </span>
                                                    @break
                                                @case('delete')
                                                    <span class="inline-flex items-center text-red-600">
                                                        <i class="fas fa-trash mr-1"></i>
                                                        a supprimé 
                                                    </span>
                                                    @break
                                                @case('login')
                                                    <span class="inline-flex items-center text-purple-600">
                                                        <i class="fas fa-sign-in-alt mr-1"></i>
                                                        s'est connecté(e)
                                                    </span>
                                                    @break
                                                @case('logout')
                                                    <span class="inline-flex items-center text-gray-600">
                                                        <i class="fas fa-sign-out-alt mr-1"></i>
                                                        s'est déconnecté(e)
                                                    </span>
                                                    @break
                                                @default
                                                    <span class="inline-flex items-center text-gray-600">
                                                        <i class="fas fa-circle mr-1"></i>
                                                        {{ $log->action_type }}
                                                    </span>
                                            @endswitch
                                            
                                            @if($log->password)
                                                <strong class="text-gray-900">"{{ $log->password->name }}"</strong>
                                            @endif
                                        </p>
                                        
                                        @if($log->password && $log->password->resourceType)
                                        <div class="mt-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                                @if($log->password->resourceType->name == 'compte') bg-purple-100 text-purple-800
                                                @elseif($log->password->resourceType->name == 'serveur') bg-red-100 text-red-800
                                                @elseif($log->password->resourceType->name == 'wifi') bg-green-100 text-green-800
                                                @else bg-blue-100 text-blue-800 @endif">
                                                {{ $log->password->resourceType->name }}
                                            </span>
                                        </div>
                                        @endif

                                        <!-- Détails supplémentaires pour les suppressions -->
                                        @if($log->action_type == 'delete' && isset($log->details['name']))
                                            <p class="text-xs text-gray-500 mt-1">
                                                Ancien mot de passe: "{{ $log->details['name'] }}"
                                                @if(isset($log->details['username']))
                                                    • Identifiant: {{ $log->details['username'] }}
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Lien vers le journal complet -->
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('logs.index') }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm font-medium transition duration-150">
                                <i class="fas fa-list mr-1"></i>Voir toutes les activités
                            </a>
                        </div>
                        
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-history text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500 text-lg mb-2">Aucune activité récente</p>
                            <p class="text-gray-400 text-sm">Les actions apparaîtront ici</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- Section Informative -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                <i class="fas fa-shield-alt text-blue-500 text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold text-blue-800 mb-2">Sécurisé</h4>
                <p class="text-blue-700 text-sm">Tous les mots de passe sont chiffrés avec AES-256</p>
            </div>
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
                <i class="fas fa-history text-green-500 text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold text-green-800 mb-2">Traçable</h4>
                <p class="text-green-700 text-sm">Toutes les actions sont journalisées et auditées</p>
            </div>
            
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-6 text-center">
                <i class="fas fa-users text-purple-500 text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold text-purple-800 mb-2">Collaboratif</h4>
                <p class="text-purple-700 text-sm">Gestion des accès par rôles administrateur/technicien</p>
            </div>
        </div>

    </div>
</div>
@endsection