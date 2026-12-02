<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Branch;
use App\Models\User;
use App\Models\WrappedView;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceRecapController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // [UPDATE] Gunakan tahun sekarang secara dinamis (bukan hardcode 2025)
        $year = now()->year; 
        
        // ==========================================================
        // LOGIKA FILTER (HANYA YANG MASUK, PULANG, & VERIFIED)
        // ==========================================================
        $attendances = Attendance::where('user_id', $user->id)
            ->whereYear('check_in_time', $year)
            ->whereNotNull('check_in_time')   // Wajib ada jam masuk
            ->whereNotNull('check_out_time')  // Wajib ada jam pulang
            ->where('status', 'verified')     // Wajib Verified
            ->where(function($q) {
                $q->where('presence_status', 'Masuk')
                  ->orWhere('presence_status', 'like', '%WFH%')
                  ->orWhere('presence_status', 'like', '%Dinas%');
            })
            ->get();

        if ($attendances->isEmpty()) {
            return redirect()->route('dashboard')->with('warning', 'Belum ada data absensi valid (Lengkap & Terverifikasi) di tahun ini.');
        }

        // Catat view begitu halaman dibuka (walaupun baru 1 slide)
        if (Schema::hasTable('wrapped_views')) {
            $now = now();
            $existingView = WrappedView::where('user_id', $user->id)
                ->where('year', $year)
                ->first();

            if ($existingView) {
                $existingView->increment('view_count');
                $existingView->update(['last_viewed_at' => $now]);
            } else {
                WrappedView::create([
                    'user_id' => $user->id,
                    'year' => $year,
                    'max_slide' => 1,
                    'view_count' => 1,
                    'first_viewed_at' => $now,
                    'last_viewed_at' => $now,
                ]);
            }
        }

        // 1. Total Kehadiran
        $totalPresent = $attendances->count();

        // 2. Total Jam Kerja
        $totalSeconds = 0;
        foreach ($attendances as $att) {
            $start = Carbon::parse($att->check_in_time);
            $end = Carbon::parse($att->check_out_time);
            $totalSeconds += $end->diffInSeconds($start);
        }
        $totalHours = $totalSeconds > 0 ? round($totalSeconds / 3600) : 0;

        // 3. Rekor Paling Pagi
        $earliestCheckIn = $attendances->sortBy(function($att) {
            return Carbon::parse($att->check_in_time)->format('H:i:s');
        })->first();
            
        // 4. Statistik Telat
        $totalLate = $attendances->where('is_late_checkin', true)->count();
        // Hitung persentase (cegah division by zero)
        $onTimePercentage = $totalPresent > 0 ? round((($totalPresent - $totalLate) / $totalPresent) * 100) : 100;

        // 5. Tentukan "Persona" Karyawan
        // Variable $totalHours dikirim ke fungsi ini
        $persona = $this->determinePersona($totalPresent, $totalLate, $earliestCheckIn, $totalHours);

        return view('attendance.recap', compact(
            'user', 
            'year', 
            'totalPresent', 
            'totalHours', 
            'earliestCheckIn', 
            'onTimePercentage',
            'persona'
        ));
    }

    public function wrapped2026()
    {
        $user = Auth::user();
        $year = now()->year;
        $branchTz = $user->branch?->timezone ?? 'Asia/Jakarta';

        $attendances = Attendance::where('user_id', $user->id)
            ->whereYear('check_in_time', $year)
            ->whereNotNull('check_in_time')
            ->whereNotNull('check_out_time')
            ->where('status', 'verified')
            ->where(function ($q) {
                $q->where('presence_status', 'Masuk')
                    ->orWhere('presence_status', 'like', '%WFH%')
                    ->orWhere('presence_status', 'like', '%Dinas%');
            })
            ->orderBy('check_in_time', 'asc')
            ->get();

        if ($attendances->isEmpty()) {
            return redirect()->route('dashboard')->with('warning', 'Belum ada data absensi valid (Lengkap & Terverifikasi) di tahun ini.');
        }

        // Catat view begitu halaman dibuka (walaupun baru 1 slide)
        if (Schema::hasTable('wrapped_views')) {
            $now = now();
            $existingView = WrappedView::where('user_id', $user->id)
                ->where('year', $year)
                ->first();

            if ($existingView) {
                $existingView->increment('view_count');
                $existingView->update(['last_viewed_at' => $now]);
            } else {
                WrappedView::create([
                    'user_id' => $user->id,
                    'year' => $year,
                    'max_slide' => 1,
                    'view_count' => 1,
                    'first_viewed_at' => $now,
                    'last_viewed_at' => $now,
                ]);
            }
        }

        $resolvePhoto = function (?Attendance $att): ?string {
            if (!$att) {
                return null;
            }
            $path = $att->photo_path ?: ($att->audit_photo_path ?: $att->photo_out_path);
            return $path ? Storage::url($path) : null;
        };

        $toLocalIso = function ($time) use ($branchTz): string {
            return Carbon::parse($time)->timezone($branchTz)->toIso8601String();
        };

        $totalPresent = $attendances->count();
        $totalSeconds = 0;
        $totalLate = 0;
        $currentStreak = 0;
        $longestStreak = 0;

        $earliestAtt = null;
        $earliestClock = null;
        $latestAtt = null;
        $latestClock = null;
        $shortestAtt = null;
        $shortestMins = null;
        $longestAtt = null;
        $longestMins = null;

        // Filter out midnight dummy timestamps (00:00:00) for earliest/latest if real timestamps exist
        $hasRealClock = $attendances->contains(function ($att) use ($branchTz) {
            return Carbon::parse($att->check_in_time)->timezone($branchTz)->format('H:i:s') !== '00:00:00';
        });

        // Filter out 0-minute dummy shifts for shortest if positive-duration shifts exist
        $hasPositiveDuration = $attendances->contains(function ($att) use ($branchTz) {
            $s = Carbon::parse($att->check_in_time)->timezone($branchTz);
            $e = Carbon::parse($att->check_out_time)->timezone($branchTz);
            return $e->diffInMinutes($s) > 0;
        });

        foreach ($attendances as $att) {
            $start = Carbon::parse($att->check_in_time)->timezone($branchTz);
            $end = Carbon::parse($att->check_out_time)->timezone($branchTz);
            $secs = max(0, $end->diffInSeconds($start));
            $mins = (int) round($secs / 60);
            $totalSeconds += $secs;

            if ($att->is_late_checkin) {
                $totalLate++;
                $currentStreak = 0;
            } else {
                $currentStreak++;
                if ($currentStreak > $longestStreak) {
                    $longestStreak = $currentStreak;
                }
            }

            $clock = $start->format('H:i:s');
            if (!$hasRealClock || $clock !== '00:00:00') {
                if ($earliestClock === null || $clock < $earliestClock) {
                    $earliestClock = $clock;
                    $earliestAtt = $att;
                }
                if ($latestClock === null || $clock > $latestClock) {
                    $latestClock = $clock;
                    $latestAtt = $att;
                }
            }

            if (!$hasPositiveDuration || $mins > 0) {
                if ($shortestMins === null || $mins < $shortestMins) {
                    $shortestMins = $mins;
                    $shortestAtt = $att;
                }
            }
            if ($longestMins === null || $mins > $longestMins) {
                $longestMins = $mins;
                $longestAtt = $att;
            }
        }

        $earliestAtt = $earliestAtt ?? $attendances->first();
        $latestAtt = $latestAtt ?? $attendances->first();
        $shortestAtt = $shortestAtt ?? $attendances->first();
        $longestAtt = $longestAtt ?? $attendances->first();

        $totalHours = $totalSeconds > 0 ? (int) round($totalSeconds / 3600) : 0;
        $onTimePercentage = $totalPresent > 0 ? (int) round((($totalPresent - $totalLate) / $totalPresent) * 100) : 100;
        $firstAtt = $attendances->first(function ($att) use ($branchTz, $hasRealClock) {
            return !$hasRealClock || Carbon::parse($att->check_in_time)->timezone($branchTz)->format('H:i:s') !== '00:00:00';
        }) ?? $attendances->first();

        $photos = $attendances->reverse()
            ->map($resolvePhoto)
            ->filter()
            ->unique()
            ->take(9)
            ->values()
            ->all();

        $persona = $this->determinePersona($totalPresent, $totalLate, $earliestAtt, $totalHours);

        $wrappedData = [
            'name' => explode(' ', trim($user->name))[0] ?: $user->name,
            'fullName' => $user->name,
            'avatar' => $user->profile_photo_path ? Storage::url($user->profile_photo_path) : null,
            'year' => (int) $year,
            'days' => $totalPresent,
            'hours' => $totalHours,
            'onTime' => $onTimePercentage,
            'streak' => $longestStreak,
            'first' => [
                'ts' => $toLocalIso($firstAtt->check_in_time),
                'photo' => $resolvePhoto($firstAtt),
            ],
            'earliest' => [
                'ts' => $toLocalIso($earliestAtt->check_in_time),
                'photo' => $resolvePhoto($earliestAtt),
            ],
            'latest' => [
                'ts' => $toLocalIso($latestAtt->check_in_time),
                'photo' => $resolvePhoto($latestAtt),
            ],
            'shortest' => [
                'mins' => $shortestMins ?? 0,
                'ts' => $toLocalIso($shortestAtt->check_in_time),
                'photo' => $resolvePhoto($shortestAtt),
            ],
            'longest' => [
                'mins' => $longestMins ?? 0,
                'ts' => $toLocalIso($longestAtt->check_in_time),
                'photo' => $resolvePhoto($longestAtt),
            ],
            'photos' => $photos,
            'persona' => [
                'title' => strtoupper($persona['title']),
                'quote' => $persona['desc'],
            ],
            'dashboardUrl' => route('dashboard'),
            'trackUrl' => route('attendance.recap.2026.track'),
            'csrfToken' => csrf_token(),
            'slideTracks' => [
                ['title' => 'Penjaga Hati', 'artist' => 'Nadhif Basalamah', 'src' => asset('public/music/wrapped-2026/slide-1.mp3'), 'fallbackSrc' => asset('music/wrapped-2026/slide-1.mp3'), 'reffStart' => 68, 'reffEnd' => 105],
                ['title' => 'Evaluasi', 'artist' => 'Hindia', 'src' => asset('public/music/wrapped-2026/slide-2.mp3'), 'fallbackSrc' => asset('music/wrapped-2026/slide-2.mp3'), 'reffStart' => 58, 'reffEnd' => 95],
                ['title' => 'Dan', 'artist' => 'Sheila On 7', 'src' => asset('public/music/wrapped-2026/slide-3.mp3'), 'fallbackSrc' => asset('music/wrapped-2026/slide-3.mp3'), 'reffStart' => 55, 'reffEnd' => 92],
                ['title' => 'Bermuara', 'artist' => 'Rizky Febian & Mahalini', 'src' => asset('public/music/wrapped-2026/slide-4.mp3'), 'fallbackSrc' => asset('music/wrapped-2026/slide-4.mp3'), 'reffStart' => 62, 'reffEnd' => 98],
                ['title' => 'Lantas', 'artist' => 'Juicy Luicy', 'src' => asset('public/music/wrapped-2026/slide-5.mp3'), 'fallbackSrc' => asset('music/wrapped-2026/slide-5.mp3'), 'reffStart' => 56, 'reffEnd' => 92],
                ['title' => 'Satu Bulan', 'artist' => 'Bernadya', 'src' => asset('public/music/wrapped-2026/slide-6.mp3'), 'fallbackSrc' => asset('music/wrapped-2026/slide-6.mp3'), 'reffStart' => 60, 'reffEnd' => 96],
                ['title' => 'Gala Bunga Matahari', 'artist' => 'Sal Priadi', 'src' => asset('public/music/wrapped-2026/slide-7.m4a'), 'fallbackSrc' => asset('music/wrapped-2026/slide-7.m4a'), 'reffStart' => 72, 'reffEnd' => 110],
                ['title' => 'Sial', 'artist' => 'Mahalini', 'src' => asset('public/music/wrapped-2026/slide-8.mp3'), 'fallbackSrc' => asset('music/wrapped-2026/slide-8.mp3'), 'reffStart' => 58, 'reffEnd' => 95],
                ['title' => 'Hati-Hati di Jalan', 'artist' => 'Tulus', 'src' => asset('public/music/wrapped-2026/slide-9.mp3'), 'fallbackSrc' => asset('music/wrapped-2026/slide-9.mp3'), 'reffStart' => 70, 'reffEnd' => 108],
            ],
            'tracks' => [
                'dream' => ['title' => 'Penjaga Hati', 'src' => asset('public/music/wrapped-2026/slide-1.mp3')],
                'drive' => ['title' => 'Evaluasi', 'src' => asset('public/music/wrapped-2026/slide-2.mp3')],
                'glow' => ['title' => 'Dan', 'src' => asset('public/music/wrapped-2026/slide-3.mp3')],
                'finale' => ['title' => 'Hati-Hati di Jalan', 'src' => asset('public/music/wrapped-2026/slide-9.mp3')],
            ],
        ];

        return view('attendance.wrapped-2026', compact('wrappedData'));
    }

    public function trackSlide(Request $request)
    {
        if (!Schema::hasTable('wrapped_views')) {
            return response()->json(['ok' => false]);
        }

        $slide = max(1, min(9, (int) $request->input('slide', 1)));
        $year = (int) $request->input('year', now()->year);
        $userId = Auth::id();
        $now = now();

        $view = WrappedView::firstOrCreate(
            ['user_id' => $userId, 'year' => $year],
            [
                'max_slide' => $slide,
                'view_count' => 1,
                'first_viewed_at' => $now,
                'last_viewed_at' => $now,
            ]
        );

        $updates = ['last_viewed_at' => $now];
        if ($slide > $view->max_slide) {
            $updates['max_slide'] = $slide;
        }
        $view->update($updates);

        return response()->json(['ok' => true, 'max_slide' => $view->max_slide]);
    }

    public function adminViews(Request $request)
    {
        $year = (int) $request->get('year', now()->year);
        $statusFilter = $request->get('status', 'viewed');
        $search = trim((string) $request->get('search', ''));
        $branchId = $request->get('branch_id');
        $tableReady = Schema::hasTable('wrapped_views');

        $branches = Branch::orderBy('name')->get(['id', 'name']);

        $usersQuery = User::with(['branch', 'division'])
            ->where('is_active', true)
            ->where('role', '!=', 'admin');

        if ($search !== '') {
            $usersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('login_id', 'like', "%{$search}%");
            });
        }

        if (!empty($branchId)) {
            $usersQuery->where('branch_id', $branchId);
        }

        $users = $usersQuery->orderBy('name')->get();
        $viewsByUser = $tableReady
            ? WrappedView::where('year', $year)->get()->keyBy('user_id')
            : collect();

        $totalEmployees = $users->count();
        $viewedCount = 0;
        $completedCount = 0;

        $rows = $users->map(function ($usr) use ($viewsByUser, &$viewedCount, &$completedCount) {
            $view = $viewsByUser->get($usr->id);
            if ($view) {
                $viewedCount++;
                if ($view->max_slide >= 9) {
                    $completedCount++;
                }
            }
            return (object) [
                'user' => $usr,
                'view' => $view,
                'has_viewed' => (bool) $view,
                'max_slide' => $view->max_slide ?? 0,
                'view_count' => $view->view_count ?? 0,
                'first_viewed_at' => $view->first_viewed_at ?? null,
                'last_viewed_at' => $view->last_viewed_at ?? null,
            ];
        });

        $unviewedCount = $totalEmployees - $viewedCount;

        $filteredRows = $rows->filter(function ($row) use ($statusFilter) {
            return match ($statusFilter) {
                'viewed' => $row->has_viewed,
                'completed' => $row->has_viewed && $row->max_slide >= 9,
                'unviewed' => !$row->has_viewed,
                default => true,
            };
        })->sortByDesc(function ($row) {
            return $row->last_viewed_at ? $row->last_viewed_at->timestamp : 0;
        })->values();

        return view('attendance.wrapped-admin-views', compact(
            'year',
            'statusFilter',
            'search',
            'branchId',
            'branches',
            'tableReady',
            'totalEmployees',
            'viewedCount',
            'completedCount',
            'unviewedCount',
            'filteredRows'
        ));
    }

    private function determinePersona($total, $late, $earliest, $totalHours)
    {
        $earliestTime = $earliest ? Carbon::parse($earliest->check_in_time)->format('H:i') : '08:00';

        if ($total > 250 && $late == 0) {
            return [
                'title' => 'The Perfectionist',
                'desc' => 'Konsistensi adalah nama tengahmu. Tidak pernah telat, selalu hadir & terverifikasi.',
                'icon' => 'mdi-diamond-stone'
            ];
        } elseif ($earliestTime < '06:30') {
            return [
                'title' => 'The Morning Glory',
                'desc' => 'Kamu menyapa matahari sebelum ayam berkokok. Rajin luar biasa!',
                'icon' => 'mdi-weather-sunset'
            ];
        } elseif ($late > 15) {
            return [
                'title' => 'The Flash Sprinter',
                'desc' => 'Mungkin sering mepet waktu, tapi pekerjaanmu selalu tuntas!',
                'icon' => 'mdi-run-fast'
            ];
        } elseif ($totalHours > 2000) { 
            return [
                'title' => 'The Workaholic',
                'desc' => 'Dedikasi tanpa batas. Kantor adalah rumah keduamu.',
                'icon' => 'mdi-briefcase-clock'
            ];
        } else {
            return [
                'title' => 'The Reliable Hero',
                'desc' => 'Tulang punggung tim. Selalu hadir, valid, dan terpercaya.',
                'icon' => 'mdi-shield-check'
            ];
        }
    }
}