<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'parent_id'
    ];

    public function getChilds()
    {
        return self::where('parent_id', $this->id)->get();
    }

    public function haveChilds()
    {
        $childs = $this->getChilds()->count();
        if($childs > 0){
            return true;
        }
        return false;
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
