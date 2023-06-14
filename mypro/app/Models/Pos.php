<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class Pos extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $dates=['deleted_at'];
    protected $fillable=
    ['user_id','title','content','photo','slug'];

    public function user(){
        return $this->belongsTo('App\Models\User','user_id');
    }
    public function tag(){
       return  $this->BelongsToMany('App\Models\Tag','pos_tag','tag_id','pos_id','id','id');
    }
}
