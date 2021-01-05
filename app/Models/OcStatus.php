<?php

namespace App\Models;

use Carbon\Carbon;

class OcStatus extends BaseModel
{

    const STATUS_CREADA         = 1;
    const STATUS_PENDIENTE      = 2;
    const STATUS_APROBADA       = 3;
    const STATUS_RECHAZADA      = 5;
    const STATUS_ENVIADA        = 6;

    public static function availableStatus()
    {
        return [
            static::STATUS_CREADA       => 'new',
            static::STATUS_PENDIENTE    => 'first-contact',
            static::STATUS_APROBADA     => 'visited',
            static::STATUS_RECHAZADA    => 'completed',
            static::STATUS_ENVIADA      => 'failed',
        ];
    }

    public function statusName()
    {
        return static::getStatusText($this->status);
    }

    public static function getStatusText($status)
    {
        return static::availableStatus()[$status];
    }


}
