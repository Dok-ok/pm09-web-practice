/* Демо-хранилище приложения «Трекер веса» (localStorage).
   Полная версия использует PHP 8 + MySQL + PDO (см. папку app/ репозитория). */
(function (global) {
    'use strict';

    var KEY = 'weight_tracker_demo_v1';

    function seed() {
        return {
            users: [{
                id: 1,
                name: 'Долгов Доминик',
                email: 'demo@example.com',
                pass: 'demo1234',
                createdAt: '2025-12-08'
            }],
            currentUserId: null,
            objects: [
                { id: 1, userId: 1, name: 'Доминик', target: 70, unit: 'kg' },
                { id: 2, userId: 1, name: 'Кот Барсик', target: 5, unit: 'kg' }
            ],
            measurements: [
                { id: 1, objectId: 1, weight: 74.20, date: '2025-11-17', note: 'Начало ведения дневника' },
                { id: 2, objectId: 1, weight: 73.80, date: '2025-11-24', note: '' },
                { id: 3, objectId: 1, weight: 73.10, date: '2025-12-01', note: 'Снизил углеводы' },
                { id: 4, objectId: 1, weight: 72.60, date: '2025-12-08', note: '' },
                { id: 5, objectId: 1, weight: 72.00, date: '2025-12-15', note: 'Плановое взвешивание' },
                { id: 6, objectId: 2, weight: 5.30, date: '2025-12-01', note: '' },
                { id: 7, objectId: 2, weight: 5.10, date: '2025-12-08', note: '' },
                { id: 8, objectId: 2, weight: 4.95, date: '2025-12-15', note: '' }
            ]
        };
    }

    function load() {
        try {
            var db = JSON.parse(localStorage.getItem(KEY));
            if (!db || !db.users || !db.objects || !db.measurements) return seed();
            return db;
        } catch (e) {
            return seed();
        }
    }

    function save(db) {
        localStorage.setItem(KEY, JSON.stringify(db));
    }

    function nextId(arr) {
        return arr.reduce(function (m, x) { return Math.max(m, x.id); }, 0) + 1;
    }

    function fmtDate(iso) {
        if (!iso) return '';
        var p = iso.split('-');
        return p.length === 3 ? p[2] + '.' + p[1] + '.' + p[0] : iso;
    }

    function fmtNum(v) {
        return Number(v).toFixed(2).replace('.', ',');
    }

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function todayIso() {
        var d = new Date();
        var p = function (n) { return n < 10 ? '0' + n : '' + n; };
        return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate());
    }

    var WT = {
        esc: esc,
        fmtDate: fmtDate,
        fmtNum: fmtNum,
        todayIso: todayIso,

        currentUser: function () {
            var db = load();
            if (!db.currentUserId) return null;
            return db.users.filter(function (u) { return u.id === db.currentUserId; })[0] || null;
        },

        requireAuth: function () {
            var u = WT.currentUser();
            if (!u) {
                location.replace('login.html');
                return null;
            }
            return u;
        },

        login: function (email, pass) {
            var db = load();
            var user = db.users.filter(function (u) {
                return u.email.toLowerCase() === String(email).trim().toLowerCase() && u.pass === pass;
            })[0];
            if (!user) return null;
            db.currentUserId = user.id;
            save(db);
            return user;
        },

        register: function (name, email, pass) {
            var db = load();
            var exists = db.users.some(function (u) {
                return u.email.toLowerCase() === String(email).trim().toLowerCase();
            });
            if (exists) return { error: 'Пользователь с таким e-mail уже зарегистрирован.' };
            var user = {
                id: nextId(db.users),
                name: String(name).trim(),
                email: String(email).trim(),
                pass: pass,
                createdAt: todayIso()
            };
            db.users.push(user);
            db.currentUserId = user.id;
            save(db);
            return { user: user };
        },

        logout: function () {
            var db = load();
            db.currentUserId = null;
            save(db);
        },

        objects: function (userId) {
            return load().objects.filter(function (o) { return o.userId === userId; });
        },

        getObject: function (id, userId) {
            return load().objects.filter(function (o) { return o.id === id && o.userId === userId; })[0] || null;
        },

        measurements: function (objectId) {
            return load().measurements.filter(function (m) { return m.objectId === objectId; });
        },

        sortedAsc: function (list) {
            return list.slice().sort(function (a, b) {
                if (a.date === b.date) return a.id - b.id;
                return a.date < b.date ? -1 : 1;
            });
        },

        addObject: function (userId, name, target, unit) {
            var db = load();
            var obj = {
                id: nextId(db.objects),
                userId: userId,
                name: String(name).trim(),
                target: target === '' || target == null ? null : Number(target),
                unit: unit || 'kg'
            };
            db.objects.push(obj);
            save(db);
            return obj;
        },

        deleteObject: function (objectId) {
            var db = load();
            db.objects = db.objects.filter(function (o) { return o.id !== objectId; });
            db.measurements = db.measurements.filter(function (m) { return m.objectId !== objectId; });
            save(db);
        },

        addMeasurement: function (objectId, weight, date, note) {
            var db = load();
            var m = {
                id: nextId(db.measurements),
                objectId: objectId,
                weight: Number(weight),
                date: date,
                note: String(note || '').trim()
            };
            db.measurements.push(m);
            save(db);
            return m;
        },

        deleteMeasurement: function (id) {
            var db = load();
            db.measurements = db.measurements.filter(function (m) { return m.id !== id; });
            save(db);
        },

        stats: function (userId) {
            var db = load();
            var ids = db.objects.filter(function (o) { return o.userId === userId; }).map(function (o) { return o.id; });
            var count = db.measurements.filter(function (m) { return ids.indexOf(m.objectId) !== -1; }).length;
            return { objects: ids.length, measurements: count };
        },

        updateProfile: function (userId, name, currentPass, newPass) {
            var db = load();
            var user = db.users.filter(function (u) { return u.id === userId; })[0];
            if (!user) return { error: 'Пользователь не найден.' };
            if (String(name).trim().length < 2) return { error: 'Укажите корректное имя.' };
            if (newPass || currentPass) {
                if (user.pass !== currentPass) return { error: 'Текущий пароль указан неверно.' };
                if (String(newPass).length < 6) return { error: 'Новый пароль должен содержать не менее 6 символов.' };
                user.pass = newPass;
            }
            user.name = String(name).trim();
            save(db);
            return { user: user };
        },

        setFlash: function (text, type) {
            try { sessionStorage.setItem('wt_flash', JSON.stringify({ text: text, type: type || 'success' })); } catch (e) {}
        },

        showFlash: function (selector) {
            var box = document.querySelector(selector || '#flash');
            if (!box) return;
            try {
                var raw = sessionStorage.getItem('wt_flash');
                if (!raw) return;
                sessionStorage.removeItem('wt_flash');
                var f = JSON.parse(raw);
                box.innerHTML = '<div class="alert alert-' + (f.type === 'error' ? 'error' : 'success') + '">' + esc(f.text) + '</div>';
            } catch (e) {}
        },

        renderNav: function () {
            var nav = document.getElementById('nav');
            if (!nav) return;
            var u = WT.currentUser();
            if (u) {
                nav.innerHTML = '<a href="dashboard.html">Мои объекты</a>' +
                    '<a href="profile.html">Профиль</a>' +
                    '<a class="btn btn-outline" href="#" id="logout-link">Выйти (' + esc(u.name) + ')</a>';
                var out = document.getElementById('logout-link');
                if (out) {
                    out.addEventListener('click', function (e) {
                        e.preventDefault();
                        WT.logout();
                        location.href = 'index.html';
                    });
                }
            } else {
                nav.innerHTML = '<a href="login.html">Вход</a>' +
                    '<a class="btn btn-primary" href="register.html">Регистрация</a>';
            }
        }
    };

    global.WT = WT;
})(window);
