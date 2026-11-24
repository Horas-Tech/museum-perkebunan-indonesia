// Collection filter & sort progressive enhancement
document.addEventListener('DOMContentLoaded', function() {
    const filterSelects = document.querySelectorAll('.collection-filter-select');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            if (this.form) {
                this.form.submit();
            }
        });
    });
});
