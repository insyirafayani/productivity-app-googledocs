<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'user_id',
        'share_token'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($document) {
            $document->share_token = Str::random(32);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}