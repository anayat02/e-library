<?php

return [
    'lang' => 'РУС',
    'title' => 'Научная библиотека METU | Система учёта посещений',
    'university_name' => 'МЕЖДУНАРОДНЫЙ ИНЖЕНЕРНО-ТЕХНОЛОГИЧЕСКИЙ УНИВЕРСИТЕТ',
    'library_title' => 'Научная библиотека METU',
    'library_subtitle' => 'Образовательный хаб, предоставляющий доступ к мировым информационным ресурсам, современным исследовательским материалам и цифровым образовательным платформам для академического роста',
    'choose_space' => 'Выбор академического пространства',
    'iin_required' => 'Для идентификации в системе учёта посещений потребуется ваш Логин и пароль Platonus',

    // Залы
    'electronic_hall' => 'Электронный зал',
    'electronic_description' => 'Доступ к международным научным базам данных, электронным образовательным ресурсам, цифровым архивам и исследовательским платформам.',
    'reading_hall' => 'Читальный зал',
    'reading_description' => 'Пространство для работы с печатными научными изданиями, архивными материалами, диссертационными исследованиями и специализированной литературой.',

    // Кнопки
    'identify_by_iin' => 'Идентификация по platonus',
    'enter' => 'Войти',
    'cancel' => 'Отмена',
    'back' => 'Назад',
    'register_visit' => 'Зарегистрировать посещение',

    // Информация
    'important_info' => 'Важная информация',
    'info_text' => 'Для посещения библиотеки необходим действительный удостоверение личности. Система автоматически регистрирует время пребывания в академических пространствах.',
    'secure_identification' => 'Безопасная идентификация',

    // Модальные окна
    'identification' => 'Идентификация',
    'enter_iin' => 'Введите ваш логин',
    'iin_in_passport' => 'ИИН указан в вашем удостоверении личности',
    'iin' => 'ИИН',
    'iin_hint' => '12 цифр вашего ИИН (только цифры)',
    'select_procedure' => 'Необходимая процедура',
    'select_operation' => 'Выберите необходимую операцию',
    'reading_hall_visit' => 'Посещение читального зала',
    'visit_registration' => 'Регистрация нахождения в читальном зале',
    'book_request' => 'Оформление заявки на получение книги',
    'book_request_desc' => 'Оформление выдачи научной литературы из фонда',
    'recipient_iin' => 'ИИН получателя',
    'book_name' => 'Наименование издания',
    'book_name_hint' => 'Укажите полное библиографическое описание издания',
    'book_issue' => 'Оформление выдачи книжного материала',
    'book_procedure' => 'Процедура получения литературы из библиотечного фонда',
    'book_warning' => 'Максимальное количество одновременно выдаваемых изданий - 3 экземпляра. Срок пользования - 30 академических дней.',
    'issue_book' => 'Оформить выдачу издания',

    // Уведомления
    'success' => 'Успешно!',
    'warning' => 'Внимание!',
    'error' => 'Ошибка!',
    'info' => 'Информация',
    'fio' => 'ФИО',
    'group' => 'Группа',
    'entry_time' => 'Время входа',
    'hall' => 'Зал',
    'electronic' => 'Электронный',
    'reading' => 'Читальный',

    // Футер
    'address' => 'Адрес: г. Алматы, ул. Аль-Фараби 93г/5',
    'phone' => 'Почта: z.makhambetova@metu.kz',
    'rights' => 'Все права защищены. Система учёта посещений',
    'secure_system' => 'Безопасная система идентификации',
    'dit' => 'Разработано DIT METU',

    // Языки
    'language' => 'Язык',
    'kaz' => 'ҚАЗ',
    'rus' => 'РУС',
    'eng' => 'ENG',

    // ====== Меню (карточка на главной) ======
    'menu_heading' => 'Меню',
    'menu_subheading' => 'Выберите нужную операцию',
    'menu_card_title' => 'Меню',
    'quick_access' => 'Быстрый доступ',
    'menu_hint' => 'Нажмите на пункт меню, чтобы открыть форму',

    // ====== Пункты меню (3 кнопки) ======
    'menu_electronic_title' => 'Посещение электронного зала',
    'menu_electronic_subtitle' => 'Логин и пароль от Platonus → регистрация посещения',

    'menu_reading_title' => 'Посещение читального зала',
    'menu_reading_subtitle' => 'Логин и пароль от Platonus → регистрация посещения',

    'menu_materials_title' => 'Получение библиотечных изданий',
    'menu_materials_subtitle' => 'Логин и пароль от Platonus + название материала → фиксация выдачи',

    // ====== Модалка "Учебные материалы" ======
    'materials_modal_title' => 'Получение библиотечных изданий',
    'iin_receiver' => 'ИИН получателя',
    'material_name_label' => 'Название учебного материала',
    'material_name_placeholder' => 'Например: Методичка по SQL',
    'info_block_title' => 'Информация',
    'issue_material' => 'Оформить выдачу',
    'close' => 'Закрыть',

    // ====== Messages / Errors / Warnings (Controller) ======
    'user_not_found' => 'Пользователь с указанным login не найден',

    'already_in_electronic' => 'Вы уже находитесь в электронном зале.',
    'already_in_reading' => 'Вы уже находитесь в читальном зале.',

    'welcome_electronic_student' => ':fio, добро пожаловать в электронный зал!',
    'welcome_electronic_tutor' => ':fio (преподаватель), добро пожаловать в электронный зал!',
    'welcome_reading' => ':fio, добро пожаловать в читальный зал!',

    'err_enter_electronic' => 'Произошла ошибка при входе',
    'err_enter_reading' => 'Произошла ошибка при входе',
    'err_issue_book' => 'Произошла ошибка при выдаче книги',

    'too_many_books' => 'У вас уже есть :count книг на руках. Сначала верните их.',

    'book_issued' => 'Книга ":book" выдана :fio',
    'book_request_sent' => 'Отправлена заявка на получение библиотечного материала от :fio',

    'active_loan_not_found' => 'Активный займ книги не найден',
    'book_returned' => 'Книга ":book" успешно возвращена',

    'iin_invalid' => 'ИИН должен состоять из 12 цифр',
    'check_iin_error' => 'Ошибка проверки ИИН',
    'student_not_found' => 'Студент с таким ИИН не найден',

    'login_required' => 'Введите логин',
    'password_required' => 'Введите пароль',
    'invalid_credentials' => 'Неверный логин или пароль',
    'tutor_label' => 'Преподаватель',
    'book_name_required' => 'Пожалуйста, введите название книги',
    'book_name_too_long' => 'Название книги должно быть не более 500 символов',

    // Auth & login
    'login_prompt' => 'Введите логин и пароль с PLATONUS',
    'login_placeholder' => 'Логин',
    'password_placeholder' => 'Пароль',
    'login_action' => 'Войти',

    // Sidebar & Menu
    'online' => 'Онлайн',
    'search' => 'Поиск...',
    'home_page' => 'Главная страница',
    'loan_and_return' => 'Отпуск и возврат книг',
    'library_analytics' => 'Аналитика библиотеки',
    'logout' => 'Выйти',

    // Home Page
    'user_info' => 'Информация о пользователе',
    'email' => 'Почта',
    'mobile_phone' => 'Моб. телефон',
    'migrate_db_pgsql' => 'Перенести базу в PostgreSQL',

    // Book Loan Page
    'number_no' => '№',
    'group_title' => 'Группа',
    'fio_title' => 'ФИО',
    'iin_title' => 'ИИН',
    'book_name_title' => 'Название книги',
    'issue_date_title' => 'Дата отпуска',
    'return_date_title' => 'Дата возврата',
    'status_title' => 'Статус',
    'action_title' => 'Действие',
    
    // Statuses
    'status_issued' => 'Выдан',
    'status_processing' => 'В обработке',
    'status_refused' => 'Отказано',
    'status_returned' => 'Возвращен',
    'status_unknown' => 'Неизвестно',
    
    // Action buttons
    'action_issue' => 'Выдать',
    'action_refuse' => 'Отказать',
    'action_return' => 'Вернуть',

    // Analytics Page
    'all_institutions' => 'Все учреждения',
    'college' => 'Колледж',
    'university' => 'Университет',
    'all' => 'Все',
    'students' => 'Студенты',
    'employees' => 'Сотрудники',
    'filter' => 'Фильтр',
    'total_visits' => 'Всего посещений',
    'click_for_stats' => 'Нажмите для статистики',
    'issued_books' => 'Выдано книг',
    'processing_requests' => 'Заявок на книг в обработке',
    'refused_requests' => 'Отказано в выдаче',
    'visits_by_month' => 'Посещения по месяцам',
    'select_month' => 'Выберите месяц',
    'visits_for_month' => 'Посещений за месяц',
    'visits_for_day' => 'Посещений за день',
    'visits_for_week' => 'Посещений за неделю',
    'visits_by_days_of_week' => 'Посещения по дням недели',
    'book_status' => 'Статус книг',
    'book_issuance_by_title' => 'Выдача книг по названиям',
    'visitors_list' => 'Список посетителей',
    
    // Visitor list headers
    'visitor_type' => 'Тип',
    'visitor_specialty' => 'Специальность',
    'visitor_department' => 'Кафедра',
    'no_data' => 'Нет данных',
    
    // Analytics table headers
    'book_analytics' => 'Аналитика по книгам',
    'total_records' => 'Общее количество записей',
    'returned' => 'Возвращено',
    'institution_title' => 'Учреждение',
    'specialty_title' => 'Специальность',
    'department_title' => 'Кафедра',
    'student_label' => 'Студент',
    'employee_label' => 'Сотрудник',
    'not_returned' => 'Не возвращено',
];
