@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Laporan Aset Tanah & Gedung</h4>
            <p class="text-secondary mb-0" style="font-size: 0.9rem;">Daftar aset berdasarkan PCM</p>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print me-2"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4" id="print-area">
            
            <div class="title-laporan">
                DAFTAR TANAH MILIK DAN TANAH WAKAF PERSYARIKATAN MUHAMMADIYAH<br>
                DILINGKUNGAN MUHAMMADIYAH KOTA METRO<br>
                TAHUN {{ date('Y') }}
            </div>

            <table class="laporan-table">
                <thead>
                    <tr>
                        <th width="3%">No</th>
                        <th width="15%">Lokasi Tanah</th>
                        <th width="7%">Luas M2</th>
                        <th width="12%">Status Tanah</th>
                        <th width="12%">Atas Nama</th>
                        <th width="10%">Jenis Tanah</th>
                        <th width="10%">Penggunaan</th>
                        <th width="8%">L. Bangunan</th>
                        <th width="8%">Pengelola</th>
                        <th width="8%">Tempat Arsip Asli</th>
                        <th width="7%">PDM</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach($pcms as $pcm)
                        @php 
                            $totalLuasPcm = $pcm->tanahs->sum('luas_m2'); 
                            $grandTotal += $totalLuasPcm;
                        @endphp
                        
                        <!-- Header Baris PCM -->
                        <tr class="bg-pcm">
                            <td></td>
                            <td>{{ $pcm->nama_pcm }}</td>
                            <td class="text-right">{{ number_format($totalLuasPcm, 0, ',', '.') }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        
                        <!-- Data Tanah per PCM -->
                        @foreach($pcm->tanahs as $index => $tanah)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $tanah->lokasi_tanah }}</td>
                            <td class="text-right">{{ number_format($tanah->luas_m2, 0, ',', '.') }}</td>
                            <td>{{ $tanah->status_tanah }}</td>
                            <td>{{ $tanah->atas_nama }}</td>
                            <td>{{ $tanah->jenis_tanah }}</td>
                            <td>{{ $tanah->penggunaan }}</td>
                            <td>-</td>
                            <td>{{ $tanah->pengelola }}</td>
                            <td>{{ $tanah->tempat_arsip_asli }}</td>
                            <td>PDM Kota Metro</td>
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-right" style="background-color: transparent;">TOTAL LUAS (M2)</th>
                        <th class="text-right" style="background-color: transparent;">{{ number_format($grandTotal, 0, ',', '.') }}</th>
                        <th colspan="8" style="background-color: transparent;"></th>
                    </tr>
                </tfoot>
            </table>

            <div class="title-laporan" style="margin-top: 50px;">
                DAFTAR GEDUNG MILIK DAN GEDUNG WAKAF PERSYARIKATAN MUHAMMADIYAH<br>
                DILINGKUNGAN MUHAMMADIYAH KOTA METRO<br>
                TAHUN {{ date('Y') }}
            </div>

            <table class="laporan-table">
                <thead>
                    <tr>
                        <th width="3%">No</th>
                        <th width="15%">Nama Gedung</th>
                        <th width="15%">Lokasi Gedung</th>
                        <th width="7%">Luas M2</th>
                        <th width="8%">Tahun Dibangun</th>
                        <th width="12%">Kondisi</th>
                        <th width="10%">Penggunaan</th>
                        <th width="10%">Pengelola</th>
                        <th width="10%">Status Berkas</th>
                        <th width="10%">Berkas Pendukung</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotalGedung = 0; @endphp
                    @foreach($pcms as $pcm)
                        @php 
                            $totalLuasGedungPcm = $pcm->gedungs->sum('luas_m2'); 
                            $grandTotalGedung += $totalLuasGedungPcm;
                        @endphp
                        
                        <tr class="bg-pcm">
                            <td></td>
                            <td>{{ $pcm->nama_pcm }}</td>
                            <td></td>
                            <td class="text-right">{{ number_format($totalLuasGedungPcm, 0, ',', '.') }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        
                        @foreach($pcm->gedungs as $index => $gedung)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $gedung->nama_gedung }}</td>
                            <td>{{ $gedung->lokasi_gedung }}</td>
                            <td class="text-right">{{ number_format($gedung->luas_m2, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $gedung->tahun_dibangun }}</td>
                            <td>{{ $gedung->kondisi }}</td>
                            <td>{{ $gedung->penggunaan }}</td>
                            <td>{{ $gedung->pengelola }}</td>
                            <td>{{ $gedung->status_berkas ?? '-' }}</td>
                            <td>
                                @if($gedung->berkas_pendukung)
                                    Ada
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right" style="background-color: transparent;">TOTAL LUAS GEDUNG (M2)</th>
                        <th class="text-right" style="background-color: transparent;">{{ number_format($grandTotalGedung, 0, ',', '.') }}</th>
                        <th colspan="6" style="background-color: transparent;"></th>
                    </tr>
                </tfoot>
            </table>
            
            <div style="margin-top: 20px; font-size: 0.85rem; font-family: Arial, sans-serif;">
                <p style="margin-bottom: 5px;">keterangan :</p>
                <ol style="margin-top: 0; padding-left: 20px;">
                    <li>Data ditarik secara otomatis dari sistem.</li>
                    <li>Berkas arsip fisik dapat dikonfirmasi ke PDM/PCM masing-masing.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling khusus untuk laporan (tabel ala excel) */
    .title-laporan {
        text-align: center;
        font-weight: bold;
        font-size: 1.2rem;
        margin-bottom: 25px;
        line-height: 1.4;
        font-family: 'Times New Roman', Times, serif;
    }
    
    .laporan-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.75rem;
        font-family: Arial, sans-serif;
        color: #000;
    }
    
    .laporan-table th, .laporan-table td {
        border: 1px solid #000;
        padding: 5px 4px;
        vertical-align: middle;
        word-wrap: break-word;
    }
    
    .laporan-table thead th {
        background-color: #FFFF00 !important;
        text-align: center;
        font-weight: bold;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .bg-pcm {
        background-color: #92D050 !important;
        font-weight: bold;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .text-center { text-align: center; }
    .text-right { text-align: right; }

    /* Media query untuk print */
    @media print {
        body * {
            visibility: hidden;
        }
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 0;
        }
        /* Hilangkan shadow / border card bawaan saat di print */
        .card {
            border: none;
            box-shadow: none !important;
        }
        @page {
            size: landscape;
            margin: 10mm;
        }
    }
</style>
@endsection
