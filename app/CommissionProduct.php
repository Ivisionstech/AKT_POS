<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class CommissionProduct extends Model
{
    protected $guarded = ['id'];

    public function seller()
    {
        return $this->belongsTo(CommissionSeller::class, 'seller_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function variation()
    {
        return $this->belongsTo(Variation::class, 'variation_id');
    }

    public function videos()
    {
        return $this->hasMany(CommissionProductVideo::class, 'commission_product_id');
    }
}