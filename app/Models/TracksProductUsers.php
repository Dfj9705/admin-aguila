<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait TracksProductUsers
{
    public static function bootTracksProductUsers(): void
    {
        static::creating(function ($record) {
            $user = Auth::id();
            if ($user !== null) {
                $record->created_by = $user;
                $record->updated_by = $user;
            }
        });

        static::updating(function ($record) {
            $record->created_by = $record->getRawOriginal('created_by');
            if ($record->isDirty()) {
                $record->updated_by = Auth::id();
            }
        });
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
