<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Edition;
use App\Models\Language;
use App\Models\Literature;
use App\Models\Place;
use App\Models\Publishing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function book_add(){
        $edit = Edition::get();
        $lang = Language::get();
        $literature = Literature::get();

        return view('backend.books.book_add',compact('edit','lang','literature'));
    }

    public function book_store(Request $request)
    {
        $validated = $request->validate([
            'name_book'       => 'required|string',
            'inv_number'      => 'nullable|string',
            'file_path'       => 'nullable|file',
            'printed'         => 'nullable',
            'electronic'      => 'nullable',
            'author_lname'    => 'required|array',
            'author_fname'    => 'required|array',
            'author_mname'    => 'required|array',
        ]);

        $filePathDB = null; // по умолчанию без файла

        // Если файл передан
        if ($request->hasFile('file_path')) {
            $uniqueFileName = Str::uuid() . '.' . $request->file('file_path')->getClientOriginalExtension();
            // Сохраняем в storage/app/public/books
            $request->file('file_path')->storeAs('public/books', $uniqueFileName);
            $filePathDB = 'books/' . $uniqueFileName;
        }

        $id_book = DB::table('el_lists_book')->insertGetId([
            'name_book'         => $request->input('name_book'),
            'annotation_book'   => $request->input('annotation_book'),
            'publishing_house'  => $request->input('publishing_house'),
            'place_publication' => $request->input('place_publication'),
            'publishing_year'   => $request->input('publishing_year'),
            'pages_number'      => $request->input('pages_number'),
            'language'          => $request->input('language'),
            'isbn'              => $request->input('isbn'),
            'udc_index'         => $request->input('udc_index'),
            'bbk_index'         => $request->input('bbk_index'),
            'type_literature'   => $request->input('type_literature'),
            'col_copy'          => $request->input('col_copy'),
            'printed'           => $request->input('printed'),
            'electronic'        => $request->input('electronic'),
            'inv_number'        => $validated['inv_number'],
            'status'            => '3',
            'uploaded_user'     => Auth::user()->lastname . ' ' . Auth::user()->firstname,
            'file_path'         => $filePathDB, // null если файла нет
        ]);

        $authors = [];
        foreach ($request->author_lname as $index => $lname) {
            $authors[] = [
                'id_book'       => $id_book,
                'author_lname'  => $lname,
                'author_fname'  => $request->author_fname[$index],
                'author_mname'  => $request->author_mname[$index],
            ];
        }

        DB::table('authors')->insert($authors);

        return redirect()->back()->with('success', 'Книга успешно добавлена');
    }


    public function book_list(){

        $list = DB::table('el_lists_book')
            ->leftJoin('languages', 'el_lists_book.language', '=', 'languages.id')
            ->leftJoin('literatures', 'el_lists_book.type_literature', '=', 'literatures.id')
            ->leftJoin('authors as a', 'el_lists_book.id_book', '=', 'a.id_book')
            ->select(
                'el_lists_book.id_book',
                'el_lists_book.name_book',
                'el_lists_book.annotation_book',
                'el_lists_book.place_publication',
                'el_lists_book.publishing_house',
                'el_lists_book.publishing_year',
                'el_lists_book.pages_number',
                'el_lists_book.isbn',
                'el_lists_book.udc_index',
                'el_lists_book.bbk_index',
                'el_lists_book.col_copy',
                'el_lists_book.printed',
                'el_lists_book.electronic',
                'el_lists_book.file_path',
                'el_lists_book.uploaded_user',
                'languages.name as language_name',
                'literatures.name as literature_name',
                DB::raw("GROUP_CONCAT(
                    CONCAT(
                        a.author_lname, ' ',
                        SUBSTRING(a.author_fname, 1, 1), '.',
                        IF(a.author_mname != '', CONCAT(SUBSTRING(a.author_mname, 1, 1), '.'), '')
                    )
                    ORDER BY a.author_lname ASC
                    SEPARATOR ',<br>'
                ) as authors_initials")
            )
            ->where('el_lists_book.status', 3)
            ->groupBy(
                'el_lists_book.id_book',
                'el_lists_book.name_book',
                'el_lists_book.annotation_book',
                'el_lists_book.place_publication',
                'el_lists_book.publishing_house',
                'el_lists_book.publishing_year',
                'el_lists_book.pages_number',
                'el_lists_book.isbn',
                'el_lists_book.udc_index',
                'el_lists_book.bbk_index',
                'el_lists_book.col_copy',
                'el_lists_book.printed',
                'el_lists_book.electronic',
                'el_lists_book.file_path',
                'el_lists_book.uploaded_user',
                'languages.name',
                'literatures.name'
            )
            ->get();

        return view('backend.books.book_list', compact('list'));
    }

    public function edit($id_book)
    {
        $book = DB::table('el_lists_book')->where('id_book', $id_book)->first();
        $authors = DB::table('authors')->where('id_book', $id_book)->get();
        $languages = DB::table('languages')->get();
        $literatures = DB::table('literatures')->get();

        return view('backend.books.edit_form', compact('book', 'authors', 'languages', 'literatures'));
    }

    public function update(Request $request, $id_book)
    {
        $request->validate([
            'name_book' => 'required|string|max:255',
            'annotation_book' => 'nullable|string',
            'place_publication' => 'required|string|max:100',
            'publishing_house' => 'required|string|max:100',
            'publishing_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'pages_number' => 'required|integer|min:1',
            'language' => 'required|exists:languages,id',
            'type_literature' => 'required|exists:literatures,id',
            'isbn' => 'nullable|string|max:20',
            'udc_index' => 'nullable|string|max:20',
            'bbk_index' => 'nullable|string|max:20',
            'col_copy' => 'required|integer|min:1',
            'printed' => 'nullable|boolean',
            'electronic' => 'nullable|boolean',
            'authors' => 'required|array',
            'authors.*.lname' => 'required|string|max:50',
            'authors.*.fname' => 'required|string|max:50',
            'authors.*.mname' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            DB::table('el_lists_book')->where('id_book', $id_book)->update([
                'name_book' => $request->name_book,
                'annotation_book' => $request->annotation_book,
                'place_publication' => $request->place_publication,
                'publishing_house' => $request->publishing_house,
                'publishing_year' => $request->publishing_year,
                'pages_number' => $request->pages_number,
                'language' => $request->language,
                'type_literature' => $request->type_literature,
                'isbn' => $request->isbn,
                'udc_index' => $request->udc_index,
                'bbk_index' => $request->bbk_index,
                'col_copy' => $request->col_copy,
                'printed' => $request->has('printed') ? 1 : 0,
                'electronic' => $request->has('electronic') ? 1 : 0,
                'uploaded_user' => Auth::user()->lastname . ' ' . Auth::user()->firstname,
            ]);

            DB::table('authors')->where('id_book', $id_book)->delete();

            foreach ($request->authors as $index => $authorData) {
                DB::table('authors')->insert([
                    'id_book' => $id_book,
                    'author_lname' => $authorData['lname'],
                    'author_fname' => $authorData['fname'],
                    'author_mname' => $authorData['mname'] ?? null,
                    'number_author' => $index + 1,
                ]);
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Книга успешно обновлена']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении книги: ' . $e->getMessage()
            ], 500);
        }
    }


    public function delete_book($id_book)
    {
        DB::table('el_lists_book')
            ->where('id_book', $id_book)
            ->update(['status' => 2]);

        return redirect()->back()->with('success', 'Книга успешно помечена как удалённая');
    }

}
