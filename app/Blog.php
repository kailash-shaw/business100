<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $guarded = [];

    public function getCategory()
    {
        return $this->belongsTo('App\Category', 'cat_id', 'id');
    }


    public function getTags()
    {
        return $this->belongsToMany('App\Tag', 'blog_tags', 'blog_id', 'tag_id');
    }
    public function getComment()
    {
        return $this->hasMany('App\Comment', 'blog_id', 'id');
    }
}
