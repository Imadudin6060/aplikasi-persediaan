<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Models\Barang;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type', 'all');
        $tanggal_awal = $request->input('tanggal_awal', now()->startOfMonth()->format('Y-m-d'));
        $tanggal_akhir = $request->input('tanggal_akhir', now()->endOfMonth()->format('Y-m-d'));

        // Inisialisasi variabel
        $masuk = [];
        $keluar = [];
        $total_masuk = 0;
        $total_keluar = 0;

        // Filter berdasarkan tipe laporan
        if ($type === 'harian') {
            $masuk = TransaksiMasuk::whereDate('tanggal', $tanggal_awal)
                ->with(['barang', 'distributor'])
                ->get();
            $keluar = TransaksiKeluar::whereDate('tanggal', $tanggal_awal)
                ->with('barang')
                ->get();
        } elseif ($type === 'bulanan') {
            $masuk = TransaksiMasuk::whereBetween('tanggal', [$tanggal_awal, $tanggal_akhir])
                ->with(['barang', 'distributor'])
                ->get();
            $keluar = TransaksiKeluar::whereBetween('tanggal', [$tanggal_awal, $tanggal_akhir])
                ->with('barang')
                ->get();
        } elseif ($type === 'tahunan') {
            $tahun = $request->input('tahun', now()->year);
            $masuk = TransaksiMasuk::whereYear('tanggal', $tahun)
                ->with(['barang', 'distributor'])
                ->get();
            $keluar = TransaksiKeluar::whereYear('tanggal', $tahun)
                ->with('barang')
                ->get();
        } else {
            // Semua data
            $masuk = TransaksiMasuk::with(['barang', 'distributor'])->get();
            $keluar = TransaksiKeluar::with('barang')->get();
        }

        // Hitung total
        foreach ($masuk as $item) {
            $total_masuk += $item->total;
        }

        foreach ($keluar as $item) {
            $total_keluar += $item->total;
        }

        // Kirim ke view
        return view('laporan.index', compact(
            'masuk',
            'keluar',
            'total_masuk',
            'total_keluar',
            'type',
            'tanggal_awal',
            'tanggal_akhir'
        ));
    }

    // Export ke Excel (Opsional)
    public function exportExcel(Request $request)
    {
        $type = $request->input('type', 'all');
        $tanggal_awal = $request->input('tanggal_awal', now()->startOfMonth()->format('Y-m-d'));
        $tanggal_akhir = $request->input('tanggal_akhir', now()->endOfMonth()->format('Y-m-d'));

        $masuk = TransaksiMasuk::whereBetween('tanggal', [$tanggal_awal, $tanggal_akhir])
            ->with(['barang', 'distributor'])
            ->get();

        $keluar = TransaksiKeluar::whereBetween('tanggal', [$tanggal_awal, $tanggal_akhir])
            ->with('barang')
            ->get();

        // Install package: composer require maatwebsite/excel
        // return (new LaporanExport($masuk, $keluar))->download('laporan.xlsx');
    }
}
