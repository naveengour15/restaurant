<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tenant;
use App\Models\CrTable;

class Notification extends Model
{
    protected $table = 'notifications';

    // ✅ Mass assignable fields (UPDATED)
    protected $fillable = [
        'tenant_id',
        'pos_cart_id',
        'pos_sub_cart_id',
        'order_id',
        'table_id',
        'table_name',

        'sender_id',
        'sender_type',
        'sender_mobile',
        'sender_email',

        'receiver_id',
        'receiver_type',
        'receiver_mobile',
        'receiver_email',

        'notification_type',
        'title',
        'body',

        'data',

        'type',

        'send_type',
        'status',

        'is_read',
        'read_at',
    ];

   
    /*
    |--------------------------------------------------------------------------
    | 🔗 Relationships
    |--------------------------------------------------------------------------
    */

    // ✅ Tenant relation
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    // ✅ Table relation (table_name + tenant_id based)
    public function table()
    {
        return $this->hasOne(CrTable::class, 'table_name', 'table_name')
                    ->whereColumn('cr_tables.tenant_id', 'notifications.tenant_id');
    }

    // ✅ POS Cart relation
    public function posCart()
    {
        return $this->belongsTo(PosCart::class, 'pos_cart_id');
    }

    // ✅ POS Sub Cart relation
    public function posSubCart()
    {
        return $this->belongsTo(PosSubCart::class, 'pos_sub_cart_id');
    }

    // ✅ POS Order relation
    public function order()
    {
        return $this->belongsTo(PosOrder::class, 'order_id');
    }

   


}