@extends('layouts.app')

@section('title', $password->name . ' - Détails')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <a href="{{ route('passwords.index') }}" class="text-blue-500 hover:text-blue-700 mr-4">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h2 class="text-2xl font-bold text-gray-800">Détails du Mot de Passe</h2>
                </div>
            </div>
            
            <!-- Test simple -->
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-lg font-medium mb-4">Informations de base</h3>
                <p><strong>Nom:</strong> {{ $password->name }}</p>
                <p><strong>Type:</strong> {{ $password->resourceType->name }}</p>
                <p><strong>Identifiant:</strong> {{ $password->username }}</p>
                <p><strong>Description:</strong> {{ $password->description ?? 'Aucune' }}</p>
                
                <!-- Test du déchiffrement -->
                <div class="mt-4 p-4 bg-gray-100 rounded">
                    <p><strong>Test déchiffrement:</strong></p>
                    @try
                        <p>Mot de passe: {{ $password->decrypted_password }}</p>
                    @catch(Exception $e)
                        <p class="text-red-600">ERREUR: {{ $e->getMessage() }}</p>
                    @endtry
                </div>
            </div>
        </div>

    </div>
</div>
@endsection