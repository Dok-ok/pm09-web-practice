/**
 * Лёгкий построитель линейного графика на SVG без внешних библиотек.
 * Использование:
 *   renderWeightChart(document.querySelector('#chart'), labels, values, options)
 */
(function (global) {
    'use strict';

    function niceScale(min, max) {
        if (min === max) { min -= 1; max += 1; }
        var pad = (max - min) * 0.15;
        return { min: min - pad, max: max + pad };
    }

    function renderWeightChart(container, labels, values, options) {
        options = options || {};
        var W = 800, H = 320;
        var margin = { top: 24, right: 28, bottom: 42, left: 52 };
        var innerW = W - margin.left - margin.right;
        var innerH = H - margin.top - margin.bottom;

        container.innerHTML = '';

        if (!values.length) {
            container.innerHTML = '<p class="muted center" style="padding-top:120px">Нет данных для построения графика</p>';
            return;
        }

        var min = Math.min.apply(null, values);
        var max = Math.max.apply(null, values);
        var scale = niceScale(min, max);

        var xs = function (i) {
            if (values.length === 1) return margin.left + innerW / 2;
            return margin.left + (innerW * i) / (values.length - 1);
        };
        var ys = function (v) {
            return margin.top + innerH - ((v - scale.min) / (scale.max - scale.min)) * innerH;
        };

        var ns = 'http://www.w3.org/2000/svg';
        var svg = document.createElementNS(ns, 'svg');
        svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
        svg.setAttribute('preserveAspectRatio', 'none');

        // Горизонтальная сетка и подписи оси Y
        var gridCount = 5;
        for (var g = 0; g <= gridCount; g++) {
            var val = scale.min + ((scale.max - scale.min) * g) / gridCount;
            var y = ys(val);
            var line = document.createElementNS(ns, 'line');
            line.setAttribute('x1', margin.left);
            line.setAttribute('x2', W - margin.right);
            line.setAttribute('y1', y);
            line.setAttribute('y2', y);
            line.setAttribute('stroke', '#e2e8f0');
            line.setAttribute('stroke-width', '1');
            svg.appendChild(line);

            var ty = document.createElementNS(ns, 'text');
            ty.setAttribute('x', margin.left - 10);
            ty.setAttribute('y', y + 4);
            ty.setAttribute('text-anchor', 'end');
            ty.setAttribute('font-size', '12');
            ty.setAttribute('fill', '#64748b');
            ty.textContent = val.toFixed(1);
            svg.appendChild(ty);
        }

        // Подписи оси X
        var step = Math.ceil(labels.length / 8);
        labels.forEach(function (label, i) {
            if (i % step !== 0 && i !== labels.length - 1) return;
            var tx = document.createElementNS(ns, 'text');
            tx.setAttribute('x', xs(i));
            tx.setAttribute('y', H - 14);
            tx.setAttribute('text-anchor', 'middle');
            tx.setAttribute('font-size', '11');
            tx.setAttribute('fill', '#64748b');
            tx.textContent = label;
            svg.appendChild(tx);
        });

        // Линия тренда
        var points = values.map(function (v, i) { return xs(i) + ',' + ys(v); }).join(' ');
        var poly = document.createElementNS(ns, 'polyline');
        poly.setAttribute('points', points);
        poly.setAttribute('fill', 'none');
        poly.setAttribute('stroke', '#2563eb');
        poly.setAttribute('stroke-width', '3');
        poly.setAttribute('stroke-linejoin', 'round');
        poly.setAttribute('stroke-linecap', 'round');
        svg.appendChild(poly);

        // Заливка под линией
        var area = document.createElementNS(ns, 'polygon');
        area.setAttribute('points', margin.left + ',' + (margin.top + innerH) + ' ' + points + ' ' +
            (margin.left + innerW) + ',' + (margin.top + innerH));
        area.setAttribute('fill', 'rgba(37,99,235,0.10)');
        svg.insertBefore(area, poly);

        // Точки данных
        values.forEach(function (v, i) {
            var c = document.createElementNS(ns, 'circle');
            c.setAttribute('cx', xs(i));
            c.setAttribute('cy', ys(v));
            c.setAttribute('r', '4.5');
            c.setAttribute('fill', '#fff');
            c.setAttribute('stroke', '#2563eb');
            c.setAttribute('stroke-width', '3');
            var title = document.createElementNS(ns, 'title');
            title.textContent = labels[i] + ': ' + v + ' ' + (options.unit || '');
            c.appendChild(title);
            svg.appendChild(c);
        });

        container.appendChild(svg);
    }

    global.renderWeightChart = renderWeightChart;
})(window);
