<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected $fillable = [
        'company_name',
        'company_email',
        'company_phone',
        'company_address',

        'language',
        'timezone',
        'currency',

        'email_notifications',
        'shipment_notifications',
        'exception_notifications',

        'default_eta_days',
        'delay_threshold_hours',
        'automatic_tracking',
    ];

    protected function casts(): array
    {
        return [
            'email_notifications' => 'boolean',
            'shipment_notifications' => 'boolean',
            'exception_notifications' => 'boolean',
            'automatic_tracking' => 'boolean',

            'default_eta_days' => 'integer',
            'delay_threshold_hours' => 'integer',
        ];
    }
}
