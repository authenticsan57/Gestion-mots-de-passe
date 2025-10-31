@extends('layouts.app')

@section('title', 'Journal des Activités')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- En-tête avec statistiques -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-history mr-3"></i>Journal des Activités
            </h1>
            <p class="text-gray-600 mt-2">Surveillance et audit de toutes les actions du système</p>
            
            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <i class="fas fa-chart-bar text-blue-500 text-2xl mr-4"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total des actions</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_actions']) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <i class="fas fa-calendar-day text-green-500 text-2xl mr-4"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Actions aujourd'hui</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['today_actions'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <i class="fas fa-users text-purple-500 text-2xl mr-4"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Utilisateurs actifs</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $stats['unique_users'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white p-6 rounded-lg shadow-sm mb-6">
            <form action="{{ route('logs.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                
                <!-- Filtre utilisateur -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Utilisateur</label>
                    <select name="user_id" id="user_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="all">Tous les utilisateurs</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Filtre type d'action -->
                <div>
                    <label for="action_type" class="block text-sm font-medium text-gray-700 mb-1">Type d'action</label>
                    <select name="action_type" id="action_type" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="all">Toutes les actions</option>
                        @foreach($actionTypes as $key => $label)
                            <option value="{{ $key }}" {{ request('action_type') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Filtre date de début -->
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">Du</label>
                    <input type="date" name="date_from" id="date_from" 
                           value="{{ request('date_from') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                
                <!-- Filtre date de fin -->
                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">Au</label>
                    <input type="date" name="date_to" id="date_to" 
                           value="{{ request('date_to') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                
                <!-- Recherche -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                    <input type="text" name="search" id="search" 
                           value="{{ request('search') }}"
                           placeholder="Nom de la ressource..."
                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                
                <!-- Boutons -->
                <div class="md:col-span-2 lg:col-span-5 flex space-x-4 pt-2">
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md font-medium transition duration-200">
                        <i class="fas fa-filter mr-2"></i>Appliquer les filtres
                    </button>
                    
                    @if(request()->anyFilled(['user_id', 'action_type', 'date_from', 'date_to', 'search']))
                    <a href="{{ route('logs.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md font-medium transition duration-200">
                        <i class="fas fa-times mr-2"></i>Effacer
                    </a>
                    @endif
                    
                    <a href="{{ route('logs.statistics') }}" 
                       class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-md font-medium transition duration-200">
                        <i class="fas fa-chart-pie mr-2"></i>Statistiques
                    </a>
                </div>
            </form>
        </div>

        <!-- Tableau des logs -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                @if($logs->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date & Heure
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Utilisateur
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Action
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Ressource
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Adresse IP
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($logs as $log)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div>{{ $log->created_at->format('d/m/Y') }}</div>
                                        <div class="text-gray-500">{{ $log->created_at->format('H:i:s') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $log->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $log->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            @if($log->action_type == 'create') bg-green-100 text-green-800
                                            @elseif($log->action_type == 'update') bg-blue-100 text-blue-800
                                            @elseif($log->action_type == 'delete') bg-red-100 text-red-800
                                            @elseif($log->action_type == 'view') bg-gray-100 text-gray-800
                                            @else bg-purple-100 text-purple-800 @endif">
                                            @switch($log->action_type)
                                                @case('create') <i class="fas fa-plus mr-1"></i> @break
                                                @case('update') <i class="fas fa-edit mr-1"></i> @break
                                                @case('delete') <i class="fas fa-trash mr-1"></i> @break
                                                @case('view') <i class="fas fa-eye mr-1"></i> @break
                                                @case('login') <i class="fas fa-sign-in-alt mr-1"></i> @break
                                                @case('logout') <i class="fas fa-sign-out-alt mr-1"></i> @break
                                            @endswitch
                                            {{ $actionTypes[$log->action_type] ?? $log->action_type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($log->password)
                                            <div class="font-medium">{{ $log->password->name }}</div>
                                            <div class="text-gray-500 text-xs">
                                                {{ $log->password->resourceType->name }} • {{ $log->password->username }}
                                            </div>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <code class="bg-gray-100 px-2 py-1 rounded">{{ $log->ip_address }}</code>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('logs.show', $log) }}" 
                                           class="text-blue-600 hover:text-blue-900 transition duration-150"
                                           title="Voir les détails">
                                            <i class="fas fa-search"></i> Détails
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $logs->links() }}
                    </div>

                @else
                    <div class="text-center py-12">
                        <i class="fas fa-search text-gray-400 text-5xl mb-4"></i>
                        <p class="text-gray-500 text-lg mb-2">Aucune activité trouvée</p>
                        <p class="text-gray-400 text-sm">
                            @if(request()->anyFilled(['user_id', 'action_type', 'date_from', 'date_to', 'search']))
                                Aucun résultat pour vos critères de recherche.
                            @else
                                Aucune activité enregistrée pour le moment.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection