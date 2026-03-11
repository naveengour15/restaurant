<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrItemAddon extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'cr_item_addons';

    protected $fillable = [
        'item_id',
        'name',
        'price',
        'offer_price',
        'image',
        'description',
        'status',
    ];

    public function item()
    {
        return $this->belongsTo(CrItem::class, 'item_id');
    }

    public static function getCrItemAddonData($id='')
    {   
        if($id=='')
        {
            $result = CrItemAddon::orderBy('id','desc')->whereNull('deleted_at')->get();
        }else{
            $result = CrItemAddon::where(['id'=>$id])->first();
        }        
        return $result; 
    }

    //
}