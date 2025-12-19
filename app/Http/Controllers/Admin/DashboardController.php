<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $totalOrders = Penjualan::count();
        $totalProducts = Produk::count();
        $totalCustomers = User::role('user')->count();

        // Calculate revenue from completed/paid orders
        $totalRevenue = Penjualan::whereIn('status', ['paid', 'shipped', 'completed'])->sum('total_amount');

        // Get recent orders
        $recentOrders = Penjualan::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalOrders', 'totalProducts', 'totalCustomers', 'totalRevenue', 'recentOrders'));
    }

    public function markNotificationAsRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect()->route('penjualan.show', $notification->data['penjualan_id']);
    }

    public function markAllNotificationsAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return redirect()->back();
    }
}
