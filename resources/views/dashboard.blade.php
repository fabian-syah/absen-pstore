@extends('layout.master')

@section('title')
    Dashboard
@endsection

@push('styles')
    <style>
        /* Override Section Icons */
        .section-icon {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%) !important;
            color: white !important;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3) !important;
        }

        /* DOCUMENT WARNING POPUP STYLES */
        /* ============================================ */
        .document-warning-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fadeInOverlay 0.3s ease;
        }

        @keyframes fadeInOverlay {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .document-warning-modal {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px;
            max-width: 480px;
            width: 100%;
            position: relative;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            animation: slideInModal 0.4s ease;
        }

        @keyframes slideInModal {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .document-warning-close {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 36px;
            height: 36px;
            border: none;
            background: #f1f1f1;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #333;
            transition: all 0.2s ease;
        }

        .document-warning-close:hover {
            background: #e0e0e0;
            transform: rotate(90deg);
        }

        .document-warning-icon {
            text-align: center;
            margin-bottom: 15px;
        }

        .document-warning-icon i {
            font-size: 64px;
            color: #dc3545;
            animation: pulse-warning 2s infinite;
        }

        @keyframes pulse-warning {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .document-warning-title {
            text-align: center;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .document-warning-content {
            color: #444;
            line-height: 1.6;
        }

        .document-warning-content p {
            text-align: center;
            font-size: 15px;
        }

        .document-warning-list {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
            background: #fff5f5;
            border: 1px solid #ffcccc;
            border-radius: 10px;
            padding: 15px 20px;
        }

        .document-warning-list li {
            padding: 8px 0;
            font-size: 14px;
            display: flex;
            align-items: center;
        }

        .document-warning-list li+li {
            border-top: 1px dashed #ffcccc;
        }

        .document-warning-alert {
            background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
            color: #fff;
            padding: 15px 18px;
            border-radius: 10px;
            font-size: 13px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.5;
        }

        .document-warning-alert i {
            font-size: 20px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .document-warning-alert .text-danger {
            color: #FFD700 !important;
            font-weight: bold;
        }

        /* TEAM CALENDAR STYLES (ENHANCED AESTHETICS) */
        .calendar-container {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .calendar-header {
            padding: 25px 30px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-bottom: 1px solid #e2e8f0;
        }

        .calendar-matrix-wrapper {
            max-height: 600px;
            overflow: auto;
            position: relative;
            background: #f8fafc;
            padding: 15px;
        }

        .calendar-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0; /* Remove gap so sticky background works flawlessly */
            table-layout: fixed;
            background: #ffffff;
        }

        .calendar-table th, .calendar-table td {
            width: 48px;
            min-width: 48px;
            height: 48px;
            text-align: center;
            vertical-align: middle;
            font-size: 13px;
            padding: 3px; /* Creates the gap effect internally */
            border: none;
            background: #ffffff; /* Solid background prevents scroll overlap */
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #f1f5f9;
        }

        .calendar-table th {
            background: #ffffff;
            font-weight: 700;
            color: #475569;
            position: sticky;
            top: 0;
            z-index: 40; /* High z-index for header */
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .calendar-table .user-col {
            width: 220px;
            min-width: 220px;
            text-align: left;
            padding: 0 20px;
            position: sticky;
            left: 0;
            background: #ffffff;
            z-index: 30; /* Sticky left column */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 600;
            color: #1e293b;
            font-size: 12px;
            box-shadow: 4px 0 6px -1px rgba(0,0,0,0.05);
        }

        .calendar-table th.user-col {
            z-index: 50; /* Top-left corner needs highest z-index */
            background: #ffffff;
        }

        .status-cell {
            width: 100%;
            height: 100%;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            color: white;
            font-weight: 800;
            position: relative;
            font-size: 14px;
            border-radius: 12px;
            background-color: #f1f5f9;
            color: transparent; /* Hide text by default for clean look, show color only */
        }

        .status-cell:not(.empty) {
            color: white;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.2);
        }

        .calendar-table td.weekend-day .status-cell.empty {
            background-color: #fee2e2; /* light red for weekend */
            opacity: 0.7;
        }

        .status-cell:hover {
            transform: scale(1.15) translateY(-2px);
            z-index: 20;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        }

        /* Modern Gradient Colors for Statuses & Legends */
        .status-cell.present, .legend-color.present { background: linear-gradient(135deg, #10b981 0%, #059669 100%); } /* Emerald */
        .status-cell.out, .legend-color.out { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); } /* Blue */
        .status-cell.leave, .legend-color.leave { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); } /* Amber */
        .status-cell.permit, .legend-color.permit { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); } /* Orange */
        .status-cell.wfh, .legend-color.wfh { background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%); } /* Purple */
        .status-cell.sick, .legend-color.sick { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); } /* Red */
        .status-cell.off, .legend-color.off { background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%); } /* Slate */
        .status-cell.telat, .legend-color.telat { background: linear-gradient(135deg, #e11d48 0%, #be123c 100%); box-shadow: 0 0 0 2px #fff inset; } /* Rose */
        .status-cell.alpha, .legend-color.alpha { background: linear-gradient(135deg, #334155 0%, #0f172a 100%); } /* Slate Dark */
        .js-koreksi-cell { cursor: pointer !important; }
        .js-koreksi-cell:hover { outline: 2px solid #0dcaf0; outline-offset: 1px; }

        .calendar-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 30px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            justify-content: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            padding: 6px 12px;
            border-radius: 20px;
            background: #f8fafc;
            transition: all 0.2s;
        }
        
        .legend-item:hover {
            background: #f1f5f9;
            transform: translateY(-1px);
        }

        .legend-color {
            width: 14px;
            height: 14px;
            border-radius: 4px;
            margin-right: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Modal Stacking & Backdrop Fix */
        .modal {
            z-index: 1065 !important;
        }
        .modal .modal-dialog {
            z-index: 1066 !important;
            position: relative;
        }
        #modalKoreksiDashboard {
            z-index: 1065 !important;
        }
        #modalKoreksiDashboard .modal-dialog {
            z-index: 1066 !important;
            max-width: 500px;
        }
        body.modal-open .modal-backdrop,
        .modal-backdrop {
            z-index: 1055 !important;
        }

        /* Responsive Floating Tooltip for Status Cells */
        #calFloatingTooltip {
            position: fixed;
            display: none;
            padding: 7px 14px;
            background: rgba(15, 23, 42, 0.95);
            color: #ffffff;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            z-index: 99999;
            pointer-events: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(6px);
            max-width: 250px;
            text-align: center;
            line-height: 1.35;
            transition: opacity 0.12s ease-out;
            opacity: 0;
            border: 1px solid rgba(255,255,255,0.1);
        }
    </style>
@endpush

@section('heading')
    Dashboard
@endsection

@section('content')
    {{-- Greeting Header Bar (Desktop Only) --}}
    <div class="d-none d-lg-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <span class="text-muted small d-block mb-1" id="greeting-text">Selamat Datang,</span>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h3 class="fw-bold mb-0 text-dark">{{ Auth::user()->name }}!</h3>
                @if(Auth::user()->personality)
                    @php $p = Auth::user()->personality; @endphp
                    <span class="badge d-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-pill shadow-sm" 
                          style="background-color: {{ $p['bg_color'] }}; color: {{ $p['text_color'] }}; border: 1.5px solid {{ $p['color'] }}; font-size: 0.82rem; font-weight: 700;" 
                          title="Kepribadian: {{ $p['full'] }} ({{ $p['description'] }})">
                        <i class="mdi {{ $p['icon'] }}" style="color: {{ $p['color'] }}; font-size: 14px;"></i>
                        <span>{{ $p['full'] }}</span>
                    </span>
                @endif
            </div>
        </div>
        @if(in_array(Auth::user()->role, ['audit', 'admin']))
            <div class="text-end d-none d-md-block">
                <a href="{{ route('test.notification') }}" class="btn btn-sm btn-info text-white shadow-sm" style="border-radius: 8px;">
                    <i class="mdi mdi-bell-ring me-1"></i> Test Notif
                </a>
            </div>
        @endif
    </div>

    {{-- RANK CARD PREMIUM - HIDDEN PER USER REQUEST
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <div class="d-flex align-items-center mb-3">
                                 @php 
                                    $rank = Auth::user()->calculateRank(); 
                                    $progress = Auth::user()->getRankProgress();
                                    $isDarkText = in_array($rank['level'], [5, 7, 8, 12, 14, 16, 19]);
                                    $isEternal = $rank['level'] == 20;
                                @endphp
                            <h2 class="fw-bold mb-3" style="font-size: 2.5rem; letter-spacing: -1px; display: none;">
                                @if(isset($rank))
                                    <span class="rank-name-premium" style="color: {{ $rank['color'] }};">{{ $rank['name'] }}</span>
                                @endif
                            </h2>
                            <h2 class="text-white fw-bold mb-3" style="font-size: 3rem; line-height: 1.1;">
                                Selamat Datang, <br>
                                <span class="text-warning">{{ explode(' ', Auth::user()->name)[0] }}!</span>
                            </h2>
                            
                            <div class="mt-4">
                                <div class="d-flex justify-content-between align-items-end mb-2">
                                    <span class="text-white fw-bold" style="font-size: 14px;">Rank Progress</span>
                                    <span class="text-white opacity-75 fw-bold" style="font-size: 14px;">{{ number_format(Auth::user()->xp) }} / {{ number_format($rank['min_xp'] + ($isEternal ? 0 : 5000)) }} XP ({{ Auth::user()->getRankProgress() }}%)</span>
                                </div>
                                <div class="progress" style="height: 12px; background-color: rgba(255,255,255,0.1); border-radius: 20px; border: 1px solid rgba(255,255,255,0.05);">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" 
                                         style="width: {{ Auth::user()->getRankProgress() }}%; background-color: {{ $rank['color'] }}; box-shadow: 0 0 15px {{ $rank['color'] }}88;" 
                                         aria-valuenow="{{ Auth::user()->getRankProgress() }}" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 d-none d-md-block text-end">
                            <div class="xp-visual d-inline-block p-4 rounded-4 bg-white bg-opacity-5 border border-white border-opacity-10">
                                <h1 class="text-white fw-black mb-0" style="font-size: 3.5rem; line-height: 1;">{{ number_format(Auth::user()->xp) }}</h1>
                                <p class="text-white text-uppercase fw-bold opacity-50 mb-0" style="letter-spacing: 2px;">Total Experience</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3">
            <i class="mdi mdi-check-circle-outline me-2 fs-5 align-middle"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3">
            <i class="mdi mdi-alert-circle-outline me-2 fs-5 align-middle"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="mb-4 mt-4 pt-2 pt-lg-0 animate-enter" style="animation-delay: 0.05s;">
        {{-- Sapaan Khusus Mobile (Karena di desktop sudah ada di Top Navbar) --}}
        <div class="d-block d-lg-none mb-2">
            <span class="text-muted small d-block mb-1 greeting-text-mobile">Selamat Datang,</span>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h3 class="fw-bold mb-0 text-dark">{{ Auth::user()->name }}!</h3>
                @if(Auth::user()->personality)
                    @php $p = Auth::user()->personality; @endphp
                    <span class="badge d-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-pill shadow-sm text-wrap text-start" 
                          style="background-color: {{ $p['bg_color'] }}; color: {{ $p['text_color'] }}; border: 1.5px solid {{ $p['color'] }}; font-size: 0.75rem; font-weight: 700; max-width: 100%;"
                          title="Kepribadian: {{ $p['full'] }} ({{ $p['description'] }})">
                        <i class="mdi {{ $p['icon'] }} flex-shrink-0" style="color: {{ $p['color'] }}; font-size: 13px;"></i>
                        <span>{{ $p['full'] }}</span>
                    </span>
                @endif
            </div>
        </div>

        {{-- Quick Search Bar khusus Mobile Dashboard (Admin, Audit, Leader, Admin Gaji) --}}
        @if (in_array(auth()->user()->role, ['admin', 'audit', 'leader', 'admin_gaji']))
            <div class="d-block d-md-none mb-3">
                <button type="button" class="btn btn-sm w-100 d-flex align-items-center justify-content-between text-start p-2.5 bg-white border rounded-3 shadow-none"
                    style="border-color: #e2e8f0 !important;"
                    onclick="if(typeof window.openMobileSearch === 'function') window.openMobileSearch();"
                    aria-label="Cari user atau data">
                    <span class="d-flex align-items-center gap-2 text-muted" style="font-size: 13px;">
                        <i class="mdi mdi-magnify text-slate-400" style="font-size: 18px;"></i>
                        <span>Cari user / data...</span>
                    </span>
                    <span class="badge bg-slate-100 text-slate-600 rounded-pill px-2.5 py-1" style="font-size: 10px; font-weight: 600;">Cari</span>
                </button>
            </div>
        @endif

        @if(isset($attendancePercentageMonth))
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="badge {{ $attendancePercentageMonth == 100 ? 'bg-success' : 'bg-danger' }} text-white px-3 py-2 rounded-pill shadow-sm" title="Periode: {{ $attendancePeriodMonthLabel }}">
                    <i class="mdi mdi-calendar-month me-1" style="font-size: 14px;"></i> 
                    <span style="font-size: 13px;">Bulan Ini: <strong>{{ $attendancePercentageMonth }}%</strong></span>
                </div>
                <div class="badge {{ $attendancePercentageYear == 100 ? 'bg-primary' : 'bg-warning text-dark' }} px-3 py-2 rounded-pill shadow-sm">
                    <i class="mdi mdi-calendar-star me-1" style="font-size: 14px;"></i> 
                    <span style="font-size: 13px;">Tahun Ini: <strong>{{ $attendancePercentageYear }}%</strong></span>
                </div>
            </div>
            @if(count($alphaDatesMonth) > 0)
                <div class="mt-2" style="line-height: 1.2;">
                    <small class="text-danger fw-bold" style="font-size: 11px;">
                        <i class="mdi mdi-alert-circle-outline"></i> Bulan ini Alpha pada: {{ implode(', ', $alphaDatesMonth) }}
                    </small>
                </div>
            @endif
        @endif
    </div>

    {{-- ======================================================================= --}}
    {{-- BANNER: AKTIFKAN NOTIFIKASI --}}
    {{-- ======================================================================= --}}
    <div class="row mb-3 animate-enter" style="animation-delay: 0.05s; display: none;" id="notif-permission-banner">
        <div class="col-12">
            <div class="alert border-0 shadow-sm d-flex align-items-center position-relative"
                style="background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); border-radius: 14px; padding: 16px 20px;">
                <button type="button" class="btn-close btn-close-white position-absolute"
                    style="top: 12px; right: 12px; opacity: 0.7; font-size: 10px;" onclick="dismissNotifBanner()" aria-label="Close"></button>
                <div class="me-3 d-none d-sm-block">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px;">
                        <i class="mdi mdi-bell-ring text-white" style="font-size: 24px;"></i>
                    </div>
                </div>
                <div class="flex-grow-1 pe-4">
                    <h6 class="text-white fw-bold mb-1">
                        <i class="mdi mdi-bell-ring d-sm-none me-1"></i>Aktifkan Notifikasi
                    </h6>
                    <p class="text-white mb-0" style="opacity: 0.9; font-size: 13px;" id="notif-banner-text">
                        Dapatkan pemberitahuan langsung saat absensi disetujui, ditolak, atau ada info penting lainnya.
                    </p>
                </div>
                <button class="btn btn-light btn-sm fw-bold rounded-pill px-3 shadow-sm flex-shrink-0" id="btnAktifkanNotif" onclick="requestNotifPermission()">
                    <i class="mdi mdi-bell-check me-1"></i> Aktifkan
                </button>
            </div>
        </div>
    </div>
    <script>
        (function() {
            if (!('Notification' in window) || !('serviceWorker' in navigator)) return;
            var banner = document.getElementById('notif-permission-banner');
            var dismissed = localStorage.getItem('notif_banner_dismissed');

            if (Notification.permission === 'default' && !dismissed) {
                banner.style.display = '';
            } else if (Notification.permission === 'denied' && !dismissed) {
                document.getElementById('notif-banner-text').textContent = 'Notifikasi diblokir. Silakan buka pengaturan browser Anda dan izinkan notifikasi untuk absenps.com.';
                document.getElementById('btnAktifkanNotif').textContent = 'Buka Pengaturan';
                document.getElementById('btnAktifkanNotif').onclick = function() {
                    alert('Buka menu Settings/Pengaturan di browser Anda:\n\n• Chrome: Klik ikon gembok (🔒) di sebelah kiri URL → Notifikasi → Izinkan\n• Edge: Klik ikon gembok → Permissions → Notifications → Allow\n• Android: Tahan lama di tab browser → Site Settings → Notifications → Allow');
                };
                banner.style.display = '';
            }
        })();

        function requestNotifPermission() {
            Notification.requestPermission().then(function(permission) {
                if (permission === 'granted') {
                    document.getElementById('notif-permission-banner').style.display = 'none';
                    localStorage.setItem('notif_banner_dismissed', '1');
                    location.reload();
                } else if (permission === 'denied') {
                    document.getElementById('notif-banner-text').textContent = 'Notifikasi diblokir. Silakan buka pengaturan browser dan izinkan notifikasi untuk absenps.com.';
                    document.getElementById('btnAktifkanNotif').textContent = 'Buka Pengaturan';
                }
            });
        }

        function dismissNotifBanner() {
            document.getElementById('notif-permission-banner').style.display = 'none';
            localStorage.setItem('notif_banner_dismissed', '1');
        }
    </script>



    {{-- ======================================================================= --}}
    {{-- [NEW] KTP RESTRICTION WARNING / CONGRATS BANNER --}}
    {{-- ======================================================================= --}}
    @if(Auth::user()->ktp_congrats_until && Auth::user()->ktp_congrats_until > now())
        <div class="mb-4 mt-2">
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center mb-0" style="border-radius: 14px;">
                <i class="mdi mdi-check-decagram fs-2 me-3 text-success"></i>
                <div>
                    <h5 class="fw-bold mb-1 text-success">Selamat, Anda berhasil upload KTP!</h5>
                    <p class="mb-0 small">Terima kasih telah melengkapi data identitas Anda.</p>
                </div>
            </div>
        </div>
    @elseif(!Auth::user()->ktp_photo_path && Auth::user()->ktp_countdown_start_at)
        @php
            $daysPassed = now()->diffInDays(\Carbon\Carbon::parse(Auth::user()->ktp_countdown_start_at));
            $daysLeft = 7 - $daysPassed;
        @endphp
        <div class="mb-4 mt-2">
            <div class="alert {{ $daysLeft <= 0 ? 'alert-danger' : 'alert-warning' }} border-0 shadow-sm d-flex align-items-center mb-0" style="border-radius: 14px;">
                <i class="mdi {{ $daysLeft <= 0 ? 'mdi-close-octagon' : 'mdi-alert' }} fs-2 me-3"></i>
                <div>
                    @if($daysLeft <= 0)
                        <h5 class="fw-bold mb-1 text-danger">Akses Absensi Diblokir!</h5>
                        <p class="mb-0 small">Batas waktu 7 hari upload KTP telah habis. Silakan upload KTP sekarang, lalu hubungi Admin/Audit untuk membuka blokir absensi Anda.</p>
                    @else
                        <h5 class="fw-bold mb-1 text-warning">Peringatan Keras: Wajib Upload KTP</h5>
                        <p class="mb-0 small">Batas waktu upload KTP tersisa <strong>{{ $daysLeft }} Hari</strong> lagi. Jika melewati batas, absensi Anda (Mandiri & Scan) akan <strong>DIBLOKIR otomatis</strong>!</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================= --}}
    {{-- [NEW] BANNER KLAIM HADIAH SCANNER (Top 1 Only) --}}
    {{-- ======================================================================= --}}
    @if(isset($isScannerWinner) && $isScannerWinner && !$prizeClaimed)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-lg"
                    style="background: linear-gradient(135deg, #004d40 0%, #00796b 100%); border: 2px solid #00ff00;">
                    <div class="card-body py-4 px-4 text-white text-center">
                        <h2 class="fw-bold mb-2">🎁 HADIAH SCANNER TERBAIK!</h2>
                        <p class="lead mb-3">Selamat! Anda adalah <b>Top 1 Scanner</b> bulan lalu dengan
                            <b>{{ $totalLastMonthScans }} scan</b>.
                        </p>
                        <div class="p-3 bg-white bg-opacity-10 rounded-pill d-inline-block mb-3 px-5">
                            <h3 class="m-0 fw-bold text-warning">Rp 1.000 (E-Wallet)</h3>
                        </div>
                        <p class="small text-white-50 mb-3">Klik tombol di bawah sebelum akhir bulan atau hadiah akan hangus!
                        </p>
                        <button class="btn btn-warning btn-lg px-5 fw-bold rounded-pill shadow-lg" id="btnClaimPrize"
                            onclick="claimPrizeReward()">
                            <i class="mdi mdi-gift-outline me-2"></i> KLAIM HADIAH SEKARANG
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function claimPrizeReward() {
                const btn = document.getElementById('btnClaimPrize');
                if (!confirm('Klaim hadiah 1jt Anda sekarang? Admin akan segera memproses e-wallet Anda.')) return;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

                fetch("{{ route('leaderboard.claim-prize') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message);
                        location.reload();
                    })
                    .catch(err => {
                        alert('Gagal klaim, coba lagi nanti.');
                        btn.disabled = false;
                    });
            }
        </script>
    @endif

    {{-- ======================================================================= --}}
    {{-- BANNER SERTIFIKAT PENGHARGAAN (Jika User masuk Top 3) --}}
    {{-- ======================================================================= --}}
    @php
        $myCertificates = $myCertificates ?? collect();
    @endphp

    @if($myCertificates->isNotEmpty())
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <span style="font-size: 2.5rem;">🏆</span>
                                </div>
                                <div>
                                    <h5 class="mb-1 text-white fw-bold">Selamat! Anda Pemenang Absensi</h5>
                                    <p class="mb-0 text-white-50 small">
                                        @foreach($myCertificates as $cert)
                                            @php
                                                $rankEmoji = match ($cert->rank) {
                                                    1 => '🥇',
                                                    2 => '🥈',
                                                    3 => '🥉',
                                                    default => '🎖️'
                                                };
                                                $periodName = \Carbon\Carbon::create($cert->year, $cert->month, 1)->translatedFormat('F Y');
                                            @endphp
                                            <span class="badge me-1" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                                {{ $rankEmoji }} Juara {{ $cert->rank }} - {{ $periodName }}
                                            </span>
                                        @endforeach
                                    </p>
                                </div>
                            </div>
                            <div>
                                @php $latestCert = $myCertificates->first(); @endphp
                                <a href="{{ route('certificate.attendance', ['period' => \Carbon\Carbon::create($latestCert->year, $latestCert->month, 1)->format('F Y'), 'rank' => $latestCert->rank]) }}"
                                    class="btn btn-warning btn-sm fw-bold">
                                    <i class="mdi mdi-certificate me-1"></i> Lihat Sertifikat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================= --}}
    {{-- BAGIAN BARU: BIRTHDAY CELEBRATION (Hanya Muncul Jika H-30 atau Hari H) --}}
    {{-- ======================================================================= --}}
    @if (isset($birthdayData) && $birthdayData)
        <div class="row mb-4 animate-enter">
            <div class="col-12">
                <div class="card border-0 shadow-lg overflow-hidden birthday-card">
                    {{-- Animated Background Elements --}}
                    <div class="confetti-container"></div>
                    <div class="balloon b1"></div>
                    <div class="balloon b2"></div>
                    <div class="balloon b3"></div>

                    <div class="card-body position-relative z-index-1 py-4 px-4">
                        <div class="row align-items-center">
                            {{-- KIRI: PESAN --}}
                            <div class="col-md-7 text-white">
                                @if ($birthdayData['is_today'])
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge bg-warning text-dark fw-bold me-2 pulse-animation">
                                            <i class="mdi mdi-cake-variant me-1"></i> SPECIAL DAY
                                        </span>
                                        <h2 class="fw-bold mb-0 text-shadow-glam">HAPPY BIRTHDAY! 🎂</h2>
                                    </div>
                                    <p class="lead mb-1 text-white-50">
                                        Selamat Ulang Tahun yang ke-<strong>{{ $birthdayData['age_to_be'] }}</strong>,
                                        {{ Auth::user()->name }}!
                                    </p>
                                    <p class="small text-white-50 mb-0">Semoga panjang umur, sehat selalu, dan karir makin
                                        cemerlang di PStore!</p>
                                @else
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge bg-light text-primary fw-bold me-2">
                                            <i class="mdi mdi-calendar-star me-1"></i> UPCOMING
                                        </span>
                                        <h3 class="fw-bold mb-0 text-white">Counting Down to Your Day! 🎈</h3>
                                    </div>
                                    <p class="mb-0 text-white-50">
                                        Sebentar lagi kamu ulang tahun yang
                                        ke-<strong>{{ $birthdayData['age_to_be'] }}</strong>.
                                        Siapkan harapan terbaikmu!
                                    </p>
                                @endif
                            </div>

                            {{-- KANAN: COUNTDOWN TIMER --}}
                            <div class="col-md-5 mt-4 mt-md-0 text-center text-md-end">
                                @if (!$birthdayData['is_today'])
                                    <div class="d-flex justify-content-center justify-content-md-end gap-2" id="birthday-countdown">
                                        {{-- Hari --}}
                                        <div class="countdown-box glass-box">
                                            <span class="d-block fw-bold fs-3" id="cd-days">{{ $birthdayData['days_left'] }}</span>
                                            <small class="text-uppercase" style="font-size: 9px;">Hari</small>
                                        </div>
                                        {{-- Jam --}}
                                        <div class="countdown-box glass-box">
                                            <span class="d-block fw-bold fs-3" id="cd-hours">00</span>
                                            <small class="text-uppercase" style="font-size: 9px;">Jam</small>
                                        </div>
                                        {{-- Menit --}}
                                        <div class="countdown-box glass-box">
                                            <span class="d-block fw-bold fs-3" id="cd-minutes">00</span>
                                            <small class="text-uppercase" style="font-size: 9px;">Menit</small>
                                        </div>
                                        {{-- Detik --}}
                                        <div class="countdown-box glass-box">
                                            <span class="d-block fw-bold fs-3 text-warning" id="cd-seconds">00</span>
                                            <small class="text-uppercase" style="font-size: 9px;">Detik</small>
                                        </div>
                                    </div>
                                @else
                                    {{-- Jika Hari H --}}
                                    <div class="text-center">
                                        <button class="btn btn-light text-danger fw-bold shadow-lg pulse-animation"
                                            onclick="confettiEffect()">
                                            <i class="mdi mdi-party-popper me-2"></i> RAYAKAN SEKARANG!
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif




    {{-- BAGIAN BARU: ATTENDANCE WRAPPED (Desember Only) --}}
    @if (\Carbon\Carbon::now()->month == 12)
        <div class="row mb-4 animate-enter">
            <div class="col-12">
                <div class="card card-wrapped shadow-lg"
                    style="background: linear-gradient(135deg, #0b0e17 0%, #1c1330 60%, #2a1d05 100%) !important; border: 1.5px solid #ffc61a; border-radius: 18px; overflow: hidden; position: relative;">
                    {{-- Pixel Splash Corner Accent --}}
                    <div aria-hidden="true" style="position: absolute; top: 0; right: 0; width: 84px; height: 84px; pointer-events: none; opacity: 0.9;">
                        <span style="position:absolute;top:0;right:0;width:24px;height:24px;background:#ffc61a;"></span>
                        <span style="position:absolute;top:0;right:24px;width:24px;height:24px;background:#d2f801;"></span>
                        <span style="position:absolute;top:24px;right:0;width:24px;height:24px;background:#ff2e93;"></span>
                        <span style="position:absolute;top:24px;right:24px;width:24px;height:24px;background:#00e5ff;opacity:.85;"></span>
                        <span style="position:absolute;top:48px;right:0;width:24px;height:24px;background:#ffc61a;opacity:.7;"></span>
                    </div>
                    <div class="card-body p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 position-relative" style="z-index: 2;">
                        <div class="d-flex align-items-start align-items-sm-center gap-3">
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 52px; height: 52px; border-radius: 14px; background: rgba(255, 198, 26, 0.16); border: 1px solid rgba(255, 198, 26, 0.45);">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z" fill="#ffc61a"/>
                                    <path d="M19 3L19.8 5.2L22 6L19.8 6.8L19 9L18.2 6.8L16 6L18.2 5.2L19 3Z" fill="#d2f801"/>
                                </svg>
                            </div>
                            <div style="padding-right: 28px;">
                                <span class="badge mb-1" style="background: #ffc61a !important; color: #141000 !important; font-weight: 800; font-size: 10.5px; letter-spacing: 0.08em; padding: 4px 10px; border-radius: 99px;">
                                    EDISI {{ date('Y') }} SUDAH SIAP
                                </span>
                                <h4 class="fw-bold mb-1" style="color: #ffc61a !important; font-size: clamp(1.1rem, 2.5vw, 1.45rem); line-height: 1.25;">
                                    ✨ My Work Wrapped {{ date('Y') }} Kamu Sudah Siap!
                                </h4>
                                <p class="mb-0" style="color: rgba(255, 255, 255, 0.88) !important; font-size: 0.92rem; line-height: 1.45;">
                                    Lihat total hari kerja, rekor masuk pagi, album foto absen, soundtrack, dan persona kerjamu setahun penuh.
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('attendance.recap.2026') }}"
                            class="btn rounded-pill fw-bold shadow-sm hover-scale flex-shrink-0 w-100 w-md-auto d-inline-flex align-items-center justify-content-center gap-2 px-4 py-2"
                            style="background: linear-gradient(135deg, #ffe159, #ffb400) !important; color: #141000 !important; border: 0; font-size: 0.95rem; min-height: 44px;">
                            <i class="mdi mdi-play-circle" style="font-size: 20px; color: #141000 !important;"></i>
                            <span>Putar Wrapped {{ date('Y') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================= --}}
    {{-- MOTIVATIONAL QUOTE OF THE DAY --}}
    {{-- ======================================================================= --}}
    <div class="row mb-4 animate-enter" style="animation-delay: 0.15s">
        <div class="col-12">
            <div class="card border-0 shadow-lg overflow-hidden quote-card" id="quote-card"
                style="border-radius: 20px; min-height: 160px; position: relative;">
                {{-- Background Image Container --}}
                <div class="quote-bg-image" id="quote-bg-image"
                    style="position: absolute; inset: 0; background-size: cover; background-position: center; transition: opacity 0.5s ease;">
                </div>
                {{-- Dark Overlay for text readability --}}
                <div
                    style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.4) 100%);">
                </div>

                <div class="card-body py-4 px-4 position-relative" style="z-index: 2;">
                    <div class="row align-items-center">
                        <div class="col-lg-9">
                            <div class="d-flex align-items-start">
                                <div class="quote-icon me-3 d-none d-md-flex">
                                    <i class="mdi mdi-format-quote-open"></i>
                                </div>
                                <div>
                                    <p class="quote-text mb-2" id="motivational-quote"
                                        style="color: #ffffff !important; text-shadow: 2px 2px 4px rgba(0,0,0,0.9);">
                                        Memuat kutipan hari ini...
                                    </p>
                                    <p class="quote-author mb-0" id="quote-author"
                                        style="color: #ffffff !important; text-shadow: 1px 1px 3px rgba(0,0,0,0.9);">
                                        <span class="quote-dash" style="color: #ffffff !important;">—</span> <span
                                            id="author-name"
                                            style="color: #ffffff !important; text-shadow: 1px 1px 3px rgba(0,0,0,0.9);">Loading...</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 text-center text-lg-end mt-3 mt-lg-0">
                            <button class="btn btn-light btn-sm shadow-sm px-3 py-2" onclick="refreshQuote()"
                                style="border-radius: 50px;">
                                <i class="mdi mdi-refresh me-1"></i> Quote Baru
                            </button>
                            <p class="text-white-50 small mt-2 mb-0" style="font-size: 10px;">
                                <i class="mdi mdi-lightbulb-on-outline me-1"></i>Quote of the Day
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- CARD DOWNLOAD QR CODE PRIBADI --}}
    {{-- ======================================================================= --}}
    @if (Auth::user()->qr_code_value)
        <div class="row mb-4 animate-enter" style="animation-delay: 0.17s">
            <div class="col-12">
                <div class="card border-0 shadow-sm overflow-hidden"
                    style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); border-radius: 16px;">
                    <div class="card-body py-3 px-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3 d-none d-sm-flex align-items-center justify-content-center rounded-circle"
                                    style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); backdrop-filter: blur(5px);">
                                    <i class="mdi mdi-qrcode text-warning" style="font-size: 28px;"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1 text-white fw-bold">
                                        <i class="mdi mdi-qrcode-scan me-1 d-sm-none"></i>
                                        Download QR Code Kamu
                                    </h5>
                                    <p class="mb-0 text-white-50 small">
                                        Download QR dalam kualitas HD (PDF) — cocok buat gantungan kunci! 🔑
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('qrcode.download') }}" target="_blank"
                                class="btn btn-warning btn-sm fw-bold shadow-sm px-4 py-2" style="border-radius: 50px;">
                                <i class="mdi mdi-download me-1"></i> Download PDF
                            </a>
                        </div>
                    </div>
                </div>
    @endif

    {{-- ======================================================================= --}}
    {{-- RAPOR STATISTIK KARYAWAN (EVALUASI PERFORMA BULANAN) --}}
    {{-- ======================================================================= --}}
    {{-- ======================================================================= --}}
    {{-- RAPOR STATISTIK KARYAWAN (EVALUASI PERFORMA BULANAN) --}}
    {{-- ======================================================================= --}}
    <style>
        .rapor-container * {
            font-family: 'Inter', 'Segoe UI', Roboto, sans-serif !important;
        }
        .rapor-glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .rapor-glass-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
        }
        .rapor-header-text {
            color: #ffffff !important;
            letter-spacing: -0.025em !important;
        }
        .aesthetic-list-item {
            transition: all 0.3s ease;
            border: 1px solid transparent;
            border-bottom: 1px solid #f1f5f9;
        }
        .aesthetic-list-item:hover {
            background-color: #f8fafc !important;
            border-radius: 16px;
            border-color: #e2e8f0;
            transform: translateX(4px);
        }
        .icon-circle-bg {
            background: #f1f5f9;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }
        .bento-grid {
            display: grid;
            gap: 1.25rem;
            grid-template-columns: 1fr;
        }
        .bento-grid > * {
            min-width: 0;
            width: 100%;
        }
        .rapor-profile-card {
            height: 240px;
            overflow: hidden;
        }
        @media (min-width: 768px) and (max-width: 1199px) {
            .bento-grid {
                grid-template-columns: 1fr 1fr;
            }
            .bento-grid > :nth-child(3) {
                grid-column: 1 / -1;
            }
            .rapor-profile-card {
                height: 280px;
            }
        }
        @media (min-width: 1200px) {
            .bento-grid {
                grid-template-columns: minmax(260px, 300px) 1fr minmax(280px, 360px);
            }
            .rapor-profile-card {
                height: 320px;
            }
        }
    </style>

    <div class="row mt-4 mb-5 animate-enter rapor-container" style="animation-delay: 0.18s">
        <div class="col-12">
            <div class="card border-0" style="background-color: #f8fafc; border-radius: 32px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.04) !important; padding: 6px;">
                
                {{-- Premium Dark Header --}}
                <div class="position-relative p-4 p-md-5" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); border-radius: 26px; overflow: hidden;">
                    {{-- Decorative Abstract Shapes --}}
                    <div class="position-absolute" style="top: -20%; right: 5%; width: 300px; height: 300px; background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, rgba(0,0,0,0) 70%); border-radius: 50%;"></div>
                    <div class="position-absolute" style="bottom: -50%; right: 25%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(0,0,0,0) 70%); border-radius: 50%;"></div>
                    
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between position-relative z-index-1 flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-3 gap-md-4 mb-2 mb-md-0">
                            <div class="d-flex align-items-center justify-content-center shadow-lg flex-shrink-0" style="width: 56px; height: 56px; background: rgba(255,255,255,0.05); backdrop-filter: blur(12px); border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">
                                <i class="mdi mdi-chart-donut" style="font-size: 28px; color: #38bdf8 !important; text-shadow: 0 0 20px rgba(56,189,248,0.5);"></i>
                            </div>
                            <div style="min-width: 0;">
                                <h3 class="mb-1 fw-bolder" style="font-size: clamp(1.1rem, 3.5vw, 1.75rem); color: #ffffff !important; text-shadow: 0 2px 10px rgba(0,0,0,0.2); white-space: normal;">RAPOR STATISTIK KARYAWAN</h3>
                                <p class="mb-0" style="color: #cbd5e1 !important; font-size: clamp(0.75rem, 2vw, 0.9rem); font-weight: 500; letter-spacing: 0.5px; white-space: normal;">EVALUASI PERFORMA BULANAN</p>
                            </div>
                        </div>
                        
                        {{-- Evaluasi Badge & User Info --}}
                        <div class="d-flex align-items-center gap-2 gap-md-3 flex-wrap">
                            <div class="text-end d-none d-lg-block">
                                <h5 class="fw-bold mb-1" style="font-size: 1.05rem; color: #ffffff !important; text-transform: none;">
                                    {{ Auth::user()->name }}
                                    <i class="mdi mdi-check-decagram" style="color: #38bdf8 !important; font-size: 1.15rem; vertical-align: middle;" title="Terverifikasi"></i>
                                </h5>
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <p class="mb-0" style="color: #cbd5e1 !important; font-size: 0.8rem;">{{ Auth::user()->division->name ?? 'DIVISI PENGEMBANGAN PRODUK' }}</p>
                                    @if(Auth::user()->personality)
                                        @php $p = Auth::user()->personality; @endphp
                                        <span class="badge rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1 shadow-sm" 
                                              style="background-color: #ffffff; color: {{ $p['color'] }}; font-size: 0.75rem; font-weight: 700; border: 1.5px solid #ffffff; box-shadow: 0 2px 8px rgba(0,0,0,0.25);" 
                                              title="Kepribadian: {{ $p['full'] }} ({{ $p['description'] }})">
                                            <i class="mdi {{ $p['icon'] }}" style="font-size: 13px;"></i>
                                            <span>{{ $p['full'] }}</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="px-3 px-md-4 py-2 shadow-lg d-flex align-items-center gap-2" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 50px; border: 1px solid rgba(255,255,255,0.2);">
                                <div style="width: 8px; height: 8px; background-color: #10b981; border-radius: 50%; box-shadow: 0 0 10px #10b981;"></div>
                                <span class="fw-bold" style="color: #ffffff !important; letter-spacing: 1px; font-size: 0.85rem; white-space: nowrap;">EVALUASI AKTIF</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-2 p-md-3 mt-1">
                    <div class="bento-grid">
                        
                        {{-- Left Column: Profile & History Bento --}}
                        <div class="d-flex flex-column gap-3">
                            {{-- Profile Image Card --}}
                            <div class="rapor-glass-card rapor-profile-card p-2 position-relative d-flex justify-content-center align-items-center">
                                @if (Auth::user()->profile_photo_path)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Foto" class="img-fluid w-100 h-100" style="object-fit: cover; border-radius: 18px;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=e2e8f0&color=475569&size=400" alt="Foto" class="img-fluid w-100 h-100" style="object-fit: cover; border-radius: 18px;">
                                @endif
                                @if(Auth::user()->personality)
                                    @php $p = Auth::user()->personality; @endphp
                                    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2.5 px-3 py-1.5 rounded-pill d-flex align-items-center gap-1.5"
                                         style="background: #ffffff; color: {{ $p['color'] }}; border: 1.5px solid {{ $p['color'] }}; font-size: 0.75rem; font-weight: 700; max-width: 92%; z-index: 2; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.28);"
                                         title="Kepribadian: {{ $p['full'] }} ({{ $p['description'] }})">
                                        <i class="mdi {{ $p['icon'] }} flex-shrink-0" style="color: {{ $p['color'] }}; font-size: 14px;"></i>
                                        <span class="text-truncate">{{ $p['full'] }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- History Card --}}
                            <div class="rapor-glass-card p-4 flex-grow-1 d-flex flex-column">
                                @php
                                    $latestEval = $latestEval ?? null;
                                    $historyEvals = $historyEvals ?? collect();
                                @endphp

                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h6 class="fw-bold mb-0 text-truncate" style="color: #0f172a; font-size: 0.95rem; max-width: 80%;">Riwayat Penilaian</h6>
                                    <i class="mdi mdi-trending-up text-primary fs-5"></i>
                                </div>
                                <div class="d-flex justify-content-between text-center mb-4 gap-1 gap-md-2">
                                    
                                    @forelse($historyEvals as $index => $eval)
                                        @php
                                            $isLast = $loop->last;
                                            $monthName = strtoupper(\Carbon\Carbon::create()->month($eval->month)->translatedFormat('M'));
                                        @endphp
                                        <div class="flex-fill p-1 p-md-2 rounded-3 position-relative" style="{{ $isLast ? 'background: #eff6ff; border: 1px solid #bfdbfe;' : 'background: #f8fafc;' }}">
                                            <div class="fw-bold mb-1" style="{{ $isLast ? 'color: #2563eb;' : 'color: #64748b;' }} font-size: 0.65rem;">{{ $monthName }}</div>
                                            <div class="fw-bold {{ $isLast ? 'text-primary' : '' }}" style="color: #334155; font-size: clamp(0.9rem, 3vw, 1.1rem);">{{ number_format($eval->average_score / 10, 1) }}</div>
                                            @if($isLast)
                                                <div class="position-absolute" style="top: -5px; right: -5px; width: 10px; height: 10px; background: #3b82f6; border-radius: 50%; border: 2px solid #fff;"></div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-muted small w-100">Belum ada riwayat penilaian.</div>
                                    @endforelse
                                </div>
                                <div class="p-3 mt-auto rounded-3" style="background: #f8fafc; border-left: 3px solid #3b82f6;">
                                    <p class="fst-italic mb-0" style="color: #475569; font-size: 0.75rem; line-height: 1.6;">
                                        {{ isset($latestEval) && $latestEval->final_remark ? $latestEval->final_remark : '"Belum ada catatan evaluasi untuk ditampilkan."' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Middle Column: Radar Chart & Assessor Bento --}}
                        <div class="d-flex flex-column gap-3">
                            {{-- Chart Card --}}
                            <div class="rapor-glass-card p-4 d-flex flex-column flex-grow-1">
                                <div class="w-100 d-flex justify-content-between align-items-center mb-4">
                                    <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 0.95rem;">Analisis Kompetensi</h6>
                                    <div id="overall-grade-badge" class="px-3 py-1 rounded-pill fw-bold shadow-sm d-flex align-items-center gap-2" style="{{ isset($latestEval) ? 'background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff;' : 'background: #f1f5f9; color: #64748b;' }} font-size: 0.85rem; border: 1px solid rgba(0,0,0,0.05);">
                                        @if(isset($latestEval))
                                            Grade {{ $latestEval->grade ?? '-' }} <span style="opacity: 0.7;">|</span> {{ number_format($latestEval->average_score ?? 0, 1) }}
                                        @else
                                            <span>Belum Dinilai</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="w-100 position-relative d-flex justify-content-center align-items-center mt-auto mb-auto" style="min-height: 280px;">
                                    @if(isset($latestEval))
                                        <canvas id="radarChartRapor"></canvas>
                                    @else
                                        <div class="text-center py-4 my-auto">
                                            <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 64px; height: 64px; background: #f1f5f9;">
                                                <i class="mdi mdi-chart-donut-variant text-muted" style="font-size: 32px;"></i>
                                            </div>
                                            <p class="text-dark fw-bold mb-1" style="font-size: 0.9rem;">Belum Ada Penilaian</p>
                                            <span class="text-muted small" style="font-size: 0.78rem;">Grafik kompetensi akan tampil setelah dievaluasi oleh Leader / Audit</span>
                                        </div>
                                    @endif
                                </div>
                                
                                @if(isset($latestEval))
                                <div class="mt-4 pt-3 w-100" style="border-top: 1px dashed #cbd5e1;">
                                    <a href="{{ route('employee-evaluations.export-pdf', ['user_id' => Auth::id(), 'id' => $latestEval->id]) }}" class="btn btn-outline-primary w-100 rounded-pill d-flex justify-content-center align-items-center gap-2" style="font-size: 0.85rem; font-weight: 600;">
                                        <i class="mdi mdi-download fs-5"></i> Download PDF Rapor
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Right Column: Detailed Metrics Bento --}}
                        <div class="rapor-glass-card p-4 d-flex flex-column h-100">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h6 class="fw-bold mb-0" style="color: #0f172a; font-size: 0.95rem;">Rincian Nilai</h6>
                                <span class="badge bg-light text-dark border">Bulan Ini</span>
                            </div>
                            <div class="d-flex flex-column gap-1 overflow-auto pe-2" id="detail-list-container" style="max-height: 550px;">
                                @if(!isset($latestEval))
                                    <div class="text-center py-4 my-auto">
                                        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 56px; height: 56px; background: #f8fafc; border: 1px solid #e2e8f0;">
                                            <i class="mdi mdi-clipboard-text-outline text-muted" style="font-size: 26px;"></i>
                                        </div>
                                        <p class="text-dark fw-bold mb-1" style="font-size: 0.9rem;">Rincian Belum Tersedia</p>
                                        <span class="text-muted small" style="font-size: 0.78rem;">Belum ada kriteria penilaian yang diinput untuk periode ini</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(isset($latestEval))
    <script>
        (function() {
            function initEvaluationChart() {
                if (typeof Chart === 'undefined') {
                    setTimeout(initEvaluationChart, 50);
                    return;
                }
                try {
                    // Data Evaluasi Dinamis dari Backend
                    const kriteriaPenilaian = [
                        { nama: "Kecerdasan", nilai: {!! $latestEval->kecerdasan_score ?? 'null' !!}, catatan: "{!! addslashes($latestEval->kecerdasan_note ?? '-') !!}", icon: "mdi-brain" },
                        { nama: "Amanah", nilai: {!! $latestEval->amanah_score ?? 'null' !!}, catatan: "{!! addslashes($latestEval->amanah_note ?? '-') !!}", icon: "mdi-shield-check" },
                        { nama: "Sosial media", nilai: {!! $latestEval->sosial_media_score ?? 'null' !!}, catatan: "{!! addslashes($latestEval->sosial_media_note ?? '-') !!}", icon: "mdi-youtube" },
                        { nama: "Kepemimpinan", nilai: {!! $latestEval->kepemimpinan_score ?? 'null' !!}, catatan: "{!! addslashes($latestEval->kepemimpinan_note ?? '-') !!}", icon: "mdi-account-tie" },
                        { nama: "Data & ketelitian", nilai: {!! $latestEval->data_ketelitian_score ?? 'null' !!}, catatan: "{!! addslashes($latestEval->data_ketelitian_note ?? '-') !!}", icon: "mdi-clipboard-text" },
                        { nama: "Komunikasi", nilai: {!! $latestEval->komunikasi_score ?? 'null' !!}, catatan: "{!! addslashes($latestEval->komunikasi_note ?? '-') !!}", icon: "mdi-forum" },
                        { nama: "Kedisiplinan", nilai: {!! $latestEval->kedisiplinan_score ?? 'null' !!}, catatan: "{!! addslashes($latestEval->kedisiplinan_note ?? '-') !!}", icon: "mdi-calendar-clock" }
                        @if($latestEval->custom_score !== null)
                        , { nama: "{!! addslashes($latestEval->custom_title ?? 'Kriteria Tambahan') !!}", nilai: {!! $latestEval->custom_score !!}, catatan: "{!! addslashes($latestEval->custom_note ?? '-') !!}", icon: "mdi-star-circle" }
                        @endif
                    ];

                    const validKriteria = kriteriaPenilaian.filter(k => k.nilai !== null && k.nilai !== undefined);
                    if (validKriteria.length === 0) return;

                    const labels = validKriteria.map(k => k.nama);
                    const dataValues = validKriteria.map(k => k.nilai);

                    // Setup Radar Chart
                    const ctxRapor = document.getElementById('radarChartRapor');
                    if (ctxRapor) {
                        Chart.defaults.font.family = "'Inter', sans-serif";
                        Chart.defaults.color = '#6c757d';

                        new Chart(ctxRapor.getContext('2d'), {
                            type: 'radar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Nilai Kompetensi',
                                    data: dataValues,
                                    backgroundColor: 'rgba(13, 110, 253, 0.15)',
                                    borderColor: 'rgba(13, 110, 253, 0.8)',
                                    pointBackgroundColor: '#ffffff',
                                    pointBorderColor: 'rgba(13, 110, 253, 1)',
                                    pointHoverBackgroundColor: 'rgba(13, 110, 253, 1)',
                                    pointHoverBorderColor: '#ffffff',
                                    pointBorderWidth: 2,
                                    pointRadius: 4,
                                    pointHoverRadius: 6,
                                    borderWidth: 2,
                                    tension: 0.3
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    r: {
                                        angleLines: { 
                                            color: 'rgba(0, 0, 0, 0.05)',
                                            lineWidth: 1
                                        },
                                        grid: { 
                                            color: 'rgba(0, 0, 0, 0.05)',
                                            circular: true
                                        },
                                        pointLabels: {
                                            color: '#495057',
                                            font: { 
                                                size: 10, 
                                                weight: '600',
                                            },
                                            padding: 12
                                        },
                                        ticks: {
                                            display: false,
                                            min: 0,
                                            max: 100,
                                            stepSize: 20
                                        }
                                    }
                                },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: 'rgba(10, 46, 92, 0.9)',
                                        titleFont: { size: 13 },
                                        bodyFont: { size: 14, weight: 'bold' },
                                        padding: 12,
                                        cornerRadius: 8,
                                        displayColors: false,
                                        callbacks: {
                                            label: function(context) {
                                                return context.raw + ' / 100';
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }

                    // Helper function to get Grade Letter
                    function getGradeLetter(score) {
                        if (score >= 95) return 'A+';
                        if (score >= 90) return 'A';
                        if (score >= 85) return 'B+';
                        if (score >= 80) return 'B';
                        if (score >= 70) return 'C';
                        return 'D';
                    }

                    // Populate Right List
                    const detailContainer = document.getElementById('detail-list-container');
                    if(detailContainer) {
                        detailContainer.innerHTML = '';
                        let totalScore = 0;
                        
                        validKriteria.forEach(k => {
                            totalScore += k.nilai;
                            const row = document.createElement('div');
                            row.className = 'd-flex align-items-center justify-content-between p-3 mb-2 aesthetic-list-item position-relative';
                            row.style.background = 'transparent';
                            
                            let badgeColor = '#3b82f6';
                            let badgeBg = '#eff6ff';
                            
                            if(k.nilai >= 90) {
                                badgeColor = '#10b981';
                                badgeBg = '#ecfdf5';
                            } else if (k.nilai < 80) {
                                badgeColor = '#f59e0b';
                                badgeBg = '#fffbeb';
                            }
                            
                            const grade = getGradeLetter(k.nilai);

                            row.innerHTML = `
                                <div class="d-flex align-items-center flex-grow-1 position-relative z-index-1 pe-2">
                                    <div class="me-2 me-md-3 text-center icon-circle-bg shadow-sm flex-shrink-0" style="background: ${badgeBg}; border: 1px solid rgba(255,255,255,0.5);">
                                        <i class="mdi ${k.icon} fs-5" style="color: ${badgeColor};"></i>
                                    </div>
                                    <div class="d-flex flex-column text-start">
                                        <span class="fw-bold text-uppercase" style="letter-spacing: 0.5px; color: #1e293b; font-size: 0.85rem; line-height: 1.2; padding-bottom: 2px;">${k.nama}</span>
                                        <span style="color: #64748b; font-size: 0.75rem; line-height: 1.3;">${k.catatan || '-'}</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-1 gap-md-2 position-relative z-index-1 flex-shrink-0">
                                    <span class="fw-bolder" style="color: ${badgeColor}; font-size: 0.85rem;">${grade}</span>
                                    <div class="fw-bolder px-2 py-1 rounded-pill text-center d-flex align-items-center justify-content-center shadow-sm" style="background-color: ${badgeBg}; color: ${badgeColor}; font-size: 0.95rem; min-width: 40px; border: 1px solid rgba(255,255,255,0.8);">
                                        ${k.nilai}
                                    </div>
                                </div>
                            `;
                            detailContainer.appendChild(row);
                        });
                        
                        // Update Overall Grade Badge
                        const avgScore = (totalScore / validKriteria.length).toFixed(1);
                        const avgGrade = getGradeLetter(avgScore);
                        const badgeEl = document.getElementById('overall-grade-badge');
                        if (badgeEl) {
                            let bgGrad = 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)';
                            if (avgScore >= 90) bgGrad = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                            else if (avgScore < 80) bgGrad = 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)';
                            
                            badgeEl.style.background = bgGrad;
                            badgeEl.style.color = '#ffffff';
                            badgeEl.innerHTML = `Grade ${avgGrade} <span style="opacity: 0.7;">|</span> ${avgScore}`;
                        }
                    }
                } catch(e) {
                    console.error('Radar chart init error:', e);
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initEvaluationChart);
            } else {
                initEvaluationChart();
            }
        })();
    </script>
    @endif

    {{-- ======================================================================= --}}
    {{-- POPUP PEMBERITAHUAN: MENU CUTI BARU --}}
    {{-- ======================================================================= --}}
    @if (!session('libur_notice_dismissed'))
        <div class="row mb-4 animate-enter" style="animation-delay: 0.18s" id="libur-notice-popup">
            <div class="col-12">
                <div class="alert shadow-lg border-0 d-flex align-items-start position-relative"
                    style="background: linear-gradient(135deg, #0d47a1 0%, #1976d2 50%, #42a5f5 100%); border-radius: 16px; padding: 20px 25px;">

                    {{-- Close Button --}}
                    <button type="button" class="btn-close btn-close-white position-absolute"
                        style="top: 15px; right: 15px; opacity: 0.8;" onclick="dismissLiburNotice()"
                        aria-label="Close"></button>

                    {{-- Icon --}}
                    <div class="me-3 d-none d-sm-block">
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;">
                            <i class="mdi mdi-calendar-star text-white" style="font-size: 28px;"></i>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="flex-grow-1 pe-4">
                        <h5 class="text-white fw-bold mb-2">
                            <i class="mdi mdi-new-box text-warning me-1"></i> MENU BARU: PENGAJUAN CUTI
                        </h5>
                        <p class="text-white mb-2" style="opacity: 0.9; font-size: 14px;">
                            Sekarang pengajuan <strong>Cuti</strong> sudah tersedia! Kamu bisa mengajukan cuti melalui menu
                            <span class="badge bg-light text-dark shadow-sm"><i class="mdi mdi-calendar-clock me-1"></i>Riwayat
                                Cuti</span>
                            di sidebar.
                        </p>
                        <div class="d-flex align-items-center gap-2 mt-3">
                            <a href="{{ route('leave-requests.cuti-history') }}"
                                class="btn btn-light btn-sm fw-bold rounded-pill px-4 py-2 shadow-sm" style="color: #0d47a1;">
                                <i class="mdi mdi-arrow-right-circle me-1"></i> Buka Riwayat Cuti
                            </a>
                            <span class="text-white-50 small" style="font-size: 12px;">
                                <i class="mdi mdi-information-outline me-1"></i>
                                Ajukan cuti langsung dari menu tersebut
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================= --}}
    {{-- SECTION HEADER: COMPANY STATISTICS --}}
    {{-- ======================================================================= --}}
    @if (auth()->user()->role == 'admin')
        <div class="section-header animate-enter" style="animation-delay: 0.2s">
            <h3>
                <span class="section-icon">
                    <i class="mdi mdi-chart-box-outline"></i>
                </span>
                Statistik Perusahaan
            </h3>
            <p class="section-subtitle">Ringkasan data dan performa organisasi</p>
            <button class="btn btn-sm btn-outline-warning shadow-sm mb-3" id="btnTestPush" onclick="testPushAll()">
                <i class="mdi mdi-bell-ring-outline me-1"></i> Test Push ke Semua User
            </button>
            <script>
                function testPushAll() {
                    var btn = document.getElementById('btnTestPush');
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';
                    fetch('/test-push-all', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        alert('Hasil: ' + JSON.stringify(data.results, null, 2));
                        btn.disabled = false;
                        btn.innerHTML = '<i class="mdi mdi-bell-ring-outline me-1"></i> Test Push ke Semua User';
                    })
                    .catch(function(e) {
                        alert('Error: ' + e.message);
                        btn.disabled = false;
                        btn.innerHTML = '<i class="mdi mdi-bell-ring-outline me-1"></i> Test Push ke Semua User';
                    });
                }
            </script>
        </div>
    @endif

    {{-- BAGIAN 1: DASHBOARD STATISTIK (ADMIN/AUDIT/SECURITY) --}}
    @if (auth()->user()->role == 'admin')
        {{-- WIDGET ADMIN --}}
        <div class="row mb-4">
            <div class="col-lg col-md-4 col-sm-6 col-12 grid-margin stretch-card animate-enter" style="animation-delay: 0.1s">
                <div class="card card-bank bg-primary">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-account-multiple"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Total User</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $totalUsers }}">0</h2>
                            <p class="card-bank-desc">Karyawan Aktif</p>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6 col-12 grid-margin stretch-card animate-enter" style="animation-delay: 0.2s">
                <div class="card card-bank bg-success">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-office-building"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Total Cabang</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $totalBranches }}">0</h2>
                            <p class="card-bank-desc">Cabang Terdaftar</p>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6 col-12 grid-margin stretch-card animate-enter" style="animation-delay: 0.3s">
                <div class="card card-bank bg-info">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-calendar-check"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Absensi Hari Ini</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $attendancesToday }}">0</h2>
                            <p class="card-bank-desc">Total absensi hari ini</p>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6 col-12 grid-margin stretch-card animate-enter" style="animation-delay: 0.4s">
                <div class="card card-bank bg-danger">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-alert-circle-outline"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Perlu Verifikasi</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $pendingVerifications }}">0</h2>
                            <p class="card-bank-desc">Menunggu persetujuan</p>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6 col-12 grid-margin stretch-card animate-enter" style="animation-delay: 0.5s">
                <div class="card card-bank bg-dark">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-car-off"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Sedang Libur</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $leavesToday ?? 0 }}">0</h2>
                            <p class="card-bank-desc">Pengajuan & Disetujui</p>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
        </div>
    @elseif (auth()->user()->role == 'audit')
        {{-- WIDGET AUDIT --}}
        <div class="row mb-4">
            <div class="col-md-4 grid-margin stretch-card animate-enter" style="animation-delay: 0.1s">
                <div class="card card-bank bg-danger">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-alert-circle-outline"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Verif Absensi</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $pendingVerifications }}">0</h2>
                            <p class="card-bank-desc">Absensi pending (Foto/Lokasi)</p>
                            <a href="{{ route('audit.verify.list') }}" class="btn btn-sm btn-light mt-2 shadow-sm">
                                <i class="mdi mdi-clipboard-check me-1"></i>Lihat Daftar
                            </a>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card animate-enter" style="animation-delay: 0.2s">
                <div class="card card-bank bg-info">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-file-document-edit-outline"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Approve Izin</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $pendingLeaves }}">0</h2>
                            <p class="card-bank-desc">Izin, Sakit, Cuti, WFH, Telat</p>
                            <a href="{{ route('leave-requests.index') }}" class="btn btn-sm btn-light mt-2 shadow-sm">
                                <i class="mdi mdi-playlist-check me-1"></i>Lihat Pengajuan
                            </a>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card animate-enter" style="animation-delay: 0.3s">
                <div class="card card-bank bg-success">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-calendar-check"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Hadir Hari Ini</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $attendancesToday }}">0</h2>
                            <p class="card-bank-desc">Total kehadiran di cabang Anda</p>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
        </div>
    @elseif (auth()->user()->role == 'security')
        {{-- WIDGET SECURITY --}}
        <div class="row mb-4">
            <div class="col-md-6 grid-margin stretch-card animate-enter" style="animation-delay: 0.1s">
                <div class="card card-action hover-float">
                    <div class="card-body text-center py-5">
                        <div class="mb-4 pulse-icon-wrapper">
                            <i class="mdi mdi-qrcode-scan display-1 text-dark"></i>
                        </div>
                        <h4 class="card-title mb-3">Pindai QR User</h4>
                        <p class="text-muted mb-4">Arahkan kamera ke QR Code user untuk melakukan absensi.</p>
                        <a href="{{ route('security.scan') }}" class="btn btn-dark btn-lg shadow-lg">
                            <i class="mdi mdi-camera-enhance me-2"></i>Mulai Memindai
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card animate-enter" style="animation-delay: 0.2s">
                <div class="card card-bank bg-dark">
                    <div class="card-body">
                        <div class="card-bank-chip"></div>
                        <div class="card-bank-icon"><i class="mdi mdi-chart-bar"></i></div>
                        <div class="card-bank-content">
                            <p class="card-bank-label">Pindaian Hari Ini</p>
                            <h2 class="card-bank-value count-up" data-target="{{ $myScansToday }}">0</h2>
                            <p class="card-bank-desc">Total pindaian QR hari ini</p>
                            <div class="mt-4 pt-3 border-top border-light">
                                <p class="card-bank-label mb-2">User Aktif</p>
                                <h3 class="card-bank-value mb-0 count-up" data-target="{{ $totalUsers }}">0</h3>
                            </div>
                        </div>
                        <div class="card-bank-pattern"></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================= --}}
    {{-- [NEW] TEAM CALENDAR SECTION --}}
    {{-- ======================================================================= --}}
    @if(isset($teamCalendar))
        @php
            $canKoreksi = in_array(Auth::user()->role, ['admin', 'audit', 'admin_gaji', 'leader']);
        @endphp
        <div class="row mb-5 animate-enter" style="animation-delay: 0.25s">
            <div class="col-12">
                <div class="calendar-container card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                    <div class="calendar-header d-flex justify-content-between align-items-md-center flex-column flex-md-row gap-3 p-3 p-md-4 bg-white border-bottom">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <h4 class="fw-bold mb-0 text-dark">
                                    <i class="mdi mdi-calendar-multiselect text-primary me-2"></i>Kalender Kehadiran Tim
                                </h4>
                                @if($canKoreksi)
                                    <span class="badge bg-info text-white rounded-pill px-2 py-1 small fw-normal" style="font-size: 11px;">
                                        <i class="mdi mdi-cursor-default-click me-1"></i>Bisa Diklik & Koreksi
                                    </span>
                                @endif
                            </div>
                            <p class="text-muted small mb-0">
                                @if($canKoreksi)
                                    Klik kotak status (A, P, M, S, dll) untuk melihat & mengoreksi absensi langsung.
                                @else
                                    Klik pada kotak status untuk detail harian.
                                @endif
                            </p>
                        </div>
                        <form action="{{ route('dashboard') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                            @if(!empty($teamCalendar['calBranchesList']) && count($teamCalendar['calBranchesList']) > 0)
                                <select name="cal_branch_id" class="form-select form-select-sm border border-2 text-dark fw-bold rounded-pill shadow-sm bg-white" style="cursor: pointer; max-width: 180px; padding-left: 0.85rem; padding-right: 1.75rem; border-color: #cbd5e1;" onchange="this.form.submit()">
                                    <option value="all" {{ ($teamCalendar['calBranchId'] ?? '') === 'all' ? 'selected' : '' }}>🏢 Semua Cabang</option>
                                    @foreach($teamCalendar['calBranchesList'] as $cb)
                                        <option value="{{ $cb->id }}" {{ ($teamCalendar['calBranchId'] ?? '') == $cb->id ? 'selected' : '' }}>
                                            {{ $cb->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            <select name="month" class="form-select form-select-sm border border-2 text-dark fw-bold rounded-pill shadow-sm bg-white" style="cursor: pointer; min-width: 130px; padding-left: 0.85rem; padding-right: 1.75rem; border-color: #cbd5e1;" onchange="this.form.submit()">
                                @for($m=1; $m<=12; $m++)
                                    <option value="{{ $m }}" {{ $teamCalendar['currentMonth'] == $m ? 'selected' : '' }} class="fw-bold">
                                        {{ \Carbon\Carbon::create(2024, $m, 1)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </select>
                            <select name="year" class="form-select form-select-sm border border-2 text-dark fw-bold rounded-pill shadow-sm bg-white" style="cursor: pointer; padding-left: 0.85rem; padding-right: 1.75rem; border-color: #cbd5e1;" onchange="this.form.submit()">
                                @for($y=date('Y')-1; $y<=date('Y')+1; $y++)
                                    <option value="{{ $y }}" {{ $teamCalendar['currentYear'] == $y ? 'selected' : '' }} class="fw-bold">
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                        </form>
                    </div>

                    <div class="calendar-matrix-wrapper">
                        <table class="calendar-table">
                            <thead>
                                <tr>
                                    <th class="user-col">Nama Karyawan</th>
                                    @foreach($teamCalendar['dates'] as $date)
                                        <th class="{{ $date->isWeekend() ? 'bg-danger-subtle text-danger' : '' }}" style="padding-top: 10px; padding-bottom: 10px;" title="{{ $date->translatedFormat('l, d M Y') }}">
                                            <span class="d-block">{{ $date->format('d') }}</span>
                                            <span style="font-size: 8px; opacity: 0.6; text-transform: uppercase;">{{ $date->translatedFormat('D') }}</span>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $formattedDates = $teamCalendar['formattedDates'] ?? [];
                                    $canKoreksi = in_array(Auth::user()->role, ['admin', 'audit', 'admin_gaji', 'leader']);
                                    $calendarGrid = $teamCalendar['grid'] ?? [];
                                @endphp
                                @foreach($teamCalendar['members'] as $teamMember)
                                    <tr data-user-id="{{ $teamMember->id }}" data-user-name="{{ e($teamMember->name) }}" data-branch-name="{{ e($teamMember->branch->name ?? '-') }}">
                                        <td class="user-col" title="{{ $teamMember->name }}">
                                            <div class="d-flex align-items-center">
                                                <div class="me-2 rounded-circle flex-shrink-0" style="width: 8px; height: 8px; background: {{ $teamMember->branch->color ?? '#3b82f6' }}"></div>
                                                <span class="text-truncate" style="max-width: 140px;">{{ $teamMember->name }}</span>
                                            </div>
                                            <small class="text-muted d-block ps-3" style="font-size: 9px;">{{ $teamMember->branch->name ?? '-' }}</small>
                                        </td>
                                        @foreach($teamCalendar['dates'] as $dateObj)
                                            @php
                                                $dateStr = $dateObj->format('Y-m-d');
                                                $cell = $calendarGrid[$teamMember->id][$dateStr] ?? null;
                                            @endphp
                                            <td class="{{ $dateObj->isWeekend() ? 'weekend-day' : '' }}">
                                                @if($cell)
                                                    <div class="status-cell {{ $cell['class'] }} {{ $canKoreksi ? 'js-koreksi-cell' : '' }}" title="{{ $cell['title'] }}" data-status-label="{{ $cell['title'] }}" data-date="{{ $dateStr }}" data-date-formatted="{{ $formattedDates[$dateStr] ?? $dateStr }}" data-att-id="{{ $cell['att_id'] }}" data-check-in="{{ $cell['check_in'] }}" data-check-out="{{ $cell['check_out'] }}" data-presence-status="{{ $cell['modal_status'] }}" data-audit-note="{{ e($cell['audit_note']) }}" data-lat="{{ $cell['lat'] }}" data-lng="{{ $cell['lng'] }}" data-has-record="{{ $cell['has_rec'] }}" data-can-koreksi="{{ $canKoreksi ? '1' : '0' }}">{{ $cell['val'] }}</div>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="calendar-legend border-top bg-light p-3">
                        <div class="legend-item"><div class="legend-color present"></div> Masuk (M)</div>
                        <div class="legend-item"><div class="legend-color out"></div> Pulang (P)</div>
                        <div class="legend-item"><div class="legend-color leave"></div> Cuti (C)</div>
                        <div class="legend-item"><div class="legend-color permit"></div> Izin (I)</div>
                        <div class="legend-item"><div class="legend-color sick"></div> Sakit (S)</div>
                        <div class="legend-item"><div class="legend-color wfh"></div> WFH (W)</div>
                        <div class="legend-item"><div class="legend-color off"></div> Libur (L)</div>
                        <div class="legend-item"><div class="legend-color alpha"></div> Alpha (A)</div>
                        <div class="legend-item"><div class="legend-color telat" style="border: 1px solid #ddd"></div> Terlambat (T)</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- BAGIAN BARU: DINDING KENANGAN (PEMENANG BULAN LALU) --}}
    @if (isset($lastMonthWinners) && $lastMonthWinners->count() > 0)
        <div class="row mb-5 animate-enter" style="animation-delay: 0.3s">
            <div class="col-12">
                <div class="card border-0 shadow-lg hall-of-fame-card overflow-hidden">
                    <div class="spotlight"></div>
                    <div class="card-body p-4 position-relative z-index-1">
                        <div class="text-center mb-5">
                            <span class="badge bg-warning text-dark fw-bold mb-2 shadow-sm">HALL OF FAME</span>
                            <h3 class="fw-bold text-white mb-1" style="font-family: 'Playfair Display', serif;">
                                <i class="mdi mdi-auto-fix text-warning me-2"></i>Pahlawan Absensi {{ $lastMonthName }}
                            </h3>
                            <p class="text-white-50 small">Apresiasi untuk dedikasi luar biasa di bulan lalu</p>
                        </div>

                        {{-- Pastikan row-cols-md-3 untuk memaksa 3 kolom sejajar --}}
                        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                            @foreach ($lastMonthWinners as $history)
                                <div class="col">
                                    <div class="winner-memory-card text-center p-3 h-100 d-flex flex-column align-items-center">
                                        <div class="position-relative mb-3 mt-2">
                                            {{-- Badge Rank dinamis berdasarkan urutan hasil query --}}
                                            <div
                                                class="rank-badge-mini {{ $loop->first ? 'gold' : ($loop->iteration == 2 ? 'silver' : 'bronze') }}">
                                                #{{ $loop->iteration }}
                                            </div>

                                            @if ($history->user->profile_photo_path)
                                                <img src="{{ asset('storage/' . $history->user->profile_photo_path) }}"
                                                    class="rounded-circle shadow-lg border border-2 border-white grayscale-memory"
                                                    style="width: 85px; height: 85px; object-fit: cover;">
                                            @else
                                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white shadow-lg mx-auto"
                                                    style="width: 85px; height: 85px; font-size: 24px;">
                                                    {{ substr($history->user->name, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>

                                        <h6 class="text-white fw-bold mb-1">{{ Str::limit($history->user->name, 15) }}
                                        </h6>
                                        <p class="text-warning small mb-3" style="font-size: 10px; letter-spacing: 1px;">
                                            {{ strtoupper($history->user->division->name ?? 'Staff') }}
                                        </p>

                                        <div class="mt-auto">
                                            <span class="badge bg-light text-dark opacity-75 py-2 px-3"
                                                style="font-size: 11px; border-radius: 50px;">
                                                <i class="mdi mdi-calendar-check me-1"></i>{{ $history->total_attendance }}
                                                Hari
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================================================================= --}}
    {{-- BAGIAN 2: LEADERBOARD PODIUM MEWAH (TOP 3) --}}
    {{-- ======================================================================= --}}

    <div class="row mb-5 animate-enter" style="animation-delay: 0.4s">

        {{-- 1. TOP 3 ABSENSI (USER/ADMIN/AUDIT/LEADER) --}}
        @if (auth()->user()->role != 'security' && isset($leaderboard) && count($leaderboard) > 0)
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="luxury-bg-glow"></div>
                    <div class="luxury-bg-pattern"></div>

                    <div class="card-body p-4 position-relative z-index-1">
                        <div class="text-center mb-5">
                            <h3 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif; color: #333;">
                                <i class="mdi mdi-trophy text-warning me-2"></i>Top Rajin Absen
                            </h3>
                            <p class="text-muted small">
                                {{ auth()->user()->role == 'admin' ? 'Global' : 'Cabang Anda' }} - Bulan {{ $currentMonthName }}
                            </p>
                        </div>

                        {{-- PODIUM CONTAINER --}}
                        <div class="podium-luxury-container d-flex justify-content-center align-items-end gap-3">

                            {{-- JUARA 2 (KIRI) --}}
                            @if (isset($leaderboard[1]))
                                <div class="podium-step-container animate-enter" style="animation-delay: 0.6s">
                                    <div class="podium-avatar-wrapper">
                                        @if ($leaderboard[1]->user->profile_photo_path)
                                            <img src="{{ asset('storage/' . $leaderboard[1]->user->profile_photo_path) }}"
                                                class="luxury-avatar">
                                        @else
                                            <div class="luxury-avatar-placeholder bg-secondary">
                                                {{ substr($leaderboard[1]->user->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="rank-circle silver">2</div>
                                    </div>
                                    <div class="podium-block silver-block text-center">
                                        <div class="podium-content">
                                            <h6 class="fw-bold text-dark mb-1">
                                                {{ Str::limit($leaderboard[1]->user->name, 12) }}
                                            </h6>
                                            <p class="small text-muted mb-2">
                                                {{ $leaderboard[1]->user->division->name ?? '-' }}
                                            </p>
                                            <div class="stat-pill mb-1">
                                                <i
                                                    class="mdi mdi-check-circle text-success me-1"></i>{{ $leaderboard[1]->total_attendance }}
                                                Hadir
                                            </div>
                                            <div class="stat-pill">
                                                <i
                                                    class="mdi mdi-clock-outline text-primary me-1"></i>{{ $leaderboard[1]->avg_arrival_display }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- JUARA 1 (TENGAH - TERTINGGI) --}}
                            @if (isset($leaderboard[0]))
                                <div class="podium-step-container main-winner animate-enter" style="animation-delay: 0.5s">
                                    <div class="crown-floating">
                                        <i class="mdi mdi-crown text-warning" style="font-size: 55px; line-height: 1; text-shadow: 0 4px 15px rgba(255, 215, 0, 0.6); display: block;"></i>
                                    </div>
                                    <div class="podium-avatar-wrapper gold-glow">
                                        @if ($leaderboard[0]->user->profile_photo_path)
                                            <img src="{{ asset('storage/' . $leaderboard[0]->user->profile_photo_path) }}"
                                                class="luxury-avatar">
                                        @else
                                            <div class="luxury-avatar-placeholder gold-gradient">
                                                {{ substr($leaderboard[0]->user->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="rank-circle gold">1</div>
                                    </div>
                                    <div class="podium-block gold-block text-center">
                                        <div class="sparkle s1"></div>
                                        <div class="sparkle s2"></div>
                                        <div class="sparkle s3"></div>
                                        <div class="podium-content pt-3">
                                            <h5 class="fw-bold text-dark mb-1">
                                                {{ Str::limit($leaderboard[0]->user->name, 15) }}
                                            </h5>
                                            <p class="small text-muted mb-2">
                                                {{ $leaderboard[0]->user->division->name ?? '-' }}
                                            </p>
                                            <div class="stat-pill gold mb-2">
                                                <i class="mdi mdi-star me-1"></i>{{ $leaderboard[0]->total_attendance }}
                                                Kehadiran
                                            </div>
                                            <div class="stat-pill">
                                                <i class="mdi mdi-timer-sand me-1"></i>Avg:
                                                {{ $leaderboard[0]->avg_arrival_display }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- JUARA 3 (KANAN) --}}
                            @if (isset($leaderboard[2]))
                                <div class="podium-step-container animate-enter" style="animation-delay: 0.7s">
                                    <div class="podium-avatar-wrapper">
                                        @if ($leaderboard[2]->user->profile_photo_path)
                                            <img src="{{ asset('storage/' . $leaderboard[2]->user->profile_photo_path) }}"
                                                class="luxury-avatar">
                                        @else
                                            <div class="luxury-avatar-placeholder" style="background: #CD7F32;">
                                                {{ substr($leaderboard[2]->user->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="rank-circle bronze">3</div>
                                    </div>
                                    <div class="podium-block bronze-block text-center">
                                        <div class="podium-content">
                                            <h6 class="fw-bold text-dark mb-1">
                                                {{ Str::limit($leaderboard[2]->user->name, 12) }}
                                            </h6>
                                            <p class="small text-muted mb-2">
                                                {{ $leaderboard[2]->user->division->name ?? '-' }}
                                            </p>
                                            <div class="stat-pill mb-1">
                                                <i class="mdi mdi-check me-1"></i>{{ $leaderboard[2]->total_attendance }}
                                                Hadir
                                            </div>
                                            <div class="stat-pill">
                                                {{ $leaderboard[2]->avg_arrival_display }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- 2. TOP SCANNER (ADMIN & SECURITY) -- SAME PODIUM STYLE --}}
        @if (
                (auth()->user()->role == 'admin' || auth()->user()->role == 'security') &&
                isset($topScanners) &&
                count($topScanners) > 0
            )
            <div class="col-12 mt-4">
                <div class="card border-0 shadow-sm">
                    <div class="luxury-bg-pattern"></div>
                    <div class="card-body p-4 position-relative z-index-1">
                        <div class="text-center mb-5">
                            <h3 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif; color: #333;">
                                <i class="mdi mdi-qrcode-scan text-primary me-2"></i>Top Security Scanner
                            </h3>
                            <p class="text-muted small">Total Scan Terbanyak Bulan Ini</p>
                        </div>

                        {{-- PODIUM CONTAINER --}}
                        <div class="podium-luxury-container d-flex justify-content-center align-items-end gap-3">

                            {{-- JUARA 2 --}}
                            @if (isset($topScanners[1]))
                                <div class="podium-step-container">
                                    <div class="podium-avatar-wrapper">
                                        @if ($topScanners[1]->profile_photo_path)
                                            <img src="{{ asset('storage/' . $topScanners[1]->profile_photo_path) }}"
                                                class="luxury-avatar">
                                        @else
                                            <div class="luxury-avatar-placeholder bg-secondary">
                                                {{ substr($topScanners[1]->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="rank-circle silver">2</div>
                                    </div>
                                    <div class="podium-block silver-block text-center">
                                        <div class="podium-content">
                                            <h6 class="fw-bold text-dark mb-1">{{ Str::limit($topScanners[1]->name, 12) }}
                                            </h6>
                                            <div class="stat-pill mt-2">
                                                {{ $topScanners[1]->total_scans }} Scan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- JUARA 1 --}}
                            @if (isset($topScanners[0]))
                                <div class="podium-step-container main-winner">
                                    <div class="crown-floating">
                                        <i class="mdi mdi-crown text-warning" style="font-size: 55px; line-height: 1; text-shadow: 0 4px 15px rgba(255, 215, 0, 0.6); display: block;"></i>
                                    </div>
                                    <div class="podium-avatar-wrapper gold-glow">
                                        @if ($topScanners[0]->profile_photo_path)
                                            <img src="{{ asset('storage/' . $topScanners[0]->profile_photo_path) }}"
                                                class="luxury-avatar">
                                        @else
                                            <div class="luxury-avatar-placeholder gold-gradient">
                                                {{ substr($topScanners[0]->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="rank-circle gold">1</div>
                                    </div>
                                    <div class="podium-block gold-block text-center">
                                        <div class="podium-content pt-3">
                                            <h5 class="fw-bold text-dark mb-1">{{ Str::limit($topScanners[0]->name, 15) }}
                                            </h5>
                                            <div class="stat-pill gold mt-2">
                                                <i class="mdi mdi-star me-1"></i>{{ $topScanners[0]->total_scans }} Scan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- JUARA 3 --}}
                            @if (isset($topScanners[2]))
                                <div class="podium-step-container">
                                    <div class="podium-avatar-wrapper">
                                        @if ($topScanners[2]->profile_photo_path)
                                            <img src="{{ asset('storage/' . $topScanners[2]->profile_photo_path) }}"
                                                class="luxury-avatar">
                                        @else
                                            <div class="luxury-avatar-placeholder" style="background: #CD7F32;">
                                                {{ substr($topScanners[2]->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="rank-circle bronze">3</div>
                                    </div>
                                    <div class="podium-block bronze-block text-center">
                                        <div class="podium-content">
                                            <h6 class="fw-bold text-dark mb-1">{{ Str::limit($topScanners[2]->name, 12) }}
                                            </h6>
                                            <div class="stat-pill mt-2">
                                                {{ $topScanners[2]->total_scans }} Scan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    {{-- ======================================================================= --}}
    {{-- [BARU] BAGIAN GALLERY: LEMBARAN CERITA BULAN INI (NOSTALGIA) --}}
    {{-- Hanya tampil 1 hari sebelum akhir bulan --}}
    {{-- ======================================================================= --}}
    @if(isset($showGallery) && $showGallery)
        <div class="row mt-4 mb-5 animate-enter" style="animation-delay: 0.5s">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between mb-3 px-2">
                    <div>
                        <h4 class="fw-bold mb-0 text-dark" style="font-family: 'Playfair Display', serif;">
                            <i class="mdi mdi-camera-iris text-danger me-2"></i>Lembaran Cerita {{ $currentMonthName }}
                        </h4>
                        <p class="text-muted small mb-0">Mengenang setiap tetes keringat dan senyummu bulan ini.</p>
                    </div>
                </div>
                <div class="gallery-scroll-container">
                    <div class="d-flex gap-3 pb-3">
                        @forelse ($attendanceGallery as $item)
                            {{-- Foto Masuk --}}
                            @if ($item->photo_path)
                                <div class="gallery-item-wrapper">
                                    <div class="gallery-card shadow-sm"
                                        onclick="previewGalleryImage('{{ Storage::url($item->photo_path) }}', 'Momen Masuk Kerja', '{{ $item->check_in_time->translatedFormat('l, d F Y - H:i') }}')">
                                        <img src="{{ Storage::url($item->photo_path) }}" class="gallery-img">
                                        <div class="gallery-badge bg-success">MASUK</div>
                                        <div class="gallery-date">{{ $item->check_in_time->format('d M') }}</div>
                                    </div>
                                </div>
                            @endif

                            {{-- Foto Pulang --}}
                            @if ($item->photo_out_path)
                                <div class="gallery-item-wrapper">
                                    <div class="gallery-card shadow-sm"
                                        onclick="previewGalleryImage('{{ Storage::url($item->photo_out_path) }}', 'Momen Pulang Kerja', '{{ $item->check_out_time ? 'Masuk: ' . $item->check_in_time->format('H:i') . ' | Pulang: ' . $item->check_out_time->format('H:i') : '-' }}')">
                                        <img src="{{ Storage::url($item->photo_out_path) }}" class="gallery-img">
                                        <div class="gallery-badge bg-danger">PULANG</div>
                                        <div class="gallery-date">{{ $item->check_in_time->format('d M') }}</div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="col-12 text-center py-5 bg-light rounded-3 border-dashed w-100" style="min-width: 300px;">
                                <i class="mdi mdi-image-filter-hdr display-4 text-muted opacity-25"></i>
                                <p class="text-muted mt-2">Belum ada potret cerita untuk bulan ini...</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif


    {{-- ======================================================================= --}}
    {{-- BAGIAN 3: DASHBOARD PERSONAL (ID CARD & ABSEN MANDIRI) --}}
    {{-- ======================================================================= --}}

    {{-- SECTION HEADER: PERSONAL DASHBOARD --}}
    <div class="section-header animate-enter" style="animation-delay: 0.4s">
        <h3>
            <span class="section-icon">
                <i class="mdi mdi-account-circle"></i>
            </span>
            Dashboard Pribadi
        </h3>
        <p class="section-subtitle">Informasi absensi dan akses cepat Anda</p>
    </div>

    <div class="row animate-enter" style="animation-delay: 0.5s">
        {{-- KARTU ID & QR CODE (Quick Access) --}}
        <div class="col-md-5 grid-margin stretch-card">
            <div class="row w-100 m-0 p-0">

                {{-- ID CARD VISUAL --}}
                <div class="col-12 mb-3">
                    <div class="card card-id gradient-dark">
                        <div class="card-body">
                            <div class="card-id-header">
                                <div class="card-id-photo-wrapper">
                                    @if (Auth::user()->profile_photo_path)
                                        <img src="{{ Storage::url(Auth::user()->profile_photo_path) }}" alt="Profile"
                                            class="id-card-img" data-bs-toggle="modal" data-bs-target="#profilePhotoModal"
                                            data-src="{{ Storage::url(Auth::user()->profile_photo_path) }}"
                                            title="Klik untuk memperbesar">
                                    @else
                                        <div class="id-card-img-placeholder">
                                            {{ substr(Auth::user()->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="card-id-logo">
                                    <i class="mdi mdi-credit-card-outline"></i>
                                    <span>ID Card</span>
                                </div>
                            </div>
                            <div class="card-id-details">
                                <p class="card-id-label">NAMA</p>
                                <h3 class="card-id-name text-truncate">{{ strtoupper(Auth::user()->name) }}</h3>
                                <p class="card-id-label">DIVISI</p>
                                <h4 class="card-id-division">
                                    {{ strtoupper(Auth::user()->division->name ?? 'BELUM ADA DIVISI') }}
                                </h4>
                                @if(Auth::user()->personality)
                                    @php $p = Auth::user()->personality; @endphp
                                    <p class="card-id-label mt-2">KEPRIBADIAN</p>
                                    <span class="badge rounded-pill card-id-personality-badge px-2.5 py-1 d-inline-flex align-items-center gap-1 shadow-sm text-wrap text-start"
                                          style="background-color: {{ $p['bg_color'] }} !important; color: {{ $p['text_color'] }} !important; border: 1.5px solid {{ $p['color'] }} !important; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; max-width: 100%; box-shadow: 0 2px 8px rgba(0,0,0,0.35);"
                                          title="Kepribadian: {{ $p['full'] }} ({{ $p['description'] }})">
                                        <i class="mdi {{ $p['icon'] }} flex-shrink-0" style="color: {{ $p['color'] }} !important; font-size: 13px;"></i>
                                        <span style="color: {{ $p['text_color'] }} !important; font-weight: 700;">{{ $p['full'] }}</span>
                                    </span>
                                @endif
                            </div>
                            <div class="card-id-footer d-flex justify-content-end align-items-end mt-4">
                                <div class="text-end">
                                    <p class="mb-0 text-white-50" style="font-size: 10px; letter-spacing: 1px;">NOMOR ID
                                    </p>
                                    <p class="card-id-card-number mb-0"
                                        style="font-size: 22px; letter-spacing: 2px; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                                        {{ $idCardNumber ?? '000000 000000' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- QR CODE CARD UNTUK SCAN SECURITY --}}
                <div class="col-12">
                    <div class="card border-0 shadow-sm hover-float soft-green-bg" style="border-radius: 16px;">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="fw-bold mb-1">QR Code Absensi</h5>
                                <p class="text-muted small mb-0">Klik QR untuk memperbesar</p>
                            </div>
                            <div class="bg-light p-2 rounded shadow-sm scale-on-hover" id="dashboard-qrcode"
                                style="cursor: pointer; transition: transform 0.2s;" data-bs-toggle="modal"
                                data-bs-target="#qrModal">
                                {{-- QR Code dirender via JS disini --}}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- KARTU STATUS ABSENSI & TOMBOL ABSEN MANDIRI --}}
        <div class="col-md-7 grid-margin stretch-card">
            <div class="card card-status hover-shadow-lg soft-green-bg">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4 class="card-title mb-1">
                                <i class="mdi mdi-calendar-today me-2"></i>Status Absensi
                            </h4>
                            <span class="badge bg-light text-dark border shadow-sm mt-1">
                                <i class="mdi mdi-clock-outline me-1"></i> Jadwal: {{ $todaySchedule }}
                            </span>
                        </div>

                        <div class="text-end">
                            {{-- CLOCK ELEMENT --}}
                            <h4 class="fw-bold mb-0 font-monospace text-primary" id="realtime-clock">--:--:--</h4>
                            {{-- TAMPILKAN TIMEZONE --}}
                            <small class="text-muted d-block" style="font-size: 0.7rem;">
                                {{ \Carbon\Carbon::now($current_timezone)->translatedFormat('l, d F Y') }}
                                ({{ $current_timezone }})
                            </small>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm">
                            <i class="mdi mdi-check-circle-outline me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                            <i class="mdi mdi-alert-circle-outline me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show shadow-sm">
                            <i class="mdi mdi-alert-outline me-2"></i>
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- LOGIKA TAMPILAN STATUS --}}
                    @if ($myAttendanceToday)
                        {{-- 1. JIKA SUDAH ABSEN MASUK --}}
                        @php
                            $isCrossDay = false;
                            if (!$myAttendanceToday->check_out_time) {
                                // Timezone already handled in Controller
                                $isCrossDay =
                                    $myAttendanceToday->check_in_time->format('Y-m-d') !==
                                    \Carbon\Carbon::now($current_timezone)->format('Y-m-d');
                            }
                            $sourceLabel =
                                $myAttendanceToday->attendance_type == 'scan' ? 'Security Scan' : 'Selfie Mandiri';
                        @endphp

                        {{-- SUDAH PULANG --}}
                        @if ($myAttendanceToday->check_out_time || $myAttendanceToday->photo_out_path)
                            <div class="status-card status-success mb-3 animate-pulse-green">
                                <div class="d-flex align-items-center">
                                    <div class="status-icon shadow"><i class="mdi mdi-home-variant"></i></div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fw-bold">Anda Sudah Pulang</h5>
                                        <p class="text-muted mb-0 small">Terima kasih atas kerja keras Anda!</p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row text-center mb-3">
                                    <div class="col-6 border-end">
                                        <small class="text-muted d-block">JAM MASUK</small>
                                        <h4 class="fw-bold text-success mb-0 count-up-time">
                                            {{ $myAttendanceToday->check_in_time->format('H:i') }}
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">JAM PULANG</small>
                                        <h4 class="fw-bold text-primary mb-0 count-up-time">
                                            {{ $myAttendanceToday->check_out_time ? $myAttendanceToday->check_out_time->format('H:i') : '-' }}
                                        </h4>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    @if (!(Auth::user()->only_security_scan))
                                        <a href="{{ route('self.attend.create') }}" class="btn btn-outline-success btn-sm rounded-pill px-4">
                                            <i class="mdi mdi-plus-circle-outline me-1"></i> Mulai Shift Baru
                                        </a>
                                    @endif
                                </div>
                            </div>

                            {{-- SEDANG BEKERJA (Update: Cek Status Izin/Libur Dulu) --}}
                        @else
                            @php
                                $isLeaveStatus = $myAttendanceToday->attendance_type == 'leave' || in_array(strtolower($myAttendanceToday->presence_status), ['izin', 'sakit', 'cuti', 'libur', 'dinas luar']);
                            @endphp

                            @if($isLeaveStatus)
                                {{-- CARD KHUSUS STATUS IZIN / LIBUR --}}
                                <div class="active-work-card mb-3 position-relative overflow-hidden"
                                    style="background: linear-gradient(135deg, #FF9966 0%, #FF5E62 100%); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                    border-radius: 20px; border: none; box-shadow: 0 10px 40px rgba(255, 94, 98, 0.3);">

                                    {{-- Decorative --}}
                                    <div
                                        style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;">
                                    </div>

                                    <div class="card-body p-4 position-relative" style="z-index: 2;">
                                        <div class="d-flex align-items-center mb-4">
                                            <div class="work-status-icon me-3"
                                                style="width: 56px; height: 56px; background: rgba(255,255,255,0.25); border-radius: 16px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3);">
                                                @if(strtolower($myAttendanceToday->presence_status) == 'libur')
                                                    <i class="mdi mdi-calendar-remove text-white" style="font-size: 28px;"></i>
                                                @elseif(strtolower($myAttendanceToday->presence_status) == 'sakit')
                                                    <i class="mdi mdi-hospital-box text-white" style="font-size: 28px;"></i>
                                                @else
                                                    <i class="mdi mdi-file-document-box-check-outline text-white"
                                                        style="font-size: 28px;"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <h4 class="fw-bold text-white mb-0">
                                                    {{ strtoupper($myAttendanceToday->presence_status) }}
                                                </h4>
                                                <p class="mb-0 text-white" style="opacity: 0.9; font-size: 0.875rem;">Status kehadiran
                                                    Anda hari ini.</p>
                                            </div>
                                        </div>

                                        <div class="work-timeline-card p-3"
                                            style="background: rgba(255,255,255,0.95); border-radius: 16px;">
                                            <div class="d-flex align-items-center">
                                                <div class="timeline-dot me-3"
                                                    style="width: 40px; height: 40px; background: #FF5E62; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                    <i class="mdi mdi-check text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block uppercase" style="font-size: 0.75rem;">Sudah
                                                        Diverifikasi</small>
                                                    <h5 class="fw-bold mb-0 text-dark">Data Tercatat</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="active-work-card mb-3 position-relative overflow-hidden"
                                    style="background: linear-gradient(135deg, #064e3b 0%, #10b981 100%); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                border-radius: 20px; border: none; box-shadow: 0 10px 40px rgba(16, 185, 129, 0.3);">

                                    {{-- Decorative Elements --}}
                                    <div
                                        style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    border-radius: 50%;">
                                    </div>
                                    <div
                                        style="position: absolute; bottom: -50px; left: -50px; width: 200px; height: 200px; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    border-radius: 50%;">
                                    </div>

                                    <div class="card-body p-4 position-relative" style="z-index: 2;">
                                        @if (!$isCrossDay)
                                            {{-- Header: Status & Live Indicator --}}
                                            <div class="d-flex align-items-center justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="work-status-icon me-3"
                                                        style="width: 56px; height: 56px; background: rgba(255,255,255,0.25); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    border-radius: 16px; display: flex; align-items: center; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    justify-content: center; backdrop-filter: blur(10px); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    border: 1px solid rgba(255,255,255,0.3); box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                                        <i class="mdi mdi-briefcase-check text-white" style="font-size: 28px;"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                                            Sedang Bekerja
                                                            <span class="live-pulse-badge"></span>
                                                        </h4>
                                                        <p class="mb-0 text-white" style="opacity: 0.9; font-size: 0.875rem;">
                                                            Anda aktif bekerja hari ini
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Work Timeline & Info --}}
                                            <div class="work-timeline-card p-3 mb-3"
                                                style="background: rgba(255,255,255,0.95); border-radius: 16px; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            box-shadow: 0 4px 20px rgba(0,0,0,0.08);">

                                                <div class="row g-3">
                                                    {{-- Check In Time --}}
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center">
                                                            <div class="timeline-dot me-3"
                                                                style="width: 40px; height: 40px; background: linear-gradient(135deg, #43e97b, #38f9d7); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            border-radius: 50%; display: flex; align-items: center; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            justify-content: center; box-shadow: 0 4px 12px rgba(67,233,123,0.4);">
                                                                <i class="mdi mdi-login text-white fs-5"></i>
                                                            </div>
                                                            <div>
                                                                <small class="text-muted d-block mb-1"
                                                                    style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                                                    Check In
                                                                </small>
                                                                <h5 class="fw-bold mb-0" style="color: #2d3748;">
                                                                    {{ $myAttendanceToday->check_in_time->format('H:i') }}
                                                                </h5>
                                                                <small class="text-muted" style="font-size: 0.75rem;">
                                                                    via {{ $sourceLabel }}
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Work Duration (Auto-calculating) --}}
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center">
                                                            <div class="timeline-dot me-3"
                                                                style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            border-radius: 50%; display: flex; align-items: center; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            justify-content: center; box-shadow: 0 4px 12px rgba(102,126,234,0.4);">
                                                                <i class="mdi mdi-timer-outline text-white fs-5"></i>
                                                            </div>
                                                            <div>
                                                                <small class="text-muted d-block mb-1"
                                                                    style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                                                    Durasi Kerja
                                                                </small>
                                                                <h5 class="fw-bold mb-0" style="color: #2d3748;" id="work-duration-display">
                                                                    -
                                                                </h5>
                                                                <small class="text-muted" style="font-size: 0.75rem;">
                                                                    Live Counter
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Animated Progress Bar --}}
                                                <div class="mt-3">
                                                    <div class="progress" style="height: 6px; border-radius: 10px; background: #e9ecef;">
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                            style="background: linear-gradient(90deg, #43e97b, #38f9d7); width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($isCrossDay)
                                            {{-- ========================================================= --}}
                                            {{-- HEADER STATUS LEMBUR LINTAS HARI --}}
                                            {{-- ========================================================= --}}
                                            <div class="d-flex align-items-center justify-content-between mb-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="work-status-icon me-3"
                                                        style="width: 56px; height: 56px; background: rgba(255,255,255,0.25); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        border-radius: 16px; display: flex; align-items: center; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        justify-content: center; backdrop-filter: blur(10px); 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        border: 1px solid rgba(255,255,255,0.3); box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                                        <i class="mdi mdi-clock-alert-outline text-white" style="font-size: 28px;"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                                            Lembur Lintas Hari
                                                            <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">PERLU
                                                                AKSI</span>
                                                        </h4>
                                                        <p class="mb-0 text-white" style="opacity: 0.9; font-size: 0.875rem;">
                                                            Masuk: {{ $myAttendanceToday->check_in_time->translatedFormat('l, d M') }}
                                                            {{ $myAttendanceToday->check_in_time->format('H:i') }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Action Button --}}
                                        <div class="text-center">
                                            @if (!$isCrossDay)
                                                @if (Auth::user()->only_security_scan)
                                                    <button class="btn btn-light btn-lg w-100 shadow-sm" disabled
                                                        style="border-radius: 14px; padding: 1rem; cursor: not-allowed; opacity: 0.7;">
                                                        <i class="mdi mdi-lock me-2"></i>
                                                        <span class="fw-bold">Absen Pulang Mandiri Dikunci</span>
                                                    </button>
                                                    <small class="text-white d-block mt-2" style="opacity: 0.85; font-size: 0.75rem;">
                                                        Silahkan Scan QR Code ke Security untuk Pulang
                                                    </small>
                                                @else
                                                    <a href="{{ route('self.attend.create', ['attendance_id' => $myAttendanceToday->id, 'mode' => 'pulang']) }}"
                                                        class="checkout-btn btn btn-lg w-100 shadow-lg"
                                                        style="background: rgba(255,255,255,0.95); color: #ef4444; border: none; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  border-radius: 14px; padding: 1rem; font-weight: 700; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  transition: all 0.3s ease; backdrop-filter: blur(10px);">
                                                        <i class="mdi mdi-logout-variant me-2"></i>
                                                        Absen Pulang Mandiri
                                                    </a>
                                                @endif
                                            @else
                                                {{-- ========================================================= --}}
                                                {{-- KONDISI LEMBUR LINTAS HARI (CrossDay = True) --}}
                                                {{-- ========================================================= --}}
                                                <div class="cross-day-container"
                                                    style="background: rgba(255,255,255,0.15); border-radius: 16px; padding: 1.25rem; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.25);">

                                                    {{-- Header Info Lembur --}}
                                                    <div class="text-white mb-3">
                                                        <div class="d-flex align-items-center justify-content-center mb-2">
                                                            <i class="mdi mdi-clock-alert-outline"
                                                                style="font-size: 2rem; margin-right: 8px;"></i>
                                                            <span class="badge bg-warning text-dark fw-bold px-3 py-2">LEMBUR LINTAS
                                                                HARI</span>
                                                        </div>
                                                        <p class="small mb-0" style="opacity: 0.9;">
                                                            Anda masuk kemarin pukul
                                                            <strong>{{ $myAttendanceToday->check_in_time->format('H:i') }}</strong>
                                                            ({{ $myAttendanceToday->check_in_time->translatedFormat('l, d M') }})<br>
                                                            @if ($myAttendanceToday->is_extended_shift)
                                                                Status lembur sudah dikonfirmasi. Silakan absen pulang sekarang.
                                                            @else
                                                                dan belum absen pulang. Geser slider untuk konfirmasi:
                                                            @endif
                                                        </p>
                                                    </div>

                                                    @if ($myAttendanceToday->is_extended_shift)
                                                        {{-- LANGSUNG TAMPILKAN TOMBOL KAMERA (Sudah Konfirmasi Lembur) --}}
                                                        <a href="{{ route('self.attend.create', ['attendance_id' => $myAttendanceToday->id, 'mode' => 'pulang']) }}"
                                                            class="btn btn-light btn-lg w-100 shadow-lg"
                                                            style="border-radius: 14px; padding: 1rem; font-weight: 700; color: #10b981;">
                                                            <i class="mdi mdi-camera me-2"></i>
                                                            Absen Pulang Sekarang
                                                        </a>
                                                        <p class="text-center mt-2 mb-0"
                                                            style="color: rgba(255,255,255,0.85); font-size: 0.8rem;">
                                                            <i class="mdi mdi-check-circle me-1"></i> Lembur sudah terkonfirmasi
                                                        </p>
                                                    @else
                                                        {{-- SLIDER KONFIRMASI LEMBUR (Belum Konfirmasi) --}}
                                                        <div id="confirmation-wrapper">
                                                            <div class="mb-3" id="slider-view">
                                                                <p class="mb-2 fw-bold"
                                                                    style="color: rgba(255,255,255,0.95); font-size: 0.85rem;">
                                                                    <i class="mdi mdi-gesture-swipe-horizontal me-1"></i>
                                                                    Geser untuk Konfirmasi Lembur & Absen Pulang
                                                                </p>
                                                                <div class="overtime-slide-track" id="slide-track"
                                                                    style="
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    background: rgba(255,255,255,0.95);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    height: 56px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    border-radius: 50px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    position: relative;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    display: flex;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    align-items: center;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    overflow: hidden;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);">

                                                                    <span
                                                                        style="
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        position: absolute;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        left: 0; width: 100%;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        text-align: center;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        color: #10b981;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        font-weight: 700;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        font-size: 0.85rem;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        letter-spacing: 1px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        user-select: none;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        opacity: 0.75;">
                                                                        GESER KE KANAN >>
                                                                    </span>

                                                                    <div id="slide-thumb"
                                                                        style="
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        width: 48px; height: 48px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        background: linear-gradient(135deg, #43e97b, #38f9d7);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        border-radius: 50%;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        margin-left: 4px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        display: flex; align-items: center; justify-content: center;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        color: white; font-size: 1.4rem;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        box-shadow: 0 4px 12px rgba(67, 233, 123, 0.4);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        cursor: grab;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        transition: transform 0.2s ease-out;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        touch-action: none;">
                                                                        <i class="mdi mdi-chevron-double-right"></i>
                                                                    </div>
                                                                </div>
                                                                <p class="mt-2 mb-0" style="color: rgba(255,255,255,0.85); font-size: 0.75rem;">
                                                                    * Setelah geser, kamera akan terbuka untuk foto pulang
                                                                </p>
                                                            </div>
                                                        </div>

                                                        {{-- VIEW KAMERA (Hidden by default, muncul setelah slide) --}}
                                                        <div id="camera-view" class="d-none">
                                                            <a href="{{ route('self.attend.create', ['attendance_id' => $myAttendanceToday->id, 'mode' => 'pulang']) }}"
                                                                class="btn btn-light btn-lg w-100 shadow-lg"
                                                                style="border-radius: 14px; padding: 1rem; font-weight: 700; color: #10b981;">
                                                                <i class="mdi mdi-camera me-2"></i>
                                                                Buka Kamera Untuk Pulang
                                                            </a>
                                                        </div>
                                                    @endif

                                                    {{-- TOMBOL LUPA ABSEN PULANG (MANUAL) --}}
                                                    <form action="{{ route('self.attend.manual-checkout') }}" method="POST" class="mt-3">
                                                        @csrf
                                                        <button type="submit" class="btn btn-light btn-sm w-100"
                                                            style="border-radius: 10px; font-weight: 700; color: #f59e0b; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                                                            <i class="mdi mdi-clock-alert-outline me-1"></i> Lupa Absen Pulang?
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <style>
                                    /* Live Pulse Badge */
                                    .live-pulse-badge {
                                        display: inline-block;
                                        width: 12px;
                                        height: 12px;
                                        background: #fff;
                                        border-radius: 50%;
                                        animation: pulse-live 1.5s infinite;
                                        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
                                    }

                                    @keyframes pulse-live {
                                        0% {
                                            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
                                        }

                                        50% {
                                            box-shadow: 0 0 0 8px rgba(255, 255, 255, 0);
                                        }

                                        100% {
                                            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
                                        }
                                    }

                                    /* Checkout Button Hover */
                                    .checkout-btn:hover {
                                        transform: translateY(-2px);
                                        box-shadow: 0 12px 30px rgba(239, 68, 68, 0.3) !important;
                                        background: white !important;
                                    }

                                    /* Active Work Card Entrance */
                                    .active-work-card {
                                        animation: slideInUp 0.6s ease-out;
                                    }

                                    @keyframes slideInUp {
                                        from {
                                            opacity: 0;
                                            transform: translateY(30px);
                                        }

                                        to {
                                            opacity: 1;
                                            transform: translateY(0);
                                        }
                                    }
                                </style>

                                <script>
                                    // Auto-calcul                          ate work dura                                                  tion
                                    @if (!$isCrossDay)
                                        (function () {
                                            const checkInTime = new Date('{{ $myAttendanceToday->check_in_time->toIso8601String() }}');
                                            const durationDisplay = document.getElementById('work-duration-display');

                                            function updateWorkDuration() {
                                                const now = new Date();
                                                const diff = Math.max(0, now - checkInTime); // <--- FIX: Pastikan tidak negatif

                                                const hours = Math.floor(diff / (1000 * 60 * 60));
                                                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

                                                if (durationDisplay) {
                                                    durationDisplay.textContent = `${hours}j ${minutes}m`;
                                                }
                                            }

                                            updateWorkDuration();
                                            setInterval(updateWorkDuration, 60000); // Update every minute
                                        })();
                                    @endif
                                </script>
                            @endif
                        @endif
                    @elseif($myPendingLeave)
                        {{-- 2. JIKA ADA PENGAJUAN PENDING (KUNING) --}}
                        <div class="status-card status-warning mb-3 hover-shadow-lg">
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="mdi mdi-timer-sand display-3 text-warning pulse-animation"></i>
                                </div>
                                <h4 class="mb-2 fw-bold text-warning">Sedang Menunggu Approve dari Audit</h4>
                                <p class="text-muted mb-4 px-3">
                                    Pengajuan <strong>{{ strtoupper($myPendingLeave->type) }}</strong> Anda sedang
                                    diproses.
                                </p>
                                <div class="bg-white p-3 rounded border mb-3 shadow-sm mx-4">
                                    <span class="fst-italic text-dark">"{{ $myPendingLeave->reason }}"</span>
                                </div>
                                {{-- Tombol Batalkan --}}
                                <form action="{{ route('leave-requests.cancel', $myPendingLeave->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm"
                                        onclick="return confirm('Batalkan pengajuan ini?')">
                                        <i class="mdi mdi-close-circle me-1"></i> Batalkan Pengajuan
                                    </button>
                                </form>
                            </div>
                        </div>
                        {{-- 3. JIKA SUDAH DI APPROVE (HIJAU) --}}
                    @elseif(isset($myLeaveToday) && $myLeaveToday && $myLeaveToday->status == 'approved')
                        <div class="status-card status-success mb-3 hover-float">
                            <div class="d-flex align-items-start">
                                <div class="status-icon shadow"><i class="mdi mdi-check-decagram"></i></div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-1 fw-bold">Pengajuan Disetujui</h5>
                                    </div>
                                    <p class="text-muted mb-2 small">
                                        Status: <strong>{{ strtoupper($myLeaveToday->type) }}</strong>
                                    </p>
                                    <div class="bg-white p-2 rounded border mb-2 shadow-sm">
                                        <span class="fst-italic text-dark">"{{ $myLeaveToday->reason }}"</span>
                                    </div>

                                    @if ($myLeaveToday->file_proof)
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-light border shadow-sm"
                                                onclick="window.open('{{ Storage::url($myLeaveToday->file_proof) }}', '_blank')">
                                                <i class="mdi mdi-image-area me-1"></i>Lihat Bukti
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3 pt-3 border-top text-center">

                                {{-- LOGIKA BARU: Jika Izin Telat, tombolnya adalah ABSEN MASUK (bukan batalkan izin) --}}
                                @if ($myLeaveToday->type === 'telat')
                                    <p class="small text-muted mb-2">Anda sudah sampai kantor?</p>
                                    <a href="{{ route('self.attend.create') }}"
                                        class="btn btn-primary btn-sm w-100 shadow-sm hover-scale">
                                        <i class="mdi mdi-camera-account me-2"></i> Lakukan Absen Masuk
                                    </a>
                                    <small class="d-block mt-2 text-muted fst-italic" style="font-size: 10px;">
                                        *Izin telat akan tetap tercatat di history Anda.
                                    </small>
                                @else
                                    {{-- LOGIKA LAMA (Untuk Sakit/Cuti/WFH yang masuk lebih awal) --}}
                                    <p class="small text-muted mb-2">Berubah pikiran atau sudah sampai kantor?</p>
                                    <form action="{{ route('leave-requests.finish-early', $myLeaveToday->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 shadow-sm hover-scale"
                                            onclick="return confirm('Apakah Anda yakin? Status izin hari ini akan dibatalkan dan Anda bisa absen kembali.');">
                                            <i class="mdi mdi-map-marker-radius me-2"></i>Batalkan Izin & Absen Masuk
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </div>
                    @else
                        {{-- [LOGIKA BARU] JIKA HABIS LEMBUR LINTAS HARI --}}
                        @if (isset($justFinishedOvertime) && $justFinishedOvertime)
                            <div class="status-card status-info mb-3 hover-shadow-lg">
                                <div class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="mdi mdi-bed-clock display-4 text-info"></i>
                                    </div>
                                    <h5 class="mb-2 fw-bold text-info">Selamat Beristirahat!</h5>
                                    <p class="text-muted mb-4 px-3 small">
                                        Anda baru saja pulang lembur pukul
                                        <strong>{{ $lastOvertimeSession->check_out_time->format('H:i') }}</strong>
                                        (Masuk: <strong>{{ $lastOvertimeSession->check_in_time->format('H:i') }}</strong>).
                                        <br>Sistem mencatat Anda lembur lintas hari. Anda dipersilakan masuk siang hari ini.
                                    </p>

                                    {{-- Tetap tampilkan tombol absen jika dia mau masuk lagi --}}
                                    <div class="d-flex justify-content-center gap-2">
                                        @if (Auth::user()->only_security_scan)
                                            <div class="d-flex flex-column align-items-center w-100">
                                                <button class="btn btn-secondary shadow-sm w-100" disabled
                                                    style="cursor: not-allowed; opacity: 0.7;">
                                                    <i class="mdi mdi-lock me-1"></i> Absen Mandiri Dikunci
                                                </button>
                                            </div>
                                        @else
                                            <a href="{{ route('self.attend.create') }}" class="btn btn-outline-info shadow hover-scale">
                                                <i class="mdi mdi-fingerprint me-2"></i>Absen Shift Baru
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- 4. BELUM ABSEN (DEFAULT) --}}
                            <div class="status-card status-info hover-shadow-lg">
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="mdi mdi-clock-alert display-4 text-primary pulse-text"></i>
                                    </div>
                                    <h5 class="mb-2 fw-bold">Anda Belum Absen Hari Ini</h5>
                                    <p class="text-muted mb-4">Gunakan fitur ini jika Anda bekerja WFH atau Dinas Luar.</p>
                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- TOMBOL ABSEN MANDIRI --}}
                                        @if (Auth::user()->only_security_scan)
                                            <div class="d-flex flex-column align-items-center w-100">
                                                <button class="btn btn-secondary shadow-sm w-100" disabled
                                                    style="cursor: not-allowed; opacity: 0.7;">
                                                    <i class="mdi mdi-lock me-1"></i> Absen Mandiri Dikunci
                                                </button>
                                                <small class="text-danger mt-1" style="font-size: 10px;">
                                                    <i class="mdi mdi-alert-circle"></i> Wajib Scan QR ke Security
                                                </small>
                                            </div>
                                        @else
                                            <a href="{{ route('self.attend.create') }}" class="btn btn-dark shadow hover-scale">
                                                <i class="mdi mdi-fingerprint me-2"></i>Absen Mandiri
                                            </a>
                                        @endif

                                        <a href="{{ route('leave-requests.create') }}"
                                            class="btn btn-outline-dark shadow-sm hover-scale">
                                            <i class="mdi mdi-file-document-edit-outline me-2"></i>Izin/Sakit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- BAGIAN BARU: MENU CEPAT (QUICK ACTIONS) - MODERN REDESIGN --}}
    {{-- ======================================================================= --}}
    <div class="row animate-enter mb-4" style="animation-delay: 0.7s">
        <div class="col-12">
            {{-- Container dengan gradient background --}}
            <div class="card border-0 shadow-lg overflow-hidden"
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px;">

                {{-- Decorative elements --}}
                <div
                    style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; 
                                                                                                                                                                                                                                    background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%); 
                                                                                                                                                                                                                                    border-radius: 50%; pointer-events: none;">
                </div>

                <div class="card-body p-4">
                    <div class="row align-items-center g-3">
                        {{-- LEFT: Icon & Title --}}
                        <div class="col-lg-4">
                            <div class="d-flex align-items-center">
                                {{-- Icon dengan glassmorphism effect --}}
                                <div class="d-flex align-items-center justify-content-center me-3"
                                    style="width: 64px; height: 64px; background: rgba(255, 255, 255, 0.2); 
                                                                                                                                                                                                                                                    border-radius: 16px; backdrop-filter: blur(10px); 
                                                                                                                                                                                                                                                    border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: 0 8px 20px rgba(0,0,0,0.15);">
                                    <i class="mdi mdi-lightning-bolt text-white" style="font-size: 32px;"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-1 text-white">Menu Cepat</h4>
                                    <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.85);">
                                        Akses cepat untuk pengajuan izin
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- RIGHT: Action Buttons --}}
                        <div class="col-lg-8">
                            <div class="row g-3">
                                {{-- Button 1: Ajukan Izin --}}
                                <div class="col-md-6">
                                    <a href="{{ route('leave-requests.create') }}"
                                        class="quick-action-card d-block text-decoration-none">
                                        <div class="p-4 h-100 d-flex flex-column"
                                            style="background: rgba(255, 255, 255, 0.95); border-radius: 16px; 
                                                                                                                                                                                                                                                            border: 1px solid rgba(255, 255, 255, 0.5); 
                                                                                                                                                                                                                                                            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12); 
                                                                                                                                                                                                                                                            transition: all 0.3s ease; position: relative; overflow: hidden;">

                                            {{-- Hover gradient effect --}}
                                            <div style="position: absolute; inset: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                                                                                                                                                                                                                                                opacity: 0; transition: opacity 0.3s ease;"
                                                class="hover-gradient"></div>

                                            <div style="position: relative; z-index: 1;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="icon-wrapper me-3"
                                                        style="width: 48px; height: 48px; background: linear-gradient(135deg, #667eea, #764ba2); 
                                                                                                                                                                                                                                                                        border-radius: 12px; display: flex; align-items: center; justify-content: center; 
                                                                                                                                                                                                                                                                        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                                                        <i class="mdi mdi-file-document-edit text-white fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-bold mb-0 text-title">Ajukan Izin / Sakit</h5>
                                                    </div>
                                                </div>
                                                <p class="small mb-0 text-desc" style="color: #6c757d;">
                                                    Izin, Sakit, Cuti, WFH, atau Telat
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                {{-- Button 2: Riwayat --}}
                                <div class="col-md-6">
                                    <a href="{{ route('attendance.history') }}"
                                        class="quick-action-card d-block text-decoration-none">
                                        <div class="p-4 h-100 d-flex flex-column"
                                            style="background: rgba(255, 255, 255, 0.95); border-radius: 16px; 
                                                                                                                                                                                                                                                            border: 1px solid rgba(255, 255, 255, 0.5); 
                                                                                                                                                                                                                                                            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12); 
                                                                                                                                                                                                                                                            transition: all 0.3s ease; position: relative; overflow: hidden;">

                                            {{-- Hover gradient effect --}}
                                            <div style="position: absolute; inset: 0; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); 
                                                                                                                                                                                                                                                                opacity: 0; transition: opacity 0.3s ease;"
                                                class="hover-gradient"></div>

                                            <div style="position: relative; z-index: 1;">
                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="icon-wrapper me-3"
                                                        style="width: 48px; height: 48px; background: linear-gradient(135deg, #4facfe, #00f2fe); 
                                                                                                                                                                                                                                                                        border-radius: 12px; display: flex; align-items: center; justify-content: center; 
                                                                                                                                                                                                                                                                        box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3);">
                                                        <i class="mdi mdi-history text-white fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-bold mb-0 text-title">Riwayat Absensi</h5>
                                                    </div>
                                                </div>
                                                <p class="small mb-0 text-desc" style="color: #6c757d;">
                                                    Lihat semua riwayat kehadiran Anda
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Hover effects untuk quick action cards */
        .quick-action-card:hover .hover-gradient {
            opacity: 1;
        }

        .quick-action-card:hover {
            transform: translateY(-4px);
        }

        .quick-action-card:hover .text-title,
        .quick-action-card:hover .text-desc {
            color: white !important;
        }

        .quick-action-card:hover .icon-wrapper {
            background: white !important;
        }

        .quick-action-card:hover .icon-wrapper i {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Motivational Quote Widget Styles */
        .quote-card {
            position: relative;
            overflow: hidden;
        }

        .quote-decoration-1 {
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            right: -50px;
            animation: floatQuote 6s ease-in-out infinite;
        }

        .quote-decoration-2 {
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -80px;
            left: -50px;
            animation: floatQuote 8s ease-in-out infinite reverse;
        }

        @keyframes floatQuote {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(10px, -10px) scale(1.05);
            }
        }

        .quote-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .quote-icon i {
            font-size: 28px;
            color: #fff;
        }

        .quote-text {
            font-size: 1.15rem;
            font-weight: 600;
            color: #fff !important;
            line-height: 1.6;
            font-style: italic;
            margin: 0;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.8), 0 1px 3px rgba(0, 0, 0, 0.9);
        }

        .quote-author {
            color: rgba(255, 255, 255, 0.95) !important;
            font-size: 0.9rem;
            font-weight: 600;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.8);
        }

        .quote-dash {
            color: rgba(255, 255, 255, 0.7);
        }

        @media (max-width: 768px) {
            .quote-text {
                font-size: 0.95rem;
            }

            .quote-icon {
                width: 40px;
                height: 40px;
            }

            .quote-icon i {
                font-size: 22px;
            }
        }
    </style>

    {{-- CHART SECTION --}}
    <div class="row mt-4 animate-enter" style="animation-delay: 0.8s">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom-0 py-3">
                    <h4 class="card-title mb-0"><i class="mdi mdi-chart-pie me-2"></i>Statistik Absensi</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="chart-container" style="position: relative; height:300px;">
                                <canvas id="attendancePieChart"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-center justify-content-center text-muted">
                            <div class="text-center">
                                <i class="mdi mdi-chart-bar-stacked display-1 opacity-25"></i>
                                <p class="mt-2">Analisis data kehadiran secara realtime</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL POPUP FOTO PROFIL --}}
    <div class="modal fade" id="profilePhotoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content glass-effect border-0">
                <div class="modal-body p-0 position-relative modal-image-wrapper text-center">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 shadow"
                        data-bs-dismiss="modal" aria-label="Close" style="z-index: 10;"></button>

                    <div class="p-3">
                        <img src="" id="profileModalImageSrc" class="img-fluid rounded shadow-lg" alt="Profile Photo"
                            style="max-height: 80vh; max-width: 100%; object-fit: contain;">
                    </div>
                    <div class="mt-2 mb-3 text-white">
                        <h5 class="mb-0">{{ Auth::user()->name }}</h5>
                        <small class="opacity-75">Foto Profil</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL POPUP QR CODE (Untuk Scan Security) --}}
    <div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true" style="z-index: 1065 !important;">
        <div class="modal-dialog modal-dialog-centered modal-sm" style="z-index: 1066 !important;">
            <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 20px;">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="z-index: 10;"></button>
                <div class="modal-header border-0 pb-0 justify-content-center">
                    <h5 class="modal-title fw-bold mt-3">QR Code Saya</h5>
                </div>
                <div class="modal-body text-center pt-2">
                    <div class="mb-3">
                        <div id="qrcode-modal-display" class="d-flex justify-content-center" style="max-width: 100%;">
                            <style>
                                #qrcode-modal-display img, #qrcode-modal-display canvas {
                                    max-width: 100% !important;
                                    height: auto !important;
                                }
                            </style>
                        </div>
                    </div>
                    <p class="text-muted small mb-3">Tunjukkan ke Security untuk Scan</p>
                    <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- [BARU] MODAL PREVIEW GALLERY --}}
    <div class="modal fade" id="galleryPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark border-0 overflow-hidden shadow-lg" style="border-radius: 20px;">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                        style="z-index: 10;" data-bs-dismiss="modal"></button>
                    <img src="" id="galleryPreviewImg" class="img-fluid w-100"
                        style="min-height: 300px; object-fit: cover;">
                    <div class="p-4 text-white"
                        style="background: linear-gradient(transparent, rgba(0,0,0,0.9)); position: absolute; bottom: 0; left: 0; right: 0;">
                        <h5 id="galleryPreviewTitle" class="fw-bold mb-1"></h5>
                        <p id="galleryPreviewDate" class="small opacity-75 mb-0"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(in_array(Auth::user()->role, ['admin', 'audit', 'admin_gaji', 'leader']))
        {{-- [BARU] MODAL KOREKSI DATA DASHBOARD (QUICK EDIT ABSENSI) --}}
        <div class="modal fade" id="modalKoreksiDashboard" tabindex="-1" aria-labelledby="modalKoreksiDashboardLabel" aria-hidden="true" style="z-index: 1065;">
            <div class="modal-dialog modal-dialog-centered" style="z-index: 1066; max-width: 500px; width: 95%;">
                <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden bg-white">
                    <div class="modal-header bg-info text-white p-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="mdi mdi-calendar-edit fs-4"></i>
                            <div>
                                <h5 class="modal-title fw-bold mb-0" id="modalKoreksiDashboardLabel">Koreksi Data</h5>
                                <small class="text-white-50" id="koreksiSubTitle" style="font-size: 11px;">-</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="formKoreksiDashboard" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="koreksiMethodInput" value="PUT">
                        <input type="hidden" name="user_id" id="koreksiUserId">
                        <input type="hidden" name="date" id="koreksiDate">
                        <input type="hidden" name="status" value="verified">

                        <div class="modal-body p-4">
                            <!-- Info Karyawan & Tanggal -->
                            <div class="alert alert-light border rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-dark fs-6" id="koreksiUserName">-</div>
                                    <small class="text-muted" id="koreksiBranchDate">-</small>
                                </div>
                                <span class="badge bg-info text-white rounded-pill px-3 py-2" id="koreksiBadgeStatus">-</span>
                            </div>

                            <!-- Map link button if location exists -->
                            <div id="koreksiMapContainer" class="mb-3 d-none">
                                <a href="#" id="koreksiMapLink" target="_blank" class="btn btn-xs btn-info text-white rounded-pill px-3 fw-bold">
                                    <i class="mdi mdi-map-marker-radius me-1"></i> Cek Lokasi Maps
                                </a>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Jam Masuk</label>
                                    <input type="time" name="check_in_time" id="koreksiCheckInTime" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Jam Pulang</label>
                                    <input type="time" name="check_out_time" id="koreksiCheckOutTime" class="form-control">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Status</label>
                                <select name="presence_status" id="koreksiPresenceStatus" class="form-select" required>
                                    <option value="Masuk">✅ Masuk</option>
                                    <option value="WFH">🏠 WFH</option>
                                    <option value="Sakit">🤒 Sakit</option>
                                    <option value="Izin">📝 Izin</option>
                                    <option value="Libur">📅 Libur (Off Day)</option>
                                    <option value="Cuti">🏖️ Cuti</option>
                                    <option value="Alpha">❌ Alpha</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-danger">Foto Bukti Audit</label>
                                <input type="file" name="audit_photo" id="koreksiAuditPhoto" class="form-control mb-2" accept="image/*">
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-bold">Catatan / Alasan Koreksi</label>
                                <textarea name="audit_note" id="koreksiAuditNote" class="form-control" rows="2" placeholder="Alasan koreksi..."></textarea>
                            </div>
                        </div>

                        <div class="modal-footer bg-light p-3 d-flex justify-content-between">
                            <div>
                                <button type="button" class="btn btn-outline-danger rounded-pill px-3 fw-bold" id="btnDeleteDay" style="display: none;">
                                    <i class="mdi mdi-delete me-1"></i> Hapus Bersih
                                </button>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-info text-white rounded-pill px-4 fw-bold shadow-sm">
                                    <i class="mdi mdi-content-save me-1"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Form Hapus Hari Terpilih --}}
        <form id="formDeleteAttendanceDay" action="{{ route('audit.delete_day') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="user_id" id="deleteDayUserId">
            <input type="hidden" name="date" id="deleteDayDate">
        </form>
    @endif

@endsection

@push('styles')
    <style>
        /* =================================================================
                                                                                                                                                                                   DASHBOARD LAYOUT IMPROVEMENTS - SECTION STYLING
                                                                                                                                                                                   ================================================================= */

        /* Section Headers & Separators */
        .section-header {
            margin-bottom: 1.5rem;
            margin-top: 2.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e9ecef;
            position: relative;
        }

        .section-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .section-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-header .section-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .section-header p.section-subtitle {
            color: #718096;
            font-size: 0.875rem;
            margin: 0.25rem 0 0 0;
        }

        /* Section Wrappers */
        .dashboard-section {
            margin-bottom: 3rem;
        }

        .dashboard-section.hero-section {
            margin-bottom: 2rem;
        }

        .dashboard-section.personal-section {
            background: linear-gradient(to right, #f8f9fa 0%, #ffffff 100%);
            padding: 2rem 1rem;
            border-radius: 16px;
            margin-bottom: 3rem;
        }

        .dashboard-section.stats-section {
            background: #ffffff;
            padding: 2rem 1rem;
            border-radius: 16px;
            border: 1px solid #e9ecef;
            margin-bottom: 3rem;
        }

        /* Improved Spacing */
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e9ecef, transparent);
            margin: 3rem 0;
        }

        .card-row-spacing {
            margin-bottom: 1.5rem;
        }

        /* Responsive section padding */
        @media (max-width: 768px) {

            .dashboard-section.personal-section,
            .dashboard-section.stats-section {
                padding: 1.5rem 0.75rem;
            }

            .section-header {
                margin-top: 1.5rem;
            }
        }

        /* =================================================================
                                                                                                                                                                                   CRITICAL FIX: TEXT VISIBILITY & PRESERVE GRADIENTS
                                                                                                                                                                                   ================================================================= */

        /* DON'T override backgrounds - only fix text colors */

        /* Card Bank - WHITE text on gradient backgrounds */
        .card-bank .card-bank-label,
        .card-bank .card-bank-value,
        .card-bank .card-bank-desc,
        .card-bank * {
            color: #ffffff !important;
        }

        /* Ensure gradients are applied */
        .gradient-purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }

        .gradient-blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
        }

        .gradient-green {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important;
        }

        .gradient-orange {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
        }

        .gradient-red {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
        }

        .gradient-dark {
            background: linear-gradient(135deg, #2c3e50 0%, #000000 100%) !important;
        }

        /* Card ID - WHITE text on dark glossy background */
        .card-id {
            background: linear-gradient(135deg, #1a1a1a 0%, #000000 100%) !important;
            color: #ffffff !important;
        }

        .card-id .card-body *:not(.card-id-personality-badge):not(.card-id-personality-badge *),
        .card-id-label,
        .card-id-name,
        .card-id-division,
        .card-id-card-number {
            color: #ffffff !important;
        }

        .card-id .card-id-personality-badge {
            box-shadow: 0 2px 8px rgba(0,0,0,0.35) !important;
        }

        /* Regular white cards - DARK text  */
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) {
            background: #ffffff !important;
        }

        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) .card-title,
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) h1,
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) h2,
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) h3,
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) h4,
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) h5,
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) h6,
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) p,
        .card:not(.card-bank):not(.card-id):not(.card-wrapped):not(.luxury-card):not(.hall-of-fame-card):not(.birthday-card) span {
            color: #212529 !important;
        }

        .card-wrapped h4 {
            color: #FFD700 !important;
        }

        .card-wrapped p {
            color: rgba(255, 255, 255, 0.85) !important;
        }

        /* Text utilities */
        .text-muted {
            color: #6c757d !important;
        }

        .text-primary {
            color: #0d6efd !important;
        }

        .text-dark {
            color: #212529 !important;
        }

        /* Ensure podium text is visible on light backgrounds */
        .podium-content h5,
        .podium-content h6,
        .podium-content p,
        .podium-content .small {
            color: #212529 !important;
        }

        /* Stat pills - semi-transparent bg with dark text */
        .stat-pill {
            background: rgba(255, 255, 255, 0.25) !important;
            color: #212529 !important;
            border: 1px solid rgba(0, 0, 0, 0.1);
            font-weight: 600 !important;
        }

        .stat-pill.gold {
            background: rgba(255, 215, 0, 0.3) !important;
            color: #856404 !important;
            border-color: rgba(255, 215, 0, 0.5);
        }

        /* Luxury card titles on light gradient backgrounds */
        .luxury-card .card-title,
        .luxury-card h3,
        .luxury-card h4 {
            color: #333 !important;
        }



        /* === [BARU] NOSTALGIA GALLERY STYLES === */
        .gallery-scroll-container {
            display: flex;
            overflow-x: auto;
            padding: 5px;
            scrollbar-width: none;
            /* Firefox */
        }

        .gallery-scroll-container::-webkit-scrollbar {
            display: none;
        }

        /* Chrome/Safari */

        .gallery-card {
            width: 140px;
            height: 210px;
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            background: #000;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.7;
            filter: grayscale(80%) sepia(30%);
            /* Efek Sedih/Nostalgia */
            transition: all 0.6s ease;
        }

        .gallery-card:hover .gallery-img {
            opacity: 1;
            filter: grayscale(0%) sepia(0%);
            transform: scale(1.1);
        }

        .gallery-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            font-size: 8px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 6px;
            color: white;
            text-transform: uppercase;
        }

        .gallery-date {
            position: absolute;
            bottom: 12px;
            right: 12px;
            color: white;
            font-size: 11px;
            font-weight: bold;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8);
        }

        .border-dashed {
            border: 2px dashed #dee2e6;
        }

        /* === BIRTHDAY CARD STYLES === */
        .birthday-card {
            background: linear-gradient(135deg, #FF3D77 0%, #FF9500 50%, #FFCC00 100%) !important;
            /* Vibrant Tropical Sunset Gradient (Anti-White) */
            position: relative;
            color: white !important;
            border-radius: 20px !important;
            border: none !important;
            box-shadow: 0 15px 35px rgba(255, 61, 119, 0.3) !important;
        }

        /* Darker version for different feel if needed */
        .birthday-card-alt {
            background: linear-gradient(135deg, #4158D0 0%, #C850C0 46%, #FFCC70 100%) !important;
        }

        /* Glassmorphism for Countdown */
        .glass-box {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 10px 15px;
            min-width: 70px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .text-shadow-glam {
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        /* Balloons Animation */
        .balloon {
            position: absolute;
            width: 60px;
            height: 70px;
            border-radius: 50% 50% 50% 50% / 40% 40% 60% 60%;
            background-color: rgba(255, 255, 255, 0.1);
            bottom: -80px;
            z-index: 0;
            animation: floatBalloon 10s infinite ease-in-out;
        }

        .balloon::before {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 20px;
            background: rgba(255, 255, 255, 0.3);
        }

        .b1 {
            left: 10%;
            background: rgba(255, 215, 0, 0.2);
            animation-duration: 8s;
            animation-delay: 0s;
            width: 50px;
            height: 60px;
        }

        .b2 {
            right: 15%;
            background: rgba(0, 255, 255, 0.15);
            animation-duration: 12s;
            animation-delay: 2s;
            width: 70px;
            height: 85px;
        }

        .b3 {
            left: 50%;
            background: rgba(255, 105, 180, 0.15);
            animation-duration: 10s;
            animation-delay: 5s;
        }

        @keyframes floatBalloon {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }

            20% {
                opacity: 1;
            }

            100% {
                transform: translateY(-300px) rotate(20deg);
                opacity: 0;
            }
        }

        /* === SLIDER LOGIC STYLES === */
        #slide-thumb {
            transition: transform 0.1s;
        }

        #slide-thumb:active {
            cursor: grabbing !important;
        }

        .animate-enter {
            animation: fadeInUp 0.5s ease-out forwards;
        }

        /* === EXISTING STYLES === */
        /* === LUXURY LEADERBOARD STYLES (NEW) === */

        /* 1. Card Container & Background */
        .luxury-card {
            background: linear-gradient(135deg, #ffffff 0%, #f9fbfd 100%);
            position: relative;
            transition: all 0.4s ease;
        }

        .luxury-bg-glow {
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 223, 0, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
            animation: rotateGlow 20s linear infinite;
            z-index: 0;
            pointer-events: none;
        }

        .luxury-bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(#E1E1E1 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.3;
            z-index: 0;
        }

        @keyframes rotateGlow {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .icon-box-luxury {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #FFF8E1, #FFF3C4);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 4px 10px rgba(255, 193, 7, 0.15);
        }

        .glass-badge {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            color: #444;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        /* 2. Podium Layout */
        .podium-luxury-container {
            min-height: 280px;
            margin-bottom: -30px;
            /* Overlap with block below */
        }

        .podium-step-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            position: relative;
            z-index: 2;
        }

        /* 3. Avatars & Glows */
        .podium-avatar-wrapper {
            position: relative;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .podium-avatar-wrapper:hover {
            transform: translateY(-8px) scale(1.02);
        }

        .luxury-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .luxury-avatar-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 4px solid #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: bold;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Winner Specifics */
        .main-winner {
            z-index: 10;
        }

        .main-winner .luxury-avatar,
        .main-winner .luxury-avatar-placeholder {
            width: 110px;
            height: 110px;
            border-width: 5px;
        }

        .crown-floating {
            position: absolute;
            top: -55px;
            left: 50%;
            transform: translateX(-50%) rotate(-5deg);
            animation: floatCrown 3s ease-in-out infinite;
            z-index: 20;
            filter: drop-shadow(0 5px 15px rgba(255, 215, 0, 0.4));
        }

        @keyframes floatCrown {

            0%,
            100% {
                transform: translateX(-50%) translateY(0) rotate(-5deg);
            }

            50% {
                transform: translateX(-50%) translateY(-10px) rotate(0deg);
            }
        }

        /* Glow Effects */
        .gold-glow::before {
            content: '';
            position: absolute;
            inset: -10px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.4) 0%, transparent 70%);
            z-index: -1;
            animation: pulseGlow 2s infinite;
        }

        /* Gradients */
        .gold-gradient {
            background: linear-gradient(135deg, #FFD700 0%, #FDB931 100%);
        }

        .silver-gradient {
            background: linear-gradient(135deg, #E0E0E0 0%, #BDBDBD 100%);
        }

        .bronze-gradient {
            background: linear-gradient(135deg, #CD7F32 0%, #A0522D 100%);
        }

        /* Rank Circles */
        .rank-circle {
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            color: white;
            border: 2px solid white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 5;
        }

        .rank-circle.gold {
            background: #FDB931;
        }

        .rank-circle.silver {
            background: #A9A9A9;
        }

        .rank-circle.bronze {
            background: #A0522D;
        }

        /* 4. Podium Blocks (The Steps) */
        .podium-block {
            width: 100%;
            border-radius: 16px 16px 0 0;
            padding: 20px 10px;
            position: relative;
            margin: 0 5px;
            clip-path: polygon(0 0, 100% 0, 95% 100%, 5% 100%);
            /* Tapered shape */
            backdrop-filter: blur(5px);
        }

        .gold-block {
            height: 180px;
            /* Sedikit lebih tinggi untuk muat info tambahan */
            background: linear-gradient(180deg, rgba(255, 236, 179, 0.4) 0%, rgba(255, 255, 255, 0.1) 100%);
            border-top: 4px solid #FFD700;
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.15);
        }

        .silver-block {
            height: 140px;
            background: linear-gradient(180deg, rgba(245, 245, 245, 0.4) 0%, rgba(255, 255, 255, 0.1) 100%);
            border-top: 4px solid #C0C0C0;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .bronze-block {
            height: 120px;
            background: linear-gradient(180deg, rgba(239, 219, 207, 0.4) 0%, rgba(255, 255, 255, 0.1) 100%);
            border-top: 4px solid #CD7F32;
            box-shadow: 0 10px 20px rgba(160, 82, 45, 0.05);
        }

        .podium-content {
            transform: translateY(5px);
        }

        .stat-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #fff;
            color: #555;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .stat-pill.gold {
            background: linear-gradient(45deg, #FFD700, #FDB931);
            color: #fff;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
            box-shadow: 0 4px 10px rgba(255, 215, 0, 0.3);
        }

        /* 5. Runner Up List */
        .runner-up-container {
            background: #fff;
            border-radius: 16px;
            padding: 10px;
            /* border: 1px solid #f0f0f0; */
        }

        .runner-up-item {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #f1f3f5;
            margin-bottom: 10px;
            transition: all 0.2s ease;
        }

        .runner-up-item:hover {
            border-color: #FFD700;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transform: translateX(5px);
        }

        .rank-number {
            font-family: 'Consolas', monospace;
            font-weight: 900;
            font-size: 18px;
            color: #d1d1d1;
            width: 30px;
        }

        .runner-avatar {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }

        .runner-avatar-placeholder {
            width: 40px;
            height: 40px;
            background: #eee;
            color: #888;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* 6. Sparkles */
        .sparkle {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle 2s infinite;
            z-index: 20;
            box-shadow: 0 0 5px #fff, 0 0 10px #FFD700;
        }

        .s1 {
            width: 4px;
            height: 4px;
            top: 0;
            left: 10%;
            animation-delay: 0.5s;
        }

        .s2 {
            width: 6px;
            height: 6px;
            top: 10%;
            right: 0;
            animation-delay: 1s;
        }

        .s3 {
            width: 3px;
            height: 3px;
            bottom: 10px;
            left: -5px;
            animation-delay: 1.5s;
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 0;
                transform: scale(0.5);
            }

            50% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        /* Small utilities */
        .small-font {
            font-size: 11px;
        }


        /* === EXISTING STYLES === */

        /* 1. Entrance Animation (Slide Up Fade) */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(0, 40px, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .animate-enter {
            opacity: 0;
            /* Awal tersembunyi */
            animation: fadeInUp 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        /* 2. Pulse Animation for Status Icon */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        .pulse-text {
            animation: pulseText 2s infinite;
        }

        @keyframes pulseText {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* 3. Live Indicator Dot */
        .live-indicator {
            width: 10px;
            height: 10px;
            background-color: #10b981;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 rgba(16, 185, 129, 0.4);
            animation: pulse 2s infinite;
        }

        /* 4. Hover Effects */
        .hover-float {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-float:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .hover-scale {
            transition: transform 0.2s ease;
        }

        .hover-scale:hover {
            transform: scale(1.02);
        }

        .scale-on-hover:hover {
            transform: scale(1.1);
        }

        .hover-shadow-lg {
            transition: box-shadow 0.3s ease;
        }

        .hover-shadow-lg:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        /* 5. Glassmorphism for Modal */
        .glass-effect {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        /* 6. Card Bank Styles */
        .card-bank {
            position: relative;
            min-height: 200px;
            border-radius: 16px;
            overflow: hidden;
            border: none;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .card-bank .card-body {
            position: relative;
            z-index: 2;
            padding: 24px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-grow: 1;
            gap: 15px;
            background: rgba(255, 255, 255, 0.05);
        }

        .card-bank-chip {
            width: 40px;
            height: 30px;
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            border-radius: 6px;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .card-bank-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 48px;
            opacity: 0.2;
        }

        .card-bank-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .card-bank-value {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1;
        }

        .card-bank-desc {
            font-size: 13px;
            opacity: 0.85;
            margin-bottom: 0;
        }

        .card-bank-pattern {
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 1;
        }

        /* Gradients */
        .gradient-purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .gradient-blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .gradient-green {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .gradient-orange {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .gradient-red {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .gradient-dark {
            background: linear-gradient(135deg, #2c3e50 0%, #000000 100%);
        }

        .card-id {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            border: none;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            color: white;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            font-family: 'Roboto', sans-serif;
        }

        .card-id .card-body {
            position: relative;
            z-index: 2;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-grow: 1;
            gap: 15px;
            background: rgba(255, 255, 255, 0.05);
        }

        .card-id-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-id-photo-wrapper {
            position: relative;
            z-index: 5;
        }

        .id-card-img {
            width: 60px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            transition: transform 0.2s ease-in-out;
        }

        .id-card-img:hover {
            transform: scale(1.1);
            border-color: #fff;
        }

        .id-card-img-placeholder {
            width: 60px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .card-id-logo {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
        }

        .card-id-logo i {
            font-size: 38px;
            margin-bottom: 4px;
            color: #ffed4e;
        }

        .card-id-details {
            flex-grow: 1;
        }

        .card-id-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            opacity: 0.7;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .card-id-name {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
            line-height: 1.2;
            font-family: 'Consolas', 'Courier New', monospace;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .card-id-division {
            font-size: 16px;
            font-weight: 500;
            opacity: 0.9;
            font-family: 'Consolas', 'Courier New', monospace;
        }

        .card-id-footer {
            margin-top: auto;
        }

        .card-action {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .card-status {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .status-card {
            padding: 24px;
            border-radius: 12px;
            border: 2px solid;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .status-success {
            border-color: #10b981;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        }

        .status-warning {
            border-color: #f59e0b;
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        }

        .status-info {
            border-color: #3b82f6;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }

        .status-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 28px;
            flex-shrink: 0;
        }

        .status-success .status-icon {
            background: #10b981;
            color: white;
        }

        .status-warning .status-icon {
            background: #f59e0b;
            color: white;
        }

        .status-info .status-icon {
            background: #3b82f6;
            color: white;
        }

        .badge {
            border-radius: 8px;
            font-weight: 600;
            padding: 6px 12px;
        }

        .btn {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .btn:active {
            transform: scale(0.95);
        }

        .btn-dark {
            background: #1a1a1a;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 12px 28px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-dark:hover {
            background: #000;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-outline-dark {
            border: 2px solid #1a1a1a;
            color: #1a1a1a;
            border-radius: 12px;
            font-weight: 600;
            padding: 12px 28px;
        }

        .btn-outline-dark:hover {
            background: #1a1a1a;
            color: white;
            transform: translateY(-2px);
        }

        /* ======================================================================= */
        /* LUXURY HALL OF FAME STYLES (MODERN VERSION)                             */
        /* ======================================================================= */

        .hall-of-fame-card {
            background: linear-gradient(145deg, #0f0f0f 0%, #1a1a1a 100%) !important;
            border-radius: 24px !important;
            border: 1px solid rgba(255, 215, 0, 0.15) !important;
            position: relative;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important;
        }

        /* Efek Cahaya Spotlight di Background */
        .spotlight {
            position: absolute;
            top: -20%;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            height: 140%;
            background: radial-gradient(circle at 50% 0%, rgba(255, 215, 0, 0.08) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .winner-memory-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            padding: 1.5rem !important;
            position: relative;
            overflow: hidden;
        }

        .winner-memory-card:hover {
            background: rgba(255, 255, 255, 0.07);
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(255, 215, 0, 0.4);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5);
        }

        /* Efek Grayscale-Nostalgia yang Halus */
        .grayscale-memory {
            filter: grayscale(40%) contrast(1.1);
            /* Tidak terlalu gelap agar tetap modern */
            transition: all 0.5s ease;
            border: 3px solid rgba(255, 255, 255, 0.2);
        }

        .winner-memory-card:hover .grayscale-memory {
            filter: grayscale(0%) contrast(1);
            border-color: #ffd700;
            transform: rotate(3deg);
        }

        /* Rank Badge Modern */
        .rank-badge-mini {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            /* Bentuk kotak membulat lebih modern dari lingkaran */
            font-size: 13px;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            transform: rotate(12deg);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            color: #000;
        }

        .rank-badge-mini.gold {
            background: linear-gradient(135deg, #ffd700, #b8860b);
        }

        .rank-badge-mini.silver {
            background: linear-gradient(135deg, #e0e0e0, #757575);
        }

        .rank-badge-mini.bronze {
            background: linear-gradient(135deg, #cd7f32, #8b4513);
        }

        /* Tipografi Teks */
        .winner-memory-card h6 {
            font-size: 16px;
            letter-spacing: 0.5px;
            margin-top: 10px;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .winner-memory-card .text-warning {
            font-size: 11px !important;
            font-weight: 600;
            text-transform: uppercase;
            opacity: 0.8;
        }

        /* Badge Kehadiran (Pill) */
        .attendance-pill-custom {
            background: rgba(255, 215, 0, 0.1);
            color: #ffd700;
            border: 1px solid rgba(255, 215, 0, 0.2);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 15px;
            display: inline-block;
        }

        .winner-memory-card:hover .attendance-pill-custom {
            background: #ffd700;
            color: #000;
        }

        @media (max-width: 768px) {
            .card-bank-value {
                font-size: 28px;
            }

            .card-bank {
                min-height: 180px;
                margin-bottom: 20px;
            }

            .card-id {
                min-height: 200px;
            }

            .card-id-name {
                font-size: 20px;
            }

            .id-card-img,
            .id-card-img-placeholder {
                width: 50px;
                height: 60px;
            }

            #greeting-text {
                font-size: 0.8rem;
            }

            h3.fw-bold {
                font-size: 1.5rem;
            }

            /* Responsive Podium */
            .luxury-avatar,
            .luxury-avatar-placeholder {
                width: 60px;
                height: 60px;
                font-size: 20px;
            }

            .main-winner .luxury-avatar,
            .main-winner .luxury-avatar-placeholder {
                width: 80px;
                height: 80px;
            }

            .crown-floating {
                top: -45px;
            }

            .crown-floating img {
                width: 40px;
            }

            .podium-block {
                height: auto;
                min-height: 80px;
            }
        }
    </style>
@endpush

@push('scripts')
    {{-- QRCode Lib --}}
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

    <script>


        // --- DISMISS LIBUR NOTICE POPUP ---
        function dismissLiburNotice() {
            const popup = document.getElementById('libur-notice-popup');
            if (popup) {
                popup.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                popup.style.opacity = '0';
                popup.style.transform = 'translateY(-20px)';
                setTimeout(() => popup.remove(), 300);
                // Simpan ke localStorage agar tidak muncul lagi selama 7 hari
                localStorage.setItem('libur_notice_dismissed', Date.now());
            }
        }

        // Cek localStorage saat load - sembunyikan jika sudah di-dismiss dalam 7 hari terakhir
        document.addEventListener('DOMContentLoaded', function () {
            const dismissed = localStorage.getItem('libur_notice_dismissed');
            if (dismissed) {
                const dismissedTime = parseInt(dismissed);
                const sevenDays = 7 * 24 * 60 * 60 * 1000;
                if (Date.now() - dismissedTime < sevenDays) {
                    const popup = document.getElementById('libur-notice-popup');
                    if (popup) popup.remove();
                }
            }
        });

        function previewGalleryImage(src, title, date) {
            const modal = new bootstrap.Modal(document.getElementById('galleryPreviewModal'));
            document.getElementById('galleryPreviewImg').src = src;
            document.getElementById('galleryPreviewTitle').innerText = title;
            document.getElementById('galleryPreviewDate').innerText = date;
            modal.show();
        }

        document.addEventListener('DOMContentLoaded', function () {

            // --- [BARU] SLIDER LOGIC ---
            const track = document.getElementById('slide-track');
            const thumb = document.getElementById('slide-thumb');
            const sliderView = document.getElementById('slider-view');
            const cameraView = document.getElementById('camera-view');
            const actionsContainer = document.getElementById('cross-day-actions'); // Container tombol2

            if (track && thumb) {
                let isDragging = false;
                let startX;
                let trackWidth = track.clientWidth;
                let thumbWidth = thumb.clientWidth;
                let maxMove = trackWidth - thumbWidth - 8; // 8px padding adjustment

                // Init size update
                window.addEventListener('resize', () => {
                    trackWidth = track.clientWidth;
                    maxMove = trackWidth - thumbWidth - 8;
                });

                // Start
                const startDrag = (e) => {
                    isDragging = true;
                    startX = (e.type === 'touchstart') ? e.touches[0].clientX : e.clientX;
                    thumb.style.transition = 'none';
                };

                // Move
                const drag = (e) => {
                    if (!isDragging) return;

                    const clientX = (e.type === 'touchmove') ? e.touches[0].clientX : e.clientX;
                    const deltaX = clientX - startX;

                    // Limit 0 to maxMove
                    let moveX = Math.max(0, Math.min(deltaX, maxMove));
                    thumb.style.transform = `translateX(${moveX}px)`;

                    // Fade text based on percentage
                    const percentage = moveX / maxMove;
                    const text = track.querySelector('span');
                    if (text) text.style.opacity = 1 - percentage;
                };

                // End
                const endDrag = () => {
                    if (!isDragging) return;
                    isDragging = false;
                    thumb.style.transition = 'transform 0.2s ease-out';

                    const style = window.getComputedStyle(thumb);
                    const matrix = new DOMMatrix(style.transform);
                    const currentTranslateX = matrix.m41;

                    if (currentTranslateX > (maxMove * 0.8)) {
                        // SUCCESS
                        thumb.style.transform = `translateX(${maxMove}px)`;
                        finishSlide();
                    } else {
                        // RESET
                        thumb.style.transform = `translateX(0px)`;
                        const text = track.querySelector('span');
                        if (text) text.style.opacity = 0.75;
                    }
                };

                // Add Listeners
                thumb.addEventListener('mousedown', startDrag);
                thumb.addEventListener('touchstart', startDrag);

                document.addEventListener('mousemove', drag);
                document.addEventListener('touchmove', drag);

                document.addEventListener('mouseup', endDrag);
                document.addEventListener('touchend', endDrag);

                function finishSlide() {
                    // 1. UI Changes (Visual Feedback)
                    thumb.innerHTML = '<i class="mdi mdi-loading mdi-spin text-success fs-4"></i>'; // Loading icon
                    track.style.backgroundColor = '#d1fae5';

                    // 2. AJAX Request to Confirm Overtime
                    const attendanceId = "{{ $myAttendanceToday->id ?? 0 }}";

                    fetch(`/attendance/${attendanceId}/confirm-overtime`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            // Success
                            thumb.innerHTML = '<i class="mdi mdi-check text-success fs-4"></i>';

                            setTimeout(() => {
                                // Sembunyikan wrapper slider & tombol skip
                                const confirmationWrapper = document.getElementById(
                                    'confirmation-wrapper');
                                if (confirmationWrapper) confirmationWrapper.classList.add('d-none');

                                // Munculkan kamera
                                if (cameraView) cameraView.classList.remove('d-none');
                            }, 500);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Gagal mengupdate status lembur. Silahkan refresh halaman.');
                        });
                }
            }

            // --- [FIX] LIVE CLOCK WITH BRANCH TIMEZONE ---
            function updateClock() {
                // Gunakan Timezone yang dikirim dari Controller
                const timeZone = "{{ $current_timezone }}";

                const now = new Date();
                const timeString = now.toLocaleTimeString('en-US', {
                    timeZone: timeZone, // Kunci utama: Pakai timezone cabang
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });

                const clockElement = document.getElementById('realtime-clock');
                if (clockElement) clockElement.innerText = timeString;

                // Greeting logic (Sesuai jam lokal cabang)
                // Kita perlu ambil jam (0-23) dari string waktu lokal
                const localHour = parseInt(timeString.split(':')[0]);
                const greetingElements = document.querySelectorAll('#greeting-text, .greeting-text-mobile');

                let greeting = 'Selamat Datang,';
                if (localHour >= 5 && localHour < 12) greeting = 'Selamat Pagi,';
                else if (localHour >= 12 && localHour < 15) greeting = 'Selamat Siang,';
                else if (localHour >= 15 && localHour < 18) greeting = 'Selamat Sore,';
                else greeting = 'Selamat Malam,';

                greetingElements.forEach(el => {
                    el.innerText = greeting;
                });
            }

            setInterval(updateClock, 1000);
            updateClock(); // Run immediately

            // 2. [BARU] COUNT UP ANIMATION (Angka naik dari 0)
            const counters = document.querySelectorAll('.count-up');
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const duration = 2000; // 2 detik
                const increment = target / (duration / 16); // 60fps

                let current = 0;
                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.innerText = Math.ceil(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCounter();
            });

            // --- [BARU] BIRTHDAY COUNTDOWN SCRIPT ---
            @if (isset($birthdayData) && !$birthdayData['is_today'])
                const targetDate = new Date("{{ $birthdayData['date'] }}T00:00:00");

                function updateCountdown() {
                    const now = new Date();
                    const diff = targetDate - now;

                    if (diff <= 0) {
                        // Jika waktu habis (masuk jam 00:00 ultah), reload biar tampilan berubah jadi HARI H
                        location.reload();
                        return;
                    }

                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                    // Update DOM
                    if (document.getElementById('cd-days')) document.getElementById('cd-days').innerText = days;
                    if (document.getElementById('cd-hours')) document.getElementById('cd-hours').innerText = hours
                        .toString().padStart(2, '0');
                    if (document.getElementById('cd-minutes')) document.getElementById('cd-minutes').innerText =
                        minutes.toString().padStart(2, '0');
                    if (document.getElementById('cd-seconds')) document.getElementById('cd-seconds').innerText =
                        seconds.toString().padStart(2, '0');
                }

                setInterval(updateCountdown, 1000);
                updateCountdown();
            @endif

                // --- SCRIPT QR CODE ---
                @if (Auth::user()->qr_code_value)
                    const qrValue = "{{ Auth::user()->qr_code_value }}";

                    new QRCode(document.getElementById("dashboard-qrcode"), {
                        text: qrValue,
                        width: 64,
                        height: 64,
                        colorDark: "#000000",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.H
                    });

                    var qrModal = document.getElementById('qrModal');
                    if (qrModal && qrModal.parentElement !== document.body) {
                        document.body.appendChild(qrModal); // Fix modal backdrop overlay issue
                    }
                    if (qrModal) {
                        qrModal.addEventListener('show.bs.modal', function (event) {
                            if (qrModal.parentElement !== document.body) {
                                document.body.appendChild(qrModal);
                            }
                            var qrContainer = document.getElementById('qrcode-modal-display');
                            if (qrContainer) {
                                qrContainer.innerHTML = '';
                                new QRCode(qrContainer, {
                                    text: qrValue,
                                    width: 256,
                                    height: 256,
                                });
                            }
                        });
                    }
                @endif

                                                                                                                                                                                                                // --- SCRIPT CHART ---
                                                                                                                                                                                                                const ctx = document.getElementById('attendancePieChart').getContext('2d');
            Chart.defaults.font.family = "'Inter', 'Helvetica', 'Arial', sans-serif";

            @if (auth()->user()->role == 'admin')
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Tepat Waktu', 'Terlambat', 'Pulang Cepat', 'Pending', 'Tidak Hadir'],
                        datasets: [{
                            data: [{{ $stats['on_time'] }}, {{ $stats['late'] }},
                                                                                                                                                                                                                                                                                                                                                                                                                        {{ $stats['early'] }}, {{ $stats['pending'] }},
                                {{ $stats['absent'] }}
                            ],
                            backgroundColor: ['#00d25b', '#ffab00', '#fc424a', '#0090e7',
                                '#8c94a3'
                            ],
                            borderWidth: 0,
                            hoverOffset: 10 // Efek hover keluar
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            animateScale: true,
                            animateRotate: true
                        },
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    usePointStyle: true,
                                    padding: 20
                                }
                            }
                        },
                        cutout: '75%'
                    }
                });
            @elseif (auth()->user()->role == 'audit')
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Terverifikasi', 'Pending', 'Terlambat'],
                        datasets: [{
                            data: [{{ $stats['verified'] }}, {{ $stats['pending'] }},
                                {{ $stats['late'] }}
                            ],
                            backgroundColor: ['#00d25b', '#ffab00', '#fc424a'],
                            borderWidth: 0,
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            @elseif (auth()->user()->role == 'security')
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Scan Masuk', 'Scan Pulang'],
                        datasets: [{
                            data: [{{ $stats['check_in_scans'] }},
                                {{ $stats['check_out_scans'] }}
                            ],
                            backgroundColor: ['#00d25b', '#0090e7'],
                            borderWidth: 0,
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '60%',
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            @else
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Tepat Waktu', 'Terlambat', 'Pulang Cepat', 'Pending'],
                        datasets: [{
                            data: [{{ $stats['on_time'] }}, {{ $stats['late'] }},
                                                                                                                                                                                                                                                                                                                                                                                                                        {{ $stats['early'] }}, {{ $stats['pending'] }}
                            ],
                            backgroundColor: ['#00d25b', '#ffab00', '#fc424a', '#8c94a3'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            @endif

                                                                                                                                                                                                                // --- MODAL FOTO PROFIL ---
                                                                                                                                                                                                                var profilePhotoModal = document.getElementById('profilePhotoModal');
            if (profilePhotoModal) {
                profilePhotoModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var src = button.getAttribute('data-src');
                    var modalImg = document.getElementById('profileModalImageSrc');
                    modalImg.src = src;
                });
            }
        });

        // ===============================================
        // MOTIVATIONAL QUOTE FUNCTIONALITY
        // ===============================================
        // ===============================================
        // MOTIVATIONAL QUOTE FUNCTIONALITY
        // ===============================================

        // Backup quotes in case API fails
        const backupQuotes = [
            { text: "Kesuksesan adalah hasil dari persiapan, kerja keras, dan belajar dari kegagalan.", author: "Colin Powell" },
            { text: "Satu-satunya cara untuk melakukan pekerjaan hebat adalah dengan mencintai apa yang kamu lakukan.", author: "Steve Jobs" },
            { text: "Jangan menunggu. Waktu tidak akan pernah tepat.", author: "Napoleon Hill" },
            { text: "Masa depan adalah milik mereka yang percaya pada keindahan mimpi-mimpi mereka.", author: "Eleanor Roosevelt" },
            { text: "Jangan biarkan kemarin mengambil terlalu banyak hari ini.", author: "Will Rogers" }
        ];

        async function fetchRandomQuote() {
            try {
                // Timeout 3 detik agar tidak nge-hang kalau API lambat
                const controller = new AbortController();
                const timeout = setTimeout(() => controller.abort(), 3000);

                const response = await fetch('https://dummyjson.com/quotes/random', { signal: controller.signal });
                clearTimeout(timeout);
                if (!response.ok) throw new Error('Quote API response was not ok');
                const data = await response.json();

                const originalText = data.quote;
                const author = data.author;

                // Translate ke Bahasa Indonesia (timeout 3 detik juga)
                try {
                    const trController = new AbortController();
                    const trTimeout = setTimeout(() => trController.abort(), 3000);
                    const translateUrl = `https://api.mymemory.translated.net/get?q=${encodeURIComponent(originalText)}&langpair=en|id`;
                    const trResponse = await fetch(translateUrl, { signal: trController.signal });
                    clearTimeout(trTimeout);
                    const trData = await trResponse.json();

                    if (trData && trData.responseData && trData.responseData.translatedText) {
                        return {
                            text: trData.responseData.translatedText,
                            author: author
                        };
                    }
                } catch (trError) {
                    console.warn('Translation failed, showing English:', trError);
                }

                return {
                    text: originalText,
                    author: author
                };

            } catch (error) {
                console.error('Failed to fetch quote:', error);
                return null;
            }
        }

        async function getDailyQuote() {
            // Try to fetch a fresh quote first
            const quote = await fetchRandomQuote();
            if (quote) return quote;

            // Fallback
            const today = new Date();
            const dayOfYear = Math.floor((today - new Date(today.getFullYear(), 0, 0)) / (1000 * 60 * 60 * 24));
            const index = dayOfYear % backupQuotes.length;
            return backupQuotes[index];
        }

        async function refreshQuote() {
            // Show loading state
            const quoteEl = document.getElementById('motivational-quote');
            const authorEl = document.getElementById('author-name');

            if (quoteEl) quoteEl.style.opacity = '0.5';

            // Always try to fetch new random quote
            let quote = await fetchRandomQuote();

            // If failed, use random backup
            if (!quote) {
                const randomIndex = Math.floor(Math.random() * backupQuotes.length);
                quote = backupQuotes[randomIndex];
            }

            displayQuote(quote);
        }

        function displayQuote(quote) {
            const quoteEl = document.getElementById('motivational-quote');
            const authorEl = document.getElementById('author-name');

            if (!quoteEl || !authorEl) return;

            quoteEl.style.opacity = '0';
            authorEl.style.opacity = '0';

            setTimeout(() => {
                quoteEl.textContent = quote.text;
                authorEl.textContent = quote.author;
                quoteEl.style.opacity = '1';
                authorEl.style.opacity = '1';
            }, 300);

            // Also refresh background image
            refreshBackgroundImage();
        }

        // Background images dari Unsplash (ukuran kecil untuk performa)
        const natureBackgrounds = [
            'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&h=200&fit=crop&q=60', // Mountains
            'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=600&h=200&fit=crop&q=60', // Forest
            'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&h=200&fit=crop&q=60', // Foggy mountains
            'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=600&h=200&fit=crop&q=60', // Forest light
            'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=600&h=200&fit=crop&q=60', // Mountain lake
            'https://images.unsplash.com/photo-1426604966848-d7adac402bff?w=600&h=200&fit=crop&q=60', // Valley
            'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?w=600&h=200&fit=crop&q=60', // Green hills
            'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=600&h=200&fit=crop&q=60', // Lake sunset
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&h=200&fit=crop&q=60', // Beach
            'https://images.unsplash.com/photo-1518173946687-a4c036bc8ce8?w=600&h=200&fit=crop&q=60', // Sky clouds
            'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=600&h=200&fit=crop&q=60', // Starry mountain
            'https://images.unsplash.com/photo-1433086966358-54859d0ed716?w=600&h=200&fit=crop&q=60', // Waterfall
            'https://images.unsplash.com/photo-1465919292999-00f5a4e5861b?w=600&h=200&fit=crop&q=60', // Misty forest
            'https://images.unsplash.com/photo-1491002052546-bf38f186af56?w=600&h=200&fit=crop&q=60', // Aurora
            'https://images.unsplash.com/photo-1494500764479-0c8f2919a3d8?w=600&h=200&fit=crop&q=60'  // Night sky
        ];

        function refreshBackgroundImage() {
            const bgEl = document.getElementById('quote-bg-image');
            if (!bgEl) return;

            bgEl.style.opacity = '0.3';

            const randomIndex = Math.floor(Math.random() * natureBackgrounds.length);
            const newImage = new Image();
            newImage.onload = function () {
                bgEl.style.backgroundImage = `url('${natureBackgrounds[randomIndex]}')`;
                bgEl.style.opacity = '1';
            };
            newImage.src = natureBackgrounds[randomIndex];
        }

        function getDailyBackgroundImage() {
            const today = new Date();
            const dayOfYear = Math.floor((today - new Date(today.getFullYear(), 0, 0)) / (1000 * 60 * 60 * 24));
            const index = dayOfYear % natureBackgrounds.length;
            return natureBackgrounds[index];
        }

        // Inisialisasi quote (deferred agar tidak block render halaman)
        document.addEventListener('DOMContentLoaded', function () {
            // Tampilkan backup quote dulu secara instant
            const today = new Date();
            const dayOfYear = Math.floor((today - new Date(today.getFullYear(), 0, 0)) / (1000 * 60 * 60 * 24));
            const index = dayOfYear % backupQuotes.length;
            displayQuote(backupQuotes[index]);

            // Lalu fetch quote dari API di background (tidak blocking)
            setTimeout(async function() {
                const quote = await fetchRandomQuote();
                if (quote) displayQuote(quote);
            }, 100);
        });

        // ============================================
        // DOCUMENT WARNING POPUP FUNCTIONS
        // ============================================
        function closeDocumentWarning() {
            const modal = document.getElementById('documentWarningModal');
            if (modal) {
                modal.style.animation = 'fadeOutOverlay 0.3s ease forwards';
                setTimeout(() => {
                    modal.style.display = 'none';
                }, 300);
            }
        }

        // Add fade out animation
        const styleEl = document.createElement('style');
        styleEl.textContent = `
                                                                                @keyframes fadeOutOverlay {
                                                                                    from { opacity: 1; }
                                                                                    to { opacity: 0; }
                                                                                }
                                                                            `;
        document.head.appendChild(styleEl);

        // Optional: Confetti Effect Function (Placeholder)
        function confettiEffect() {
            // Placeholder
        }

        // ============================================
        // QUICK KOREKSI ABSENSI DARI DASHBOARD
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('modalKoreksiDashboard');
            const delForm = document.getElementById('formDeleteAttendanceDay');

            // 1. PINDAHKAN SEMUA MODAL & FORM KE <body>
            // Ini WAJIB untuk mengatasi isu backdrop modal menutupi (niban) modal dan membuatnya abu-abu
            ['qrModal', 'profilePhotoModal', 'galleryPreviewModal', 'modalKoreksiDashboard'].forEach(function(mId) {
                var el = document.getElementById(mId);
                if (el && el.parentElement !== document.body) {
                    document.body.appendChild(el);
                }
            });
            if (delForm && delForm.parentElement !== document.body) {
                document.body.appendChild(delForm);
            }

            // 2. RESPONSIVE FLOATING TOOLTIP UNTUK STATUS CELLS
            // Mengatasi tooltip terpotong (clipped) oleh overflow atau sticky column di tabel kalender
            let calTooltip = document.getElementById('calFloatingTooltip');
            if (!calTooltip) {
                calTooltip = document.createElement('div');
                calTooltip.id = 'calFloatingTooltip';
                document.body.appendChild(calTooltip);
            }

            // Prep: set data-cal-tip attribute pada semua status cells (tanpa event listener individual)
            const allCells = document.querySelectorAll('.status-cell');
            allCells.forEach(cell => {
                const label = cell.getAttribute('data-status-label') || cell.getAttribute('title');
                if (label) {
                    cell.setAttribute('data-cal-tip', label);
                    cell.removeAttribute('title');
                }
            });

            // Event Delegation pada document: satu listener untuk semua tooltip
            document.addEventListener('mouseover', function(e) {
                const cell = e.target.closest('.status-cell[data-cal-tip]');
                if (!cell) return;

                const tip = cell.getAttribute('data-cal-tip');
                if (!tip) return;

                const canKoreksi = cell.getAttribute('data-can-koreksi') === '1';
                calTooltip.innerHTML = `<div class="fw-bold">${tip}</div>${canKoreksi ? '<div style="font-size: 10px; color: #38bdf8; margin-top: 3px;"><i class="mdi mdi-cursor-default-click"></i> Klik untuk koreksi data</div>' : ''}`;
                calTooltip.style.display = 'block';

                const rect = cell.getBoundingClientRect();
                const tipRect = calTooltip.getBoundingClientRect();

                let top = rect.top - tipRect.height - 8;
                if (top < 10) top = rect.bottom + 8;

                let left = rect.left + (rect.width / 2) - (tipRect.width / 2);
                if (left < 10) left = 10;
                if (left + tipRect.width > window.innerWidth - 10) {
                    left = window.innerWidth - tipRect.width - 10;
                }

                calTooltip.style.top = top + 'px';
                calTooltip.style.left = left + 'px';
                calTooltip.style.opacity = '1';
            });

            document.addEventListener('mouseout', function(e) {
                const cell = e.target.closest('.status-cell[data-cal-tip]');
                if (!cell) return;
                // Cek apakah relatedTarget masih di dalam cell yang sama
                if (cell.contains(e.relatedTarget)) return;
                if (calTooltip) {
                    calTooltip.style.opacity = '0';
                    calTooltip.style.display = 'none';
                }
            });

            // 3. EVENT HANDLER KLIK CELL UNTUK KOREKSI DATA (Document Event Delegation)
            let currentCellData = {};

            // Delegation pada document: pasti menangkap klik pada setiap .js-koreksi-cell atau area td di sekitarnya
            document.addEventListener('click', function(e) {
                // Jangan proses jika yang diklik adalah tombol/link lain di luar kalender
                const cell = e.target.closest('.js-koreksi-cell') || 
                             (e.target.closest('td') ? e.target.closest('td').querySelector('.js-koreksi-cell') : null);
                if (!cell) return;
                e.preventDefault();

                const targetModal = document.getElementById('modalKoreksiDashboard');
                if (!targetModal) return;

                const form = document.getElementById('formKoreksiDashboard');
                const methodInput = document.getElementById('koreksiMethodInput');
                const subTitle = document.getElementById('koreksiSubTitle');
                const userNameEl = document.getElementById('koreksiUserName');
                const branchDateEl = document.getElementById('koreksiBranchDate');
                const badgeStatus = document.getElementById('koreksiBadgeStatus');
                const userIdInput = document.getElementById('koreksiUserId');
                const dateInput = document.getElementById('koreksiDate');
                const checkInInput = document.getElementById('koreksiCheckInTime');
                const checkOutInput = document.getElementById('koreksiCheckOutTime');
                const statusSelect = document.getElementById('koreksiPresenceStatus');
                const auditNoteTextarea = document.getElementById('koreksiAuditNote');
                const auditPhotoInput = document.getElementById('koreksiAuditPhoto');
                const mapContainer = document.getElementById('koreksiMapContainer');
                const mapLink = document.getElementById('koreksiMapLink');
                const btnDeleteDay = document.getElementById('btnDeleteDay');

                // Sembunyikan floating tooltip saat diklik
                if (calTooltip) {
                    calTooltip.style.opacity = '0';
                    calTooltip.style.display = 'none';
                }

                // Pastikan modal berada langsung di body agar backdrop tidak menutupi modal
                if (targetModal.parentElement !== document.body) {
                    document.body.appendChild(targetModal);
                }

                const tr = cell.closest('tr');
                const d = cell.dataset;
                currentCellData = {
                    userId: d.userId || tr?.dataset?.userId || '',
                    userName: d.userName || tr?.dataset?.userName || '',
                    branchName: d.branchName || tr?.dataset?.branchName || '',
                    date: d.date,
                    dateFormatted: d.dateFormatted,
                    attId: d.attId,
                    checkIn: d.checkIn,
                    checkOut: d.checkOut,
                    presenceStatus: d.presenceStatus || 'Masuk',
                    auditNote: d.auditNote || '',
                    lat: d.lat,
                    lng: d.lng,
                    hasRecord: d.hasRecord === '1',
                    statusLabel: d.statusLabel || ''
                };

                // Header & Info Banner
                if (subTitle) subTitle.textContent = `${currentCellData.userName} • ${currentCellData.dateFormatted}`;
                if (userNameEl) userNameEl.textContent = currentCellData.userName;
                if (branchDateEl) branchDateEl.textContent = `${currentCellData.branchName} • ${currentCellData.dateFormatted}`;
                if (badgeStatus) badgeStatus.textContent = currentCellData.statusLabel || currentCellData.presenceStatus;

                // Hidden inputs
                if (userIdInput) userIdInput.value = currentCellData.userId;
                if (dateInput) dateInput.value = currentCellData.date;

                // Times
                if (checkInInput) checkInInput.value = currentCellData.checkIn || '';
                if (checkOutInput) checkOutInput.value = currentCellData.checkOut || '';

                // Select Status (case-insensitive match)
                if (statusSelect) {
                    const targetStatus = (currentCellData.presenceStatus || '').trim().toLowerCase();
                    let matched = false;
                    for (let i = 0; i < statusSelect.options.length; i++) {
                        if (statusSelect.options[i].value.toLowerCase() === targetStatus) {
                            statusSelect.selectedIndex = i;
                            matched = true;
                            break;
                        }
                    }
                    if (!matched) {
                        statusSelect.value = 'Masuk';
                    }
                }

                // Reset photo & note
                if (auditPhotoInput) auditPhotoInput.value = '';
                if (auditNoteTextarea) auditNoteTextarea.value = currentCellData.auditNote;

                // Maps link
                if (mapContainer && mapLink) {
                    if (currentCellData.lat && currentCellData.lng) {
                        mapLink.href = `https://maps.google.com/?q=${currentCellData.lat},${currentCellData.lng}`;
                        mapContainer.classList.remove('d-none');
                    } else {
                        mapContainer.classList.add('d-none');
                    }
                }

                // Action & Method
                if (form) {
                    if (currentCellData.attId) {
                        form.action = `/attendance/${currentCellData.attId}/audit-update`;
                        if (methodInput) {
                            methodInput.value = 'PUT';
                            methodInput.disabled = false;
                        }
                    } else {
                        form.action = "{{ route('audit.store.attendance') }}";
                        if (methodInput) {
                            methodInput.disabled = true;
                        }
                    }
                }

                // Delete button visibility
                if (btnDeleteDay) {
                    if (currentCellData.hasRecord) {
                        btnDeleteDay.style.display = 'inline-block';
                    } else {
                        btnDeleteDay.style.display = 'none';
                    }
                }

                // Tampilkan modal secara clean
                try {
                    let modalShown = false;
                    if (window.bootstrap && bootstrap.Modal) {
                        let modalInstance = null;
                        if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                            modalInstance = bootstrap.Modal.getOrCreateInstance(targetModal);
                        } else if (typeof bootstrap.Modal.getInstance === 'function') {
                            modalInstance = bootstrap.Modal.getInstance(targetModal) || new bootstrap.Modal(targetModal);
                        } else {
                            modalInstance = new bootstrap.Modal(targetModal);
                        }
                        if (modalInstance) {
                            modalInstance.show();
                            modalShown = true;
                        }
                    }
                    if (!modalShown && window.$ && typeof $('#modalKoreksiDashboard').modal === 'function') {
                        $('#modalKoreksiDashboard').modal('show');
                    }
                } catch(err) {
                    console.error('Modal show error:', err);
                    if (window.$ && typeof $('#modalKoreksiDashboard').modal === 'function') {
                        $('#modalKoreksiDashboard').modal('show');
                    }
                }
            });


            // Handle Delete Attendance Day
            const btnDeleteAttendanceDay = document.getElementById('btnDeleteDay');
            if (btnDeleteAttendanceDay) {
                btnDeleteAttendanceDay.addEventListener('click', function() {
                    if (!currentCellData.userId || !currentCellData.date) return;
                    const confirmMsg = `HAPUS BERSIH: Yakin ingin menghapus semua data (Absen & Izin/Libur) untuk karyawan "${currentCellData.userName}" pada tanggal ${currentCellData.dateFormatted}?\n\nData absensi hari ini akan dihapus dan kembali bersih (seperti belum pernah absen).`;
                    if (confirm(confirmMsg)) {
                        const delUser = document.getElementById('deleteDayUserId');
                        const delDate = document.getElementById('deleteDayDate');
                        const delFormEl = document.getElementById('formDeleteAttendanceDay');
                        if (delUser && delDate && delFormEl) {
                            delUser.value = currentCellData.userId;
                            delDate.value = currentCellData.date;
                            delFormEl.submit();
                        }
                    }
                });
            }
        });

    </script>
@endpush