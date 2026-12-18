<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class CommissionProductImage extends Model
{
    protected $guarded = ['id'];

    public function commissionProduct()
    {
        return $this->belongsTo(CommissionProduct::class, 'commission_product_id');
    }
}