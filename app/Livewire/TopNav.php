<?php

namespace App\Livewire;

use App\Models\Setting;
use Livewire\Component;

class TopNav extends Component
{
    public $site_title='';

    public $query;
    

    public function mount()
    {
        $this->site_title = Setting::where('key', 'site_title')->first()?->value;
    }

    public function updatedQuery()
    {
        $this->dispatch('searching', query: $this->query)->to(SearchProductsResult::class);
    }


    public function render()
    {
        return view('livewire.top-nav');
    }
}
