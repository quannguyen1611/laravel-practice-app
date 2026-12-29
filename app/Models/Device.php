<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
	protected $fillable = ['mac_address', 'status', 'customer_id'];
    public function customer()
	{
		return $this->belongsTo(Customer::class);
	}
}
