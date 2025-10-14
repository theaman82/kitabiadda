<?php

namespace App\Livewire\Admin\Coupon;

use App\Models\Coupon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class ManageCoupon extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $discountTypeFilter = '';
    public $perPage = 10;

    public function deleteCoupon($couponId)
    {
        $coupon = Coupon::findOrFail($couponId);
        $couponCode = $coupon->coupon_code;
        $coupon->delete();
        
        session()->flash('message', "Coupon '{$couponCode}' has been deleted successfully.");
    }

    public function toggleStatus($couponId)
    {
        $coupon = Coupon::findOrFail($couponId);
        $coupon->update(['status' => !$coupon->status]);
        
        $status = $coupon->status ? 'activated' : 'deactivated';
        session()->flash('message', "Coupon '{$coupon->coupon_code}' has been {$status}.");
    }

    public function render()
    {
        $query = Coupon::query()
            ->when($this->search, function ($query) {
                $query->where('coupon_code', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->discountTypeFilter, function ($query) {
                $query->where('discount_type', $this->discountTypeFilter);
            })
            ->latest();

        $coupons = $query->paginate($this->perPage);

        return view('livewire.admin.coupon.manage-coupon', [
            'coupons' => $coupons,
            'totalCoupons' => Coupon::count(),
            'activeCoupons' => Coupon::where('status', true)->count(),
            'expiredCoupons' => Coupon::where('expiration_date', '<', now())->count(),
        ]);
    }
}