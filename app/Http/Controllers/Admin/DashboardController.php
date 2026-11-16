<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Order;
use App\Models\PaymentProof;

class DashboardController extends Controller
{
    public function index()
    {
        Order::sweep();
        $today = Order::whereDate('created_at', today())->get();
        return view('admin.dashboard', [
            'totalObat' => Obat::count(),
            'low' => Obat::where('stok', '<=', 10)->count(),
            'exp' => Obat::whereDate('exp', '<=', now()->addDays(90))->count(),
            'todayCount' => $today->count(),
            'income' => $today->whereNotIn('status', ['Ditolak', 'Hangus'])->sum('total'),
            'wait' => Order::where('status', 'Menunggu Verifikasi')->count(),
            'pendingProof' => PaymentProof::where('state', 'wait')->count(),
            'orders' => Order::with('user')->latest()->take(5)->get(),
            'alerts' => Obat::alerts(),
        ]);
    }
}
