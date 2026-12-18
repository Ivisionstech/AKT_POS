<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class CommissionEarning extends Model
{
    protected $guarded = ['id'];

    public function seller()
    {
        return $this->belongsTo(CommissionSeller::class, 'seller_id');
    }

    public function commissionProduct()
    {
        return $this->belongsTo(CommissionProduct::class, 'commission_product_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function variation()
    {
        return $this->belongsTo(Variation::class, 'variation_id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}