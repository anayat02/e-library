const routes = {
    checkIin: @json(route('student.library.check.iin')),
    checkIinForBook: @json(route('student.library.check.iin.book')),
};

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

function onlyDigits(el) {
    el.value = el.value.replace(/[^0-9]/g, '');
}

function setFeedback(el, type, text) {
    const icons = {
        success: 'bi-check-circle',
        danger: 'bi-x-circle',
        warning: 'bi-exclamation-circle',
        info: 'bi-hourglass-split',
    };
    el.innerHTML = `<div class="text-${type}"><i class="bi ${icons[type] ?? 'bi-info-circle'} me-1"></i>${text}</div>`;
}

/** Шаги читального зала */
document.addEventListener('DOMContentLoaded', () => {
    const readingModal = document.getElementById('readingHallModal');
    const iinInput = document.getElementById('readingEnterIin');

    // Фокус при открытии
    readingModal?.addEventListener('shown.bs.modal', () => {
        setTimeout(() => iinInput?.focus(), 150);
    });

    // Назад: если есть step1 — показать его, иначе закрыть модалку
    document.getElementById('readingBackBtn')?.addEventListener('click', () => {
        const step1 = document.getElementById('readingStep1');
        const stepEnter = document.getElementById('readingStep2Enter');

        if (step1 && stepEnter) {
            stepEnter.classList.add('d-none');
            step1.classList.remove('d-none');
            return;
        }

        // если step1 нет — просто закрываем
        const modalInstance = bootstrap.Modal.getInstance(readingModal) || new bootstrap.Modal(readingModal);
        modalInstance.hide();
    });
});
function showReadingStep(step) {
    const ids = ['readingStep1','readingStep2Enter','readingStep2Book'];
    ids.forEach(id => document.getElementById(id)?.classList.add('d-none'));

    if (step === 'enter') document.getElementById('readingStep2Enter')?.classList.remove('d-none');
    else if (step === 'take_book') document.getElementById('readingStep2Book')?.classList.remove('d-none');
    else document.getElementById('readingStep1')?.classList.remove('d-none');
}

/** Универсальная проверка ИИН */
async function checkIinRequest(iin, mode) {
    // mode: 'user' (для входа), 'book' (для книги/материалов)
    const endpoint = mode === 'book' ? routes.checkIinForBook : routes.checkIin;

    const resp = await fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: 'iin=' + encodeURIComponent(iin),
    });

    if (!resp.ok) throw new Error('Network response was not ok');
    return resp.json();
}

document.addEventListener('DOMContentLoaded', () => {

    // ======== Электронный зал ========
    const electronicModal = document.getElementById('electronicHallModal');
    const electronicIin = document.getElementById('electronicIin');
    const electronicFeedback = document.getElementById('electronicIinFeedback');
    const electronicBtn = document.getElementById('electronicSubmitBtn');

    electronicModal?.addEventListener('shown.bs.modal', () => {
        electronicIin.value = '';
        electronicFeedback.innerHTML = '';
        electronicBtn.disabled = true;
        setTimeout(() => electronicIin.focus(), 100);
    });

    electronicIin?.addEventListener('input', async () => {
        onlyDigits(electronicIin);
        const iin = electronicIin.value.trim();
        electronicBtn.disabled = true;
        electronicFeedback.innerHTML = '';

        if (iin.length === 0) return;
        if (iin.length !== 12) return setFeedback(electronicFeedback, 'warning', 'ИИН должен содержать 12 цифр');

        setFeedback(electronicFeedback, 'info', 'Проверка ИИН...');
        try {
            const data = await checkIinRequest(iin, 'user');
            if (data.success) {
                setFeedback(electronicFeedback, 'success', `Найден: ${data.student.fio}`);
                electronicBtn.disabled = false;
            } else {
                setFeedback(electronicFeedback, 'danger', data.message || 'Пользователь не найден');
            }
        } catch (e) {
            setFeedback(electronicFeedback, 'danger', 'Ошибка подключения к серверу');
        }
    });

    // ======== Читальный зал (шаги) ========
    const readingModal = document.getElementById('readingHallModal');
    readingModal?.addEventListener('shown.bs.modal', () => {
        showReadingStep('step1');
    });

    // Клики по карточкам выбора
    document.querySelectorAll('.reading-choice-card').forEach(btn => {
        btn.addEventListener('click', () => {
            const choice = btn.getAttribute('data-choice');
            showReadingStep(choice);
            setTimeout(() => {
                if (choice === 'enter') document.getElementById('readingEnterIin')?.focus();
                if (choice === 'take_book') document.getElementById('readingBookIin')?.focus();
            }, 150);
        });
    });

    // Кнопки "назад"
    document.querySelectorAll('[data-action="reading-back"]').forEach(btn => {
        btn.addEventListener('click', () => showReadingStep('step1'));
    });

    // Проверка ИИН для входа в читальный зал
    const readingEnterIin = document.getElementById('readingEnterIin');
    const readingEnterFeedback = document.getElementById('readingEnterIinFeedback');
    const readingEnterBtn = document.getElementById('readingEnterSubmitBtn');

    readingEnterIin?.addEventListener('input', async () => {
        onlyDigits(readingEnterIin);
        const iin = readingEnterIin.value.trim();
        readingEnterBtn.disabled = true;
        readingEnterFeedback.innerHTML = '';

        if (iin.length === 0) return;
        if (iin.length !== 12) return setFeedback(readingEnterFeedback, 'warning', 'ИИН должен содержать 12 цифр');

        setFeedback(readingEnterFeedback, 'info', 'Проверка ИИН...');
        try {
            const data = await checkIinRequest(iin, 'user');
            if (data.success) {
                // Тут контроллер сам запретит преподавателю. На UI просто покажем, кто найден
                setFeedback(readingEnterFeedback, 'success', `Найден: ${data.student.fio}`);
                readingEnterBtn.disabled = false;
            } else {
                setFeedback(readingEnterFeedback, 'danger', data.message || 'Пользователь не найден');
            }
        } catch (e) {
            setFeedback(readingEnterFeedback, 'danger', 'Ошибка подключения к серверу');
        }
    });

    // Проверка ИИН для выдачи книги
    const readingBookIin = document.getElementById('readingBookIin');
    const readingBookFeedback = document.getElementById('readingBookIinFeedback');
    const readingBookBtn = document.getElementById('readingBookSubmitBtn');
    const bookInfo = document.getElementById('bookStudentInfo');

    readingBookIin?.addEventListener('input', async () => {
        onlyDigits(readingBookIin);
        const iin = readingBookIin.value.trim();
        readingBookBtn.disabled = true;
        readingBookFeedback.innerHTML = '';
        bookInfo.style.display = 'none';

        if (iin.length === 0) return;
        if (iin.length !== 12) return setFeedback(readingBookFeedback, 'warning', 'ИИН должен содержать 12 цифр');

        setFeedback(readingBookFeedback, 'info', 'Проверка ИИН...');
        try {
            const data = await checkIinRequest(iin, 'book');
            if (data.success) {
                setFeedback(readingBookFeedback, 'success', `Найден: ${data.student.fio}`);
                // инфо
                bookInfo.style.display = 'block';
                document.getElementById('bookStudentFio').innerHTML = `<strong>ФИО:</strong> ${data.student.fio}`;
                document.getElementById('bookStudentGroup').innerHTML = `<strong>Группа:</strong> ${data.student.group ?? '—'}`;
                document.getElementById('bookStudentLoans').innerHTML = `<strong>Книг на руках:</strong> ${data.student.active_loans ?? 0} из 3`;

                if (data.student.can_take_more === false) {
                    setFeedback(readingBookFeedback, 'danger', 'У студента уже максимальное количество книг (3)');
                    readingBookBtn.disabled = true;
                } else {
                    readingBookBtn.disabled = false;
                }
            } else {
                setFeedback(readingBookFeedback, 'danger', data.message || 'Студент не найден');
            }
        } catch (e) {
            setFeedback(readingBookFeedback, 'danger', 'Ошибка подключения к серверу');
        }
    });

    // ======== Учебные материалы ========
    const materialsModal = document.getElementById('materialsModal');
    const materialsIin = document.getElementById('materialsIin');
    const materialsFeedback = document.getElementById('materialsIinFeedback');
    const materialsBtn = document.getElementById('materialsSubmitBtn');
    const materialsInfo = document.getElementById('materialsStudentInfo');

    materialsModal?.addEventListener('shown.bs.modal', () => {
        materialsIin.value = '';
        document.getElementById('materialName').value = '';
        materialsFeedback.innerHTML = '';
        materialsBtn.disabled = true;
        materialsInfo.style.display = 'none';
        setTimeout(() => materialsIin.focus(), 100);
    });

    materialsIin?.addEventListener('input', async () => {
        onlyDigits(materialsIin);
        const iin = materialsIin.value.trim();
        materialsBtn.disabled = true;
        materialsFeedback.innerHTML = '';
        materialsInfo.style.display = 'none';

        if (iin.length === 0) return;
        if (iin.length !== 12) return setFeedback(materialsFeedback, 'warning', 'ИИН должен содержать 12 цифр');

        setFeedback(materialsFeedback, 'info', 'Проверка ИИН...');
        try {
            const data = await checkIinRequest(iin, 'book'); // для материалов тоже только студент
            if (data.success) {
                setFeedback(materialsFeedback, 'success', `Найден: ${data.student.fio}`);
                materialsInfo.style.display = 'block';
                document.getElementById('materialsStudentFio').innerHTML = `<strong>ФИО:</strong> ${data.student.fio}`;
                document.getElementById('materialsStudentGroup').innerHTML = `<strong>Группа:</strong> ${data.student.group ?? '—'}`;
                document.getElementById('materialsStudentLoans').innerHTML = `<strong>Активных выдач:</strong> ${data.student.active_loans ?? 0}`;

                // Временно ограничение как у книг, потом поменяем под материалы
                if (data.student.can_take_more === false) {
                    setFeedback(materialsFeedback, 'danger', 'Лимит выдач достигнут (временно как у книг)');
                    materialsBtn.disabled = true;
                } else {
                    materialsBtn.disabled = false;
                }
            } else {
                setFeedback(materialsFeedback, 'danger', data.message || 'Студент не найден');
            }
        } catch (e) {
            setFeedback(materialsFeedback, 'danger', 'Ошибка подключения к серверу');
        }
    });

    // Автозакрытие уведомлений
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            try { bootstrap.Alert.getOrCreateInstance(a).close(); } catch(e) {}
        });
    }, 10000);
});