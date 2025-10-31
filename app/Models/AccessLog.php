<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * @property int $id
 * @property int $user_id
 * @property string $action_type
 * @property int|null $resource_id
 * @property array|null $details
 * @property string|null $ip_address
 * @property string|null $user_agent
 */
class AccessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action_type',
        'resource_id',
        'details',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'details' => 'array',
    ];

    // Types d'actions possibles
    public const ACTION_VIEW   = 'view';
    public const ACTION_CREATE = 'create';
    public const ACTION_UPDATE = 'update';
    public const ACTION_DELETE = 'delete';
    public const ACTION_LOGIN  = 'login';
    public const ACTION_LOGOUT = 'logout';
    public const ACTION_EXPORT = 'export';

    /**
     * Relation : Un log appartient à un utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Un log peut référencer un mot de passe
     */
    public function password(): BelongsTo
    {
        return $this->belongsTo(Password::class, 'resource_id');
    }

    /**
     * Logger une action utilisateur
     */
    public static function logAction(string $actionType, ?Password $password = null, array $details = []): void
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        self::create([
            'user_id'     => $user->id,
            'action_type' => $actionType,
            'resource_id' => $password?->id,
            'details'     => $details,
            'ip_address'  => Request::ip(),
            'user_agent'  => Request::userAgent(),
        ]);
    }

    /**
     * Scope : logs du jour
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('created_at', now()->toDateString());
    }

    /**
     * Scope : logs par utilisateur
     */
    public function scopeByUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope : logs par type d'action
     */
    public function scopeOfType(Builder $query, string $actionType): Builder
    {
        return $query->where('action_type', $actionType);
    }

    public function scopeViews(Builder $query): Builder
    {
        return $this->scopeOfType($query, self::ACTION_VIEW);
    }

    public function scopeCreations(Builder $query): Builder
    {
        return $this->scopeOfType($query, self::ACTION_CREATE);
    }

    public function scopeUpdates(Builder $query): Builder
    {
        return $this->scopeOfType($query, self::ACTION_UPDATE);
    }

    public function scopeDeletions(Builder $query): Builder
    {
        return $this->scopeOfType($query, self::ACTION_DELETE);
    }

    public function scopeLogins(Builder $query): Builder
    {
        return $this->scopeOfType($query, self::ACTION_LOGIN);
    }

    public function scopeLogouts(Builder $query): Builder
    {
        return $this->scopeOfType($query, self::ACTION_LOGOUT);
    }

    public function scopeExports(Builder $query): Builder
    {
        return $this->scopeOfType($query, self::ACTION_EXPORT);
    }
}
