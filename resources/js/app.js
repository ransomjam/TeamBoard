/**
 * TeamBoard front-end behaviour (plain JavaScript, no framework).
 *
 * 1. Toggle the sidebar on small screens.
 * 2. Open/close the account dropdown in the top bar.
 * 3. Allow flash messages to be dismissed, and fade success messages out.
 */
document.addEventListener('DOMContentLoaded', () => {
    const shell = document.querySelector('[data-app-shell]');

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const isOpen = shell.classList.toggle('sidebar-open');
            button.setAttribute('aria-expanded', String(isOpen));
        });
    });

    document.querySelectorAll('[data-sidebar-close]').forEach((element) => {
        element.addEventListener('click', () => shell.classList.remove('sidebar-open'));
    });

    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');

        const close = () => {
            menu.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        };

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const willOpen = menu.hidden;
            menu.hidden = !willOpen;
            trigger.setAttribute('aria-expanded', String(willOpen));
        });

        document.addEventListener('click', (event) => {
            if (!dropdown.contains(event.target)) {
                close();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                close();
            }
        });
    });

    document.querySelectorAll('[data-alert]').forEach((alert) => {
        const remove = () => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        };

        alert.querySelector('[data-alert-dismiss]')?.addEventListener('click', remove);

        if (alert.classList.contains('alert-success')) {
            setTimeout(remove, 5000);
        }
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });
});
