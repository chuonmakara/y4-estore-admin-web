// Search automatically shortly after the user stops typing.
(() => {
    const form = document.getElementById('om-search-form');
    if (!form) return;

    const input = form.querySelector('input[name="search"]');
    let timer;

    // Put the cursor back after the page reloads with a search.
    if (input.value) {
        input.focus();
        input.setSelectionRange(input.value.length, input.value.length);
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => form.requestSubmit(), 600);
    });
})();