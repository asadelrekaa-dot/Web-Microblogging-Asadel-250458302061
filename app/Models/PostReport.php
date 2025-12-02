<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'reported_post_id',
        'report_reason',
        'status',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedPost()
    {
        return $this->belongsTo(Post::class, 'reported_post_id');
    }
}
