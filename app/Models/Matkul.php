<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Matkul extends Model
{
    protected $table = 'table_matkul';
    protected $guarded = ['id'];

    public function dosen(): HasOne
    {
        return $this->hasOne(Dosen::class, 'id', 'dosen_id');
    }
}
