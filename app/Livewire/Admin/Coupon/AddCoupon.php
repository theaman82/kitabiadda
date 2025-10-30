<?php

namespace App\Livewire\Admin\Coupon;

use App\Models\Coupon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class AddCoupon extends Component
{
    public $couponId = null;
    #[Validate('required|min:3|unique:coupons,coupon_code')]
    public $coupon_code;
    
    #[Validate('required|in:percentage,fixed,freeShipping')]
    public $discount_type;

    #[Validate('required|numeric|min:0')]
    public $minimum_purchase_amount;

    #[Validate('required|date|after_or_equal:today')]
    public $start_date;

    #[Validate('required|date|after:start_date')]
    public $expiration_date;

    #[Validate('nullable|numeric|min:0')]
    public $discount_value;

    public $status = true;
    public $showModal = false;

    #[On('toggleModal')]
     public function toggleModal($id = null)
    {
        $this->couponId = $id;
        $this->showModal = !$this->showModal;

        if ($this->couponId) {
            $this->loadCoupon($this->couponId);
        } else {
            $this->resetForm();
        }
    }
     protected function loadCoupon($id)
    {
        $coupon = Coupon::find($id);
        if ($coupon) {
            $this->coupon_code = $coupon->coupon_code;
            $this->discount_type = $coupon->discount_type;
            $this->minimum_purchase_amount = $coupon->minimum_purchase_amount;
            $this->start_date = $coupon->start_date;
            $this->expiration_date = $coupon->expiration_date;
            $this->status = $coupon->status;
            $this->discount_value = $coupon->discount_value;
        }
    }
      protected function resetForm()
    {
        $this->reset(['coupon_code', 'discount_type', 'minimum_purchase_amount', 'start_date', 'expiration_date', 'status', 'discount_value', 'couponId']);
    }
    public function updatedDiscountType($value)
    {
        // Reset discount value when type changes
        if ($value === 'freeShipping') {
            $this->discount_value = null;
        }
    }

     public function save()
    {
        $rules = [
            'coupon_code' => 'required|min:3|unique:coupons,coupon_code',
            'discount_type' => 'required|in:percentage,fixed,freeShipping',
            'minimum_purchase_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date|after_or_equal:today',
            'expiration_date' => 'required|date|after:start_date',
            'status' => 'boolean'
        ];

        if ($this->couponId) {
            $rules['coupon_code'] = 'required|min:3|unique:coupons,coupon_code,' . $this->couponId;
        }
        $this->validate($rules);
        $couponData = [
            'coupon_code' => $this->coupon_code,
            'discount_type' => $this->discount_type,
            'minimum_purchase_amount' => $this->minimum_purchase_amount,
            'start_date' => $this->start_date,
            'expiration_date' => $this->expiration_date,
            'status' => $this->status,
            'discount_value' => $this->discount_value,
        ];

        if ($this->couponId) {
            $coupon = Coupon::find($this->couponId);
            $coupon->update($couponData);
            $message = 'Coupon updated successfully.';
        } else {
            Coupon::create($couponData);
            $message = 'Coupon created successfully.';
        }
        $this->dispatch('notify', message: $message);
        $this->dispatch('couponSaved'); // Dispatch event to refresh parent
        $this->showModal = false;
        $this->resetForm();
    }

    public function render()
    {
         $coupons = Coupon::where('id', '!=', $this->couponId)
            ->select('id', 'coupon_code')
            ->get();
        return view('livewire.admin.coupon.add-coupon', compact('coupons'));
    }
}