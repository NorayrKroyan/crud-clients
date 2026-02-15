<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'client_id';
    public $timestamps = false;

    protected $fillable = [
        'client_name',
        'is_deleted',
        'billing_week_startdate',
        'days_to_pay',
        'quickpay_cost_percent',
        'bizdev_contact_id',
        'billing_contact_id',
        'id_drive',
        'usdot_number',
        'mailing_address',
        'billing_emails',
        'latitude',
        'longitude',
    ];
}
