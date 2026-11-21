/**
 * SoleQuest — Comparison Page
 * Shoe search, selection, URL management
 *
 * @package SoleQuest
 */

(function () {
    'use strict';

    var searchInputs = document.querySelectorAll('.compare-selector__search');
    var removeButtons = document.querySelectorAll('.compare-selector__remove');

    if (!searchInputs.length && !removeButtons.length) return;

    var debounceTimer;

    // Search shoes via AJAX
    searchInputs.forEach(function (input) {
        var slot = input.dataset.slot;
        var resultsContainer = document.querySelector('.compare-selector__results[data-slot="' + slot + '"]');

        input.addEventListener('input', function () {
            var query = this.value.trim();
            clearTimeout(debounceTimer);

            if (query.length < 2) {
                resultsContainer.innerHTML = '';
                return;
            }

            debounceTimer = setTimeout(function () {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', solequest_ajax.ajax_url);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onload = function () {
                    if (xhr.status === 200) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.success && response.data) {
                                renderSearchResults(resultsContainer, response.data);
                            }
                        } catch (e) {
                            resultsContainer.innerHTML = '';
                        }
                    }
                };

                xhr.send('action=solequest_search_shoes&nonce=' + encodeURIComponent(solequest_ajax.nonce) + '&query=' + encodeURIComponent(query));
            }, 300);
        });
    });

    function renderSearchResults(container, shoes) {
        container.innerHTML = '';
        shoes.forEach(function (shoe) {
            var item = document.createElement('div');
            item.className = 'search-item';
            item.textContent = shoe.title;
            item.dataset.slug = shoe.slug;

            item.addEventListener('click', function () {
                addShoeToComparison(shoe.slug);
            });

            container.appendChild(item);
        });
    }

    function addShoeToComparison(slug) {
        var params = new URLSearchParams(window.location.search);
        var shoes = params.get('shoes') ? params.get('shoes').split(',') : [];

        if (shoes.indexOf(slug) !== -1) return;
        if (shoes.length >= 3) return;

        shoes.push(slug);
        window.location.href = window.location.pathname + '?shoes=' + shoes.join(',');
    }

    // Remove shoe
    removeButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var slugToRemove = this.dataset.slug;
            var params = new URLSearchParams(window.location.search);
            var shoes = params.get('shoes') ? params.get('shoes').split(',') : [];

            shoes = shoes.filter(function (s) { return s !== slugToRemove; });

            if (shoes.length > 0) {
                window.location.href = window.location.pathname + '?shoes=' + shoes.join(',');
            } else {
                window.location.href = window.location.pathname;
            }
        });
    });
})();
