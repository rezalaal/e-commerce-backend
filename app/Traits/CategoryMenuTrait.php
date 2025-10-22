<?php

namespace App\Traits;

use App\Models\Category;

trait CategoryMenuTrait
{
    function toggleDrawer()
    {
        $this->isDrawerOpen = !$this->isDrawerOpen;
    }

    public function showChilds($categoryId)
    {
        $this->childs = Category::where('parent_id', $categoryId)->get();
        $this->currentCategoryId = $categoryId;
        $this->showMenu = !$this->showMenu;
    }
}