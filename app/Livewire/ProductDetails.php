<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class ProductDetails extends Component
{
    public $product;

    public function mount($id)
    {
        $this->product = Product::find($id);
        if(!$this->product) {
            return redirect(404);
        }
    }
    public function render()
    {
        return view('livewire.product-details');
    }
}
