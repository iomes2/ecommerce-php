<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'label',
        'street',
        'number',
        'complement',
        'neighborhood',
        'city',
        'state',
        'zip_code',
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddressAttribute()
    {
        $address = "{$this->street}, {$this->number}";
        
        if ($this->complement) {
            $address .= " - {$this->complement}";
        }
        
        $address .= ", {$this->neighborhood}, {$this->city} - {$this->state}, CEP: {$this->zip_code}";
        
        return $address;
    }
}
