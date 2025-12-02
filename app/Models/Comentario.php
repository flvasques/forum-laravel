<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'topico_id',
        'texto',
    ];

    /**
     * Get the user that owns the comentario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the topico that owns the comentario.
     */
    public function topico()
    {
        return $this->belongsTo(Topico::class);
    }
}
