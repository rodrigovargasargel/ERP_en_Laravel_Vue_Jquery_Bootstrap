<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewTicketsOts extends Model
{
    protected $table = 'view_tickets_ots5';

    public static function availableBadges()
    {
        try {
            return [
                1    => 'badge badge-primary',
                2    => 'badge badge-secondary',
                3    => 'badge badge-dark',
                4    => 'badge badge-light',
                5    => 'badge badge-light',
                6    => 'badge badge-danger',
                7    => 'badge badge-info',
                8    => 'badge badge-success'
            ];
        } catch (Exception $e) {
            return '';
        }
    }
    
    public function badgesName()
    {
        return static::getBadgesText($this->estado_id);
    }

    public static function getBadgesText($status)
    {
        return @static::availableBadges()[$status];
    }
}
