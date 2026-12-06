<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        // 1. Laporan Pembelian Bahan
        $laporanPembelian = DB::table('pembelian_bahans as pb')
            ->leftJoin('suppliers as s', 'pb.supplier_id', '=', 's.id')
            ->join('bahan_baku as bb', 'pb.bahan_baku_id', '=', 'bb.id')
            ->select(
                'pb.id',
                'pb.tanggal_pembelian',
                's.nama as nama_supplier',
                'bb.nama as nama_bahan',
                'bb.satuan',
                'pb.jumlah',
                'pb.harga_satuan',
                'pb.total_harga',
                'pb.keterangan'
            )
            ->when($tanggalMulai, fn ($q) => $q->whereDate('pb.tanggal_pembelian', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn ($q) => $q->whereDate('pb.tanggal_pembelian', '<=', $tanggalSelesai))
            ->orderByDesc('pb.tanggal_pembelian')
            ->orderByDesc('pb.id')
            ->get();

        // 2. Laporan Produksi
        $laporanProduksi = DB::table('produksis as pr')
            ->join('produk as p', 'pr.produk_id', '=', 'p.id')
            ->join('bahan_baku as bb', 'pr.bahan_baku_id', '=', 'bb.id')
            ->select(
                'pr.id',
                'pr.tanggal_produksi',
                'p.nama as nama_produk',
                'bb.nama as nama_bahan',
                'bb.satuan',
                'pr.jumlah_bahan_digunakan',
                'pr.jumlah_hasil_produk',
                'pr.catatan'
            )
            ->when($tanggalMulai, fn ($q) => $q->whereDate('pr.tanggal_produksi', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn ($q) => $q->whereDate('pr.tanggal_produksi', '<=', $tanggalSelesai))
            ->orderByDesc('pr.tanggal_produksi')
            ->orderByDesc('pr.id')
            ->get();

        // 3. Rekap Stok Bahan Baku & Produk
        $stokBahanBaku = DB::table('bahan_baku')
            ->select('id', 'nama', 'satuan', 'stok', 'stok_minimum')
            ->orderBy('nama')
            ->get();

        $stokProduk = DB::table('produk')
            ->select('id', 'nama', 'harga', 'stok')
            ->orderBy('nama')
            ->get();

        // 4. Penjualan per Varian per Bulan (PostgreSQL)
        $penjualanPerBulan = DB::table('penjualan_details as pd')
            ->join('penjualans as pj', 'pd.penjualan_id', '=', 'pj.id')
            ->join('produk as p', 'pd.produk_id', '=', 'p.id')
            ->select(
                DB::raw("TO_CHAR(pj.tanggal, 'YYYY-MM') as bulan"),
                'p.nama as nama_produk',
                DB::raw('SUM(pd.jumlah) as total_terjual'),
                DB::raw('SUM(pd.subtotal) as total_pendapatan')
            )
            ->when($tanggalMulai, fn ($q) => $q->whereDate('pj.tanggal', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn ($q) => $q->whereDate('pj.tanggal', '<=', $tanggalSelesai))
            ->groupBy(DB::raw("TO_CHAR(pj.tanggal, 'YYYY-MM')"), 'p.id', 'p.nama')
            ->orderByDesc('bulan')
            ->orderBy('p.nama')
            ->get();

        // 5. Ringkasan Pemasukan vs Pengeluaran
        $totalPemasukan = (int) DB::table('penjualans as pj')
            ->when($tanggalMulai, fn ($q) => $q->whereDate('pj.tanggal', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn ($q) => $q->whereDate('pj.tanggal', '<=', $tanggalSelesai))
            ->sum('pj.total');

        $totalPengeluaranPembelian = (float) $laporanPembelian->sum('total_harga');
        $totalPengeluaran = $totalPengeluaranPembelian;
        $selisihPemasukanPengeluaran = $totalPemasukan - $totalPengeluaran;
        $totalHasilProduksi = $laporanProduksi->sum('jumlah_hasil_produk');

        return view('admin.laporan.index', compact(
            'laporanPembelian',
            'laporanProduksi',
            'stokBahanBaku',
            'stokProduk',
            'penjualanPerBulan',
            'totalPemasukan',
            'totalPengeluaran',
            'selisihPemasukanPengeluaran',
            'totalPengeluaranPembelian',
            'totalHasilProduksi',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}
