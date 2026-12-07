<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;

class Season extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'doctor',
        'actor',
        'premiere_date',
        'short_description',
        'description',
        'key_episodes',
        'main_enemies',
        'image_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    protected function premiereDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value) : null,
            set: fn ($value) => Carbon::parse($value)->format('Y-m-d'),
        );
    }

    protected function title(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => trim($value),
        );
    }
    protected static function booted(): void
    {
        static::creating(function (Season $season) {
            $season->user_id ??= auth()->id();
        });

        static::updating(function (Season $season) {
            if (Gate::denies('update-season', $season)) {
                throw new AuthorizationException('Нет прав на изменение сезона');
            }
        });

        static::deleting(function (Season $season) {
            $ability = $season->isForceDeleting() ? 'force-delete-season' : 'delete-season';

            if (Gate::denies($ability, $season)) {
                throw new AuthorizationException('Нет прав на удаление сезона');
            }
        });

        static::restoring(function (Season $season) {
            if (Gate::denies('restore-season')) {
                throw new AuthorizationException('Нет прав на восстановление сезона');
            }
        });
    }
}