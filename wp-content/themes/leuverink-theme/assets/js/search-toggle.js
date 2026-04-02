document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.search-form');
    const searchField = searchForm.querySelector('.search-field');
    const searchButton = searchForm.querySelector('.search-submit');

    // Start hidden
    searchField.style.display = 'none';

    // Toggle on button click
    searchButton.addEventListener('click', function(e) {
        if (searchField.style.display === 'none') {
            e.preventDefault();
            searchField.style.display = 'block';
            searchField.focus();
        } else if (searchField.value === '') {
            e.preventDefault();
            searchField.focus();
        }
        // else: allow submit
    });

    // Hide on click outside
    document.addEventListener('mousedown', function(e) {
        if (!searchForm.contains(e.target)) {
            searchField.style.display = 'none';
        }
    });
});
