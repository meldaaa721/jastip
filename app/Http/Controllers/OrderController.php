<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

/**
 * OrderController
 * ----------------
 * Handles buyer and jastiper dashboard pages and order lifecycle actions.
 * Business logic should live here; presentation belongs in Blade views.
 * Methods:
 * - dashboard() -> buyer dashboard
 * - riwayat()  -> buyer order history
 * - pembayaran() -> payment page for latest order
 * - store() -> create new order request
 * - jastiperDashboard() -> jastiper view of orders
 * - updateStatus() -> update order status by jastiper
 */
class OrderController extends Controller
{
    // Halaman Dashboard Pembeli
    public function dashboard()
    {
        $orders = Order::latest()->take(5)->get();
        
        $totalDiproses = Order::where('status', 'Diproses')->orWhere('status', 'Baru')->count();
        $totalDikirim  = Order::where('status', 'Dikirim')->count();
        $totalSelesai  = Order::where('status', 'Selesai')->count();
        $totalBayar    = Order::sum('harga');

        return view('pembeli.dashboard', compact('orders', 'totalDiproses', 'totalDikirim', 'totalSelesai', 'totalBayar'));
    }

    // Halaman Riwayat Pesanan
    public function riwayat()
    {
        $orders = Order::latest()->get();
        return view('pembeli.riwayat', compact('orders'));
    }

    // Halaman Pembayaran (Ambil Pesanan Terbaru)
    public function pembayaran()
    {
        $order = Order::latest()->first(); 
        return view('pembeli.pembayaran', compact('order'));
    }

    // Simpan Pesanan Baru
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
            'status'      => 'Baru', // Status awal saat pesanan dibuat
        ]);

        return redirect()->route('pembeli.pembayaran');
    }

    // ==========================================
    // AREA JASTIPER
    // ==========================================

    // Menampilkan Daftar Pesanan Masuk di Dashboard Jastiper
    public function jastiperDashboard()
    {
        $orders = Order::latest()->get();
        return view('jastiper.dashboard', compact('orders'));
    }

    // Memproses Aksi Terima atau Tolak Pesanan oleh Jastiper
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($request->action == 'terima') {
            $order->status = 'Dikirim';     // Jika diterima, status berubah jadi Dikirim
        } elseif ($request->action == 'tolak') {
            $order->status = 'Dibatalkan';  // Jika ditolak, status berubah jadi Dibatalkan
        }

        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}