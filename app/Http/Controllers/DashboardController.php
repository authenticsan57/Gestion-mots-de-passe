<?php

namespace App\Http\Controllers;

use App\Models\Password;
use App\Models\AccessLog;
use App\Models\ResourceType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_passwords' => Password::count(),
            'total_users' => User::count(),
            'today_activities' => AccessLog::whereDate('created_at', today())->count(),
        ];

        // Statistiques par type de ressource
        $passwordByType = Password::join('resource_types', 'passwords.resource_type_id', '=', 'resource_types.id')
            ->select('resource_types.name', DB::raw('COUNT(*) as count'))
            ->groupBy('resource_types.name', 'resource_types.id')
            ->get()
            ->pluck('count', 'name')
            ->toArray();

        // Mots de passe récents (5 derniers)
        $recentPasswords = Password::with(['resourceType', 'creator'])
            ->latest()
            ->limit(5)
            ->get();

        // ✅ MODIFICATION : 3 dernières activités seulement
        $recentActivities = AccessLog::with(['user', 'password'])
            ->latest()
            ->limit(3) // ← Changé de 10 à 3
            ->get();

        return view('dashboard', compact(
            'stats', 
            'passwordByType', 
            'recentPasswords', 
            'recentActivities'
        ));
    }
}