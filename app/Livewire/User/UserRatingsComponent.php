<?php

namespace App\Livewire\User;

use Livewire\Component;

class UserRatingsComponent extends Component
{
    public $product_id;

    public function mount($product_id){
        $this->product_id = $product_id;
    }

    public function render()
    {
        return view('livewire.user.user-ratings-component');
    }
}
