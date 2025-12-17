@extends('layouts.app')

@section('content')

{{-- ==================================================================== --}}
{{-- 1. CSS KHUSUS (PRINT & MODAL STYLE)                                  --}}
{{-- ==================================================================== --}}
<style>
    /* Default: Sembunyikan elemen cetak di layar */
    #kop-surat, #tanda-tangan, .judul-cetak { display: none; }

    /* Gaya Link Nama Aset */
    .btn-detail-checklist {
        cursor: pointer;
        color: #e74a3b; /* Merah untuk Laporan Rusak */
        text-decoration: underline;
        font-weight: bold;
        transition: color 0.2s;
    }
    .btn-detail-checklist:hover {
        color: #be2617;
    }

    @media print {
        @page { size: A4; margin: 1cm; }
        html, body { width: 100%; height: 100%; background-color: white !important; margin: 0; padding: 0; }
        
        body * { visibility: hidden; }
        #area-cetak, #area-cetak * { visibility: visible !important; }
        
        #area-cetak {
            position: absolute !important; top: 0 !important; left: 0 !important; width: 100% !important;
            z-index: 999999 !important; background-color: white !important; color: black !important;
        }

        #kop-surat { 
            display: flex !important; align-items: center; justify-content: center;
            border-bottom: 3px double black; margin-bottom: 20px; padding-bottom: 10px;
        }
        
        .row { display: flex !important; flex-wrap: nowrap !important; width: 100%; visibility: visible !important; }
        .col-2 { width: 16%; flex: 0 0 16%; visibility: visible !important; }
        .col-8 { width: 66%; flex: 0 0 66%; visibility: visible !important; }
        .col-4 { width: 33%; flex: 0 0 33%; visibility: visible !important; }

        #tanda-tangan { display: flex !important; margin-top: 50px; justify-content: space-between; }
        
        * { font-family: "Times New Roman", Times, serif !important; color: black !important; }
        table { width: 100% !important; border-collapse: collapse !important; border: 1px solid black !important; }
        th, td { border: 1px solid black !important; padding: 5px !important; font-size: 11pt !important; }
        
        /* Hilangkan elemen web */
        .kolom-aksi, .no-print, .btn, nav, footer, form, .card-header, .modal { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .judul-cetak { display: block !important; text-align: center; margin-bottom: 20px; font-weight: bold; font-size: 14pt; text-decoration: underline;}
        
        .btn-detail-checklist { 
            color: black !important; 
            text-decoration: none !important; 
            pointer-events: none !important;
        }
    }
</style>

<div class="container-fluid" id="area-cetak">

    {{-- KOP SURAT --}}
    <div id="kop-surat" class="row">
        <div class="col-2 text-center">
            <img src="{{ asset('img/logo-pertamina.png') }}" alt="Logo" style="width: 80px;">
        </div>
        <div class="col-8 text-center">
            <h4 style="font-weight: bold; font-size: 16pt; margin: 0; text-transform: uppercase;">PT. PERTAMINA PATRA NIAGA</h4>
            <h5 style="font-weight: bold; font-size: 14pt; margin: 0;">INTEGRATED TERMINAL BANJARMASIN</h5>
            <small style="font-size: 10pt;">Jl. Kuin Selatan, Banjarmasin, Kalimantan Selatan</small>
        </div>
        <div class="col-2"></div>
    </div>

    {{-- JUDUL HALAMAN (WEB ONLY) --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">Laporan Sarpras Rusak</h1>
        
        {{-- TOMBOL CETAK --}}
        <button class="btn btn-dark shadow-sm" onclick="window.print()">
            <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan Rusak
        </button>
    </div>

    {{-- INFO PENTING --}}
    <div class="alert alert-danger no-print shadow-sm">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        Daftar sarpras yang teridentifikasi dalam kondisi <strong>RUSAK</strong> atau memiliki catatan khusus.
    </div>

    {{-- JUDUL KHUSUS CETAK --}}
    <div class="judul-cetak">
        LAPORAN SARPRAS RUSAK / TEMUAN
        <p style="margin: 0; font-size: 11pt; font-weight: normal; text-decoration: none;">
            Dicetak Pada: {{ date('d F Y') }}
        </p>
    </div>

    {{-- TABEL DATA --}}
    <div class="card shadow mb-4 border-left-danger">
        <div class="card-header py-3 no-print">
            <h6 class="m-0 font-weight-bold text-danger">
                <i class="fas fa-list-alt mr-2"></i>
                Daftar Temuan (Total: {{ $laporan->count() }} Item)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="bg-danger text-white">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 20%">Nama Sarpras</th>
                            <th style="width: 15%">Lokasi</th>
                            <th style="width: 15%">Tanggal Cek</th>
                            <th style="width: 25%">Keterangan Kerusakan</th>
                            <th class="text-center kolom-aksi no-print" style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $index => $row)
                        <tr>
                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                            
                            {{-- NAMA ASET (KLIK UNTUK MODAL) --}}
                            <td class="align-middle">
                                <span class="btn-detail-checklist" 
                                      data-toggle="modal" 
                                      data-target="#detailChecklistModal"
                                      data-nama="{{ $row->sarpras->nama_aset ?? '-' }}"
                                      data-lokasi="{{ $row->sarpras->lokasi ?? '-' }}"
                                      data-waktu="{{ \Carbon\Carbon::parse($row->created_at)->format('d F Y, H:i') }} WIB"
                                      data-petugas="{{ $row->pegawai->nama ?? '-' }}"
                                      data-kondisi="RUSAK / ADA CATATAN"
                                      data-catatan="{{ $row->keterangan_umum ?? '-' }}"
                                      data-foto="{{ $row->foto_bukti ? asset('storage/'.$row->foto_bukti) : '' }}"
                                      title="Lihat Detail Kerusakan">
                                    {{ $row->sarpras->nama_aset ?? 'Aset Terhapus' }}
                                </span>
                                <br>
                                <small class="text-muted no-print">{{ $row->sarpras->kode_qr ?? '-' }}</small>
                            </td>

                            <td class="align-middle">{{ $row->sarpras->lokasi ?? '-' }}</td>
                            
                            <td class="align-middle">
                                {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y') }}
                                <br><small class="text-muted no-print">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</small>
                            </td>
                            
                            <td class="align-middle text-danger font-weight-bold">
                                <i class="fas fa-times-circle mr-1"></i> {{ $row->keterangan_umum ?? 'Tidak ada keterangan detail.' }}
                            </td>

                            {{-- KOLOM AKSI (EDIT & HAPUS) --}}
                            <td class="text-center align-middle kolom-aksi">
                                <a href="{{ route('checklist.edit', $row->id) }}" class="btn btn-warning btn-sm mb-2 btn-block">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form action="{{ route('checklist.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan kerusakan ini?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-block">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-5 text-muted">
                                <i class="fas fa-check-circle fa-3x text-success mb-3 no-print"></i><br>
                                <h5>Tidak Ada Aset Rusak!</h5>
                                <p>Semua aset dalam kondisi baik.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TANDA TANGAN --}}
    <div id="tanda-tangan" class="row">
        <div class="col-4 text-center">
            <br><p>Mengetahui,<br>Supervisor HSSE</p>
            <br><br><br><p style="text-decoration: underline; font-weight: bold;">( .................................... )</p>
        </div>
        <div class="col-4"></div>
        <div class="col-4 text-center">
            <p>Banjarmasin, {{ date('d F Y') }}<br>Dibuat Oleh,</p>
            <br><br><br><p style="text-decoration: underline; font-weight: bold;">{{ Auth::user()->name ?? 'Petugas' }}</p>
        </div>
    </div>

</div>

{{-- ==================================================================== --}}
{{-- MODAL DETAIL KERUSAKAN (MERAH)                                       --}}
{{-- ==================================================================== --}}
<div class="modal fade" id="detailChecklistModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white"> {{-- Header Merah --}}
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle mr-2"></i>Detail Kerusakan Aset</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    {{-- Sisi Kiri: Informasi Teks --}}
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr><td class="text-muted" width="35%">Nama Aset</td><td class="font-weight-bold" id="mNama"></td></tr>
                            <tr><td class="text-muted">Lokasi</td><td id="mLokasi"></td></tr>
                            <tr><td class="text-muted">Waktu Lapor</td><td id="mWaktu"></td></tr>
                            <tr><td class="text-muted">Pelapor</td><td id="mPetugas"></td></tr>
                        </table>
                        <hr>
                        <div class="form-group">
                            <label class="small text-muted mb-0">Status:</label>
                            <div id="mKondisi" class="h5 font-weight-bold text-danger"></div>
                        </div>
                        <div class="form-group">
                            <label class="small text-muted mb-0">Detail Masalah:</label>
                            <div id="mCatatan" class="p-3 bg-light border border-danger rounded text-danger font-weight-bold"></div>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Foto Bukti --}}
                    <div class="col-md-6 text-center border-left">
                        <h6 class="font-weight-bold text-danger mb-3">Bukti Foto Kerusakan</h6>
                        <div id="fotoWrapper">
                            <img id="mFoto" src="" class="img-fluid rounded shadow-sm mb-2" alt="Foto Bukti" style="max-height: 300px; border: 2px solid #e74a3b;">
                        </div>
                        <div id="noFoto" class="d-none py-5 bg-light rounded text-muted">
                            <i class="fas fa-camera-slash fa-3x mb-3"></i><br>
                            Tidak ada foto bukti.
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#detailChecklistModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var modal = $(this);

            modal.find('#mNama').text(button.data('nama'));
            modal.find('#mLokasi').text(button.data('lokasi'));
            modal.find('#mWaktu').text(button.data('waktu'));
            modal.find('#mPetugas').text(button.data('petugas'));
            modal.find('#mCatatan').text(button.data('catatan'));
            modal.find('#mKondisi').text(button.data('kondisi'));
            
            var fotoUrl = button.data('foto');
            if(fotoUrl) {
                modal.find('#fotoWrapper').removeClass('d-none');
                modal.find('#noFoto').addClass('d-none');
                modal.find('#mFoto').attr('src', fotoUrl);
            } else {
                modal.find('#fotoWrapper').addClass('d-none');
                modal.find('#noFoto').removeClass('d-none');
            }
        });
    });
</script>
@endpush