(function () {
    'use strict';

    var dialog = document.getElementById('adminSearchDialog');
    var openButton = document.querySelector('[data-open-search]');
    var closeButton = document.getElementById('closeAdminSearch');
    var form = document.getElementById('adminSearchForm');
    var input = document.getElementById('adminSearchInput');
    var results = document.getElementById('adminSearchResults');
    var status = document.getElementById('adminSearchStatus');
    var searchTimer;
    var requestNumber = 0;

    if (!dialog || !openButton || !closeButton || !form || !input || !results || !status) {
        return;
    }

    function clearResults() {
        while (results.firstChild) {
            results.removeChild(results.firstChild);
        }
    }

    function appendGroup(title, items) {
        if (!items.length) {
            return;
        }

        var group = document.createElement('section');
        group.className = 'admin-search-group';

        var heading = document.createElement('h3');
        heading.textContent = title;
        group.appendChild(heading);

        var list = document.createElement('ul');
        items.forEach(function (item) {
            var listItem = document.createElement('li');
            var link = document.createElement('a');
            link.className = 'admin-search-result';
            link.href = item.url;

            var copy = document.createElement('span');
            copy.className = 'admin-search-result-copy';

            var resultTitle = document.createElement('span');
            resultTitle.className = 'admin-search-result-title';
            resultTitle.textContent = item.title;
            copy.appendChild(resultTitle);

            if (item.description) {
                var description = document.createElement('span');
                description.className = 'admin-search-result-description';
                description.textContent = item.description;
                copy.appendChild(description);
            }

            var type = document.createElement('span');
            type.className = 'admin-search-result-type';
            type.textContent = item.type;

            link.appendChild(copy);
            link.appendChild(type);
            listItem.appendChild(link);
            list.appendChild(listItem);
        });

        group.appendChild(list);
        results.appendChild(group);
    }

    function findPageMatches(term) {
        return Array.prototype.slice.call(document.querySelectorAll('.admin-nav-link'))
            .filter(function (link) {
                return link.textContent.toLowerCase().indexOf(term) !== -1;
            })
            .slice(0, 6)
            .map(function (link) {
                return {
                    type: 'Page',
                    title: link.textContent.trim(),
                    description: 'Open this section',
                    url: link.href
                };
            });
    }

    function search(term, currentRequest) {
        var pageMatches = findPageMatches(term.toLowerCase());
        clearResults();
        appendGroup('Pages', pageMatches);
        status.textContent = 'Searching products and team members...';

        window.fetch(form.action + '?q=' + encodeURIComponent(term), {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Search request failed with status ' + response.status);
                }

                return response.json();
            })
            .then(function (data) {
                if (currentRequest !== requestNumber) {
                    return;
                }

                var records = Array.isArray(data.results) ? data.results : [];
                appendGroup('Matching records', records);

                if (!pageMatches.length && !records.length) {
                    status.textContent = 'No results found for "' + term + '".';
                    return;
                }

                status.textContent = (pageMatches.length + records.length) + ' matching results.';
            })
            .catch(function () {
                if (currentRequest === requestNumber) {
                    status.textContent = 'Could not search records. Check your connection and try again.';
                }
            });
    }

    openButton.addEventListener('click', function () {
        window.clearTimeout(searchTimer);
        requestNumber++;
        dialog.showModal();
        input.value = '';
        clearResults();
        status.textContent = 'Search pages, products, and team members.';
        window.setTimeout(function () {
            input.focus();
        }, 0);
    });

    closeButton.addEventListener('click', function () {
        window.clearTimeout(searchTimer);
        requestNumber++;
        dialog.close();
    });

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            window.clearTimeout(searchTimer);
            requestNumber++;
            dialog.close();
        }
    });

    input.addEventListener('input', function () {
        var term = input.value.trim();
        var currentRequest = ++requestNumber;
        window.clearTimeout(searchTimer);
        clearResults();

        if (!term) {
            status.textContent = 'Search pages, products, and team members.';
            return;
        }

        appendGroup('Pages', findPageMatches(term.toLowerCase()));
        status.textContent = 'Searching products and team members...';
        searchTimer = window.setTimeout(function () {
            search(term, currentRequest);
        }, 180);
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        var firstResult = results.querySelector('a');

        if (firstResult) {
            window.location.assign(firstResult.href);
        }
    });

    document.addEventListener('keydown', function (event) {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            if (!dialog.open) {
                openButton.click();
            }
        }
    });
}());
