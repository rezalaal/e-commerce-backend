<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Traits\CategoryMenuTrait;

class MobileMenu extends Component
{
    use CategoryMenuTrait;

    public $isDrawerOpen = false;
    public $menuItems;
    public $childs;
    public $currentCategoryId;

    public $showMenu;

    public function mount()
    {
        $this->menuItems = Category::where('parent_id', null)->get();
    }

    public function render()
    {
        return view('livewire.mobile-menu');
    }
}
