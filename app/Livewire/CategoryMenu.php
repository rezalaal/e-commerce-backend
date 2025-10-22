<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;
use App\Traits\CategoryMenuTrait;

class CategoryMenu extends Component
{
    use CategoryMenuTrait;
    
    public $menuItems;
    public $childs;
    public $currentCategoryId;

    public $showMenu = false;

    public function mount()
    {
        $this->menuItems = Category::where('parent_id', null)->get();
    }

    public function render()
    {
        return view('livewire.category-menu');
    }
}
