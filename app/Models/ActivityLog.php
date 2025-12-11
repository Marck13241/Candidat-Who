<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLog extends Model
{
    protected $fillable = [
        'admin_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * Relationship with Admin model
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Log an activity
     *
     * @param string $action
     * @param Model|null $model
     * @param string $description
     * @param array|null $oldValues
     * @param array|null $newValues
     * @return static
     */
    public static function log($action, $model = null, $description = '', $oldValues = null, $newValues = null)
    {
        return static::create([
            'admin_id' => Auth::guard('admin')->id(),
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->getKey() : null,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
