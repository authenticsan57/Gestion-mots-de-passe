@extends('layouts.app')

@section('title', 'Statistiques des Activités')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-chart-pie mr-3"></i>Statistiques des Activités
            </h1>
            <p class="text-gray-600 mt-2">Analyse et visualisation des données d'utilisation du système</p>
        </div>

        <!-- Navigation secondaire -->
        <div class="bg-white p-4 rounded-lg shadow-sm mb-6">
            <div class="flex space-x-4">
                <a href="{{ route('logs.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md font-medium transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Retour au journal
                </a>
                <a href="{{ route('dashboard') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md font-medium transition duration-200">
                    <i class="fas fa-tachometer-alt mr-2"></i>Tableau de bord
                </a>
            </div>
        </div>

        <!-- Grille de statistiques -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Distribution des actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-chart-bar mr-2"></i>Distribution des Types d'Actions
                    </h3>
                </div>
                <div class="p-6">
                    @if(count($actionDistribution) > 0)
                        <div class="space-y-4">
                            @foreach($actionDistribution as $actionType => $count)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    @switch($actionType)
                                        @case('view')
                                            <i class="fas fa-eye text-blue-500 mr-3 text-lg"></i>
                                            <span class="font-medium">Consultations</span>
                                            @break
                                        @case('create')
                                            <i class="fas fa-plus text-green-500 mr-3 text-lg"></i>
                                            <span class="font-medium">Créations</span>
                                            @break
                                        @case('update')
                                            <i class="fas fa-edit text-yellow-500 mr-3 text-lg"></i>
                                            <span class="font-medium">Modifications</span>
                                            @break
                                        @case('delete')
                                            <i class="fas fa-trash text-red-500 mr-3 text-lg"></i>
                                            <span class="font-medium">Suppressions</span>
                                            @break
                                        @case('login')
                                            <i class="fas fa-sign-in-alt text-purple-500 mr-3 text-lg"></i>
                                            <span class="font-medium">Connexions</span>
                                            @break
                                        @case('logout')
                                            <i class="fas fa-sign-out-alt text-gray-500 mr-3 text-lg"></i>
                                            <span class="font-medium">Déconnexions</span>
                                            @break
                                        @default
                                            <i class="fas fa-circle text-gray-400 mr-3 text-lg"></i>
                                            <span class="font-medium">{{ ucfirst($actionType) }}</span>
                                    @endswitch
                                </div>
                                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $count }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">Aucune donnée disponible</p>
                    @endif
                </div>
            </div>

            <!-- Top utilisateurs -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-users mr-2"></i>Top Utilisateurs Actifs
                    </h3>
                </div>
                <div class="p-6">
                    @if($userActivity->count() > 0)
                        <div class="space-y-4">
                            @foreach($userActivity as $activity)
                            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                        {{ substr($activity->user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium text-gray-900">{{ $activity->user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $activity->user->email }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                                        {{ $activity->action_count }} actions
                                    </span>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $activity->user->isAdmin() ? 'Admin' : 'Technicien' }}
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">Aucun utilisateur actif</p>
                    @endif
                </div>
            </div>

            <!-- Statistiques quotidiennes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg lg:col-span-2">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <i class="fas fa-calendar-alt mr-2"></i>Activité des 30 Derniers Jours
                    </h3>
                </div>
                <div class="p-6">
                    @if($dailyStats->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Date
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Total des Actions
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Utilisateurs Uniques
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tendance
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($dailyStats as $stat)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ \Carbon\Carbon::parse($stat->date)->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                                                {{ $stat->total }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
                                                {{ $stat->unique_users }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if($stat->total > 50)
                                                <span class="text-green-600">
                                                    <i class="fas fa-arrow-up mr-1"></i>Élevée
                                                </span>
                                            @elseif($stat->total > 20)
                                                <span class="text-yellow-600">
                                                    <i class="fas fa-minus mr-1"></i>Moyenne
                                                </span>
                                            @else
                                                <span class="text-red-600">
                                                    <i class="fas fa-arrow-down mr-1"></i>Faible
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">Aucune donnée disponible pour les 30 derniers jours</p>
                    @endif
                </div>
            </div>

        </div>

        <!-- Résumé global -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                <i class="fas fa-chart-line text-blue-500 text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold text-gray-900">Période d'analyse</h4>
                <p class="text-gray-600 mt-1">30 derniers jours</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                <i class="fas fa-database text-green-500 text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold text-gray-900">Total des actions</h4>
                <p class="text-2xl font-bold text-gray-900 mt-1">
                    {{ $dailyStats->sum('total') }}
                </p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                <i class="fas fa-user-friends text-purple-500 text-3xl mb-3"></i>
                <h4 class="text-lg font-semibold text-gray-900">Utilisateurs analysés</h4>
                <p class="text-2xl font-bold text-gray-900 mt-1">
                    {{ $userActivity->count() }}
                </p>
            </div>
        </div>

    </div>
</div>
@endsection