<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseUpdate extends Model
{
    protected $fillable = ['legal_case_id', 'user_id', 'description', 'visibility'];

    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
