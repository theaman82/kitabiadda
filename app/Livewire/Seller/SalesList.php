<?php

namespace App\Livewire\Seller;

use Livewire\Attributes\Layout;
use Livewire\Component;

class SalesList extends Component
{
    #[Layout('components.layouts.seller')]
    public function render()
    {
        return view('livewire.seller.sales-list');
    }
}
