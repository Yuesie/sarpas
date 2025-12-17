<?php

namespace App\Http\Controllers;

use App\Models\Checklist;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    /**
     * 1. LAPORAN HARIAN
     */
    public function harian(Request $request)
    {
        $date = $request->tanggal ?? date('Y-m-d');

        $laporan = Checklist::with(['sarpras', 'pegawai'])
            ->whereDate('created_at', $date)
            ->latest()
            ->get();

        $formattedDate = Carbon::parse($date)->translatedFormat('d F Y');
        $title = "Laporan Harian ($formattedDate)";

        // KEMBALI KE 'result'
        return view('laporan.harian', compact('laporan', 'title')); 
    }

    /**
     * 2. LAPORAN MINGGUAN (INI YANG TADI ERROR)
     */
    public function mingguan()
    {
        Carbon::setLocale('id');
        $now = Carbon::now();
        $start = $now->copy()->startOfWeek();
        $end   = $now->copy()->endOfWeek();

        $laporan = Checklist::with(['sarpras', 'pegawai'])
            ->whereBetween('created_at', [$start, $end])
            ->latest()
            ->get();

        $title = "Laporan Mingguan (" . $start->format('d M') . " - " . $end->format('d M Y') . ")";

        // KEMBALI KE 'result'
        return view('laporan.mingguan', compact('laporan', 'title'));
    }

    /**
     * 3. LAPORAN BULANAN
     * (Khusus ini kita arahkan ke 'bulanan' karena tadi kita edit khusus file ini)
     */
    public function bulanan(Request $request)
    {
        Carbon::setLocale('id');
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $laporan = Checklist::with(['sarpras', 'pegawai'])
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->latest()
            ->get();

        $namaBulan = Carbon::createFromDate(null, $bulan)->translatedFormat('F');
        $title = "Laporan Bulanan ($namaBulan $tahun)";

        // Tetap 'laporan.bulanan' jika file itu yang kamu edit tadi
        // Jika error, ganti jadi 'laporan.result'
        return view('laporan.bulanan', compact('laporan', 'title'));
    }

    /**
     * 3.B. CETAK BULANAN (TAB BARU)
     */
    public function cetakBulanan(Request $request)
    {
        Carbon::setLocale('id');
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $laporan = Checklist::with(['sarpras', 'pegawai'])
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->latest()
            ->get();

        $namaBulan = Carbon::createFromDate(null, $bulan)->translatedFormat('F');
        $periodeLabel = "$namaBulan $tahun";

        return view('laporan.cetak', compact('laporan', 'periodeLabel'));
    }

    /**
     * 4. LAPORAN SEMESTER
     */
    public function semester()
    {
        $month = date('n');
        $year = date('Y');

        if ($month <= 6) {
            $sem = 1;
            $start = 1;
            $end = 6;
        } else {
            $sem = 2;
            $start = 7;
            $end = 12;
        }

        $laporan = Checklist::with(['sarpras', 'pegawai'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', '>=', $start)
            ->whereMonth('created_at', '<=', $end)
            ->latest()
            ->get();

        $title = "Laporan Semester $sem ($year)";

        // KEMBALI KE 'result'
        return view('laporan.semester', compact('laporan', 'title'));
    }

    /**
     * 5. LAPORAN TAHUNAN
     */
    public function tahunan(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');

        $laporan = Checklist::with(['sarpras', 'pegawai'])
            ->whereYear('created_at', $tahun)
            ->latest()
            ->get();

        $title = "Laporan Tahun $tahun";

        // KEMBALI KE 'result'
        return view('laporan.tahunan', compact('laporan', 'title'));
    }

    /**
     * 6. LAPORAN RUSAK
     */
    public function rusak()
    {
        $laporan = Checklist::with(['sarpras', 'pegawai'])
            ->whereNotNull('keterangan_umum')
            ->where('keterangan_umum', '!=', '')
            ->latest()
            ->get();

        $title = "Laporan Aset Rusak / Ada Temuan";

        // KEMBALI KE 'result'
        return view('laporan.rusak', compact('laporan', 'title'));
    }

    /**
     * 7. LAPORAN BAGUS
     */
    public function bagus()
    {
        $laporan = Checklist::with(['sarpras', 'pegawai'])
            ->where(function ($query) {
                $query->whereNull('keterangan_umum')
                    ->orWhere('keterangan_umum', '');
            })
            ->latest()
            ->get();

        $title = "Laporan Aset Kondisi Baik";

        // KEMBALI KE 'result'
        return view('laporan.bagus', compact('laporan', 'title'));
    }

    /**
     * 8. CETAK PDF
     */
    public function pdf(Request $request)
    {
        $query = Checklist::with(['sarpras', 'pegawai']);
        $periodeLabel = "Semua Data";

        if ($request->has('start_date') && $request->has('end_date')) {
            $start = Carbon::parse($request->start_date);
            $end   = Carbon::parse($request->end_date);
            $query->whereBetween('created_at', [$start, $end]);
            $periodeLabel = "Periode: " . $start->format('d/m/Y') . " - " . $end->format('d/m/Y');
        } elseif ($request->has('bulan') && $request->has('tahun')) {
            $query->whereMonth('created_at', $request->bulan)
                ->whereYear('created_at', $request->tahun);
            $namaBulan = Carbon::createFromDate(null, $request->bulan)->format('F');
            $periodeLabel = "Bulan: $namaBulan " . $request->tahun;
        } elseif ($request->has('tahun')) {
            $query->whereYear('created_at', $request->tahun);
            $periodeLabel = "Tahun: " . $request->tahun;
        }

        $laporan = $query->latest()->get();
        $pdf = Pdf::loadView('laporan.pdf', compact('laporan', 'periodeLabel'));
        return $pdf->download('Laporan-Sarpras-' . time() . '.pdf');
    }
}