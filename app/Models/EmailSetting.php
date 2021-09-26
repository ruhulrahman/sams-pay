<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailSetting extends Model
{
    protected $guarded = ['id'];

    public function added_by () {
        return $this->belongsTo(User::class, 'added_by', 'id');
    }

    public function updated_by () {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}
