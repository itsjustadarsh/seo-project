/**
 * SoleQuest — Smart Shoe Finder
 * Multi-step quiz with AJAX submission
 *
 * @package SoleQuest
 */

(function () {
    'use strict';

    var form = document.getElementById('finder-form');
    var steps = document.querySelectorAll('.finder__step');
    var prevBtn = document.getElementById('finder-prev');
    var nextBtn = document.getElementById('finder-next');
    var submitBtn = document.getElementById('finder-submit');
    var progressBar = document.getElementById('finder-progress');
    var stepLabel = document.getElementById('finder-step-label');
    var resultsSection = document.getElementById('finder-results');
    var resultsGrid = document.getElementById('finder-results-grid');
    var loadingSection = document.getElementById('finder-loading');
    var restartBtn = document.getElementById('finder-restart');

    if (!form || !steps.length) return;

    var currentStep = 0;
    var totalSteps = steps.length;

    function showStep(index) {
        steps.forEach(function (step, i) {
            step.hidden = i !== index;
        });

        prevBtn.disabled = index === 0;

        if (index === totalSteps - 1) {
            nextBtn.hidden = true;
            submitBtn.hidden = false;
        } else {
            nextBtn.hidden = false;
            submitBtn.hidden = true;
        }

        var progress = ((index + 1) / totalSteps) * 100;
        progressBar.style.width = progress + '%';
        stepLabel.textContent = 'Question ' + (index + 1) + ' of ' + totalSteps;

        currentStep = index;
    }

    // Auto-advance on radio selection
    form.addEventListener('change', function (e) {
        if (e.target.type === 'radio' && currentStep < totalSteps - 1) {
            setTimeout(function () {
                showStep(currentStep + 1);
            }, 250);
        }
    });

    prevBtn.addEventListener('click', function () {
        if (currentStep > 0) {
            showStep(currentStep - 1);
        }
    });

    nextBtn.addEventListener('click', function () {
        if (currentStep < totalSteps - 1) {
            showStep(currentStep + 1);
        }
    });

    // AJAX form submission
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var formData = new FormData(form);
        formData.append('action', 'solequest_find_shoes');
        formData.append('nonce', solequest_ajax.nonce);

        // Collect surface checkboxes
        var surfaces = [];
        form.querySelectorAll('input[name="surface[]"]:checked').forEach(function (cb) {
            surfaces.push(cb.value);
        });

        // Show loading
        form.hidden = true;
        loadingSection.hidden = false;
        resultsSection.hidden = true;

        var xhr = new XMLHttpRequest();
        xhr.open('POST', solequest_ajax.ajax_url);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        var params = new URLSearchParams(formData).toString();

        xhr.onload = function () {
            loadingSection.hidden = true;

            if (xhr.status === 200) {
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success && response.data) {
                        renderResults(response.data);
                    } else {
                        showError('No matching shoes found. Try different criteria.');
                    }
                } catch (err) {
                    showError('Something went wrong. Please try again.');
                }
            } else {
                showError('Server error. Please try again.');
            }
        };

        xhr.onerror = function () {
            loadingSection.hidden = true;
            showError('Network error. Please check your connection.');
        };

        xhr.send(params);
    });

    function renderResults(shoes) {
        resultsGrid.innerHTML = '';

        if (!shoes.length) {
            resultsGrid.innerHTML = '<div class="no-results"><h3>No matches found</h3><p>Try adjusting your preferences.</p></div>';
            resultsSection.hidden = false;
            return;
        }

        shoes.forEach(function (shoe) {
            var card = document.createElement('div');
            card.className = 'finder-result-card';

            var imageHtml = '';
            if (shoe.art) {
                // Server-generated SVG (trusted, built from numeric specs)
                imageHtml = '<a href="' + escapeHtml(shoe.url) + '" class="finder-result-card__image" style="--brand:' + escapeHtml(shoe.color || '#c8ff00') + '">' + shoe.art + '</a>';
            } else if (shoe.image) {
                imageHtml = '<a href="' + escapeHtml(shoe.url) + '" class="finder-result-card__image">' +
                    '<img src="' + escapeHtml(shoe.image) + '" alt="' + escapeHtml(shoe.title) + '" loading="lazy">' +
                    '</a>';
            }

            var brandHtml = shoe.brand ? '<span class="finder-result-card__brand">' + escapeHtml(shoe.brand) + '</span>' : '';
            var priceHtml = shoe.price ? '<span class="finder-result-card__price">' + escapeHtml(shoe.price) + '</span>' : '';

            var reasonsHtml = '';
            if (shoe.reasons && shoe.reasons.length) {
                reasonsHtml = '<ul class="finder-result-card__reasons">';
                shoe.reasons.forEach(function (r) {
                    reasonsHtml += '<li>' + escapeHtml(r) + '</li>';
                });
                reasonsHtml += '</ul>';
            }

            var ctasHtml = '';
            if (shoe.affiliate_links && shoe.affiliate_links.length) {
                ctasHtml = '<div class="finder-result-card__ctas">';
                shoe.affiliate_links.forEach(function (link) {
                    ctasHtml += '<a href="' + escapeHtml(link.url) + '" class="btn btn--sm btn--accent" target="_blank" rel="noopener noreferrer sponsored">' +
                        'Buy on ' + escapeHtml(link.label) + ' →</a>';
                });
                ctasHtml += '</div>';
            }

            card.innerHTML = imageHtml +
                '<div class="finder-result-card__body">' +
                '<div class="finder-result-card__match"><span class="match-badge">' + escapeHtml(String(shoe.score)) + '% Match</span></div>' +
                brandHtml +
                '<h3 class="finder-result-card__title"><a href="' + escapeHtml(shoe.url) + '">' + escapeHtml(shoe.title) + '</a></h3>' +
                priceHtml +
                reasonsHtml +
                ctasHtml +
                '</div>';

            resultsGrid.appendChild(card);
        });

        resultsSection.hidden = false;
    }

    function showError(message) {
        resultsGrid.innerHTML = '<div class="no-results"><h3>Oops!</h3><p>' + escapeHtml(message) + '</p></div>';
        resultsSection.hidden = false;
    }

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    // Restart
    if (restartBtn) {
        restartBtn.addEventListener('click', function () {
            form.reset();
            form.hidden = false;
            resultsSection.hidden = true;
            showStep(0);
        });
    }

    // Init
    showStep(0);
})();
