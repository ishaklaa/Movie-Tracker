<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Lista;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'user_id',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'watch_lists');
    }
    public function listas()
    {
        return $this->belongsToMany(Lista::class,'MovieLists');
    }
}
