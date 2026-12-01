<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLibraryVisitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('library_visits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->comment('ID студента из Platonus');
            $table->string('login')->comment('Логин студента');
            $table->string('iinplt')->nullable()->comment('ИИН студента');
            $table->string('fio_student')->comment('ФИО студента');
            $table->string('cafedra_name_ru')->comment('Название кафедры');
            $table->string('specialization')->comment('Специальность');
            $table->string('group_name')->comment('Название группы');
            $table->string('payment_form')->comment('Форма оплаты');
            $table->enum('hall_type', ['electronic', 'reading'])->comment('Тип зала');
            $table->timestamp('entry_time')->useCurrent()->comment('Время входа');
            $table->timestamp('exit_time')->nullable()->comment('Время выхода');
            $table->boolean('is_active')->default(true)->comment('Активный визит');
            $table->timestamps();

            // Индексы для оптимизации запросов
            $table->index('student_id');
            $table->index('login');
            $table->index('hall_type');
            $table->index('is_active');
            $table->index('entry_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('library_visits');
    }
}
