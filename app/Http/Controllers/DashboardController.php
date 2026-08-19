<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

/**
 * DashboardController (file named DashboardController.php)
 * --------------------------------------------------------
 * Contains order-related dashboard actions used by the pembeli (buyer).
 * NOTE: The class here is named OrderController for historical reasons and
 * implements dashboard/riwayat/store actions. Consider renaming the file or
 * class for clarity in future refactoring.
 */
class OrderController extends Controller
{
    // Menampilkan Dashboard
    public function dashboard()
    {
        $orders = Order::latest()->take(5)->get();
        
        $totalDiproses = Order::where('status', 'Diproses')->count();
        $totalDikirim  = Order::where('status', 'Dikirim')->count();
        $totalSelesai  = Order::where('status', 'Selesai')->count();
        $totalBayar    = Order::sum('harga');

        return view('pembeli.dashboard', compact('orders', 'totalDiproses', 'totalDikirim', 'totalSelesai', 'totalBayar'));
    }

    // Menampilkan Riwayat Pesanan
    public function riwayat()
    {
        $orders = Order::latest()->get();
        return view('pembeli.riwayat', compact('orders'));
    }

    // Menyimpan Pesanan Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori'    => 'required',
            'harga'       => 'required|numeric',
        ]);

        Order::create([
            'nama_barang' => $request->nama_barang,
            'kategori'    => $request->kategori,
            'brand'       => $request->brand,
            'lokasi'      => $request->lokasi,
            'harga'       => $request->harga,
            'keterangan'  => $request->keterangan,
            'status'      => 'Diproses',
        ]);

        return redirect()->route('pembeli.riwayat');
    }
}