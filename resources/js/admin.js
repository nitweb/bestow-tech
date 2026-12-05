document.querySelector('[data-print]')?.addEventListener('click', () => window.print());

// Mobile sidebar.
const sidebar = document.querySelector('[data-sidebar]');
const toggle = document.querySelector('[data-sidebar-toggle]');

toggle?.addEventListener('click', () => {
    const open = sidebar.classList.toggle('max-lg:hidden') === false;
    toggle.setAttribute('aria-expanded', open);
});

// No native dialogs. If SweetAlert2 could not load, say so instead of silently doing nothing.
function libraryMissing(form) {
    if (window.Swal) return false;
    let note = form.parentElement.querySelector('[data-no-swal]');
    if (!note) {
        note = Object.assign(document.createElement('p'), { className: 'err' });
        note.dataset.noSwal = '';
        note.setAttribute('role', 'alert');
        form.after(note);
    }
    note.textContent = 'The confirmation window could not load. Check your internet connection and reload the page.';
    return true;
}

const ask = (title, text, button) => window.Swal.fire({ title, text, icon: 'warning', showCancelButton: true, reverseButtons: true, confirmButtonText: button, confirmButtonColor: '#ed1c24' });
const toast = (title, icon = 'success') => window.Swal.fire({ toast: true, position: 'top-end', icon, title, timer: 3000, showConfirmButton: false });

// <form data-confirm="Question?"> asks first.
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-confirm]');
    if (!form) return;
    event.preventDefault();
    if (libraryMissing(form)) return;
    const answer = await ask(form.dataset.confirm, form.dataset.confirmText ?? 'This cannot be undone.', form.dataset.confirmButton ?? 'Delete');
    if (answer.isConfirmed) form.submit();
});

// Enable or disable a customer without reloading the page.
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-status-form]');
    if (!form) return;
    event.preventDefault();
    if (libraryMissing(form) || form.dataset.busy) return;

    const enable = form.elements.is_active.value === '1';
    const answer = await ask(`${enable ? 'Enable' : 'Disable'} this account?`, enable ? 'The customer will be able to log in again.' : 'The customer will be signed out and cannot log in.', enable ? 'Enable' : 'Disable');
    if (!answer.isConfirmed) return;

    const button = form.querySelector('button');
    form.dataset.busy = '1';
    button.disabled = true;
    try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        if (!response.ok) {
            throw new Error({ 401: 'Your session ended. Reload the page and log in again.', 419: 'The page expired. Reload it and try again.', 403: 'You do not have permission to do this.' }[response.status] ?? 'The change was not saved. Please try again.');
        }
        const result = await response.json();
        const status = document.querySelector('[data-status]');
        status.textContent = result.is_active ? 'Active' : 'Disabled';
        status.className = `badge ${result.is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800'}`;
        form.elements.is_active.value = result.is_active ? '0' : '1';
        button.textContent = result.is_active ? 'Disable account' : 'Enable account';
        button.className = `btn ${result.is_active ? 'btn-danger' : 'btn-primary'}`;
        toast(result.message);
    } catch (error) {
        window.Swal.fire({ icon: 'error', title: 'Something went wrong', text: error.message, confirmButtonColor: '#ed1c24' });
    } finally {
        delete form.dataset.busy;
        button.disabled = false;
    }
});
