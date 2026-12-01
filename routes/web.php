<?php

use App\Http\Controllers\Admin\{ReferenceController, BookController, BookLoanController};
use App\Http\Controllers\Student\{StudentController};
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Маршрут для смены языка
Route::get('/change-language/{lang}', function ($lang) {
    if (in_array($lang, ['ru', 'kz', 'en'])) {
        session(['locale' => $lang]);
        app()->setLocale($lang);
    }
    return redirect()->back();
})->name('change.language');

Route::post('/set-location', function (Illuminate\Http\Request $request) {
    session(['user_lat' => $request->lat, 'user_lng' => $request->lng]);
    return response()->json(['status' => 'success']);
});
// Основные маршруты
Route::get('/', [StudentController::class, 'library'])->name('student.library');
Route::post('/student/library/electronic', [StudentController::class, 'electronic'])->name('student.library.electronic');
Route::post('/student/library/reading', [StudentController::class, 'reading'])->name('student.library.reading');
Route::post('/student/library/return-book', [StudentController::class, 'returnBook'])->name('student.library.return.book');
Route::post('/student/library/exit', [StudentController::class, 'exit'])->name('student.library.exit');
Route::post('/student/library/check-iin', [StudentController::class, 'checkIin'])->name('student.library.check.iin');
Route::post('/student/library/check-iin-book', [StudentController::class, 'checkIinForBook'])->name('student.library.check.iin.book');
Route::get('/books/search', [StudentController::class, 'book_list']);
Route::middleware([CheckGeoLocation::class])->group(function () {

});

/*Login*/
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class,'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/authenticateViaToken', [LoginController::class, 'authenticateViaToken'])->name('authenticateViaToken');
Route::get('/saveToken', [LoginController::class, 'saveToken'])->name('saveToken');


Route::middleware('auth:tutor')->prefix('admin')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('index');
    /*Books*/
    Route::get('/book_add', [BookController::class, 'book_add'])->name('book_add');
    Route::post('/book_store', [BookController::class, 'book_store'])->name('book_store');
    Route::get('/book_list', [BookController::class, 'book_list'])->name('book_list');

    Route::get('/books/confirmed', [BookController::class, 'book_list'])->name('books.confirmed');
    // Форма редактирования книги
    Route::get('/books/{id_book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::post('/books/{id_book}', [BookController::class, 'update'])->name('books.update');
    // Удаление книги
    Route::delete('/books/{id_book}', [BookController::class, 'destroy'])->name('books.destroy');
    // Если нужно отдельно для электронных книг
    Route::get('/books/{id}/file', [BookController::class, 'downloadFile'])->name('books.file.download');

    /*References*/
    /*Author*/
    Route::get('/reference', [ReferenceController::class, 'author'])->name('author');
    Route::post('/author', [ReferenceController::class, 'add'])->name('add');
    Route::post('/author/delete/{id}', [ReferenceController::class, 'delete'])->name('delete');

    /*Place*/
    Route::get('/place', [ReferenceController::class, 'place'])->name('place');
    Route::post('/place', [ReferenceController::class, 'add_place'])->name('add_place');
    Route::post('/place/delete/{id}', [ReferenceController::class, 'delete_place'])->name('delete_place');

    /*Publishing*/
    Route::get('/publishing', [ReferenceController::class, 'publishing'])->name('publishing');
    Route::post('/publishing', [ReferenceController::class, 'add_publishing'])->name('add_publishing');
    Route::post('/publishing/delete/{id}', [ReferenceController::class, 'delete_publishing'])->name('delete_publishing');

    /*Literature*/
    Route::get('/literature', [ReferenceController::class, 'literature'])->name('literature');
    Route::post('/literature', [ReferenceController::class, 'add_literature'])->name('add_literature');
    Route::post('/literature/delete/{id}', [ReferenceController::class, 'delete_literature'])->name('delete_literature');

    /*Edition*/
    Route::get('/edition', [ReferenceController::class, 'edition'])->name('edition');
    Route::post('/edition', [ReferenceController::class, 'add_edition'])->name('add_edition');
    Route::post('/edition/delete/{id}', [ReferenceController::class, 'delete_edition'])->name('delete_edition');

    /*Language*/
    Route::get('/language', [ReferenceController::class, 'language'])->name('language');
    Route::post('/language', [ReferenceController::class, 'add_language'])->name('add_language');
    Route::post('/language/delete/{id}', [ReferenceController::class, 'delete_language'])->name('delete_language');

    Route::middleware('checkuserid')->group(function () {
        /*Book loan*/
        Route::get('/book_loan', [BookLoanController::class, 'loan_list'])->name('loan_list');
        Route::post('/book_loan/confirm/{id}', [BookLoanController::class, 'confirm'])->name('confirm');
        Route::post('/book_loan/refuse/{id}', [BookLoanController::class, 'refuse'])->name('refuse');
        Route::post('/book_loan/return/{id}', [BookLoanController::class, 'return'])->name('return');

        /*Book analytics*/
        Route::get('/analytics', [App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('admin.analytics');
        Route::get('analytics/visits', [\App\Http\Controllers\Admin\AnalyticsController::class, 'visits'])->name('admin.analytics.visits');
    });
});

/*Route::middleware('auth:student')->group(function () {

});*/





