<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lawyer extends Model
{
    protected $fillable = ['user_id', 'oab_number', 'specialty'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function legalCases()
    {
        return $this->hasMany(LegalCase::class);
    }
}
