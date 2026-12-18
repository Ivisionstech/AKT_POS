<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class CommissionSeller extends Model
{
    protected $guarded = ['id'];

    public function products()
    {
        return $this->hasMany(CommissionProduct::class, 'seller_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}