$(document).ready(function () {
    $('select' ).select2({
        width: '100%', // Делает поле поиска адаптивным
        minimumResultsForSearch: 0
    });
});

$(function () {
    $('#booksTable2').DataTable({
        "paging": true,
        "lengthChange": true,
        "lengthMenu": [10, 25, 50, 100, 200, 500],
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": true,
        "responsive": true,
        "stateSave": true,
        "deferRender": true,
        "language": {
            "lengthMenu": "Показать _MENU_ записей на странице",
            "zeroRecords": "Записи не найдены",
            "info": "Показаны записи с _START_ по _END_ из _TOTAL_",
            "infoEmpty": "Нет данных",
            "infoFiltered": "(отфильтровано из _MAX_ записей)"
        },
    });

});


$(function () {
    $('#booksTable3').DataTable({
        "paging": true,
        "lengthChange": true,
        "lengthMenu": [10, 25, 50, 100, 200, 500],
        "searching": true,
        "ordering": false,
        "info": true,
        "autoWidth": true,
        "stateSave": true,
        "deferRender": true,
        "language": {
            "lengthMenu": "Показать _MENU_ записей на странице",
            "zeroRecords": "Записи не найдены",
            "info": "Показаны записи с _START_ по _END_ из _TOTAL_",
            "infoEmpty": "Нет данных",
            "infoFiltered": "(отфильтровано из _MAX_ записей)"
        },
    });

});

$(function () {
    $('#booksTable').DataTable({
        "paging": true,
        "lengthChange": true,
        "lengthMenu": [10, 25, 50, 100, 200, 500],
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": true,
        "responsive": true,
        "stateSave": true,
        "deferRender": true,
        "language": {
            "lengthMenu": "Показать _MENU_ записей на странице",
            "zeroRecords": "Записи не найдены",
            "info": "Показаны записи с _START_ по _END_ из _TOTAL_",
            "infoEmpty": "Нет данных",
            "infoFiltered": "(отфильтровано из _MAX_ записей)"
        },
    });

});

$(function () {
    $('#example1').DataTable({
        "paging": true,
        "lengthChange": true,
        "lengthMenu": [5, 10, 25, 50, 100, 200, 500],
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": true,
        "responsive": true,  // Включает адаптивность
        "scrollX": true,     // Горизонтальная прокрутка
        "columnDefs": [
            { responsivePriority: 1, targets: 0 }, // Приоритеты колонок
            { responsivePriority: 2, targets: 1 },
            // Укажите приоритеты для важных колонок
            {
                targets: '_all',
                render: $.fn.dataTable.render.ellipsis(40) // Обрезание длинного текста
            }
        ],
        "stateSave": true,
        "deferRender": true,
        "language": {
            "lengthMenu": "Показать _MENU_ записей на странице",
            "zeroRecords": "Записи не найдены",
            "info": "Показаны записи с _START_ по _END_ из _TOTAL_",
            "infoEmpty": "Нет данных",
            "infoFiltered": "(отфильтровано из _MAX_ записей)"
        },
    });

});

// Открытие формы редактирования
$(document).on('click', '.edit-book', function () {
    let id_book = $(this).data('id');

    $('#editBookModal .modal-body').html('<div class="text-center p-3">Загрузка...</div>');

    $.get('/books/' + id_book + '/edit', function (data) {
        $('#editBookModal .modal-body').html(data);

        // Инициализация Summernote после вставки
        $('#editBookModal .modal-body').find('.summernote').summernote({
            height: 200,
            lang: 'ru-RU'
        });

    }).fail(function (xhr) {
        $('#editBookModal .modal-body').html('<div class="text-danger p-3">Ошибка загрузки формы</div>');
    });
});

// Отправка формы
$(document).on('submit', '#editBookForm', function (e) {
    e.preventDefault();

    let form = $(this);
    let url = form.attr('action');

    // Собираем данные формы, включая Summernote
    let formData = form.serializeArray();
    formData.push({
        name: 'annotation_book',
        value: $('.summernote').summernote('code')
    });

    $.ajax({
        url: url,
        method: 'POST',
        data: $.param(formData),
        success: function (res) {
            if (res.success) {
                alert(res.message);
                $('#editBookModal').modal('hide');
                location.reload();
            } else {
                alert(res.message);
            }
        },
        error: function (xhr) {
            alert('Ошибка при сохранении: ' + xhr.responseText);
        }
    });
});



document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('authors-wrapper');
    const template = document.getElementById('author-template').content;

    // Делегируем клик по wrapper'у
    wrapper.addEventListener('click', function (e) {
        const target = e.target;

        // Добавление новой группы авторов
        if (target.classList.contains('btn-add-author')) {
            e.preventDefault();
            const clone = document.importNode(template, true);
            wrapper.appendChild(clone);

            // поставить фокус на первую колонку нового блока
            const last = wrapper.querySelectorAll('.author-group');
            const newFirstInput = last[last.length - 1].querySelector('input');
            if (newFirstInput) newFirstInput.focus();
            return;
        }

        // Удаление группы авторов
        if (target.classList.contains('btn-remove-author')) {
            e.preventDefault();
            const groups = wrapper.querySelectorAll('.author-group');
            if (groups.length > 1) {
                target.closest('.author-group').remove();
            } else {
                alert('Должен остаться хотя бы один автор.');
            }
            return;
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');
    const fileUpload = document.getElementById('fileUpload');

    // Обработчик выбора файлов
    fileInput.addEventListener('change', displayFiles);

    // Обработка события перетаскивания файлов
    fileUpload.addEventListener('dragover', function (e) {
        e.preventDefault();
        fileUpload.classList.add('dragging');
    });

    fileUpload.addEventListener('dragleave', function () {
        fileUpload.classList.remove('dragging');
    });

    fileUpload.addEventListener('drop', function (e) {
        e.preventDefault();
        fileUpload.classList.remove('dragging');
        const files = e.dataTransfer.files;
        displayFiles({ target: { files } });
    });

    // Функция для отображения списка загруженных файлов
    function displayFiles(event) {
        fileList.innerHTML = ''; // Очистка списка перед добавлением новых файлов
        const files = event.target.files;

        for (const file of files) {
            const fileItem = document.createElement('p');
            fileItem.textContent = `Имя файла: ${file.name}, Размер: ${(file.size / 1024).toFixed(2)} KB`;
            fileList.appendChild(fileItem);
        }
    }
});

$(document).ready(function() {
    $('.select2-multiple').select2({
        placeholder: "Выберите авторов", // Подсказка
        allowClear: true, // Кнопка очистки
        width: '100%', // Ширина на 100%
        closeOnSelect: false // Не закрывать после выбора
    });
});

$(document).ready(function() {
    // Инициализация Summernote
    $('#summernote').summernote({
        height: 252, // Высота редактора
        minHeight: null, // Минимальная высота
        maxHeight: null, // Максимальная высота
        focus: true, // Установить фокус на редакторе
    });
});

function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#image')
                .attr('src', e.target.result)
                .width(80)
                .height(80);
        };
        reader.readAsDataURL(input.files[0]);
    }
}
document.addEventListener('DOMContentLoaded', function() {
    var id_name = document.getElementById('id_name');
    id_name.addEventListener('change', function() {
        var selectedProductId = this.value;
        fetchForm(selectedProductId);
    });
});
function fetchForm(id_name) {
    fetch('/get-product-form/' + id_name)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('product-form-container');
            container.innerHTML = ''; // Очищаем контейнер перед добавлением нового содержимого

            // Создаем массив для хранения id_characteristic
            let idCharacteristics = [];

            // Добавляем каждый id_characteristic в массив и в DOM
            data.forms.forEach(form => {
                const formContainer = document.createElement('div');
                formContainer.innerHTML = form.input_characteristic;
                container.appendChild(formContainer);

                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'id_characteristic[]'; // Обратите внимание на квадратные скобки []
                hiddenInput.value = form.id_characteristic;
                formContainer.appendChild(hiddenInput);

                // Добавляем id_characteristic в массив
                idCharacteristics.push(form.id_characteristic);
            });

            // Выводим данные в консоль (можно удалить в продакшене)
            console.log('ID Characteristics:', idCharacteristics);
        })
        .catch(error => console.error('Ошибка при загрузке формы:', error));
}

// Обработка отправки формы
document.getElementById('myForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Останавливаем стандартное поведение формы

    // Собираем данные из формы
    const formData = new FormData(this);

    fetch(this.action, {
        method: 'POST',
        body: formData,
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Данные успешно сохранены!');
                // Можно выполнить перенаправление или другие действия
            } else {
                alert('Ошибка при сохранении данных.');
            }
        })
        .catch(error => console.error('Ошибка при отправке формы:', error));
});
document.getElementById('myForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const values = formData.getAll('values[]');

    fetch('/dit_create/addAll', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken // CSRF токен Laravel
        },
        body: JSON.stringify({ values })
    })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error('Ошибка:', error));
});
document.getElementById('searchInput').addEventListener('input', function() {
    var searchQuery = this.value.toLowerCase();
    var selectElement = document.getElementById('mySelect');
    var options = selectElement.options;

    for (var i = 0; i < options.length; i++) {
        var option = options[i];
        var optionText = option.text.toLowerCase();
        var isMatch = optionText.indexOf(searchQuery) >= 0;
        option.style.display = isMatch ? '' : 'none';
    }
});



