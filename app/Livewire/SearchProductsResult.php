<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;

class SearchProductsResult extends Component
{
    public $query = null;
    public $products = null;

    #[On('searching')]
    public function search($query)
    {
        info($query);
        $this->query = $query;
        $this->products = Product::where('title', 'LIKE', '%'.$query.'%')->latest()->get();
    }

    public function render()
    {
        return view('livewire.search-products-result');
    }
}
