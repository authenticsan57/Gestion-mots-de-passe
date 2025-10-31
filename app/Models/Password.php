<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

/**
 * @property int $id
 * @property string $name
 * @property string $username
 * @property string $encrypted_password
 * @property string|null $description
 * @property string $encryption_version
 * @property int $created_by
 * @property int $updated_by
 */
class Password extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'resource_type_id',
        'username',
        'encrypted_password',
        'description',
        'encryption_version',
        'created_by',
        'updated_by',
    ];

    /**
     * Relation : Un mot de passe appartient à un type de ressource
     */
    public function resourceType(): BelongsTo
    {
        return $this->belongsTo(ResourceType::class);
    }

    /**
     * Relation : Créateur du mot de passe
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relation : Dernier modificateur du mot de passe
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Relation : Logs d'accès liés au mot de passe
     */
    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class, 'resource_id');
    }

    /**
     * Mutateur : Chiffrer le mot de passe avant stockage
     */
    public function setEncryptedPasswordAttribute(string $value): void
    {
        if (!empty($value) && !$this->isEncrypted($value)) {
            $this->attributes['encrypted_password'] = Crypt::encryptString($value);
        } else {
            $this->attributes['encrypted_password'] = $value;
        }
    }

    /**
     * Vérifie si une chaîne est déjà chiffrée
     */
    private function isEncrypted(string $value): bool
    {
        return str_starts_with($value, 'eyJpdiI6') || base64_decode($value, true) !== false;
    }

    /**
     * Accesseur : Retourne le mot de passe déchiffré
     */
    public function getDecryptedPassword(): string
    {
        try {
            if (empty($this->encrypted_password)) {
                return '';
            }

            return Crypt::decryptString($this->encrypted_password);
        } catch (\Exception $e) {
            Log::error('Erreur déchiffrement password ID ' . $this->id . ': ' . $e->getMessage());
            return 'Erreur de déchiffrement';
        }
    }

    /**
     * Scope : Filtrer par type de ressource
     */
    public function scopeOfType(Builder $query, string $typeName): Builder
    {
        return $query->whereHas('resourceType', function (Builder $q) use ($typeName) {
            $q->where('name', $typeName);
        });
    }

    /**
     * Événements du modèle
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Password $password) {
            if (Auth::check()) {
                $password->created_by = Auth::id();
            }

            if (empty($password->encryption_version)) {
                $password->encryption_version = 'aes-256-gcm';
            }
        });

        static::updating(function (Password $password) {
            if (Auth::check()) {
                $password->updated_by = Auth::id();
            }
        });
    }
}
