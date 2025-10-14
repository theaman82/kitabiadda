<?php

namespace App\Livewire\Admin\Payment;

use Livewire\Attributes\Layout;
use Livewire\Component;
#[Layout('components.layouts.admin')]

class ManagePayment extends Component
{
    public function render()
    {
        return view('livewire.admin.payment.manage-payment');
    }
}
