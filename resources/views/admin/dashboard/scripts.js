(function () {
            'use strict';

            var periods = {
                today: {
                    total: '$1,842', growth: '6.4%', label: 'Today · Dec 4, 2026',
                    labels: ['9 AM', '10 AM', '11 AM', '12 PM', '1 PM', '2 PM', '3 PM', '4 PM'],
                    values: [18, 30, 26, 49, 40, 62, 53, 78]
                },
                week: {
                    total: '$11,620', growth: '9.1%', label: 'Nov 28 – Dec 4, 2026',
                    labels: ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
                    values: [32, 45, 37, 61, 52, 72, 86]
                },
                month: {
                    total: '$48,294', growth: '12.8%', label: 'Dec 1 – Dec 31, 2026',
                    labels: ['Dec 1', 'Dec 5', 'Dec 10', 'Dec 15', 'Dec 20', 'Dec 25', 'Dec 31'],
                    values: [28, 42, 37, 63, 54, 76, 69, 92]
                },
                year: {
                    total: '$482,910', growth: '18.3%', label: 'Jan – Dec, 2026',
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    values: [24, 31, 29, 42, 38, 55, 49, 62, 58, 74, 69, 91]
                }
            };
            var chartSvg = document.getElementById('salesChart');
            var grid = document.getElementById('chartGrid');
            var area = document.getElementById('chartArea');
            var line = document.getElementById('chartLine');
            var points = document.getElementById('chartPoints');
            var labels = document.getElementById('chartLabels');
            var ns = 'http://www.w3.org/2000/svg';

            function svgElement(name, attributes) {
                var element = document.createElementNS(ns, name);
                Object.keys(attributes).forEach(function (key) {
                    element.setAttribute(key, attributes[key]);
                });
                return element;
            }

            function renderChart(period) {
                var left = 44;
                var right = 704;
                var top = 14;
                var bottom = 181;
                var width = right - left;
                var height = bottom - top;
                var values = period.values;
                var coordinates = values.map(function (value, index) {
                    return {
                        x: left + (values.length === 1 ? 0 : (index * width / (values.length - 1))),
                        y: bottom - (value / 100 * height)
                    };
                });
                var path = coordinates.map(function (point, index) {
                    return (index === 0 ? 'M' : 'L') + point.x.toFixed(1) + ' ' + point.y.toFixed(1);
                }).join(' ');
                var areaPath = path + ' L' + right + ' ' + bottom + ' L' + left + ' ' + bottom + ' Z';

                grid.replaceChildren();
                points.replaceChildren();
                labels.replaceChildren();
                [0, 1, 2, 3].forEach(function (index) {
                    var y = top + index * height / 3;
                    grid.appendChild(svgElement('line', { x1: left, y1: y, x2: right, y2: y, 'class': 'grid-line' }));
                    var tick = svgElement('text', { x: 0, y: y + 3, 'class': 'axis-label' });
                    tick.textContent = '$' + (30 - index * 10) + 'k';
                    labels.appendChild(tick);
                });
                area.setAttribute('d', areaPath);
                line.setAttribute('d', path);
                coordinates.forEach(function (point, index) {
                    var circle = svgElement('circle', { cx: point.x, cy: point.y, r: 3.5, 'class': 'chart-point' });
                    var title = svgElement('title', {});
                    title.textContent = period.labels[index] + ': $' + Math.round(values[index] * 300) + ' revenue';
                    circle.appendChild(title);
                    points.appendChild(circle);
                    if (values.length <= 8 || index === 0 || index === values.length - 1 || index % 2 === 0) {
                        var label = svgElement('text', { x: point.x, y: 207, 'text-anchor': 'middle', 'class': 'axis-label' });
                        label.textContent = period.labels[index];
                        labels.appendChild(label);
                    }
                });
                chartSvg.setAttribute('aria-label', 'Sales revenue trend for ' + period.label);
                document.getElementById('chartTotal').textContent = period.total;
                document.getElementById('chartGrowth').textContent = period.growth;
                document.getElementById('chartPeriod').textContent = period.label;
            }

            document.querySelectorAll('[data-period]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var period = periods[button.getAttribute('data-period')];
                    if (!period) {
                        return;
                    }
                    document.querySelectorAll('[data-period]').forEach(function (item) {
                        item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
                    });
                    renderChart(period);
                });
            });

            var toast = document.getElementById('toast');
            var toastMessage = document.getElementById('toastMessage');
            var toastTimer;
            function showToast(message) {
                toastMessage.textContent = message;
                toast.classList.add('visible');
                window.clearTimeout(toastTimer);
                toastTimer = window.setTimeout(function () {
                    toast.classList.remove('visible');
                }, 2600);
            }
            document.querySelectorAll('[data-toast]').forEach(function (button) {
                button.addEventListener('click', function () {
                    showToast(button.getAttribute('data-toast'));
                });
            });
            document.querySelectorAll('[data-confirm-logout]').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!window.confirm('Are you sure you want to sign out?')) {
                        event.preventDefault();
                    }
                });
            });
            document.querySelectorAll('[data-demo]').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    showToast(link.getAttribute('data-demo') + ' is a demonstration link; no route is connected.');
                });
            });

            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var menuToggle = document.getElementById('menuToggle');
            function setMenuOpen(isOpen) {
                sidebar.classList.toggle('is-open', isOpen);
                backdrop.classList.toggle('is-open', isOpen);
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
            }
            menuToggle.addEventListener('click', function () {
                setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
            });
            backdrop.addEventListener('click', function () {
                setMenuOpen(false);
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    setMenuOpen(false);
                    toast.classList.remove('visible');
                }
            });

            renderChart(periods.month);
        }());