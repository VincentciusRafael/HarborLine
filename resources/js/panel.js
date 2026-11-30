import { confirmAction, toast, notify } from './lib/dialog';

window.Dialog = { confirmAction, toast, notify };

/**
 * Any form with [data-confirm] intercepts submit and shows the SweetAlert2 dialog first.
 * This is a UX safety net only — the real guard against a crafted/JS-disabled request is
 * the business-rule check already enforced server-side in the controller for that action.
 */
document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) {
        return;
    }

    event.preventDefault();

    const confirmed = await confirmAction({
        title: form.dataset.confirmTitle || 'Are you sure?',
        text: form.dataset.confirmText || '',
        confirmButtonText: form.dataset.confirmButton || 'Continue',
        cancelButtonText: form.dataset.confirmCancel || 'Cancel',
        isDestructive: form.dataset.confirm === 'destructive',
    });

    if (confirmed) {
        form.submit();
    }
});
