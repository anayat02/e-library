@extends('backend.layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header info">
                    <h3 class="card-title">{{ __('student.loan_and_return') }}</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                     <table id="booksTable" class="table table-bordered table-striped" style="font-size: 13px !important">
                        <thead>
                        <tr>
                            <th style="width: 2% !important;">{{ __('student.number_no') }}</th>
                            <th>{{ __('student.group_title') }}</th>
                            <th style="width: 18% !important;">{{ __('student.fio_title') }}</th>
                            <th>{{ __('student.iin_title') }}</th>
                            <th style="width: 30%;">{{ __('student.book_name_title') }}</th>
                            <th style="width: 10% !important;">{{ __('student.issue_date_title') }}</th>
                            <th>{{ __('student.return_date_title') }}</th>
                            <th>{{ __('student.status_title') }}</th>
                            @if(\Illuminate\Support\Facades\Auth::user()->TutorID == 435)
                                <th>{{ __('student.action_title') }}</th>
                            @endif
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $index => $book)
                            @php
                                $loan_date = \Carbon\Carbon::parse($book->loan_date);
                                $loan = $loan_date->format('d.m.Y H:m');

                                $return_date = \Carbon\Carbon::parse($book->return_date);
                                $return = $return_date->format('d.m.Y H:m');
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{!! $book->group_name !!}</td>
                                <td>{{ $book->fio_student }}</td>
                                <td>{{ $book->iinplt }}</td>
                                <td>{{ $book->book_name }}</td>
                                <td>{{ $loan }}</td>
                                <td>
                                    @if($book->status == 0)
                                        {{ $return }}
                                    @endif

                                </td>
                                <td>
                                    @php
                                        $statusLabels = [
                                            2 => ['label' => __('student.status_issued'), 'class' => 'bg-success'],
                                            1 => ['label' => __('student.status_processing'), 'class' => 'bg-info'],
                                            3 => ['label' => __('student.status_refused'), 'class' => 'bg-danger'],
                                            0 => ['label' => __('student.status_returned'), 'class' => 'bg-primary'],
                                        ];

                                        $status = $statusLabels[$book->status] ?? ['label' => __('student.status_unknown'), 'class' => 'bg-secondary'];
                                    @endphp

                                    <span class="badge {{ $status['class'] }}">
                                                     {{ $status['label'] }}
                                                 </span>
                                </td>
                                @if(\Illuminate\Support\Facades\Auth::user()->TutorID == 435)
                                    <td>
                                        @if($book->status == 1)
                                            <form action="{{ route('confirm', ['id' => $book->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-success mb-1" type="submit">{{ __('student.action_issue') }}</button>
                                            </form>

                                            <form action="{{ route('refuse', ['id' => $book->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-danger mb-1" type="submit">{{ __('student.action_refuse') }}</button>
                                            </form>
                                        @endif

                                        @if($book->status == 2)
                                            <form action="{{ route('return', ['id' => $book->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-info mb-1" type="submit">{{ __('student.action_return') }}</button>
                                            </form>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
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