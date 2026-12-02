@extends('layout.master')

@section('title', 'Monitoring Wrapped ' . $year)
@section('heading', 'Monitoring Wrapped ' . $year)

@section('content')
<div class="row">
    <div class="col-12">

        @if (!$tableReady)
            <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
                <i class="mdi mdi-alert-outline me-1"></i>
                Tabel <code>wrapped_views</code> belum ada di database. Silakan jalankan <code>php artisan migrate</code> terlebih dahulu agar data penonton mulai tercatat.
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-bold text-uppercase mb-1">Sudah Buka (≥1 Slide)</div>
                        <div class="h3 fw-bold text-primary mb-0">{{ $viewedCount }}</div>
                        <small class="text-muted">dari {{ $totalEmployees }} karyawan aktif</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-bold text-uppercase mb-1">Tonton Sampai Habis (9/9)</div>
                        <div class="h3 fw-bold text-success mb-0">{{ $completedCount }}</div>
                        <small class="text-muted">selesai semua slide</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-bold text-uppercase mb-1">Belum Buka</div>
                        <div class="h3 fw-bold text-danger mb-0">{{ $unviewedCount }}</div>
                        <small class="text-muted">belum pernah membuka</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                    <div class="card-body p-3">
                        <div class="text-muted small fw-bold text-uppercase mb-1">Partisipasi</div>
                        <div class="h3 fw-bold text-dark mb-0">{{ $totalEmployees > 0 ? round(($viewedCount / $totalEmployees) * 100) : 0 }}%</div>
                        <small class="text-muted">Wrapped {{ $year }}</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.wrapped-views.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold mb-1">Cari Nama / ID Login</label>
                        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama karyawan...">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-bold mb-1">Cabang</label>
                        <select name="branch_id" class="form-select form-select-sm">
                            <option value="">Semua Cabang</option>
                            @foreach ($branches as $br)
                                <option value="{{ $br->id }}" {{ (string) $branchId === (string) $br->id ? 'selected' : '' }}>
                                    {{ $br->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-bold mb-1">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="viewed" {{ $statusFilter === 'viewed' ? 'selected' : '' }}>Sudah Buka (≥1 Slide)</option>
                            <option value="completed" {{ $statusFilter === 'completed' ? 'selected' : '' }}>Selesai (9/9 Slide)</option>
                            <option value="unviewed" {{ $statusFilter === 'unviewed' ? 'selected' : '' }}>Belum Buka</option>
                            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Karyawan</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Filter</button>
                        <a href="{{ route('admin.wrapped-views.index') }}" class="btn btn-light btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Daftar Karyawan --}}
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="mdi mdi-account-eye-outline text-primary me-1"></i>
                    Daftar Penonton Wrapped {{ $year }}
                </h5>
                <span class="badge bg-light text-dark border">{{ $filteredRows->count() }} Orang</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Nama Karyawan</th>
                            <th>Cabang / Divisi</th>
                            <th>Progress Slide</th>
                            <th class="text-center">Total Buka</th>
                            <th>Pertama Buka</th>
                            <th class="pe-3">Terakhir Buka</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($filteredRows as $idx => $row)
                            <tr>
                                <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $row->user->name }}</div>
                                    <small class="text-muted">{{ $row->user->login_id }} · {{ strtoupper(str_replace('_', ' ', $row->user->role)) }}</small>
                                </td>
                                <td>
                                    <div>{{ $row->user->branch->name ?? '-' }}</div>
                                    <small class="text-muted">{{ $row->user->division->name ?? '-' }}</small>
                                </td>
                                <td style="min-width: 150px;">
                                    @if ($row->has_viewed)
                                        @php $pct = round(($row->max_slide / 9) * 100); @endphp
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge {{ $row->max_slide >= 9 ? 'bg-success' : 'bg-primary' }}">
                                                Slide {{ $row->max_slide }}/9
                                            </span>
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar {{ $row->max_slide >= 9 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border">Belum Buka</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold">
                                    {{ $row->view_count > 0 ? $row->view_count . 'x' : '-' }}
                                </td>
                                <td>
                                    {{ $row->first_viewed_at ? $row->first_viewed_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}
                                </td>
                                <td class="pe-3">
                                    {{ $row->last_viewed_at ? $row->last_viewed_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data yang sesuai dengan filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
