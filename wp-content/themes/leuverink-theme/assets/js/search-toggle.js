document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.search-form');
    const searchField = searchForm.querySelector('.search-field');
    const searchButton = searchForm.querySelector('.search-submit');

    searchField.style.display = 'none';

    searchButton.addEventListener('click', function(e) {
        if (searchField.style.display === 'none') {
            e.preventDefault();
            searchField.style.display = 'block';
            searchField.focus();
        } else if (searchField.value === '') {
            e.preventDefault();
            searchField.focus();
        }
    });

    document.addEventListener('mousedown', function(e) {
        if (!searchForm.contains(e.target)) {
            searchField.style.display = 'none';
        }
    });
});
