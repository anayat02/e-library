@extends('backend.layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header info">
                    <h3 class="card-title">Список подтвержденных книг</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    @if(session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session()->has('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <table id="booksTable" class="table table-bordered table-striped" style="font-size: 12px !important; width: 100% !important;">
                        <thead>
                        <tr>
                            <th>№</th>
                            <th>Авторы</th>
                            <th>Название</th>
                            <th>Издательство</th>
                            <th>Год</th>
                            <th>Язык</th>
                            <th>Тип</th>
                            <th>Страниц</th>
                            <th>ISBN</th>
                            <th style="width: 4%;">УДК</th>
                            <th style="width: 4%;">ББК</th>
                            <th>Экз.</th>
                            <th>Формат</th>
                            <th>Редактор</th>
                            <th>Действия</th>
                            <th>Аннотация</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $index => $book)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{!! $book->authors_initials !!}</td>
                                <td>{{ $book->name_book }}</td>
                                <td>{{ $book->place_publication }} | {{ $book->publishing_house }}</td>
                                <td>{{ $book->publishing_year }}</td>
                                <td>{{ $book->language_name }}</td>
                                <td>{{ $book->literature_name }}</td>
                                <td>{{ $book->pages_number }}</td>
                                <td>{{ $book->isbn }}</td>
                                <td style="width: 4%;">{{ $book->udc_index }}</td>
                                <td style="width: 4%;">{{ $book->bbk_index }}</td>
                                <td>{{ $book->col_copy }}</td>
                                <td>
                                    @php
                                        $format = [];
                                        if ($book->printed) $format[] = 'Печатный';
                                        if ($book->electronic) $format[] = 'Электронный';
                                    @endphp
                                    {{ implode(' | ', $format) }}
                                </td>
                                <td>{{ $book->uploaded_user }}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning edit-book"
                                            data-id="{{ $book->id_book }}"
                                            data-url="{{ route('books.update', $book->id_book) }}"
                                            data-toggle="modal"
                                            data-target="#editBookModal">
                                        Редактировать
                                    </button>

                                    <form action="{{ route('books.destroy', $book->id_book) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Вы уверены?')">
                                            <i class="fas fa-trash"></i> Удалить
                                        </button>
                                    </form>
                                </td>
                                <td>{!! $book->annotation_book !!}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editBookModal" tabindex="-1" role="dialog" aria-labelledby="editBookModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Редактирование книги</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Закрыть">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    $(document).ready(function () {
        $('.edit-book').on('click', function () {
            let id_book = $(this).data('id');
            let url = $(this).data('url');

            $('#editBookForm').attr('action', url);
            $('#editBookContent').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>');

            $.ajax({
                url: '/books/' + id_book + '/edit',
                type: 'GET',
                success: function (html) {
                    $('#editBookContent').html(html);
                },
                error: function () {
                    $('#editBookContent').html('<div class="alert alert-danger">Ошибка загрузки формы</div>');
                }
            });
        });

        $('#editBookForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res.success) {
                        $('#editBookModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Ошибка сохранения');
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        });
    });
</script>