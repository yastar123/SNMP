<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'description', 'ip_address'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, string $description = '', ?int $userId = null): void
    {
        $resolvedUserId = $userId;

        if ($resolvedUserId === null) {
            $authUserId = auth()->id();
            $resolvedUserId = is_numeric($authUserId) ? (int) $authUserId : null;
        }

        static::create([
            'user_id'     => $resolvedUserId,
            'action'      => $action,
            'description' => $description,
            'ip_address'  => request()->ip(),
        ]);
    }
}
