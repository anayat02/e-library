<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class BookLoanController extends Controller
{
    public function loan_list() {
        $books = DB::connection('mysql_ais')->table('el_lists_book')->get()->keyBy('id_book');

        $loans = DB::table('library_book_loans')->orderBy('id')->get();

        $loans->transform(function($loan) use ($books) {
            $loan->book_name = $books[$loan->book_name]->name_book ?? $loan->book_name;
            return $loan;
        });

        return view('backend.books.book_loan', ['list' => $loans]);
    }

    public function confirm($id)
    {
        try {
            $loan = Loan::find($id);

            if (!$loan) {
                return redirect()->route('loan_list')
                    ->with('error', 'Запись о выдаче книги не найдена');
            }

            // Устанавливаем дату выдачи и статус "выдано"
            $loan->update([
                'status' => 2, // или ваш статус для "выдано"
                'loan_date' => now(), // Дата выдачи
                'updated_at' => now()
            ]);

            return redirect()->route('loan_list')
                ->with('success', 'Книга успешно выдана');

        } catch (\Exception $e) {
            \Log::error('Ошибка при подтверждении выдачи книги: ' . $e->getMessage());

            return redirect()->route('loan_list')
                ->with('error', 'Произошла ошибка при выдаче книги');
        }
    }

    public function refuse($id)
    {
        try {
            $loan = Loan::find($id);

            if (!$loan) {
                return redirect()->route('loan_list')
                    ->with('error', 'Запись о выдаче книги не найдена');
            }

            $loan->update([
                'status' => 3,
                'updated_at' => now()
            ]);

            return redirect()->route('loan_list')
                ->with('danger', 'Отказано в выдаче книги');

        } catch (\Exception $e) {
            \Log::error('Ошибка при отказе в выдаче книги: ' . $e->getMessage());

            return redirect()->route('loan_list')
                ->with('error', 'Произошла ошибка при обработке отказа');
        }
    }

    public function return($id)
    {
        try {
            $loan = Loan::find($id);

            if (!$loan) {
                return redirect()->route('loan_list')
                    ->with('error', 'Запись о выдаче книги не найдена');
            }

            $loan->update([
                'status' => 0,
                'return_date' => now(),
                'updated_at' => now()
            ]);

            return redirect()->route('loan_list')
                ->with('info', 'Книга успешно возвращена');

        } catch (\Exception $e) {
            \Log::error('Ошибка при возврате книги: ' . $e->getMessage());

            return redirect()->route('loan_list')
                ->with('error', 'Произошла ошибка при возврате книги');
        }
    }
}
