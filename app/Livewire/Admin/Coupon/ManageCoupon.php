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

    protected $listeners = [
        'itemDeleted' => 'refreshPage',
        'couponSaved' => 'refreshPage',
    ];
    public function toggleStatus($id)
    {
        $coupon = Coupon::findOrFail($id);

        $newStatus = !$coupon->status;
        $coupon->update(['status' => $newStatus]);


        // Force Livewire to re-render the component
        $this->skipRender();
        $this->dispatch('notify', message: 'Status updated successfully.');
    }

    public function confirmDelete($couponId)
    {
        $Coupon = Coupon::find($couponId);
        $this->dispatch('confirm', Coupon::class, $couponId, $Coupon->name);
    }

    public function refreshPage()
    {
        $this->resetPage();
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
