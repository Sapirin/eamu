<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuNode extends Model
{
    protected $fillable = [
        'menu_id',
        'parent_id',
        'title',
        'url',
        'sort_order',
    ];

    public function children()
    {
        return $this->hasMany(MenuNode::class, 'parent_id')
            ->orderBy('sort_order');
    }

    public function parent()
    {
        return $this->belongsTo(MenuNode::class, 'parent_id');
    }


    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }
}
