<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('student.title') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <!-- Подключаем Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <link rel="stylesheet" href="{{ asset('backend/dist/css/student.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Меню */
        .menu-wrap { border-radius: 18px; overflow: hidden; }
        .menu-head {
            background: linear-gradient(90deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: #fff;
            padding: 18px 20px;
        }
        .menu-item{
            border: 0;
            width: 100%;
            background: #fff;
            padding: 18px 20px;
            transition: all .2s ease;
            text-align: left;
        }
        .menu-item:hover{ background: rgba(22, 59, 145, 0.04); }
        .menu-divider{ height: 1px; background: rgba(0,0,0,0.06); margin: 0; }
        .menu-icon{
            width: 48px; height: 48px; border-radius: 14px;
            display:flex; align-items:center; justify-content:center;
            font-size: 1.35rem; flex-shrink:0;
        }
        .menu-title{ font-weight: 600; font-size: 1.05rem; color: var(--text-dark); }
        .menu-subtitle{ font-size: .9rem; margin-top: 2px; }

        /* Дополнительные стили для полей ввода */
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            z-index: 10;
        }
        .password-toggle:hover {
            color: var(--primary-blue);
        }
        .input-with-icon {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
        }
        .form-control.with-icon {
            padding-left: 40px;
        }
        /* === Select2 под Bootstrap 5 === */
        .select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            height: calc(3.5rem + 2px); /* как form-control-lg */
            padding: 0.5rem 1rem;
            border: 2px solid #dee2e6;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            background-color: #fff;
        }

        .select2-container--default .select2-selection__rendered {
            padding-left: 0;
            line-height: normal;
            color: #212529;
        }

        .select2-container--default .select2-selection__placeholder {
            color: #6c757d;
        }

        /* стрелка */
        .select2-container--default .select2-selection__arrow {
            height: 100%;
            right: 0.75rem;
        }

        /* focus как у bootstrap */
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
        }

        /* dropdown */
        .select2-dropdown {
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
        }

        /* поле поиска */
        .select2-search__field {
            border-radius: 0.375rem;
            border: 1px solid #dee2e6;
            padding: 0.375rem 0.75rem;
        }

        /* элементы списка */
        .select2-results__option {
            padding: 0.5rem 0.75rem;
        }

        .select2-results__option--highlighted {
            background-color: #0d6efd;
            color: #fff;
        }

    </style>
</head>
<body>

{{-- Переключатель языка --}}
<div class="language-switcher">
    <div class="dropdown">
        <div class="lang-dropdown" data-bs-toggle="dropdown">
            <i class="bi bi-translate"></i>
            <span>{{ __('student.lang') }}</span>
            <i class="bi bi-chevron-down ms-1"></i>
        </div>
        <ul class="dropdown-menu lang-dropdown-menu">
            <li>
                <a class="dropdown-item lang-item {{ app()->getLocale() == 'kz' ? 'active' : '' }}"
                   href="{{ route('change.language', ['lang' => 'kz']) }}">
                    {{ __('student.kaz') }}
                </a>
            </li>
            <li>
                <a class="dropdown-item lang-item {{ app()->getLocale() == 'ru' ? 'active' : '' }}"
                   href="{{ route('change.language', ['lang' => 'ru']) }}">
                    {{ __('student.rus') }}
                </a>
            </li>
            <li>
                <a class="dropdown-item lang-item {{ app()->getLocale() == 'en' ? 'active' : '' }}"
                   href="{{ route('change.language', ['lang' => 'en']) }}">
                    {{ __('student.eng') }}
                </a>
            </li>
        </ul>
    </div>
</div>

{{-- Уведомления --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 animate-fade-in-up"
         style="z-index:1050; max-width:90%; border:none; border-radius:12px;">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <strong><i class="bi bi-check-circle-fill me-2"></i>{{ __('student.success') }}</strong> {{ session('success') }}
                @if(session('visit_info'))
                    <div class="mt-3">
                        <hr style="opacity:0.2;">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2"><strong><i class="bi bi-person me-1"></i>{{ __('student.fio') }}:</strong> {{ session('visit_info')['fio'] }}</p>
                                <p class="mb-2"><strong><i class="bi bi-people me-1"></i>{{ __('student.group') }}:</strong> {{ session('visit_info')['group'] }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong><i class="bi bi-calendar-event me-1"></i>{{ __('student.entry_time') }}:</strong> {{ session('visit_info')['entry_time'] }}</p>
                                <p class="mb-2">
                                    <strong><i class="bi bi-door-open me-1"></i>{{ __('student.hall') }}:</strong>
                                    {{ session('visit_info')['hall_type'] == 'electronic' ? __('student.electronic') : __('student.reading') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 animate-fade-in-up"
         style="z-index:1050; max-width:90%; border:none; border-radius:12px;">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div class="flex-grow-1">
                <strong>{{ __('student.warning') }}</strong> {{ session('warning') }}
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 animate-fade-in-up"
         style="z-index:1050; max-width:90%; border:none; border-radius:12px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <i class="bi bi-exclamation-circle me-1"></i>{{ $error }}
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Навбар --}}
<nav class="navbar-university">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-12">
                <div class="d-flex align-items-center">
                    <div class="me-4">
                        <i class="bi bi-mortarboard-fill fs-3" style="color:rgba(255,255,255,0.9);"></i>
                    </div>
                    <div>
                        <div class="university-logo">{{ __('student.university_name') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<header class="library-header">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <h1 class="library-title animate-fade-in-up">{{ __('student.library_title') }}</h1>
            </div>
        </div>
    </div>
</header>

<main class="main-container">
    <div class="container">
        {{-- МЕНЮ --}}
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="card border-0 shadow-sm menu-wrap animate-fade-in-up" style="animation-delay:.3s;">
                    <div class="menu-head d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-list fs-4"></i>
                            <div class="fw-semibold" style="font-size:1.2rem;">{{ __('student.menu_card_title') }}</div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        {{-- 1) Электронный зал --}}
                        <button type="button" class="menu-item" data-bs-toggle="modal" data-bs-target="#electronicHallModal">
                            <div class="d-flex align-items-center gap-3">
                                <div class="menu-icon" style="background: rgba(22, 59, 145, 0.10); color: var(--primary-blue);">
                                    <i class="bi bi-cpu-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="menu-title">{{ __('student.menu_electronic_title') }}</div>
                                    <div class="menu-subtitle text-muted">{{ __('student.menu_electronic_subtitle') }}</div>
                                </div>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </div>
                        </button>
                        <div class="menu-divider"></div>

                        {{-- 2) Читальный зал --}}
                        <button type="button" class="menu-item" data-bs-toggle="modal" data-bs-target="#readingHallModal">
                            <div class="d-flex align-items-center gap-3">
                                <div class="menu-icon" style="background: rgba(178, 38, 23, 0.10); color: var(--accent-red);">
                                    <i class="bi bi-journal-text"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="menu-title">{{ __('student.menu_reading_title') }}</div>
                                    <div class="menu-subtitle text-muted">{{ __('student.menu_reading_subtitle') }}</div>
                                </div>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </div>
                        </button>
                        <div class="menu-divider"></div>

                        {{-- 3) Учебные материалы --}}
                        <button type="button" class="menu-item" data-bs-toggle="modal" data-bs-target="#materialsModal">
                            <div class="d-flex align-items-center gap-3">
                                <div class="menu-icon" style="background: rgba(13, 110, 253, 0.10); color: #0d6efd;">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="menu-title">{{ __('student.menu_materials_title') }}</div>
                                    <div class="menu-subtitle text-muted">{{ __('student.menu_materials_subtitle') }}</div>
                                </div>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </div>
                        </button>
                    </div>
                </div>

                <div class="mt-3 text-center text-muted animate-fade-in-up" style="animation-delay:.4s;">
                    <small><i class="bi bi-info-circle me-1"></i>{{ __('student.menu_hint') }}</small>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- ===================== MODAL 1: Электронный зал ===================== --}}
<div class="modal fade" id="electronicHallModal" tabindex="-1" aria-labelledby="electronicHallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <i class="bi bi-cpu-fill fs-4 me-2"></i>
                    <h5 class="modal-title" id="electronicHallModalLabel">{{ __('student.menu_electronic_title') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('student.cancel') }}"></button>
            </div>

            <form id="electronicForm" action="{{ route('student.library.electronic') }}" method="POST">
                @csrf
                <input type="hidden" name="lang" value="{{ app()->getLocale() }}">
                <div class="modal-body">
                    {{-- Поле логина --}}
                    <div class="mb-3">
                        <label for="electronicLogin" class="form-label fw-semibold" style="color: var(--primary-blue);">
                            <i class="bi bi-person-fill me-1"></i>{{ __('student.login_required') }}
                        </label>
                        <div class="input-with-icon">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text"
                                   class="form-control form-control-lg with-icon border-2"
                                   id="electronicLogin"
                                   name="login"
                                   placeholder="Login"
                                   autocomplete="username"
                                   required
                                   style="border-color: rgba(22, 59, 145, 0.2) !important;">
                        </div>
                    </div>

                    {{-- Поле пароля --}}
                    <div class="mb-3">
                        <label for="electronicPassword" class="form-label fw-semibold" style="color: var(--primary-blue);">
                            <i class="bi bi-lock-fill me-1"></i>{{ __('student.password_required') }}
                        </label>
                        <div class="input-with-icon">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password"
                                   class="form-control form-control-lg with-icon border-2"
                                   id="electronicPassword"
                                   name="password"
                                   placeholder="Password"
                                   autocomplete="current-password"
                                   required
                                   style="border-color: rgba(22, 59, 145, 0.2) !important;">
                            <button type="button" class="password-toggle" onclick="togglePassword('electronicPassword')">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-lg" id="electronicSubmitBtn"
                                style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; border: none;">
                            <i class="bi bi-door-open me-2"></i>{{ __('student.enter') }}
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>{{ __('student.cancel') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===================== MODAL 2: Читальный зал ===================== --}}
<div class="modal fade" id="readingHallModal" tabindex="-1" aria-labelledby="readingHallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header reading">
                <div class="d-flex align-items-center">
                    <i class="bi bi-journal-text fs-4 me-2"></i>
                    <h5 class="modal-title" id="readingHallModalLabel">{{ __('student.menu_reading_title') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="{{ __('student.cancel') }}"></button>
            </div>

            {{-- Шаг: Enter (сразу показываем) --}}
            <div class="modal-body" id="readingStep2Enter">
                <form id="readingEnterForm" action="{{ route('student.library.reading') }}" method="POST">
                    @csrf
                    <input type="hidden" name="lang" value="{{ app()->getLocale() }}">
                    <input type="hidden" name="operation" value="enter">

                    {{-- Поле логина --}}
                    <div class="mb-3">
                        <label for="readingEnterLogin" class="form-label fw-semibold" style="color: var(--primary-blue);">
                            <i class="bi bi-person-fill me-1"></i>{{ __('student.login_required') }}
                        </label>
                        <div class="input-with-icon">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text"
                                   class="form-control form-control-lg with-icon border-2"
                                   id="readingEnterLogin"
                                   name="login"
                                   placeholder="Login"
                                   autocomplete="username"
                                   required
                                   style="border-color: rgba(22, 59, 145, 0.2) !important;">
                        </div>
                    </div>

                    {{-- Поле пароля --}}
                    <div class="mb-3">
                        <label for="readingEnterPassword" class="form-label fw-semibold" style="color: var(--primary-blue);">
                            <i class="bi bi-lock-fill me-1"></i>{{ __('student.password_required') }}
                        </label>
                        <div class="input-with-icon">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password"
                                   class="form-control form-control-lg with-icon border-2"
                                   id="readingEnterPassword"
                                   name="password"
                                   placeholder="Password"
                                   autocomplete="current-password"
                                   required
                                   style="border-color: rgba(22, 59, 145, 0.2) !important;">
                            <button type="button" class="password-toggle" onclick="togglePassword('readingEnterPassword')">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-lg" id="readingEnterSubmitBtn"
                                style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; border: none;">
                            <i class="bi bi-door-open me-2"></i>{{ __('student.enter') }}
                        </button>

                        <button type="button" class="btn btn-outline-secondary" id="readingBackBtn">
                            <i class="bi bi-arrow-left me-1"></i>{{ __('student.back') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

{{-- ===================== MODAL 3: Учебные материалы ===================== --}}
<div class="modal fade" id="materialsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <i class="bi bi-box-seam-fill fs-4 me-2"></i>
                    <h5 class="modal-title">{{ __('student.materials_modal_title') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="materialsForm" action="{{ route('student.library.reading') }}" method="POST">
                @csrf
                <input type="hidden" name="lang" value="{{ app()->getLocale() }}">
                <input type="hidden" name="operation" value="take_book">

                <div class="modal-body">
                    {{-- Поле логина --}}
                    <div class="mb-3">
                        <label for="materialsLogin" class="form-label fw-semibold" style="color: var(--primary-blue);">
                            <i class="bi bi-person-fill me-1"></i>{{ __('student.login_required') }}
                        </label>
                        <div class="input-with-icon">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text"
                                   class="form-control form-control-lg with-icon border-2"
                                   id="materialsLogin"
                                   name="login"
                                   placeholder="Login"
                                   autocomplete="username"
                                   required
                                   style="border-color: rgba(22, 59, 145, 0.2) !important;">
                        </div>
                    </div>

                    {{-- Поле пароля --}}
                    <div class="mb-3">
                        <label for="materialsPassword" class="form-label fw-semibold" style="color: var(--primary-blue);">
                            <i class="bi bi-lock-fill me-1"></i>{{ __('student.password_required') }}
                        </label>
                        <div class="input-with-icon">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password"
                                   class="form-control form-control-lg with-icon border-2"
                                   id="materialsPassword"
                                   name="password"
                                   placeholder="Password"
                                   autocomplete="current-password"
                                   required
                                   style="border-color: rgba(22, 59, 145, 0.2) !important;">
                            <button type="button" class="password-toggle" onclick="togglePassword('materialsPassword')">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="materialName" class="form-label fw-semibold" style="color: var(--primary-blue);">
                            <i class="bi bi-file-earmark-text-fill me-1"></i>{{ __('student.material_name_label') }}
                        </label>
                        <select id="book-select" name="book_name" style="width: 100%;"></select>
                    </div>

                    <div class="alert alert-light border-2 px-4 py-3" id="materialsStudentInfo"
                         style="display:none; border-color: rgba(22, 59, 145, 0.2) !important;">
                        <h6 class="mb-3" style="color: var(--primary-blue);">
                            <i class="bi bi-person-badge me-2"></i>{{ __('student.info_block_title') }}
                        </h6>
                        <p class="mb-2" id="materialsStudentFio"></p>
                        <p class="mb-2" id="materialsStudentGroup"></p>
                        <p class="mb-0" id="materialsStudentLoans"></p>
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" class="btn btn-lg" id="materialsSubmitBtn"
                                style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white; border: none;">
                            <i class="bi bi-check2-circle me-2"></i>{{ __('student.issue_material') }}
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>{{ __('student.close') }}
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

{{-- Футер --}}
<footer class="university-footer">
    <div class="container">
        <div class="footer-content">
            <div>
                <div class="footer-logo">{{ __('student.library_title') }}</div>
                <div class="footer-info">
                    {{ __('student.university_name') }}<br>
                    <i class="bi bi-geo-alt me-1"></i>{{ __('student.address') }}<br>
                    <i class="bi bi-telephone me-1"></i>{{ __('student.phone') }}
                </div>
            </div>
            <div class="text-lg-end">
                <div class="footer-info">
                    © {{ date('Y') }} {{ __('student.university_name') }}<br>
                    {{ __('student.rights') }}
                </div>
                <div class="mt-3">
                    <small class="opacity-75">
                        <i class="bi bi-shield-lock me-1"></i>{{ __('student.secure_system') }}
                    </small>
                </div>
            </div>
            <div>
                <small>
                    <i class="bi bi-info-circle-fill"></i> {{ __('student.dit') }}
                </small>
            </div>
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('backend/dist/js/student.js') }}"></script>
<script>
    $(document).ready(function () {
        const currentLang = '{{ app()->getLocale() }}';

        function select2Language() {
            if(currentLang === 'ru') {
                return {
                    inputTooShort: function(args) {
                        let remaining = args.minimum - args.input.length;
                        return 'Введите ещё ' + remaining + ' символ' + (remaining > 1 ? 'а' : '');
                    },
                    searching: function() {
                        return 'Поиск…';
                    },
                    noResults: function() {
                        return 'Совпадений не найдено';
                    }
                };
            } else if(currentLang === 'kz') {
                return {
                    inputTooShort: function(args) {
                        let remaining = args.minimum - args.input.length;
                        return 'Тағы ' + remaining + ' символ енгізіңіз';
                    },
                    searching: function() {
                        return 'Іздеу…';
                    },
                    noResults: function() {
                        return 'Сәйкестік табылған жоқ';
                    }
                };
            } else {
                // английский по умолчанию
                return {
                    inputTooShort: function(args) {
                        let remaining = args.minimum - args.input.length;
                        return 'Please enter ' + remaining + ' or more characters';
                    },
                    searching: function() {
                        return 'Searching…';
                    },
                    noResults: function() {
                        return 'No results found';
                    }
                };
            }
        }

        new TomSelect('#book-select', {
            valueField: 'id',
            labelField: 'name_book',
            searchField: ['name_book', 'author'],
            placeholder: currentLang === 'ru' ? 'Введите название книги' :
                         currentLang === 'kz' ? 'Кітапты атын теріңіз' : 'Enter the name of the book',
            load: function(query, callback) {
                if (!query.length) return callback();

                fetch(`/books/search?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => callback(data))
                    .catch(() => callback());
            },
            render: {
                option: function(item) {
                    return `<div>
                <span class="fw-bold">${item.name_book}</span>
                <small class="text-muted d-block">${item.author}</small>
            </div>`;
                },
                item: function(item) {
                    return `<div>${item.name_book} — <small>${item.author}</small></div>`;
                }
            },
            minChars: 2,      // начинать поиск от 2 символов
            debounce: 300,    // задержка 300мс чтобы не спамить запросы
        });
    });

    /**
     * Функция для переключения видимости пароля
     */
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const toggleBtn = input.parentElement.querySelector('.password-toggle i');

        if (input.type === 'password') {
            input.type = 'text';
            toggleBtn.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            toggleBtn.className = 'bi bi-eye';
        }
    }

    function csrfToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }

    function setFeedback(el, type, text) {
        const icons = {
            success: 'bi-check-circle',
            danger: 'bi-x-circle',
            warning: 'bi-exclamation-circle',
            info: 'bi-hourglass-split',
        };
        el.innerHTML = `<div class="text-${type}"><i class="bi ${icons[type] ?? 'bi-info-circle'} me-1"></i>${text}</div>`;
    }

    /** Шаги читального зала */
    document.addEventListener('DOMContentLoaded', () => {
        const readingModal = document.getElementById('readingHallModal');
        const loginInput = document.getElementById('readingEnterLogin');

        // Фокус при открытии
        readingModal?.addEventListener('shown.bs.modal', () => {
            setTimeout(() => loginInput?.focus(), 150);
        });

        // Назад: если есть step1 — показать его, иначе закрыть модалку
        document.getElementById('readingBackBtn')?.addEventListener('click', () => {
            const step1 = document.getElementById('readingStep1');
            const stepEnter = document.getElementById('readingStep2Enter');

            if (step1 && stepEnter) {
                stepEnter.classList.add('d-none');
                step1.classList.remove('d-none');
                return;
            }

            // если step1 нет — просто закрываем
            const modalInstance = bootstrap.Modal.getInstance(readingModal) || new bootstrap.Modal(readingModal);
            modalInstance.hide();
        });
    });

    function showReadingStep(step) {
        const ids = ['readingStep1','readingStep2Enter','readingStep2Book'];
        ids.forEach(id => document.getElementById(id)?.classList.add('d-none'));

        if (step === 'enter') document.getElementById('readingStep2Enter')?.classList.remove('d-none');
        else if (step === 'take_book') document.getElementById('readingStep2Book')?.classList.remove('d-none');
        else document.getElementById('readingStep1')?.classList.remove('d-none');
    }

    /** Универсальная проверка логина и пароля */
    async function checkLoginRequest(login, password, mode) {
        // mode: 'user' (для входа), 'book' (для книги/материалов)
        const endpoint = routes.checkLogin;

        const formData = new FormData();
        formData.append('login', login);
        formData.append('password', password);
        formData.append('mode', mode);

        const resp = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: formData,
        });

        if (!resp.ok) throw new Error('Network response was not ok');
        return resp.json();
    }

    // Автозакрытие уведомлений
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            try { bootstrap.Alert.getOrCreateInstance(a).close(); } catch(e) {}
        });
    }, 10000);

    // Фокус на поле логина при открытии каждой модалки
    document.addEventListener('DOMContentLoaded', () => {
        // Электронный зал
        const electronicModal = document.getElementById('electronicHallModal');
        electronicModal?.addEventListener('shown.bs.modal', () => {
            setTimeout(() => document.getElementById('electronicLogin')?.focus(), 100);
        });

        // Читальный зал
        const readingModal = document.getElementById('readingHallModal');
        readingModal?.addEventListener('shown.bs.modal', () => {
            setTimeout(() => document.getElementById('readingEnterLogin')?.focus(), 100);
        });

        // Учебные материалы
        const materialsModal = document.getElementById('materialsModal');
        materialsModal?.addEventListener('shown.bs.modal', () => {
            setTimeout(() => document.getElementById('materialsLogin')?.focus(), 100);
        });
    });

    function checkLocation() {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                // Если всё ок, отправляем данные на сервер
                sendToServer(position.coords.latitude, position.coords.longitude);
            },
            (error) => {
                if (error.code === error.PERMISSION_DENIED) {
                    alert("Пожалуйста, разрешите доступ к геопозиции в настройках браузера, чтобы пользоваться библиотекой.");
                }
            }
        );
    }

    /*function sendToServer(lat, lng) {
        fetch('/set-location', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ lat, lng })
        }).then(response => {
            if(response.ok) window.location.reload(); // Перезагружаем, чтобы Middleware пропустил
        });
    }*/

    function error() {
        alert("Не удалось получить доступ к местоположению. Доступ к библиотеке закрыт.");
    }

    // Запускаем проверку при загрузке страницы библиотеки
    document.addEventListener("DOMContentLoaded", checkLocation);
</script>
</body>
</html>