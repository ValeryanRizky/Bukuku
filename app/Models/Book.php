<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'cover_image',
        'level',
        'category',
        'condition',
        'year',
        'description',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedClaim()
    {
        return $this->hasOne(Claim::class)->where('status', 'Disetujui');
    }
}
