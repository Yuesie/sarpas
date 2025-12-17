@extends('layouts.app')

@section('content')

{{-- ==================================================================== --}}
{{-- 1. CSS KHUSUS (UNTUK PRINT & GAYA LINK MODAL)                        --}}
{{-- ==================================================================== --}}
<style>
    /* --- TAMPILAN MONITOR (NORMAL) --- */
    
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

    /* --- TAMPILAN SAAT DICETAK (PRINT PREVIEW) --- */
    @media print {
        @page { size: A4; margin: 1cm; }
        
        html, body {
            width: 100%; height: 100%; margin: 0; padding: 0;
            background-color: white !important;
        }

        body * { visibility: hidden; }
        #area-cetak, #area-cetak * { visibility: visible !important; }

        #area-cetak {
            position: absolute !important; top: 0 !important; left: 0 !important;
            width: 100% !important; margin: 0 !important; padding: 0 !important;
            z-index: 999999 !important; background-color: white !important;
        }

        #kop-surat { 
            display: flex !important; align-items: center; justify-content: center;
            border-bottom: 3px double black; margin-bottom: 20px; padding-bottom: 10px;
            visibility: visible !important;
        }

        .row { display: flex !important; flex-wrap: nowrap !important; width: 100%; visibility: visible !important; }
        .col-2 { width: 16%; flex: 0 0 16%; visibility: visible !important; }
        .col-8 { width: 66%; flex: 0 0 66%; visibility: visible !important; }
        .col-4 { width: 33%; flex: 0 0 33%; visibility: visible !important; }
        
        #tanda-tangan { 
            display: flex !important; margin-top: 50px; justify-content: space-between;
            visibility: visible !important; 
        }
        
        * { font-family: "Times New Roman", Times, serif !important; color: black !important; }
        table { width: 100% !important; border-collapse: collapse !important; border: 1px solid black !important; }
        th, td { border: 1px solid black !important; padding: 5px !important; font-size: 11pt !important; }
        
        .kolom-aksi, .no-print, .btn, nav, footer, .modal { display: none !important; }
        
        .card { border: none !important; box-shadow: none !important; background-color: transparent !important; }
        .card-body { padding: 0 !important; }
        
        .judul-cetak { display: block !important; text-align: center; margin-bottom: 20px; font-weight: bold; font-size: 14pt; text-decoration: underline;}
        
        /* Reset gaya link saat print */
        .btn-detail-checklist { 
            color: black !important; 
            text-decoration: none !important; 
            pointer-events: none !important;
        }
    }
</style>

<div class="container-fluid" id="area-cetak">

    {{-- 2. KOP SURAT (Print Only) --}}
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

    {{-- 3. HEADER & FILTER --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">Laporan Bulanan</h1>
    </div>

    <div class="card shadow mb-4 no-print">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Periode & Cetak</h6>
        </div>
        <div class="card-body">
            <form class="form-inline" method="GET" action="{{ route('laporan.bulanan') }}">
                <label class="mr-2 font-weight-bold">Bulan:</label>
                <select name="bulan" class="form-control mr-3">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('bulan', date('m')) == $i ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>

                <label class="mr-2 font-weight-bold">Tahun:</label>
                <select name="tahun" class="form-control mr-3">
                    @for ($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>

                <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-filter mr-1"></i> Tampilkan</button>
                <button type="button" class="btn btn-dark" onclick="window.print()"><i class="fas fa-print mr-1"></i> Cetak Laporan</button>
            </form>
        </div>
    </div>

    {{-- JUDUL CETAK --}}
    <div class="judul-cetak">
        LAPORAN CHECKLIST BULANAN
        <p style="margin: 0; font-size: 11pt; font-weight: normal; text-decoration: none;">
            Periode: {{ DateTime::createFromFormat('!m', request('bulan', date('m')))->format('F') }} {{ request('tahun', date('Y')) }}
        </p>
    </div>

    {{-- 4. TABEL DATA --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 no-print">
            <h6 class="m-0 font-weight-bold text-primary">Data Hasil Pengecekan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="15%">Waktu & Petugas</th>
                            <th width="20%">Nama Aset</th>
                            <th width="30%">Ringkasan Catatan</th>
                            <th width="15%" class="kolom-aksi text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporan as $index => $row)
                        <tr>
                            <td class="text-center align-middle">{{ $index + 1 }}</td>

                            {{-- WAKTU & PETUGAS --}}
                            <td class="align-middle">
                                <span class="font-weight-bold">{{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y') }}</span><br>
                                <small class="no-print text-muted">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }} WIB</small>
                                <div class="small mt-1">{{ $row->pegawai->nama ?? 'Unknown' }}</div>
                            </td>

                            {{-- NAMA ASET (KLIK UNTUK MODAL DETAIL HASIL) --}}
                            <td class="align-middle">
                                <span class="btn-detail-checklist" 
                                      data-toggle="modal" 
                                      data-target="#detailChecklistModal"
                                      {{-- DATA UNTUK MODAL --}}
                                      data-nama="{{ $row->sarpras->nama_aset ?? '-' }}"
                                      data-lokasi="{{ $row->sarpras->lokasi ?? '-' }}"
                                      data-waktu="{{ \Carbon\Carbon::parse($row->created_at)->format('d F Y, H:i') }} WIB"
                                      data-petugas="{{ $row->pegawai->nama ?? '-' }}"
                                      data-kondisi="{{ !empty($row->keterangan_umum) ? 'Ada Catatan' : 'Bagus / Normal' }}"
                                      data-catatan="{{ $row->keterangan_umum ?? 'Tidak ada catatan khusus.' }}"
                                      data-foto="{{ $row->foto_bukti ? asset('storage/'.$row->foto_bukti) : '' }}"
                                      title="Klik untuk lihat detail hasil cek">
                                    {{ $row->sarpras->nama_aset ?? '-' }}
                                </span>
                                <br>
                                <small class="no-print badge badge-light border">{{ $row->sarpras->kode_qr ?? '-' }}</small>
                            </td>

                            {{-- RINGKASAN CATATAN --}}
                            <td class="align-middle">
                                @if(!empty($row->keterangan_umum))
                                    <div class="alert alert-warning p-1 mb-0 small no-print">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ Str::limit($row->keterangan_umum, 50) }}
                                    </div>
                                    <div class="d-none d-print-block font-italic text-danger small" style="color: black !important;">
                                        Catatan: "{{ $row->keterangan_umum }}"
                                    </div>
                                @else
                                    <span class="badge badge-success no-print">Normal</span>
                                    <span class="d-none d-print-block">Baik</span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center align-middle kolom-aksi">
                                <a href="{{ route('checklist.edit', $row->id) }}" class="btn btn-warning btn-sm mb-2 btn-block">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form action="{{ route('checklist.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-block">
                                        <i class="fas fa-trash-alt mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center p-5 text-muted">Tidak ada data checklist ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 5. TANDA TANGAN --}}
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
{{-- 6. MODAL DETAIL HASIL CHECKLIST (GABUNGAN INFO & FOTO)               --}}
{{-- ==================================================================== --}}
<div class="modal fade" id="detailChecklistModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> {{-- Ukuran Besar (LG) --}}
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-clipboard-check mr-2"></i>Detail Hasil Pengecekan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    {{-- Sisi Kiri: Informasi Teks --}}
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-primary mb-3">Informasi Aset & Petugas</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td class="text-muted" width="35%">Nama Aset</td><td class="font-weight-bold" id="mNama"></td></tr>
                            <tr><td class="text-muted">Lokasi</td><td id="mLokasi"></td></tr>
                            <tr><td class="text-muted">Waktu Cek</td><td id="mWaktu"></td></tr>
                            <tr><td class="text-muted">Petugas</td><td id="mPetugas"></td></tr>
                        </table>

                        <hr>
                        <h6 class="font-weight-bold text-primary mb-3">Hasil Pengecekan</h6>
                        <div class="form-group">
                            <label class="small text-muted mb-0">Status Kondisi:</label>
                            <div id="mKondisi" class="h5 font-weight-bold"></div>
                        </div>
                        <div class="form-group">
                            <label class="small text-muted mb-0">Catatan / Keterangan:</label>
                            <div id="mCatatan" class="p-2 bg-light border rounded text-dark" style="min-height: 50px;"></div>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Foto Bukti --}}
                    <div class="col-md-6 text-center border-left">
                        <h6 class="font-weight-bold text-primary mb-3">Bukti Foto</h6>
                        <div id="fotoWrapper">
                            <img id="mFoto" src="" class="img-fluid rounded shadow-sm mb-2" alt="Foto Bukti" style="max-height: 300px;">
                            <br><small class="text-muted">Klik kanan gambar untuk simpan.</small>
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
        // Script untuk mengisi data ke dalam Modal Detail Checklist
        $('#detailChecklistModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var modal = $(this);

            // 1. Isi Data Teks
            modal.find('#mNama').text(button.data('nama'));
            modal.find('#mLokasi').text(button.data('lokasi'));
            modal.find('#mWaktu').text(button.data('waktu'));
            modal.find('#mPetugas').text(button.data('petugas'));
            modal.find('#mCatatan').text(button.data('catatan'));

            // 2. Styling Kondisi (Warna Merah/Hijau)
            var kondisiText = button.data('kondisi');
            var kondisiElem = modal.find('#mKondisi');
            kondisiElem.text(kondisiText);
            
            if(kondisiText.includes('Catatan')) {
                kondisiElem.removeClass('text-success').addClass('text-danger');
            } else {
                kondisiElem.removeClass('text-danger').addClass('text-success');
            }

            // 3. Logika Foto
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