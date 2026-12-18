<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class CommissionProduct extends Model
{
    protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function videos()
    {
        return $this->hasMany(CommissionProductVideo::class, 'commission_product_id');
    }

    public function images()
    {
        return $this->hasMany(CommissionProductImage::class, 'commission_product_id');
    }
}