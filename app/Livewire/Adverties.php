<?php

namespace App\Livewire;

use App\Models\Adverties as ModelsAdverties;
use Livewire\Component;

class Adverties extends Component
{
    public $ad;
    public $showAd = true;

    public function closeAd()
    {
        $this->showAd = false;
    }

    public function mount() {
        $this->ad = ModelsAdverties::inRandomOrder()->first();
    }

    public function changeContent()
    {
        $this->ad = ModelsAdverties::inRandomOrder()->first();
    }
    public function render()
    {
        return view('livewire.adverties', [
            'adverties' => $this->ad
        ]);
    }
}
