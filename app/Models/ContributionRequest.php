<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContributionRequest extends Model
{
    use HasFactory;

    protected $table = 'contribution_requests';

    protected $fillable = [
        'type',
        'member_id',
        'data',
        'status',
        'contributor_name',
        'note',
        'reviewed_at',
        'reviewed_by',
    ];

    protected $casts = [
        'data' => 'array',
        'reviewed_at' => 'datetime',
    ];
}
