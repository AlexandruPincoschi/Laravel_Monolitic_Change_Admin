<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = ['name', 'file_path', 'peticione_id'];

    public function peticione()
    {
        return $this->belongsTo(Peticione::class);
    }
}
