<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $guarded = [];

    public function getCategory()
    {
        //return $this->belongsToMany('App\ModeratorMaster', 'meeting_rosters', 'moderator_id', 'group_id');

        return $this->belongsTo('App\Category', 'cat_id', 'id');
    }


    public function getTags()
    {
        return $this->belongsToMany('App\Tag', 'blog_tags', 'blog_id', 'tag_id');
    }
}
