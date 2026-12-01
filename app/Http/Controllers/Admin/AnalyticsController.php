<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $place         = $request->get('place');
        $userType      = $request->get('user_type');
        $selectedMonth = $request->get('month');

        if ($selectedMonth && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $selectedMonth)) {
            $selectedMonth = null;
        }

        $now = Carbon::now();

        // ============================
        // Статистика посещений (3 запроса, кэш 60 сек)
        // ============================
        $cacheKey = 'analytics.visits.' . md5(json_encode([$place, $userType, $selectedMonth]));

        $visitStats = Cache::remember($cacheKey, 60, function () use ($place, $userType, $selectedMonth, $now) {
            $base = fn () => DB::table('library_visits')
                ->when($place, fn ($q) => $q->where('place', $place))
                ->when($userType, fn ($q) => $q->where('user_type', $userType));

            $year = $now->year;

            // Всего
            $total = $base()->count();

            // По дням текущей недели (Пн–Вс)
            $rawWeek = $base()
                ->selectRaw('DAYOFWEEK(entry_time) AS dow, COUNT(*) AS total')
                ->whereBetween('entry_time', [
                    $now->copy()->startOfWeek(Carbon::MONDAY),
                    $now->copy()->endOfWeek(Carbon::SUNDAY),
                ])
                ->groupByRaw('DAYOFWEEK(entry_time)')
                ->pluck('total', 'dow')
                ->all();

            // По месяцам текущего года
            $rawMonths = $base()
                ->selectRaw('MONTH(entry_time) AS m, COUNT(*) AS total')
                ->whereBetween('entry_time', [
                    Carbon::create($year, 1, 1)->startOfDay(),
                    Carbon::create($year, 12, 31)->endOfDay(),
                ])
                ->groupByRaw('MONTH(entry_time)')
                ->pluck('total', 'm')
                ->all();

            // Выбранный месяц
            $selectedCount = null;
            $selectedLabel = null;

            if ($selectedMonth) {
                $start = Carbon::createFromFormat('Y-m-d', $selectedMonth . '-01')->startOfMonth();
                $selectedLabel = $start->translatedFormat('F Y');

                $selectedCount = $start->year === $year
                    ? (int) ($rawMonths[$start->month] ?? 0)
                    : $base()->whereBetween('entry_time', [$start, $start->copy()->endOfMonth()])->count();
            }

            // Первый визит — для списка месяцев
            $firstVisit = DB::table('library_visits')->min('entry_time');

            return compact('total', 'rawWeek', 'rawMonths', 'selectedCount', 'selectedLabel', 'firstVisit');
        });

        $rawWeek   = $visitStats['rawWeek'];
        $rawMonths = $visitStats['rawMonths'];

        $totalVisits = (int) $visitStats['total'];
        $dayVisits   = (int) ($rawWeek[$now->dayOfWeek + 1] ?? 0); // MySQL: 1 = воскресенье
        $weekVisits  = (int) array_sum($rawWeek);
        $monthVisits = (int) ($rawMonths[$now->month] ?? 0);

        $monthSelectedCount = $visitStats['selectedCount'];
        $selectedMonthLabel = $visitStats['selectedLabel'];

        // DAYOFWEEK: 1 = воскресенье, 2 = понедельник ... 7 = суббота
        $week = [
            'ПН' => (int) ($rawWeek[2] ?? 0),
            'ВТ' => (int) ($rawWeek[3] ?? 0),
            'СР' => (int) ($rawWeek[4] ?? 0),
            'ЧТ' => (int) ($rawWeek[5] ?? 0),
            'ПТ' => (int) ($rawWeek[6] ?? 0),
            'СБ' => (int) ($rawWeek[7] ?? 0),
            'ВС' => (int) ($rawWeek[1] ?? 0),
        ];

        $monthlyLabels = [];
        $monthlyData   = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyLabels[] = Carbon::create($now->year, $m, 1)->translatedFormat('F');
            $monthlyData[]   = (int) ($rawMonths[$m] ?? 0);
        }

        // Список месяцев для select
        $start = $visitStats['firstVisit']
            ? Carbon::parse($visitStats['firstVisit'])->startOfMonth()
            : $now->copy()->startOfMonth();

        $months = collect();
        $cursor = $now->copy()->startOfMonth();
        while ($cursor->gte($start)) {
            $months->push([
                'value' => $cursor->format('Y-m'),
                'label' => $cursor->translatedFormat('F Y'),
            ]);
            $cursor = $cursor->copy()->subMonth();
        }

        // ============================
        // Книги (кэш 5 минут)
        // 0 — возвращено, 1 — в обработке, 2 — выдано, 3 — отказано
        // ============================
        $books = Cache::remember('analytics.books', 300, function () {
            $loanRows = DB::table('library_book_loans')
                ->selectRaw("
                    book_name,
                    COUNT(*) AS total_loans,
                    SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) AS issued,
                    SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS returned,
                    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS processing,
                    SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS refused
                ")
                ->groupBy('book_name')
                ->get();

            $counts = [
                'returned'   => (int) $loanRows->sum('returned'),
                'processing' => (int) $loanRows->sum('processing'),
                'issued'     => (int) $loanRows->sum('issued'),
                'refused'    => (int) $loanRows->sum('refused'),
            ];

            $bookNames = [];
            foreach ($loanRows->pluck('book_name')->filter()->unique()->chunk(1000) as $chunk) {
                $bookNames += DB::connection('mysql_ais')
                    ->table('el_lists_book')
                    ->whereIn('id_book', $chunk->all())
                    ->pluck('name_book', 'id_book')
                    ->toArray();
            }

            $analytics = $loanRows
                ->map(fn ($row) => [
                    'book_name'   => $bookNames[$row->book_name] ?? $row->book_name,
                    'total_loans' => (int) $row->total_loans,
                    'issued'      => (int) $row->issued,
                    'returned'    => (int) $row->returned,
                    'processing'  => (int) $row->processing,
                    'refused'     => (int) $row->refused,
                ])
                ->groupBy('book_name')
                ->map(fn ($items, $name) => [
                    'book_name'   => $name,
                    'total_loans' => $items->sum('total_loans'),
                    'issued'      => $items->sum('issued'),
                    'returned'    => $items->sum('returned'),
                    'processing'  => $items->sum('processing'),
                    'refused'     => $items->sum('refused'),
                ])
                ->sortByDesc('total_loans')
                ->values()
                ->all();

            return ['counts' => $counts, 'analytics' => $analytics];
        });

        $booksCounts    = $books['counts'];
        $booksAnalytics = $books['analytics'];
        $totalLoans     = array_sum(array_column($booksAnalytics, 'total_loans'));
        $chartBooks     = collect($booksAnalytics)->take(15)->values();

        return view('backend.books.analytics', compact(
            'totalVisits',
            'week',
            'booksCounts',
            'place',
            'userType',
            'booksAnalytics',
            'chartBooks',
            'totalLoans',
            'weekVisits',
            'monthVisits',
            'dayVisits',
            'months',
            'selectedMonth',
            'selectedMonthLabel',
            'monthSelectedCount',
            'monthlyLabels',
            'monthlyData'
        ));
    }

    /**
     * Server-side данные для таблицы посещений (DataTables).
     */
    public function visits(Request $request)
    {
        $place    = $request->get('place');
        $userType = $request->get('user_type');

        $base = fn () => DB::table('library_visits')
            ->when($place, fn ($q) => $q->where('place', $place))
            ->when($userType, fn ($q) => $q->where('user_type', $userType));

        $recordsTotal = $base()->count();

        $query  = $base();
        $search = trim((string) $request->input('search.value', ''));

        if ($search !== '') {
            $query->where('fio_user', 'like', '%' . $search . '%');
        }

        $recordsFiltered = $search !== '' ? (clone $query)->count() : $recordsTotal;

        // Колонки, по которым можно сортировать
        $orderable = [
            0 => 'fio_user',
            1 => 'user_type',
            2 => 'hall_type',
            3 => 'place',
            6 => 'entry_time',
        ];
        $orderCol = $orderable[(int) $request->input('order.0.column', 6)] ?? 'entry_time';
        $orderDir = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $length = min(max((int) $request->input('length', 25), 1), 100);
        $start  = max((int) $request->input('start', 0), 0);

        $rows = $query
            ->select('user_id', 'fio_user', 'entry_time', 'place', 'user_type', 'hall_type')
            ->orderBy($orderCol, $orderDir)
            ->offset($start)
            ->limit($length)
            ->get();

        // Platonus — только для студентов текущей страницы
        $studentIds = $rows->where('user_type', 'student')->pluck('user_id')->filter()->unique()->values()->all();

        $students = [];
        if ($studentIds) {
            $found = DB::connection('mysql_platonus')
                ->table('students')
                ->join('specializations', 'students.specializationID', '=', 'specializations.id')
                ->join('profession_cafedra', 'students.ProfessionID', '=', 'profession_cafedra.professionID')
                ->join('cafedras', 'profession_cafedra.cafedraID', '=', 'cafedras.cafedraID')
                ->join('groups', 'groups.groupID', '=', 'students.groupID')
                ->whereIn('students.StudentID', $studentIds)
                ->select(
                    'students.StudentID',
                    'specializations.nameru AS specialization',
                    'cafedras.cafedraNameRU AS cafedraName',
                    'groups.name AS group'
                )
                ->get();

            foreach ($found as $row) {
                $students[$row->StudentID] = $row;
            }
        }

        $data = $rows->map(function ($v) use ($students) {
            $isStudent = $v->user_type === 'student';
            $s = $isStudent ? ($students[$v->user_id] ?? null) : null;

            $specialty = '';
            if ($s) {
                $specialty = e($s->specialization);
                if ($s->group) {
                    $specialty .= '<br><small class="text-muted">' . e($s->group) . '</small>';
                }
            }

            return [
                'fio'        => e($v->fio_user),
                'type'       => '<span class="badge ' . ($isStudent ? 'bg-info' : 'bg-secondary') . '">'
                    . e($isStudent ? __('student.student_label') : __('student.employee_label'))
                    . '</span>',
                'hall'       => e($v->hall_type === 'reading' ? __('student.reading') : __('student.electronic')),
                'place'      => e($v->place === 'university' ? __('student.university') : __('student.college')),
                'specialty'  => $specialty,
                'department' => $s ? e($s->cafedraName) : '',
                'entry_time' => Carbon::parse($v->entry_time)->format('d.m.Y H:i'),
            ];
        })->values();

        return response()->json([
            'draw'            => (int) $request->input('draw'),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }
}