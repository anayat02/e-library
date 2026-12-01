@extends('backend.layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- ============================
            ФИЛЬТРЫ
        ============================ --}}
        <form method="GET" class="row g-2 mb-4">
            <input type="hidden" name="month" value="{{ $selectedMonth }}">

            <div class="col-md-3">
                <select name="place" class="form-select">
                    <option value="">{{ __('student.all_institutions') }}</option>
                    <option value="college" {{ $place == 'college' ? 'selected' : '' }}>{{ __('student.college') }}</option>
                    <option value="university" {{ $place == 'university' ? 'selected' : '' }}>{{ __('student.university') }}</option>
                </select>
            </div>

            <div class="col-md-3">
                <select name="user_type" class="form-select">
                    <option value="">{{ __('student.all') }}</option>
                    <option value="student" {{ $userType == 'student' ? 'selected' : '' }}>{{ __('student.students') }}</option>
                    <option value="tutor" {{ $userType == 'tutor' ? 'selected' : '' }}>{{ __('student.employees') }}</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> {{ __('student.filter') }}
                </button>
            </div>
        </form>

        {{-- ============================
            КАРТОЧКИ СТАТИСТИКИ — РЯД 1
        ============================ --}}
        <div class="row mb-2">

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-center bg-primary text-white h-100"
                     style="cursor:pointer;" id="openVisitsModal">
                    <div class="card-body">
                        <h6>{{ __('student.total_visits') }}</h6>
                        <h2>{{ $totalVisits }}</h2>
                        <small><i class="bi bi-bar-chart"></i> {{ __('student.click_for_stats') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-center bg-success text-white h-100">
                    <div class="card-body">
                        <h6>{{ __('student.issued_books') }}</h6>
                        <h2>{{ $booksCounts['issued'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-center bg-warning text-dark h-100">
                    <div class="card-body">
                        <h6>{{ __('student.processing_requests') }}</h6>
                        <h2>{{ $booksCounts['processing'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-center bg-danger text-white h-100">
                    <div class="card-body">
                        <h6>{{ __('student.refused_requests') }}</h6>
                        <h2>{{ $booksCounts['refused'] }}</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================
            КАРТОЧКИ СТАТИСТИКИ — РЯД 2
        ============================ --}}
        <div class="row mb-4">

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-center bg-info text-white h-100">
                    <div class="card-body">
                        <h6>{{ __('student.visits_for_day') }}</h6>
                        <h2>{{ $dayVisits }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-center bg-primary text-white h-100">
                    <div class="card-body">
                        <h6>{{ __('student.visits_for_week') }}</h6>
                        <h2>{{ $weekVisits }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm text-center bg-secondary text-white h-100">
                    <div class="card-body">
                        <h6>{{ __('student.visits_for_month') }}</h6>
                        <h2>{{ $monthVisits }}</h2>
                    </div>
                </div>
            </div>

            {{-- Посещения за выбранный месяц --}}
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-info text-white fw-bold">
                        {{ __('student.visits_by_month') }}
                    </div>
                    <div class="card-body">
                        <form method="GET">
                            <input type="hidden" name="place" value="{{ $place }}">
                            <input type="hidden" name="user_type" value="{{ $userType }}">
                            <select name="month" class="form-select mb-3" onchange="this.form.submit()">
                                <option value="">— {{ __('student.select_month') }} —</option>
                                @foreach($months as $month)
                                    <option value="{{ $month['value'] }}"
                                            {{ $selectedMonth == $month['value'] ? 'selected' : '' }}>
                                        {{ $month['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        <div class="alert alert-primary text-center mb-0">
                            <div class="fw-bold">
                                {{ __('student.visits_for_month') }}@if($selectedMonthLabel): {{ $selectedMonthLabel }}@endif
                            </div>
                            <h2 class="mb-0">{{ $monthSelectedCount ?? '—' }}</h2>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ============================
            ГРАФИКИ
        ============================ --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">{{ __('student.visits_by_days_of_week') }}</div>
                    <div class="card-body">
                        <canvas id="weekChart" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">{{ __('student.book_status') }}</div>
                    <div class="card-body">
                        <canvas id="booksStatusChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header fw-bold">{{ __('student.book_issuance_by_title') }} (TOP 15)</div>
                    <div class="card-body">
                        <canvas id="booksChart" height="80"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================
        ТАБЛИЦА ПОСЕЩЕНИЙ (server-side)
        ============================ --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">{{ __('student.visitors_list') }}</div>
            <div class="card-body table-responsive">
                <table id="visitsTable" class="table table-bordered table-hover align-middle w-100">
                    <thead class="table-light">
                    <tr>
                        <th width="25%">{{ __('student.fio_title') }}</th>
                        <th width="5%">{{ __('student.visitor_type') }}</th>
                        <th width="10%">{{ __('student.hall') }}</th>
                        <th width="10%">{{ __('student.institution_title') }}</th>
                        <th width="20%">{{ __('student.specialty_title') }}</th>
                        <th width="20%">{{ __('student.department_title') }}</th>
                        <th width="10%">{{ __('student.entry_time') }}</th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        {{-- ============================
            АНАЛИТИКА ПО КНИГАМ
        ============================ --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold bg-info text-white">{{ __('student.book_analytics') }}</div>
            <div class="card-body">
                <h5 class="mb-3">
                    {{ __('student.total_records') }}: <span class="badge bg-primary">{{ $totalLoans }}</span>
                </h5>

                <table id="booksTable2" class="table table-bordered table-hover align-middle">
                    <thead>
                    <tr>
                        <th>{{ __('student.number_no') }}</th>
                        <th>{{ __('student.book_name_title') }}</th>
                        <th>{{ __('student.status_issued') }}</th>
                        <th>{{ __('student.returned') }}</th>
                        <th>{{ __('student.status_processing') }}</th>
                        <th>{{ __('student.status_refused') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($booksAnalytics as $index => $book)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $book['book_name'] }}</td>
                            <td><span class="badge bg-success">{{ $book['issued'] }}</span></td>
                            <td><span class="badge bg-primary">{{ $book['returned'] }}</span></td>
                            <td><span class="badge bg-warning text-dark">{{ $book['processing'] }}</span></td>
                            <td><span class="badge bg-danger">{{ $book['refused'] }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ============================
        МОДАЛЬНОЕ ОКНО — ПОСЕЩЕНИЯ ПО МЕСЯЦАМ
    ============================ --}}
    <div class="modal fade" id="allVisitsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-graph-up"></i> {{ __('student.visits_by_month') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <canvas id="monthlyChart" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            Chart.defaults.animation = false;

            const visitsLabel = @json(__('student.total_visits'));
            const intTicks = { beginAtZero: true, ticks: { precision: 0 } };

            // Создаём график только когда его блок попал в зону видимости
            const onVisible = (el, cb) => {
                if (!('IntersectionObserver' in window)) return cb();
                const io = new IntersectionObserver((entries, obs) => {
                    if (entries.some(e => e.isIntersecting)) {
                        obs.disconnect();
                        cb();
                    }
                }, { rootMargin: '200px' });
                io.observe(el);
            };

            // ============================
            // Таблица посещений (server-side)
            // ============================
            if (window.jQuery && $.fn.DataTable) {
                $('#visitsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    searchDelay: 400,
                    pageLength: 25,
                    lengthMenu: [10, 25, 50, 100],
                    order: [[6, 'desc']],
                    ajax: {
                        url: @json(route('admin.analytics.visits')),
                        data: function (d) {
                            d.place = @json($place);
                            d.user_type = @json($userType);
                        }
                    },
                    columns: [
                        { data: 'fio' },
                        { data: 'type' },
                        { data: 'hall' },
                        { data: 'place' },
                        { data: 'specialty', orderable: false },
                        { data: 'department', orderable: false },
                        { data: 'entry_time' }
                    ]
                });
            }

            // ============================
            // Модальное окно (график создаётся при открытии)
            // ============================
            const modalEl = document.getElementById('allVisitsModal');
            let monthlyChart = null;

            document.getElementById('openVisitsModal').addEventListener('click', function () {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            });

            modalEl.addEventListener('shown.bs.modal', function () {
                if (monthlyChart) monthlyChart.destroy();

                monthlyChart = new Chart(document.getElementById('monthlyChart'), {
                    type: 'line',
                    data: {
                        labels: @json($monthlyLabels),
                        datasets: [{
                            label: visitsLabel,
                            data: @json($monthlyData),
                            borderColor: 'rgba(13, 110, 253, 0.8)',
                            backgroundColor: 'rgba(13, 110, 253, 0.15)',
                            tension: 0.3,
                            fill: true,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { position: 'top' } },
                        scales: { y: intTicks }
                    }
                });
            });

            // ============================
            // Посещения по дням недели
            // ============================
            const weekEl = document.getElementById('weekChart');
            onVisible(weekEl, function () {
                new Chart(weekEl, {
                    type: 'line',
                    data: {
                        labels: @json(array_keys($week)),
                        datasets: [{
                            label: visitsLabel,
                            data: @json(array_values($week)),
                            borderColor: 'rgba(40, 167, 69, 0.8)',
                            backgroundColor: 'rgba(40, 167, 69, 0.2)',
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { position: 'top' } },
                        scales: { y: intTicks }
                    }
                });
            });

            // ============================
            // Статус книг
            // ============================
            const statusEl = document.getElementById('booksStatusChart');
            onVisible(statusEl, function () {
                new Chart(statusEl, {
                    type: 'bar',
                    data: {
                        labels: [
                            @json(__('student.returned')),
                            @json(__('student.status_issued')),
                            @json(__('student.status_refused')),
                            @json(__('student.status_processing'))
                        ],
                        datasets: [{
                            label: @json(__('student.book_status')),
                            data: [
                                {{ $booksCounts['returned'] }},
                                {{ $booksCounts['issued'] }},
                                {{ $booksCounts['refused'] }},
                                {{ $booksCounts['processing'] }}
                            ],
                            backgroundColor: [
                                'rgba(0, 123, 255, 0.7)',
                                'rgba(40, 167, 69, 0.7)',
                                'rgba(220, 53, 69, 0.7)',
                                'rgba(255, 193, 7, 0.7)'
                            ],
                            borderColor: [
                                'rgba(0, 123, 255, 1)',
                                'rgba(40, 167, 69, 1)',
                                'rgba(220, 53, 69, 1)',
                                'rgba(255, 193, 7, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: { y: intTicks }
                    }
                });
            });

            // ============================
            // Выдача книг по названиям (TOP 15)
            // ============================
            const booksEl = document.getElementById('booksChart');
            onVisible(booksEl, function () {
                new Chart(booksEl, {
                    type: 'bar',
                    data: {
                        labels: @json($chartBooks->pluck('book_name')),
                        datasets: [
                            {
                                label: @json(__('student.status_issued')),
                                data: @json($chartBooks->pluck('issued')),
                                backgroundColor: 'rgba(40, 167, 69, 0.7)'
                            },
                            {
                                label: @json(__('student.returned')),
                                data: @json($chartBooks->pluck('returned')),
                                backgroundColor: 'rgba(0, 123, 255, 0.7)'
                            },
                            {
                                label: @json(__('student.status_processing')),
                                data: @json($chartBooks->pluck('processing')),
                                backgroundColor: 'rgba(255, 193, 7, 0.7)'
                            },
                            {
                                label: @json(__('student.status_refused')),
                                data: @json($chartBooks->pluck('refused')),
                                backgroundColor: 'rgba(220, 53, 69, 0.7)'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            x: { stacked: true },
                            y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            });
        });
    </script>
@endsection