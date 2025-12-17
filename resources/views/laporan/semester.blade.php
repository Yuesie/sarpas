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
        color: #4e73df;
        text-decoration: underline;
        font-weight: bold;
        transition: color 0.2s;
    }
    .btn-detail-checklist:hover {
        color: #224abe;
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

    {{-- JUDUL HALAMAN (WEB) --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">Laporan Semesteran</h1>
    </div>

    {{-- FILTER PERIODE --}}
    <div class="card shadow mb-4 no-print">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">Filter Periode Semester</h6>
        </div>
        <div class="card-body">
            <form class="form-inline" method="GET" action="{{ route('laporan.semester') }}">
                <label class="mr-2 font-weight-bold">Dari:</label>
                <input type="month" name="start_date" class="form-control mr-3"
                    value="{{ request('start_date', date('Y-m', strtotime('-6 months'))) }}" required>

                <label class="mr-2 font-weight-bold">Sampai:</label>
                <input type="month" name="end_date" class="form-control mr-3"
                    value="{{ request('end_date', date('Y-m')) }}" required>

                <button type="submit" class="btn btn-info mr-2">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>
                <button type="button" class="btn btn-dark mr-2" onclick="window.print()">
                    <i class="fas fa-print mr-1"></i> Cetak
                </button>
                <a href="{{ route('laporan.semester') }}" class="btn btn-secondary">Reset</a>
            </form>
        </div>
    </div>

    {{-- JUDUL CETAK --}}
    <div class="judul-cetak">
        LAPORAN CHECKLIST SEMESTERAN
        <p style="margin: 0; font-size: 11pt; font-weight: normal; text-decoration: none;">
            Periode: 
            {{ \Carbon\Carbon::parse(request('start_date', date('Y-m', strtotime('-6 months'))))->translatedFormat('F Y') }} 
            s/d 
            {{ \Carbon\Carbon::parse(request('end_date', date('Y-m')))->translatedFormat('F Y') }}
        </p>
    </div>

    {{-- TABEL DATA --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 no-print">
            @php
            $start = request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->translatedFormat('F Y') : 'Awal';
            $end = request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->translatedFormat('F Y') : 'Akhir';
            @endphp
            <h6 class="m-0 font-weight-bold text-info">Data: {{ $start }} s/d {{ $end }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="20%">Nama Aset</th>
                            <th width="30%">Kondisi / Catatan</th>
                            <th width="15%" class="kolom-aksi text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $index => $row)
                        <tr>
                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                            
                            {{-- KOLOM TANGGAL --}}
                            <td class="text-center align-middle">
                                {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y') }}
                                <br><small>{{ $row->pegawai->nama ?? '-' }}</small>
                            </td>

                            {{-- KOLOM NAMA ASET (KLIK UNTUK MODAL) --}}
                            <td class="align-middle">
                                <span class="btn-detail-checklist" 
                                      data-toggle="modal" 
                                      data-target="#detailChecklistModal"
                                      data-nama="{{ $row->sarpras->nama_aset ?? 'Aset Dihapus' }}"
                                      data-lokasi="{{ $row->sarpras->lokasi ?? '-' }}"
                                      data-waktu="{{ \Carbon\Carbon::parse($row->created_at)->format('d F Y, H:i') }} WIB"
                                      data-petugas="{{ $row->pegawai->nama ?? '-' }}"
                                      data-kondisi="{{ !empty($row->keterangan_umum) ? 'Ada Catatan' : 'Bagus / Normal' }}"
                                      data-catatan="{{ $row->keterangan_umum ?? 'Tidak ada catatan khusus.' }}"
                                      data-foto="{{ $row->foto_bukti ? asset('storage/'.$row->foto_bukti) : '' }}"
                                      title="Klik untuk detail">
                                    {{ $row->sarpras->nama_aset ?? 'Aset Dihapus' }}
                                </span>
                                <br>
                                <small class="no-print badge badge-light border">{{ $row->sarpras->kode_qr ?? '-' }}</small>
                            </td>

                            {{-- KOLOM KONDISI --}}
                            <td class="align-middle">
                                @if($row->keterangan_umum)
                                    <div class="alert alert-warning p-1 mb-1 small no-print">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ $row->keterangan_umum }}
                                    </div>
                                    <div class="d-none d-print-block font-italic text-danger">Catatan: "{{ $row->keterangan_umum }}"</div>
                                @else
                                    <span class="badge badge-success no-print"><i class="fas fa-check mr-1"></i> Bagus</span>
                                    <span class="d-none d-print-block">Baik</span>
                                @endif
                            </td>
                            
                            {{-- KOLOM AKSI (EDIT & HAPUS) --}}
                            <td class="text-center align-middle kolom-aksi">
                                <a href="{{ route('checklist.edit', $row->id) }}" class="btn btn-warning btn-sm mb-2 btn-block">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form action="{{ route('checklist.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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
                            <td colspan="5" class="text-center p-5 text-muted">Tidak ada data pada periode ini.</td>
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
{{-- MODAL DETAIL HASIL CHECKLIST (GABUNGAN INFO & FOTO)               --}}
{{-- ==================================================================== --}}
<div class="modal fade" id="detailChecklistModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-clipboard-check mr-2"></i>Detail Pengecekan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    {{-- Sisi Kiri: Informasi Teks --}}
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr><td class="text-muted" width="35%">Nama Aset</td><td class="font-weight-bold" id="mNama"></td></tr>
                            <tr><td class="text-muted">Lokasi</td><td id="mLokasi"></td></tr>
                            <tr><td class="text-muted">Waktu Cek</td><td id="mWaktu"></td></tr>
                            <tr><td class="text-muted">Petugas</td><td id="mPetugas"></td></tr>
                        </table>
                        <hr>
                        <div class="form-group">
                            <label class="small text-muted mb-0">Status Kondisi:</label>
                            <div id="mKondisi" class="h5 font-weight-bold"></div>
                        </div>
                        <div class="form-group">
                            <label class="small text-muted mb-0">Catatan:</label>
                            <div id="mCatatan" class="p-2 bg-light border rounded text-dark"></div>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Foto Bukti --}}
                    <div class="col-md-6 text-center border-left">
                        <h6 class="font-weight-bold text-primary mb-3">Bukti Foto</h6>
                        <div id="fotoWrapper">
                            <img id="mFoto" src="" class="img-fluid rounded shadow-sm mb-2" alt="Foto Bukti" style="max-height: 300px;">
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

            var kondisi = button.data('kondisi');
            var kElem = modal.find('#mKondisi');
            kElem.text(kondisi);
            
            if(kondisi.includes('Catatan')) {
                kElem.removeClass('text-success').addClass('text-danger');
            } else {
                kElem.removeClass('text-danger').addClass('text-success');
            }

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