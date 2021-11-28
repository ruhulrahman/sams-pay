<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingSuiteEmailSection extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['image_url'];

    public function suite_email()
    {
        return $this->belongsTo(MarketingSuiteEmail::class, 'ms_email_id');
    }

    public function getImageUrlAttribute()
    {
        if ($this->img_id) {
            return tmp_aws_media($this->img_id);
        } else {
            return NULL;
        }
    }
}
