document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-category-brand-picker]').forEach(function (picker) {
        var categorySelect = picker.querySelector('[data-category-select]');
        var brandSelect = picker.querySelector('[data-brand-select]');
        var brandMessage = picker.querySelector('[data-brand-message]');
        var optionsByCategory = JSON.parse(brandSelect.dataset.brandOptions);
        var initialBrandId = brandSelect.dataset.selectedBrand;

        function renderBrands(selectedBrandId) {
            var categoryId = categorySelect.value;
            var brands = optionsByCategory[categoryId] || [];
            var placeholder = document.createElement('option');

            placeholder.value = '';
            placeholder.textContent = !categoryId
                ? 'Select a category first'
                : brands.length
                    ? 'Select a brand (optional)'
                    : 'No brands available';

            brandSelect.replaceChildren(placeholder);

            brands.forEach(function (brand) {
                var option = document.createElement('option');
                option.value = brand.id;
                option.textContent = brand.name;
                brandSelect.appendChild(option);
            });

            brandSelect.disabled = !categoryId || brands.length === 0;
            brandSelect.value = brands.some(function (brand) {
                return String(brand.id) === String(selectedBrandId);
            }) ? String(selectedBrandId) : '';

            brandMessage.textContent = categoryId && brands.length === 0
                ? 'No brands available for this category.'
                : '';
        }

        categorySelect.addEventListener('change', function () {
            renderBrands('');
        });

        renderBrands(initialBrandId);
    });
});
