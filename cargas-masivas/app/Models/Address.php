<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['person_id', 'street', 'exterior_number', 'interior_number', 'neighborhood', 'postal_code'];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }
}
