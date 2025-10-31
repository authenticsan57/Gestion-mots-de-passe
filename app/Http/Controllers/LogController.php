<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogController extends Controller
{
    public function index(Request $request)
    {
        // Construction de la requête avec relations
        $query = AccessLog::with(['user', 'password.resourceType']);
        
        // Filtre par utilisateur
        if ($request->filled('user_id') && $request->user_id != 'all') {
            $query->where('user_id', $request->user_id);
        }
        
        // Filtre par type d'action
        if ($request->filled('action_type') && $request->action_type != 'all') {
            $query->where('action_type', $request->action_type);
        }
        
        // Filtre par date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Recherche par nom de ressource
        if ($request->filled('search')) {
            $query->whereHas('password', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        $logs = $query->latest()->paginate(25);
        $users = User::all();
        $actionTypes = [
            'view' => 'Consultation',
            'create' => 'Création',
            'update' => 'Modification', 
            'delete' => 'Suppression',
            'login' => 'Connexion',
            'logout' => 'Déconnexion',
            'export' => 'Export'
        ];
        
        // Statistiques pour le header
        $stats = [
            'total_actions' => AccessLog::count(),
            'today_actions' => AccessLog::whereDate('created_at', today())->count(),
            'unique_users' => AccessLog::distinct('user_id')->count('user_id')
        ];
        
        return view('logs.index', compact('logs', 'users', 'actionTypes', 'stats'));
    }
    
    public function show(AccessLog $log)
    {
        // Charger les relations pour les détails
        $log->load(['user', 'password.resourceType']);
        
        return view('logs.show', compact('log'));
    }
    
    public function statistics()
    {
        // Statistiques avancées
        $dailyStats = AccessLog::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total'),
            DB::raw('COUNT(DISTINCT user_id) as unique_users')
        )
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->limit(30)
        ->get();
        
        $userActivity = AccessLog::select(
            'user_id',
            DB::raw('COUNT(*) as action_count')
        )
        ->with('user')
        ->groupBy('user_id')
        ->orderBy('action_count', 'desc')
        ->limit(10)
        ->get();
        
        $actionDistribution = AccessLog::select(
            'action_type',
            DB::raw('COUNT(*) as count')
        )
        ->groupBy('action_type')
        ->get()
        ->pluck('count', 'action_type');
        
        return view('logs.statistics', compact('dailyStats', 'userActivity', 'actionDistribution'));
    }
}