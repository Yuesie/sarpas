<?php

namespace App\Http\Controllers;

use App\Models\Sarpras;
use App\Models\Checklist;
use App\Models\ChecklistDetail;
use App\Models\ChecklistDefinition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChecklistController extends Controller
{
    /**
     * 1. Halaman Scanner
     */
    public function scan()
    {
        return view('checklist.scan');
    }

    /**
     * 2. Form Checklist
     */
    public function form(Request $request)
    {
        $qrCode = $request->query('code');
        $jenisCek = $request->query('jenis_cek', 'Harian');

        // Cari aset, jika tidak ketemu tampilkan 404
        $item = Sarpras::where('kode_qr', $qrCode)->firstOrFail();

        // Tentukan frekuensi apa saja yang diambil
        $frekuensiDiambil = ['Harian'];
        if ($jenisCek == 'Mingguan') {
            $frekuensiDiambil = ['Harian', 'Mingguan'];
        } elseif ($jenisCek == 'Bulanan') {
            $frekuensiDiambil = ['Harian', 'Mingguan', 'Bulanan'];
        }

        // Ambil definisi checklist dari database
        $checklistDefinitions = ChecklistDefinition::where('tipe_sarpras', $item->tipe_sarpras)
            ->whereIn('frekuensi', $frekuensiDiambil)
            ->get();

        return view('checklist.form', compact('item', 'jenisCek', 'checklistDefinitions'));
    }

    /**
     * 3. Proses Simpan Data (OPTIMIZED)
     */
    public function store(Request $request)
    {
        // A. Validasi Input
        $request->validate([
            'sarpras_id'     => 'required|exists:sarpras,id',
            'jenis_cek'      => 'required|in:Harian,Mingguan,Bulanan',
            'foto_bukti'     => 'required|image|max:5120', // Max 5MB
            'items'          => 'required|array',
            'items.*.name'   => 'required|string',
            'items.*.status' => 'required|in:Baik,Cukup,Kurang,Tidak Ada',
            'items.*.value_data' => 'nullable|numeric',
        ]);

        // B. Upload Foto ke Disk 'public'
        // Path tersimpan otomatis: "bukti-cek/namafile.jpg"
        $path = $request->file('foto_bukti')->store('bukti-cek', 'public');

        // C. Simpan Header Checklist
        $checklist = Checklist::create([
            'sarpras_id'      => $request->sarpras_id,
            'pegawai_id'      => Auth::id(),
            'jenis_cek'       => $request->jenis_cek,
            'tanggal_cek'     => now(),
            'keterangan_umum' => $request->keterangan_umum,
            'foto_bukti'      => $path,
        ]);

        // D. Siapkan Data Detail (Untuk Batch Insert)
        $detailsData = [];
        $now = now(); // Ambil waktu sekarang sekali saja biar seragam

        foreach ($request->items as $detail) {
            $finalItemName = $detail['name'];

            // Jika ada input angka (misal RPM/Volt), tempelkan ke nama item
            if (isset($detail['value_data']) && $detail['value_data'] !== null) {
                $finalItemName .= " (Hasil: " . $detail['value_data'] . ")";
            }

            $detailsData[] = [
                'checklist_id' => $checklist->id,
                'item_name'    => $finalItemName,
                'status_code'  => $detail['status'],
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
        }

        // E. Simpan Detail Sekaligus (Lebih Cepat)
        ChecklistDetail::insert($detailsData);

        return redirect()->route('checklist.menu')->with('success', 'Laporan Checklist Berhasil Disimpan!');
    }

    /**
     * 4. Menu Utama Checklist
     */
    public function index()
    {
        return view('checklist.menu');
    }

    /**
     * 5. Halaman Pilih Frekuensi
     */
    public function frequency(Request $request)
    {
        $code = $request->query('code');
        $item = Sarpras::where('kode_qr', $code)->firstOrFail();
        return view('checklist.frequency', compact('item'));
    }

    /**
     * 6. Halaman Edit
     */
    public function edit($id)
    {
        $checklist = Checklist::with(['details', 'sarpras'])->findOrFail($id);
        $options = ['Baik', 'Cukup', 'Kurang', 'Tidak Ada'];

        return view('checklist.edit', compact('checklist', 'options'));
    }

    /**
     * 7. Proses Update
     */
    public function update(Request $request, $id)
    {
        $checklist = Checklist::findOrFail($id);

        // A. Update Data Teks
        $dataToUpdate = [
            'keterangan_umum' => $request->keterangan_umum,
        ];

        // B. Update Foto (Jika User Upload Baru)
        if ($request->hasFile('foto_bukti')) {
            // Hapus foto lama jika ada
            if ($checklist->foto_bukti) {
                Storage::disk('public')->delete($checklist->foto_bukti);
            }
            // Simpan foto baru
            $dataToUpdate['foto_bukti'] = $request->file('foto_bukti')->store('bukti-cek', 'public');
        }

        $checklist->update($dataToUpdate);

        // C. Update Status Detail Item
        if ($request->has('details')) {
            foreach ($request->details as $detailId => $data) {
                // Update satu per satu
                ChecklistDetail::where('id', $detailId)->update([
                    'status_code' => $data['status']
                ]);
            }
        }

        // Redirect kembali ke halaman laporan (bisa disesuaikan mau ke bulanan/harian)
        return redirect()->route('laporan.index')->with('success', 'Laporan checklist berhasil diperbarui.');
    }

    /**
     * 8. Hapus Laporan
     */
    public function destroy($id)
    {
        $checklist = Checklist::findOrFail($id);

        // A. Hapus Foto Fisik
        if ($checklist->foto_bukti) {
            Storage::disk('public')->delete($checklist->foto_bukti);
        }

        // B. Hapus Data Database
        // Hapus detailnya dulu (kecuali sudah onCascadeDelete di migration)
        $checklist->details()->delete();
        
        // Hapus headernya
        $checklist->delete();

        return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
    }
}