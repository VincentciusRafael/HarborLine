import Swal from 'sweetalert2';

/**
 * Single entry point for all dialogs, prompts, and toasts in the app.
 * Native confirm()/alert()/prompt() are forbidden (Section 11.6.A of the standard).
 */

export function confirmAction({ title, text, confirmButtonText, cancelButtonText, isDestructive = false }) {
    return Swal.fire({
        title,
        text,
        icon: isDestructive ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonText,
        cancelButtonText,
        confirmButtonColor: isDestructive ? '#7f1d1d' : '#1e3a5f',
        cancelButtonColor: '#6b7280',
        reverseButtons: true,
    }).then((result) => result.isConfirmed);
}

export function toast(message, { icon = 'success' } = {}) {
    return Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
}

export function notify({ title, text, icon = 'info' }) {
    return Swal.fire({ title, text, icon });
}
