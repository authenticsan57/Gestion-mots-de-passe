<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔐 Password Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Header Simple -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-900">
                    <i class="fas fa-lock mr-2 text-blue-600"></i>
                    Gestion des Mots de Passe
                </h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-700">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">
                            <i class="fas fa-sign-out-alt mr-1"></i>Déconnexion
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Navigation Simple -->
            <nav class="mt-4 flex space-x-4">
                <a href="{{ route('dashboard') }}" class="text-blue-600 font-medium">Tableau de Bord</a>
                <a href="{{ route('passwords.index') }}" class="text-gray-600 hover:text-blue-600">Mots de Passe</a>
                <a href="{{ route('logs.index') }}" class="text-gray-600 hover:text-blue-600">Journal</a>
            </nav>
        </div>
    </header>

    <!-- Messages Flash -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 mt-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4">
        @yield('content')
    </main>
</body>
</html>