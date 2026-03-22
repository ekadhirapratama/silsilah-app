<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'nickname',
        'address',
        'photo',
        'father_id',
        'mother_id',
    ];

    public function father()
    {
        return $this->belongsTo(Member::class, 'father_id');
    }

    public function mother()
    {
        return $this->belongsTo(Member::class, 'mother_id');
    }

    public function spouses()
    {
        return $this->belongsToMany(Member::class, 'member_spouses', 'member_id', 'spouse_id');
    }

    public function children()
    {
        return $this->hasMany(Member::class, 'father_id')->orWhere('mother_id', $this->id);
    }
}
