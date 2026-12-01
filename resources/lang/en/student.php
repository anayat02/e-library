<?php

return [
    'lang' => 'ENG',
    'title' => 'METU Scientific Library | Visitor Management System',
    'university_name' => 'INTERNATIONAL ENGINEERING TECHNOLOGICAL UNIVERSITY',
    'library_title' => 'METU Scientific Library',
    'library_subtitle' => 'Educational hub providing access to global information resources, modern research materials and digital educational platforms for academic growth',
    'choose_space' => 'Choose Academic Space',
    'iin_required' => 'Your IIN is required for identification in the visitor management system',

    // Halls
    'electronic_hall' => 'Electronic Hall',
    'electronic_description' => 'Access to international scientific databases, electronic educational resources, digital archives and research platforms.',
    'reading_hall' => 'Reading Hall',
    'reading_description' => 'Space for working with printed scientific publications, archival materials, dissertation research and specialized literature.',

    // Buttons
    'identify_by_iin' => 'Identify by IIN',
    'enter' => 'Enter',
    'cancel' => 'Cancel',
    'back' => 'Back',
    'register_visit' => 'Register Visit',

    // Information
    'important_info' => 'Important Information',
    'info_text' => 'A valid ID card is required to visit the library. The system automatically records the time spent in academic spaces.',
    'secure_identification' => 'Secure Identification',

    // Modal windows
    'identification' => 'Identification',
    'enter_iin' => 'Enter your IIN',
    'iin_in_passport' => 'IIN is indicated in your identity document',
    'iin' => 'IIN',
    'iin_hint' => '12 digits of your IIN (numbers only)',
    'select_procedure' => 'Required Procedure',
    'select_operation' => 'Select the required operation',
    'reading_hall_visit' => 'Reading Hall Visit',
    'visit_registration' => 'Registration of presence in the reading hall',
    'book_request' => 'Book Request Registration',
    'book_request_desc' => 'Registration of scientific literature issuance from the library fund',
    'recipient_iin' => 'Recipient\'s IIN',
    'book_name' => 'Publication Name',
    'book_name_hint' => 'Specify the full bibliographic description of the publication',
    'book_issue' => 'Book Material Issuance Registration',
    'book_procedure' => 'Procedure for obtaining literature from the library fund',
    'book_warning' => 'Maximum number of simultaneously issued publications - 3 copies. Usage period - 30 academic days.',
    'issue_book' => 'Register Publication Issuance',

    // Notifications
    'success' => 'Success!',
    'warning' => 'Warning!',
    'error' => 'Error!',
    'info' => 'Information',
    'fio' => 'Full Name',
    'group' => 'Group',
    'entry_time' => 'Entry Time',
    'hall' => 'Hall',
    'electronic' => 'Electronic',
    'reading' => 'Reading',

    // Footer
    'address' => 'Address: Almaty, Al-Farabi str. 93g/5',
    'phone' => 'E-mail: z.makhambetova@metu.kz',
    'rights' => 'All rights reserved. Visitor management system',
    'secure_system' => 'Secure identification system',
    'dit' => 'Developed by METU IT Department',

    // Languages
    'language' => 'Language',
    'kaz' => 'KAZ',
    'rus' => 'RUS',
    'eng' => 'ENG',

    // ====== Main menu ======
    'menu_heading' => 'Menu',
    'menu_subheading' => 'Select the required operation',
    'menu_card_title' => 'Menu',
    'quick_access' => 'Quick access',
    'menu_hint' => 'Click a menu item to open the form',

    // ====== Menu items ======
    'menu_electronic_title' => 'Electronic hall visit',
    'menu_electronic_subtitle' => 'Login and Password (Platonus) → visit registration',

    'menu_reading_title' => 'Reading hall visit',
    'menu_reading_subtitle' => 'Login and Password (Platonus) → visit registration',

    'menu_materials_title' => 'Receipt of library publications',
    'menu_materials_subtitle' => 'Login and Password (Platonus) + material name → record issuance',

    // ====== "Study materials" modal ======
    'materials_modal_title' => 'Receipt of library publications',
    'iin_receiver' => 'Recipient login',
    'material_name_label' => 'Study material name',
    'material_name_placeholder' => 'Example: SQL handbook',
    'info_block_title' => 'Information',
    'issue_material' => 'Confirm issuance',
    'close' => 'Close',

    // ====== Messages / Errors / Warnings (Controller) ======
    'user_not_found' => 'User with the specified IIN was not found',
    'reading_students_only' => 'Reading hall access is available for students only',
    'books_students_only' => 'Book issuance is available for students only',

    'already_in_electronic' => 'You are already in the electronic hall.',
    'already_in_reading' => 'You are already in the reading hall.',

    'welcome_electronic_student' => ':fio, welcome to the electronic hall!',
    'welcome_electronic_tutor' => ':fio (tutor), welcome to the electronic hall!',
    'welcome_reading' => ':fio, welcome to the reading hall!',

    'err_enter_electronic' => 'An error occurred while entering',
    'err_enter_reading' => 'An error occurred while entering',
    'err_issue_book' => 'An error occurred while issuing a book',

    'too_many_books' => 'You already have :count books issued. Please return them first.',

    'book_issued' => 'Book ":book" was issued',
    'book_request_sent' => 'A request for ":book" was sent for :fio',

    'active_loan_not_found' => 'Active book loan not found',
    'book_returned' => 'Book ":book" has been successfully returned',

    'iin_invalid' => 'IIN must contain 12 digits',
    'check_iin_error' => 'IIN check error',
    'student_not_found' => 'Student with this IIN was not found',

    // resources/lang/en/student.php  (добавь/вставь эти ключи)
    'login_required'      => 'Please enter your login',
    'password_required'   => 'Please enter your password',
    'invalid_credentials' => 'Invalid login or password',
    'tutor_label'         => 'Tutor',
    'book_name_required'  => 'Please enter the book title',
    'book_name_too_long'  => 'Book title must not exceed 500 characters',

    // Auth & login
    'login_prompt' => 'Enter your PLATONUS login and password',
    'login_placeholder' => 'Login',
    'password_placeholder' => 'Password',
    'login_action' => 'Enter',

    // Sidebar & Menu
    'online' => 'Online',
    'search' => 'Search...',
    'home_page' => 'Home Page',
    'loan_and_return' => 'Book Issue and Return',
    'library_analytics' => 'Library Analytics',
    'logout' => 'Logout',

    // Home Page
    'user_info' => 'User Information',
    'email' => 'E-mail',
    'mobile_phone' => 'Mobile phone',
    'migrate_db_pgsql' => 'Migrate database to PostgreSQL',

    // Book Loan Page
    'number_no' => 'No.',
    'group_title' => 'Group',
    'fio_title' => 'Full Name',
    'iin_title' => 'IIN',
    'book_name_title' => 'Book Name',
    'issue_date_title' => 'Issue Date',
    'return_date_title' => 'Return Date',
    'status_title' => 'Status',
    'action_title' => 'Action',
    
    // Statuses
    'status_issued' => 'Issued',
    'status_processing' => 'Processing',
    'status_refused' => 'Refused',
    'status_returned' => 'Returned',
    'status_unknown' => 'Unknown',
    
    // Action buttons
    'action_issue' => 'Issue',
    'action_refuse' => 'Refuse',
    'action_return' => 'Return',

    // Analytics Page
    'all_institutions' => 'All institutions',
    'college' => 'College',
    'university' => 'University',
    'all' => 'All',
    'students' => 'Students',
    'employees' => 'Employees',
    'filter' => 'Filter',
    'total_visits' => 'Total Visits',
    'click_for_stats' => 'Click for statistics',
    'issued_books' => 'Issued Books',
    'processing_requests' => 'Book requests in processing',
    'refused_requests' => 'Refused in issue',
    'visits_by_month' => 'Visits by month',
    'select_month' => 'Select month',
    'visits_for_month' => 'Visits per month',
    'visits_for_day' => 'Visits per day',
    'visits_for_week' => 'Visits per week',
    'visits_by_days_of_week' => 'Visits by days of the week',
    'book_status' => 'Book Status',
    'book_issuance_by_title' => 'Book issuance by titles',
    'visitors_list' => 'Visitors List',
    
    // Visitor list headers
    'visitor_type' => 'Type',
    'visitor_specialty' => 'Specialty',
    'visitor_department' => 'Department',
    'no_data' => 'No data',
    
    // Analytics table headers
    'book_analytics' => 'Book Analytics',
    'total_records' => 'Total records',
    'returned' => 'Returned',
    'institution_title' => 'Institution',
    'specialty_title' => 'Specialty',
    'department_title' => 'Department',
    'student_label' => 'Student',
    'employee_label' => 'Employee',
    'not_returned' => 'Not returned',
];