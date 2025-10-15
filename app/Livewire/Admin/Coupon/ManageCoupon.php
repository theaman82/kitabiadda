<?php

namespace App\Livewire\Admin\Coupon;

use App\Models\Coupon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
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

    public function confirmDelete(int $id): void
    {
        $coupon = Coupon::findOrFail($id);
        $this->dispatch('showDeleteConfirmation', [
            'id' => $id,
            'title' => 'Delete Coupon',
            'message' => "Are you sure you want to delete the coupon '{$coupon->coupon_code}'? This action cannot be undone.",
            'confirmText' => 'Delete Coupon',
            'cancelText' => 'Cancel'
        ]);
    }

    #[On('confirmed-delete')]
    public function deleteCoupon($data): void
    {
        $id = $data['id'] ?? $data;
        $coupon = Coupon::findOrFail($id);
        
        $couponName = $coupon->coupon_code;
        $coupon->delete();
        
        $this->dispatch('notify-error', message: "Coupon '{$couponName}' has been deleted successfully.");
    }
     public function toggleStatus($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update(['status' => !$coupon->status]);
       $this->dispatch('notify', message: 'Status updated successfully.');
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