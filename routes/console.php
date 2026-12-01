<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

Artisan::command('test-platonus {login} {password}', function ($login, $password) {
    $this->info("Тестирование подключения к Platonus...");
    $this->info("Логин: $login");
    $this->info("Пароль: $password");

    try {
        // Проверяем соединение
        $connection = DB::connection('mysql_platonus');
        $this->info("✓ Соединение с базой установлено");

        // Смотрим таблицы
        $tables = $connection->select('SHOW TABLES');
        $this->info("✓ Таблиц в базе: " . count($tables));

        // Ищем таблицу students
        $hasStudentsTable = false;
        foreach ($tables as $table) {
            $tableName = array_values((array)$table)[0];
            if (strtolower($tableName) === 'students') {
                $hasStudentsTable = true;
                break;
            }
        }

        if (!$hasStudentsTable) {
            $this->error("✗ Таблица 'students' не найдена");
            $this->info("Доступные таблицы:");
            foreach ($tables as $table) {
                $tableName = array_values((array)$table)[0];
                $this->line("  - $tableName");
            }
            return;
        }

        $this->info("✓ Таблица 'students' найдена");

        // Смотрим структуру таблицы students
        $columns = $connection->select("SHOW COLUMNS FROM students");
        $this->info("Структура таблицы students:");
        foreach ($columns as $column) {
            $this->line("  - {$column->Field} ({$column->Type})");
        }

        // Ищем студента по логину
        $student = $connection->table('students')
            ->where('Login', $login)
            ->orWhere('login', $login)
            ->select('StudentID', 'Login', 'login', 'Password', 'password', 'lastname', 'firstname')
            ->first();

        if ($student) {
            $this->info("✓ Студент найден по логину:");
            $this->line("  ID: " . ($student->StudentID ?? 'N/A'));
            $this->line("  Login (с большой буквы): " . ($student->Login ?? 'N/A'));
            $this->line("  login (с маленькой буквы): " . ($student->login ?? 'N/A'));
            $this->line("  Пароль в базе: " . ($student->Password ?? $student->password ?? 'N/A'));
            $this->line("  Длина пароля в базе: " . strlen($student->Password ?? $student->password ?? ''));
            $this->line("  Введенный пароль: $password");
            $this->line("  Длина введенного пароля: " . strlen($password));
            $this->line("  ФИО: " . ($student->lastname ?? '') . " " . ($student->firstname ?? ''));

            // Проверяем пароль
            $dbPassword = $student->Password ?? $student->password;
            if ($dbPassword == $password) {
                $this->info("✓ Пароль совпадает!");
            } else {
                $this->error("✗ Пароль НЕ совпадает!");
                $this->line("  Сравниваем: '$dbPassword' vs '$password'");
            }
        } else {
            $this->error("✗ Студент с логином '$login' не найден");

            // Попробуем найти любого студента
            $anyStudent = $connection->table('students')->first();
            if ($anyStudent) {
                $this->info("Пример первого студента в базе:");
                $this->line("  Login: " . ($anyStudent->Login ?? $anyStudent->login ?? 'N/A'));
                $this->line("  Пароль: " . ($anyStudent->Password ?? $anyStudent->password ?? 'N/A'));
            }
        }

    } catch (\Exception $e) {
        $this->error("Ошибка: " . $e->getMessage());
    }
})->describe('Тестирование подключения к базе Platonus');