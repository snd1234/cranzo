document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.dataset.skipLock === '1') {
        return;
    }
    if (form.dataset.submitted === '1') {
        event.preventDefault();
        return;
    }
    form.dataset.submitted = '1';
    const button = event.submitter || form.querySelector('[type="submit"]');
    if (button) {
        button.disabled = true;
    }
});

window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-submitted]').forEach(function (form) {
        delete form.dataset.submitted;
        form.querySelectorAll('[type="submit"]').forEach(function (button) {
            button.disabled = false;
        });
    });
});

document.querySelectorAll('[data-gallery]').forEach(function (button) {
    button.addEventListener('click', function () {
        const photo = document.getElementById('product-photo');
        if (!photo) return;
        photo.src = button.dataset.src;
        document.querySelectorAll('[data-gallery]').forEach(function (item) {
            item.classList.remove('is-selected');
        });
        button.classList.add('is-selected');
    });
});

