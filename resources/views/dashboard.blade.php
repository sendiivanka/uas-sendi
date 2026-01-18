@extends('layouts.dashboard')

@section('content')

{{-- HEADER STATUS BAR --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-white"><i class="bi bi-activity me-2"></i>DASHBOARD MONITORING</h4>
        <p class="dashboard-subtitle">Sistem Informasi Korban Bencana Gempa Bumi — Prov. Sumatera Utara</p>    </div>
    <div class="d-flex align-items-center">
        <span class="live-indicator"></span>
        <span class="text-white fw-bold me-3">LIVE DATA STREAM</span>
        <span class="badge badge-danger">SIAGA 1</span>
    </div>
</div>

{{-- STAT WIDGETS (Sesuai style .stat-card) --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon text-primary">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div class="stat-info">
                <h3>1</h3>
                <p>Wilayah Terdampak</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-icon text-success">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>Korban Selamat</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="stat-icon text-warning">
                <i class="bi bi-bandaid-fill"></i>
            </div>
            <div class="stat-info">
                <h3>1</h3>
                <p>Korban Luka</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card danger">
            <div class="stat-icon text-danger">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <div class="stat-info">
                <h3>0</h3>
                <p>Korban Meninggal</p>
            </div>
        </div>
    </div>
</div>

{{-- MAIN MONITORING AREA --}}
<div class="row mb-4">
    {{-- PETA DIGITAL --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <span><i class="bi bi-map-fill me-2"></i>PETA SEBARAN DAMPAK</span>
                <span class="badge badge-warning">Updated: Just Now</span>
            </div>
            <div class="card-body p-0">
                <div id="map" style="height: 400px; width: 100%; background: #0f172a;"></div>
            </div>
        </div>
    </div>

    {{-- DETAIL GEMPA UTAMA --}}
    <div class="col-lg-4">
        <div class="card card-alert h-100">
            <div class="card-header text-danger">
                <span><i class="bi bi-broadcast me-2"></i>PARAMETER GEMPA</span>
                <i class="bi bi-wifi fs-5 blink"></i>
            </div>
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h6 class="text-muted text-uppercase letter-spacing-2">Magnitudo</h6>
                <div class="magnitude-val text-white display-3 mb-3" style="text-shadow: 0 0 20px rgba(239,68,68,0.6);">
                    6.2 <span class="fs-4">SR</span>
                </div>
                
                <hr style="border-color: rgba(255,255,255,0.1);">

                <div class="row mt-3 text-start">
                    <div class="col-6 mb-3">
                        <small class="text-muted d-block">KEDALAMAN</small>
                        <span class="fs-5 text-white font-monospace">10 KM</span>
                    </div>
                    <div class="col-6 mb-3">
                        <small class="text-muted d-block">WAKTU (WIB)</small>
                        <span class="fs-5 text-white font-monospace">08:15:00</span>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">KOORDINAT</small>
                        <span class="fs-6 text-warning font-monospace">3.5° LU - 98.6° BT</span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button class="btn btn-danger w-100 py-2">
                        <i class="bi bi-bell-fill me-2"></i>BROADCAST PERINGATAN
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- LOG INFORMASI & KERUSAKAN --}}
<div class="row">
    {{-- TIMELINE LOG --}}
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <span><i class="bi bi-clock-history me-2"></i>TIMELINE KEJADIAN</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Kejadian</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="font-monospace text-primary">20:30</td>
                                <td>Gempa susulan terdeteksi (4.1 SR)</td>
                                <td><span class="badge badge-warning">Waspada</span></td>
                            </tr>
                            <tr>
                                <td class="font-monospace text-success">18:45</td>
                                <td>Evakuasi tahap 1 selesai</td>
                                <td><span class="badge badge-success">Aman</span></td>
                            </tr>
                            <tr>
                                <td class="font-monospace text-muted">14:00</td>
                                <td>Pendirian Posko Darurat Utama</td>
                                <td><span class="badge badge-primary">Logistik</span></td>
                            </tr>
                            <tr>
                                <td class="font-monospace text-muted">11:30</td>
                                <td>Tim SAR Gabungan tiba di lokasi</td>
                                <td><span class="badge badge-primary">Rescue</span></td>
                            </tr>
                            <tr>
                                <td class="font-monospace text-danger">08:15</td>
                                <td>GEMPA UTAMA (Mainshock)</td>
                                <td><span class="badge badge-danger">Kritis</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- INFRASTRUCTURE DAMAGE --}}
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <span><i class="bi bi-building-exclamation me-2"></i>LAPORAN KERUSAKAN</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 border rounded border-secondary bg-dark bg-opacity-25">
                            <small class="text-muted d-block mb-1">RUSAK BERAT</small>
                            <div class="d-flex align-items-end justify-content-between">
                                <h2 class="mb-0 text-danger fw-bold">52</h2>
                                <i class="bi bi-house-x text-danger fs-3"></i>
                            </div>
                            <small class="text-white">Unit Rumah</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded border-secondary bg-dark bg-opacity-25">
                            <small class="text-muted d-block mb-1">RUSAK SEDANG</small>
                            <div class="d-flex align-items-end justify-content-between">
                                <h2 class="mb-0 text-warning fw-bold">127</h2>
                                <i class="bi bi-house-exclamation text-warning fs-3"></i>
                            </div>
                            <small class="text-white">Unit Rumah</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded border-secondary bg-dark bg-opacity-25">
                            <small class="text-muted d-block mb-1">FASUM</small>
                            <div class="d-flex align-items-end justify-content-between">
                                <h2 class="mb-0 text-white fw-bold">8</h2>
                                <i class="bi bi-hospital text-white fs-3"></i>
                            </div>
                            <small class="text-white">Sekolah/RS</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded border-secondary bg-dark bg-opacity-25">
                            <small class="text-muted d-block mb-1">INFRASTRUKTUR</small>
                            <div class="d-flex align-items-end justify-content-between">
                                <h2 class="mb-0 text-white fw-bold">4</h2>
                                <i class="bi bi-bridge text-white fs-3"></i>
                            </div>
                            <small class="text-white">Jembatan/Jalan</small>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h6 class="text-primary fw-bold mb-2">Status Penanganan:</h6>
                    <div class="progress" style="height: 10px; background-color: rgba(255,255,255,0.1);">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 65%;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-muted">Evakuasi</small>
                        <small class="text-success fw-bold">65% Complete</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Inisialisasi Peta
    // Style peta dibuat gelap (Dark Mode) menggunakan CartoDB Dark Matter tiles
    var map = L.map('map').setView([3.5952, 98.6722], 9);
    
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    // Custom Pulse Icon untuk Gempa
    var pulseIcon = L.divIcon({
        className: 'css-icon',
        html: '<div class="live-indicator" style="width: 20px; height: 20px;"></div>',
        iconSize: [22, 22]
    });

    // Marker Gempa - Sumatera Utara
    L.marker([3.5952, 98.6722], {icon: pulseIcon}).addTo(map)
        .bindPopup("<div style='color:black'><b>PUSAT GEMPA (MEDAN)</b><br>6.2 SR - Kedalaman 10KM</div>")
        .openPopup();
        
    // Lingkaran radius dampak
    L.circle([3.5952, 98.6722], {
        color: '#ef4444',
        fillColor: '#ef4444',
        fillOpacity: 0.2,
        radius: 15000
    }).addTo(map);

    L.marker([3.4516, 98.9167]).addTo(map).bindPopup("<div style='color:black'><b>Binjai</b><br>Kerusakan Sedang</div>");
    L.marker([3.8004, 98.8753]).addTo(map).bindPopup("<div style='color:black'><b>Deli Serdang</b><br>Kerusakan Ringan</div>");
</script>
@endpush