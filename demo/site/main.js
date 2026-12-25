/* Небольшие клиентские улучшения сайта клуба. */
(function () {
    'use strict';
    // Подсветка активного пункта меню по текущему файлу
    var path = location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.nav a').forEach(function (a) {
        if (a.getAttribute('href') === path) a.classList.add('active');
    });

    // Проверка совпадения времени в форме бронирования
    var form = document.querySelector('form[data-booking]');
    if (form) {
        form.addEventListener('submit', function (ev) {
            var from = form.querySelector('[name=time_from]');
            var to = form.querySelector('[name=time_to]');
            if (from && to && from.value && to.value && to.value <= from.value) {
                ev.preventDefault();
                alert('Время окончания должно быть позже времени начала.');
            }
        });
    }
})();
