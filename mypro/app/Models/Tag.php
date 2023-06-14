<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;
    protected $fillable=['tag'];

    /**
     * Get the posts that owns the Tag
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pos()
    {
        return $this->belongsToMany('App\Models\Pos','pos_id','tag_id','id','id');
    }
}
