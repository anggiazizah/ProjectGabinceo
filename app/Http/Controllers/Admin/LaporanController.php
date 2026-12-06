<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->ambilData($request));
    }

    /**
     * Download rekap laporan dalam bentuk PDF.
     */
    public function exportPdf(Request $request)
    {
        $data = $this->ambilData($request);
        $data['dicetakPada'] = now()->format('d-m-Y H:i');

        $html = view('admin.laporan.pdf', $data)->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $this->namaFile('pdf') . '"',
        ]);
    }

    /**
     * Download rekap laporan dalam bentuk Excel (.xlsx), satu sheet per bagian.
     */
    public function exportExcel(Request $request)
    {
        $d = $this->ambilData($request);
        $periode = 'Periode: ' . $d['periodeLabel'];

        $spreadsheet = new Spreadsheet();

        // Sheet 0: Ringkasan
        $sheet = $spreadsheet->getActiveSheet();
        $this->tulisSheet($sheet, 'Ringkasan', 'Ringkasan Laporan Gabinceo', $periode,
            ['Keterangan', 'Nilai'],
            [
                ['Total Pemasukan (Penjualan)', $d['totalPemasukan']],
                ['Total Pengeluaran (Pembelian Bahan)', $d['totalPengeluaran']],
                ['Selisih Pemasukan - Pengeluaran', $d['selisihPemasukanPengeluaran']],
                ['Total Hasil Produksi', $d['totalHasilProduksi']],
            ],
            ['B' => '#,##0']
        );

        // Sheet 1: Pembelian
        $this->tulisSheet($spreadsheet->createSheet(), 'Pembelian Bahan', 'Laporan Pembelian Bahan', $periode,
            ['No', 'Tanggal', 'Supplier', 'Bahan Baku', 'Jumlah', 'Satuan', 'Harga Satuan', 'Total Harga', 'Keterangan'],
            $d['laporanPembelian']->values()->map(fn ($r, $i) => [
                $i + 1, $r->tanggal_pembelian, $r->nama_supplier ?? '-', $r->nama_bahan,
                (float) $r->jumlah, $r->satuan, (float) $r->harga_satuan, (float) $r->total_harga, $r->keterangan ?: '-',
            ])->all(),
            ['G' => '#,##0', 'H' => '#,##0'],
            ['total' => ['label' => 'TOTAL', 'labelCol' => 'G', 'col' => 'H']]
        );

        // Sheet 2: Produksi
        $this->tulisSheet($spreadsheet->createSheet(), 'Produksi', 'Laporan Produksi', $periode,
            ['No', 'Tanggal', 'Produk', 'Bahan Baku', 'Bahan Digunakan', 'Satuan', 'Hasil Produk', 'Catatan'],
            $d['laporanProduksi']->values()->map(fn ($r, $i) => [
                $i + 1, $r->tanggal_produksi, $r->nama_produk, $r->nama_bahan,
                (float) $r->jumlah_bahan_digunakan, $r->satuan, (float) $r->jumlah_hasil_produk, $r->catatan ?: '-',
            ])->all(),
            [],
            ['total' => ['label' => 'TOTAL', 'labelCol' => 'F', 'col' => 'G']]
        );

        // Sheet 3: Stok bahan baku
        $this->tulisSheet($spreadsheet->createSheet(), 'Stok Bahan Baku', 'Stok Bahan Baku Saat Ini', 'Per tanggal: ' . now()->format('d-m-Y H:i'),
            ['No', 'Nama Bahan', 'Stok', 'Stok Minimum', 'Satuan', 'Status'],
            $d['stokBahanBaku']->values()->map(fn ($r, $i) => [
                $i + 1, $r->nama, (float) $r->stok, (float) $r->stok_minimum, $r->satuan,
                $r->stok <= $r->stok_minimum ? 'Menipis' : 'Aman',
            ])->all()
        );

        // Sheet 4: Stok produk
        $this->tulisSheet($spreadsheet->createSheet(), 'Stok Produk', 'Stok Produk Saat Ini', 'Per tanggal: ' . now()->format('d-m-Y H:i'),
            ['No', 'Nama Produk', 'Harga', 'Stok'],
            $d['stokProduk']->values()->map(fn ($r, $i) => [
                $i + 1, $r->nama, (float) $r->harga, (float) $r->stok,
            ])->all(),
            ['C' => '#,##0']
        );

        // Sheet 5: Penjualan per bulan
        $this->tulisSheet($spreadsheet->createSheet(), 'Penjualan per Bulan', 'Penjualan per Varian per Bulan', $periode,
            ['No', 'Bulan', 'Varian Produk', 'Jumlah Terjual', 'Total Pendapatan'],
            $d['penjualanPerBulan']->values()->map(fn ($r, $i) => [
                $i + 1, $r->bulan, $r->nama_produk, (float) $r->total_terjual, (float) $r->total_pendapatan,
            ])->all(),
            ['E' => '#,##0'],
            ['total' => ['label' => 'TOTAL', 'labelCol' => 'C', 'col' => 'E']]
        );

        $spreadsheet->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $this->namaFile('xlsx'), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Ambil semua data laporan (dipakai halaman web, PDF, dan Excel).
     */
    private function ambilData(Request $request): array
    {
        $request->validate([
            'tanggal_mulai'   => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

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

        $periodeLabel = match (true) {
            (bool) ($tanggalMulai && $tanggalSelesai) => Carbon::parse($tanggalMulai)->format('d-m-Y') . ' s/d ' . Carbon::parse($tanggalSelesai)->format('d-m-Y'),
            (bool) $tanggalMulai   => 'Mulai ' . Carbon::parse($tanggalMulai)->format('d-m-Y'),
            (bool) $tanggalSelesai => 'Sampai ' . Carbon::parse($tanggalSelesai)->format('d-m-Y'),
            default                => 'Semua periode',
        };

        return compact(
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
            'tanggalSelesai',
            'periodeLabel'
        );
    }

    private function namaFile(string $ekstensi): string
    {
        return 'laporan-gabinceo-' . now()->format('Ymd-His') . '.' . $ekstensi;
    }

    /**
     * Tulis satu sheet: judul, periode, header tabel, data, dan (opsional) baris total.
     *
     * @param  array<string,string>  $formatKolom  mis. ['G' => '#,##0']
     * @param  array{total?: array{label:string,labelCol:string,col:string}}  $opsi
     */
    private function tulisSheet(
        Worksheet $sheet,
        string $namaSheet,
        string $judul,
        string $subjudul,
        array $header,
        array $rows,
        array $formatKolom = [],
        array $opsi = []
    ): void {
        $sheet->setTitle(mb_substr($namaSheet, 0, 31));
        $jumlahKolom = count($header);
        $kolomAkhir = Coordinate::stringFromColumnIndex($jumlahKolom);

        $sheet->setCellValue('A1', $judul);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->setCellValue('A2', $subjudul);
        $sheet->getStyle('A2')->getFont()->setItalic(true)->getColor()->setRGB('666666');

        // Header tabel di baris 4
        $sheet->fromArray($header, null, 'A4');
        $sheet->getStyle("A4:{$kolomAkhir}4")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E8281A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $barisAkhir = 4;
        if ($rows) {
            $sheet->fromArray($rows, null, 'A5');
            $barisAkhir = 4 + count($rows);
        }

        // Baris total
        if (isset($opsi['total']) && $rows) {
            $t = $opsi['total'];
            $barisTotal = $barisAkhir + 1;
            $sheet->setCellValue($t['labelCol'] . $barisTotal, $t['label']);
            $sheet->setCellValue($t['col'] . $barisTotal, "=SUM({$t['col']}5:{$t['col']}{$barisAkhir})");
            $sheet->getStyle("A{$barisTotal}:{$kolomAkhir}{$barisTotal}")->getFont()->setBold(true);
            $sheet->getStyle($t['labelCol'] . $barisTotal)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            if (isset($formatKolom[$t['col']])) {
                $sheet->getStyle($t['col'] . $barisTotal)->getNumberFormat()->setFormatCode($formatKolom[$t['col']]);
            }
            $barisAkhir = $barisTotal;
        }

        // Format angka per kolom
        foreach ($formatKolom as $kolom => $format) {
            if ($barisAkhir >= 5) {
                $sheet->getStyle("{$kolom}5:{$kolom}{$barisAkhir}")->getNumberFormat()->setFormatCode($format);
            }
        }

        // Border tabel
        $sheet->getStyle("A4:{$kolomAkhir}{$barisAkhir}")->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB('CCCCCC');

        if (! $rows) {
            $sheet->setCellValue('A5', 'Tidak ada data.');
        }

        for ($i = 1; $i <= $jumlahKolom; $i++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }
        $sheet->freezePane('A5');
    }
}
