/* Демонстрационные улучшения статической версии сайта. */
(function () {
    'use strict';

    // Форма бронирования: имитация успешной отправки заявки
    var form = document.querySelector('form[data-booking]');
    if (form) {
        form.addEventListener('submit', function (ev) {
            ev.preventDefault();
            var from = form.querySelector('#time_from');
            var to = form.querySelector('#time_to');
            if (from && to && from.value && to.value && to.value <= from.value) {
                // Проверку времени и предупреждение выполняет main.js
                return;
            }
            var old = form.parentNode.querySelector('.booking-result');
            if (old) old.remove();
            var box = document.createElement('div');
            box.className = 'booking-result alert alert-success';
            box.innerHTML = '<b>Заявка отправлена!</b> В демо-версии данные не сохраняются на сервере. ' +
                'В полной версии заявка попадает в базу данных и отображается в панели администратора.';
            form.parentNode.insertBefore(box, form);
            box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            form.reset();
        });
    }

    function showAlert(text, type) {
        var old = document.querySelector('.demo-top-alert');
        if (old) old.remove();
        var el = document.createElement('div');
        el.className = 'demo-top-alert alert alert-' + (type === 'error' ? 'error' : 'success');
        el.style.margin = '18px auto 0';
        el.style.maxWidth = '1180px';
        el.textContent = text;
        var main = document.querySelector('main');
        if (main && main.parentNode) main.parentNode.insertBefore(el, main);
    }
})();
