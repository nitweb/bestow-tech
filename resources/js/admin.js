// Mobile sidebar.
const sidebar = document.querySelector('[data-sidebar]');
const toggle = document.querySelector('[data-sidebar-toggle]');

toggle?.addEventListener('click', () => {
    const open = sidebar.classList.toggle('max-lg:hidden') === false;
    toggle.setAttribute('aria-expanded', open);
});

// <form data-confirm="Question?"> asks first. No native dialogs: submit is blocked if SweetAlert2 is unavailable.
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-confirm]');
    if (!form) return;
    event.preventDefault();
    const answer = await window.Swal?.fire({ title: form.dataset.confirm, text: form.dataset.confirmText ?? 'This cannot be undone.', icon: 'warning', showCancelButton: true, confirmButtonText: form.dataset.confirmButton ?? 'Delete', confirmButtonColor: '#ed1c24' });
    if (answer?.isConfirmed) form.submit();
});
