<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class StudentController extends Controller
{
    // Статусы книг
    private const LOAN_STATUS_RETURNED = 0;
    private const LOAN_STATUS_ISSUED   = 1;

    public function library()
    {

        return view(
            'backend.student.library'
        );
    }

    public function book_list(Request $request)
    {
        $search = trim($request->get('q', ''));

        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $books = DB::connection('mysql_ais')
            ->table('el_lists_book as b')
            ->leftJoin('el_authors_book as a', 'a.id_book', '=', 'b.id_book')
            ->select(
                'b.id_book as id',
                'b.name_book',
                DB::raw("CONCAT(COALESCE(a.author_lname,''), ' ', COALESCE(a.author_fname,''), '.') as author")
            )
            ->where('b.status', 3)
            ->where(function($query) use ($search) {
                $query->where('b.name_book', 'LIKE', "{$search}%") // убрал % в начале
                ->orWhere('a.author_lname', 'LIKE', "{$search}%")
                    ->orWhere('a.author_fname', 'LIKE', "{$search}%");
            })
            ->orderBy('b.name_book')
            ->limit(30)
            ->get();

        return response()->json($books);
    }

    /* ================= ELECTRONIC HALL ================= */

    public function electronic(Request $request)
    {
        $this->validateAuth($request);

        try {
            $user = $this->authUser($request);

            $this->checkActiveVisit($user, 'electronic');

            $this->createVisit($user, 'electronic');

            return redirect()->route('student.library')->with('success',
                $user['type'] === 'student'
                    ? __('student.welcome_electronic_student', ['fio' => $user['fio']])
                    : __('student.welcome_electronic_tutor', ['fio' => $user['fio']])
            );

        } catch (Throwable $e) {

            if ($e instanceof HttpExceptionInterface) {
                return back()->withErrors([
                    'error' => $e->getMessage()
                ]);
            }

            return $this->logAndBack(__('student.err_enter_electronic'), $e);
        }
    }

    /* ================= READING HALL ================= */

    public function reading(Request $request)
    {
        return $request->operation === 'take_book'
            ? $this->takeBook($request)
            : $this->simpleReadingEntry($request);
    }

    private function simpleReadingEntry(Request $request)
    {
        $this->validateAuth($request);

        try {
            $user = $this->authUser($request);
            $this->checkActiveVisit($user, 'reading');
            $this->createVisit($user, 'reading');

            return redirect()->route('student.library')
                ->with('success', __('student.welcome_reading', ['fio' => $user['fio']]));

        } catch (Throwable $e) {

            // если это abort(403, ...)
            if ($e instanceof HttpExceptionInterface) {
                return back()->withErrors([
                    'error' => $e->getMessage()
                ]);
            }

            return $this->logAndBack(__('student.err_enter_reading'), $e);
        }
    }

    /* ================= BOOK LOAN ================= */

    private function takeBook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login'     => 'required|string|max:100',
            'password'  => 'required|string|max:100',
            'book_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $user = $this->authUser($request);

            $activeLoans = DB::table('library_book_loans')
                ->where('student_id', $user['id'])
                ->where('status', self::LOAN_STATUS_ISSUED)
                ->count();

            if ($activeLoans >= 10) {
                return back()->with('warning',
                    __('student.too_many_books', ['count' => $activeLoans])
                );
            }

            $visitId = $this->ensureReadingVisit($user);

            $loanId = DB::table('library_book_loans')->insertGetId([
                'student_id'  => $user['id'],
                'iinplt'      => $user['iinplt'],
                'fio_student' => $user['fio'],
                'group_name'  => $user['group_name'],
                'book_name'   => $request->book_name,
                'loan_date'   => now(),
                'status'      => self::LOAN_STATUS_ISSUED,
                'place'       => $user['place'],
                'user_type'   => $user['type'],
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            return redirect()->route('student.library')
                ->with('success',
                    __('student.book_request_sent', [
                        'book' => $request->book_name,
                        'fio'  => $user['fio']
                    ])
                );

        } catch (\Exception $e) {
            return $this->logAndBack(__('student.err_issue_book'), $e);
        }
    }

    /* ================= HELPERS ================= */

    private function validateAuth(Request $request)
    {
        Validator::make($request->all(), [
            'login'    => 'required|string|max:100',
            'password' => 'required|string|max:100',
        ])->validate();
    }

    private function authUser(Request $request): array
    {
        $user = $this->findUserByCredentials(
            $request->login,
            $request->password
        );

        if (!$user) {
            abort(403, __('student.invalid_credentials'));
        }

        return $user;
    }

    private function checkActiveVisit(array $user, string $hall)
    {
        $exists = DB::table('library_visits')
            ->where('hall_type', $hall)
            ->where('is_active', true)
            ->whereDate('entry_time', today())
            ->where('user_id', $user['id'])
            ->where('user_type', $user['type'])
            ->exists();

        if ($exists) {
            abort(403, __('student.already_in_' . $hall));
        }
    }

    private function createVisit(array $user, string $hall): int
    {
        return DB::table('library_visits')->insertGetId([
            'user_id'    => $user['id'],
            'user_type'  => $user['type'],
            'fio_user'   => $user['fio'],
            'iinplt'     => $user['iinplt'],
            'group_name' => $user['group_name'],
            'hall_type'  => $hall,
            'place'      => $user['place'],
            'entry_time' => now(),
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function ensureReadingVisit(array $user): int
    {
        $visit = DB::table('library_visits')
            ->where('hall_type', 'reading')
            ->where('is_active', true)
            ->where('user_id', $user['id'])
            ->where('user_type', $user['type'])
            ->first();

        return $visit
            ? $visit->id
            : $this->createVisit($user, 'reading');
    }

    private function logAndBack(string $msg, \Exception $e)
    {
        \Log::error($e->getMessage());
        return back()->withErrors(['error' => $msg]);
    }

    /* ================= AUTH ================= */

    /**
     * Проверяет пароль по хранимому хешу.
     *
     * Platonus (университет): хранит обычный MD5 (32 символа).
     * Platonus (колледж):     хранит bcrypt с нестандартным префиксом «$md5$»
     *                         (64 символа) или чистый bcrypt «$2a$10$...» (60 символов).
     *                         Убираем префикс «$md5$» если он есть и применяем password_verify().
     */
    private function verifyPassword(string $plain, string $stored, string $hashType): bool
    {
        if ($hashType === 'md5') {
            return hash_equals($stored, md5($plain));
        }

        // hashType === 'bcrypt'
        $bcryptHash = str_starts_with($stored, '$md5$') ? substr($stored, 5) : $stored;

        return password_verify($plain, $bcryptHash);
    }

    private function findStudent(string $db, string $login, string $password, string $hashType)
    {
        $query = DB::connection($db)
            ->table('students as s')
            ->where('s.Login', $login)
            ->where('s.isStudent', 1)
            ->where('s.isinretire', 0)
            ->leftJoin('groups as g', 'g.groupID', '=', 's.groupID')
            ->select(
                's.StudentID as id',
                's.iinplt',
                's.Password as password_hash',
                DB::raw("CONCAT(s.lastname,' ',s.firstname,' ',s.patronymic) as fio"),
                'g.name as group_name'
            );

        if ($hashType === 'md5') {
            $query->where('s.Password', md5($password));
        }

        $student = $query->first();

        if (!$student) {
            return null;
        }

        if ($hashType === 'bcrypt' && !$this->verifyPassword($password, $student->password_hash, $hashType)) {
            return null;
        }

        return $student;
    }

    private function findTutor(string $db, string $login, string $password, string $hashType)
    {
        $query = DB::connection($db)
            ->table('tutors as t')
            ->where('t.Login', $login)
            ->select(
                't.TutorID as id',
                't.iinplt',
                't.Password as password_hash',
                DB::raw("CONCAT(t.lastname,' ',t.firstname,' ',t.patronymic) as fio")
            );

        if ($hashType === 'md5') {
            $query->where('t.Password', md5($password));
        }

        $tutor = $query->first();

        if (!$tutor) {
            return null;
        }

        if ($hashType === 'bcrypt' && !$this->verifyPassword($password, $tutor->password_hash, $hashType)) {
            return null;
        }

        return $tutor;
    }

    private function findUserByCredentials(string $login, string $password): ?array
    {
        $sources = [
            ['db' => 'mysql_platonus', 'place' => 'university', 'hashType' => 'md5'],
            ['db' => 'mysql_college',  'place' => 'college',    'hashType' => 'bcrypt'],
        ];

        foreach ($sources as $src) {
            $student = $this->findStudent($src['db'], $login, $password, $src['hashType']);

            if ($student) {
                return [
                    'id'         => $student->id,
                    'iinplt'     => $student->iinplt,
                    'fio'        => $student->fio,
                    'group_name' => $student->group_name,
                    'type'       => 'student',
                    'place'      => $src['place'],
                ];
            }

            $tutor = $this->findTutor($src['db'], $login, $password, $src['hashType']);

            if ($tutor) {
                return [
                    'id'         => $tutor->id,
                    'iinplt'     => $tutor->iinplt,
                    'fio'        => $tutor->fio,
                    'group_name' => null,
                    'type'       => 'tutor',
                    'place'      => $src['place'],
                ];
            }
        }

        return null;
    }
}
