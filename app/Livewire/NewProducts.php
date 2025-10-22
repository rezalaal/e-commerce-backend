<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class NewProducts extends Component
{
    public $products;

    public $count = 4;

    public $allProducts;

    protected function getProducts()
    {
        $this->products = Product::with('media')->orderByDesc('id')->take($this->count)->get();
    }

    public function mount()
    {
        $this->allProducts = Product::get()->count();
        $this->getProducts();
    }

    public function showMore()
    {
        $this->count += 4;
        $this->getProducts();
    }

    public function render()
    {
        return view('livewire.new-products');
    }
}
