<form id="editBookForm" action="{{ route('books.update', $book->id_book) }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Название книги</label>
                <input type="text" name="name_book" class="form-control" value="{{ $book->name_book }}" required>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Место издания</label>
                <input type="text" name="place_publication" class="form-control" value="{{ $book->place_publication }}" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Издательство</label>
                <input type="text" name="publishing_house" class="form-control" value="{{ $book->publishing_house }}" required>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Год издания</label>
                <input type="number" name="publishing_year" class="form-control" value="{{ $book->publishing_year }}" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Язык</label>
                <select name="language" class="form-control" required>
                    @foreach($languages as $language)
                        <option value="{{ $language->id }}" {{ $book->language == $language->id ? 'selected' : '' }}>
                            {{ $language->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Вид литературы</label>
                <select name="type_literature" class="form-control" required>
                    @foreach($literatures as $literature)
                        <option value="{{ $literature->id }}" {{ $book->type_literature == $literature->id ? 'selected' : '' }}>
                            {{ $literature->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>Кол-во страниц</label>
                <input type="number" name="pages_number" class="form-control" value="{{ $book->pages_number }}" required>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" value="{{ $book->isbn }}">
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Кол-во экземпляров</label>
                <input type="number" name="col_copy" class="form-control" value="{{ $book->col_copy }}" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>Индекс УДК</label>
                <input type="text" name="udc_index" class="form-control" value="{{ $book->udc_index }}">
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Индекс ББК</label>
                <input type="text" name="bbk_index" class="form-control" value="{{ $book->bbk_index }}">
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label>Формат издания</label>
                <div class="form-check">
                    <input type="checkbox" name="printed" id="printed" value="1" {{ $book->printed ? 'checked' : '' }} class="form-check-input">
                    <label class="form-check-label" for="printed">Печатный</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="electronic" id="electronic" value="1" {{ $book->electronic ? 'checked' : '' }} class="form-check-input">
                    <label class="form-check-label" for="electronic">Электронный</label>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label>Аннотация</label>
        <textarea name="annotation_book" class="form-control summernote">{{ $book->annotation_book }}</textarea>
    </div>

    <div class="form-group">
        <label>Авторы</label>
        <div id="authors-container">
            @foreach($authors as $index => $author)
                <div class="author-row mb-2">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="authors[{{ $index }}][lname]"
                                   class="form-control" placeholder="Фамилия"
                                   value="{{ $author->author_lname }}" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="authors[{{ $index }}][fname]"
                                   class="form-control" placeholder="Имя"
                                   value="{{ $author->author_fname }}" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="authors[{{ $index }}][mname]"
                                   class="form-control" placeholder="Отчество"
                                   value="{{ $author->author_mname }}">
                        </div>
                        <div class="col-md-1">
                            @if($index > 0)
                                <button type="button" class="btn btn-danger remove-author">×</button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <button type="button" id="add-author" class="btn btn-sm btn-secondary mt-2">Добавить автора</button>
    </div>
    <div class="text-right mt-3">
        <button type="submit" class="btn btn-primary">
            Сохранить
        </button>
    </div>
</form>


    <script>
        $(document).ready(function() {
            // Добавление нового автора
            $('#add-author').click(function() {
                var index = $('.author-row').length;
                var html = `
        <div class="author-row mb-2">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="authors[${index}][lname]"
                           class="form-control" placeholder="Фамилия" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="authors[${index}][fname]"
                           class="form-control" placeholder="Имя" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="authors[${index}][mname]"
                           class="form-control" placeholder="Отчество">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger remove-author">×</button>
                </div>
            </div>
        </div>`;
                $('#authors-container').append(html);
            });

            // Удаление автора
            $(document).on('click', '.remove-author', function() {
                $(this).closest('.author-row').remove();
                // Переиндексация оставшихся авторов
                $('.author-row').each(function(i) {
                    $(this).find('input').each(function() {
                        var name = $(this).attr('name').replace(/\[\d+\]/, '[' + i + ']');
                        $(this).attr('name', name);
                    });
                });
            });
        });
    </script>
