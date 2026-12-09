<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Campus;
use App\Models\Grade;
use App\Models\InformationSetting;
use App\Models\StudentCategory;
use App\Models\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $activeYear = AcademicYear::active() ?? AcademicYear::orderByDesc('start_year')->first();
        $academicYears = AcademicYear::orderByDesc('start_year')->get();

        $upcomingYear = AcademicYear::where('start_year', '>', now()->year)->orderBy('start_year')->first();
        $defaultYear = $upcomingYear ?? $activeYear ?? $academicYears->first();

        $selectedYearId = $request->query('dist_year_id', $defaultYear?->id);
        $selectedYear = AcademicYear::find($selectedYearId) ?? $defaultYear;

        $user = auth()->user();
        $isSuperAdmin = $user->isSuperAdmin();
        $allowedGradeIds = $user->accessibleGradeIds();

        $counts = $this->buildStatusCounts($isSuperAdmin, $allowedGradeIds);
        $perGrade = $this->buildPerGradeStats($isSuperAdmin, $allowedGradeIds, max($counts['total'], 1));

        $activeGrades = $user->accessibleGrades(onlyActive: true);
        $campuses = Campus::where('is_active', true)->get();

        [
            'distribution' => $campusDistribution,
            'totalRegistered' => $totalRegisteredInYear,
            'totalTarget' => $totalTargetInYear,
            'totalTargetPercent' => $totalTargetPercent,
        ] = $this->buildCampusDistribution($selectedYear, $activeGrades, $campuses);

        $recentQuery = StudentRegistration::with(['grade', 'campus', 'category'])->latest('id');
        if (!$isSuperAdmin) {
            $recentQuery->whereIn('grade_id', $allowedGradeIds);
        }
        $recentRegistrations = $recentQuery->take(6)->get();

        $obsQuery = StudentRegistration::with(['grade', 'campus'])
            ->whereNotNull('observation_date')
            ->where('status', 'Dipanggil Observasi')
            ->orderBy('observation_date')
            ->orderBy('observation_time');
        if (!$isSuperAdmin) {
            $obsQuery->whereIn('grade_id', $allowedGradeIds);
        }
        $upcomingObservations = $obsQuery->take(4)->get();

        $categories = $this->buildCategoryStats($selectedYear, $isSuperAdmin, $allowedGradeIds);

        return view('admin.dashboard', compact(
            'counts',
            'perGrade',
            'recentRegistrations',
            'upcomingObservations',
            'campusDistribution',
            'categories',
            'activeYear',
            'academicYears',
            'selectedYear',
            'activeGrades',
            'campuses',
            'totalRegisteredInYear',
            'totalTargetInYear',
            'totalTargetPercent'
        ));
    }

    private function buildStatusCounts(bool $isSuperAdmin, array $allowedGradeIds): array
    {
        $baseCountQuery = StudentRegistration::query();
        if (!$isSuperAdmin) {
            $baseCountQuery->whereIn('grade_id', $allowedGradeIds);
        }

        return [
            'total' => (clone $baseCountQuery)->count(),
            'menunggu' => (clone $baseCountQuery)->where('administrative_status', 'Menunggu Validasi')->count(),
            'lolos_admin' => (clone $baseCountQuery)->where('administrative_status', 'Lolos Administrasi')->count(),
            'tidak_lolos' => (clone $baseCountQuery)->where('administrative_status', 'Tidak Lolos Administrasi')->count(),
            'layak' => (clone $baseCountQuery)->where('observation_eligibility', 'Layak Observasi')->count(),
            'dipanggil' => (clone $baseCountQuery)->where('status', 'Dipanggil Observasi')->count(),
            'observasi_selesai' => (clone $baseCountQuery)->where('status', 'Observasi Selesai')->count(),
            'lulus_obs' => (clone $baseCountQuery)->where('status', 'Lulus Observasi')->count(),
            'tidak_lulus_obs' => (clone $baseCountQuery)->where('status', 'Tidak Lulus Observasi')->count(),
            'diterima' => (clone $baseCountQuery)->where('status', 'Diterima')->count(),
            'ditolak' => (clone $baseCountQuery)->where('status', 'Ditolak')->count(),
        ];
    }

    private function buildPerGradeStats(bool $isSuperAdmin, array $allowedGradeIds, int $totalRegistrations): Collection
    {
        $perGradeQuery = Grade::query()->orderBy('sort_order');
        if (!$isSuperAdmin) {
            $perGradeQuery->whereIn('id', $allowedGradeIds);
        }

        return $perGradeQuery->get()->map(function ($g) use ($totalRegistrations) {
            $base = StudentRegistration::where('grade_id', $g->id);
            $total = (clone $base)->count();

            return (object) [
                'id' => $g->id,
                'code' => $g->code,
                'name' => $g->name,
                'is_active' => (bool) $g->is_active,
                'total' => $total,
                'percentage' => round(($total / $totalRegistrations) * 100),
                'lolos_admin' => (clone $base)->where('administrative_status', 'Lolos Administrasi')->count(),
                'layak' => (clone $base)->where('observation_eligibility', 'Layak Observasi')->count(),
                'diterima' => (clone $base)->where('status', 'Diterima')->count(),
                'color' => Grade::colorFor($g->code),
            ];
        });
    }

    private function buildCampusDistribution(?AcademicYear $selectedYear, Collection $activeGrades, Collection $campuses): array
    {
        $totalRegistered = 0;
        $totalTarget = 0;

        $distribution = $campuses->map(function ($campus) use ($selectedYear, $activeGrades, &$totalRegistered, &$totalTarget) {
            $campusTotalRegistered = 0;
            $campusTotalTarget = 0;

            $gradesData = $activeGrades->map(function ($grade) use ($selectedYear, $campus, &$campusTotalRegistered, &$campusTotalTarget) {
                $count = StudentRegistration::where('academic_year_id', $selectedYear->id)
                    ->where('campus_id', $campus->id)
                    ->where('grade_id', $grade->id)
                    ->count();

                $target = (int) InformationSetting::get("target_{$selectedYear->id}_{$campus->id}_{$grade->id}", 0);

                $campusTotalRegistered += $count;
                $campusTotalTarget += $target;

                return (object) [
                    'grade' => $grade,
                    'count' => $count,
                    'target' => $target,
                    'percent' => $target > 0 ? min(round(($count / $target) * 100, 1), 100) : 0,
                    'color' => Grade::colorFor($grade->code),
                ];
            });

            $totalRegistered += $campusTotalRegistered;
            $totalTarget += $campusTotalTarget;

            return (object) [
                'campus' => $campus,
                'total_registered' => $campusTotalRegistered,
                'total_target' => $campusTotalTarget,
                'percent' => $campusTotalTarget > 0 ? min(round(($campusTotalRegistered / $campusTotalTarget) * 100, 1), 100) : 0,
                'grades' => $gradesData,
            ];
        });

        $totalTargetPercent = $totalTarget > 0 ? round(($totalRegistered / $totalTarget) * 100, 1) : 0;

        return compact('distribution', 'totalRegistered', 'totalTarget', 'totalTargetPercent');
    }

    private function buildCategoryStats(?AcademicYear $selectedYear, bool $isSuperAdmin, array $allowedGradeIds): Collection
    {
        return StudentCategory::all()->map(function ($cat) use ($selectedYear, $isSuperAdmin, $allowedGradeIds) {
            $catQuery = StudentRegistration::where('academic_year_id', $selectedYear->id)
                ->where('student_category_id', $cat->id);
            if (!$isSuperAdmin) {
                $catQuery->whereIn('grade_id', $allowedGradeIds);
            }

            return (object) [
                'name' => $cat->name,
                'count' => $catQuery->count(),
            ];
        });
    }

    public function saveTargets(Request $request)
    {
        $yearId = $request->input('academic_year_id');
        $targets = $request->input('targets', []);

        $user = auth()->user();
        $isSuperAdmin = $user->isSuperAdmin();
        $allowedGradeIds = $user->accessibleGradeIds();

        foreach ($targets as $campusId => $gradeTargets) {
            foreach ($gradeTargets as $gradeId => $targetVal) {
                if (!$isSuperAdmin && !in_array((int)$gradeId, $allowedGradeIds)) {
                    continue;
                }
                $targetVal = max(0, (int)$targetVal);
                InformationSetting::set("target_{$yearId}_{$campusId}_{$gradeId}", (string)$targetVal);
            }
        }

        return redirect()->route('admin.dashboard', ['dist_year_id' => $yearId])
            ->with('success', 'Target kuota murid untuk tahun ajaran ' . AcademicYear::find($yearId)?->name . ' berhasil disimpan!');
    }
}

