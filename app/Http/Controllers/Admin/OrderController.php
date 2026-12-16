<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display the admin order management page.
     */
    public function index(): View
    {
        $this->authorizeAdmin();

        $orders = Order::query()
            ->with('items.product')
            ->latest()
            ->get();

        $totalOrders = $orders->count();
        $pendingOrders = $orders->where('status', 'pending')->count();
        $processingOrders = $orders->whereIn('status', ['confirmed', 'processing'])->count();
        $completedOrders = $orders->where('status', 'completed')->count();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
        ));
    }

    /**
     * Update the status of an order.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        $statusLabel = Order::STATUSES[$validated['status']]['label'] ?? $validated['status'];

        return redirect()
            ->route('admin.orders')
            ->with('status', 'Status pesanan '.$order->order_code.' berhasil diubah menjadi "'.$statusLabel.'".');
    }

    /**
     * Ensure the authenticated user has an admin role.
     */
    private function authorizeAdmin(): void
    {
        if (Auth::user()?->role_id === null) {
            abort(403, 'Halaman ini hanya dapat diakses oleh admin.');
        }
    }
}
