/*
    Confirmation avant suppression.

    Les formulaires restent envoyés en POST côté PHP.
    JavaScript ajoute seulement une étape de confirmation avant l'envoi réel.
*/

document.addEventListener('DOMContentLoaded', function () {
    var deleteForms = document.querySelectorAll('form[action*="action=delete"]');

    if (deleteForms.length === 0) {
        return;
    }

    var pendingForm = null;
    var previousFocus = null;
    var modal = createDeleteConfirmModal();

    document.body.appendChild(modal.overlay);

    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            pendingForm = form;
            openDeleteConfirm(modal);
        });
    });

    modal.cancelButton.addEventListener('click', function () {
        closeDeleteConfirm(modal);
    });

    modal.confirmButton.addEventListener('click', function () {
        if (pendingForm !== null) {
            var formToSubmit = pendingForm;
            pendingForm = null;
            closeDeleteConfirm(modal);
            formToSubmit.submit();
        }
    });

    modal.overlay.addEventListener('click', function (event) {
        if (event.target === modal.overlay) {
            closeDeleteConfirm(modal);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.overlay.classList.contains('delete-confirm--visible')) {
            closeDeleteConfirm(modal);
        }
    });

    function createDeleteConfirmModal() {
        var overlay = document.createElement('div');
        overlay.className = 'delete-confirm';

        var box = document.createElement('div');
        box.className = 'delete-confirm__box';
        box.setAttribute('role', 'dialog');
        box.setAttribute('aria-modal', 'true');
        box.setAttribute('aria-labelledby', 'delete-confirm-title');

        var title = document.createElement('h2');
        title.className = 'delete-confirm__title';
        title.id = 'delete-confirm-title';
        title.textContent = 'Confirmer la suppression';

        var text = document.createElement('p');
        text.className = 'delete-confirm__text';
        text.textContent = 'Cette action est définitive. Voulez-vous continuer ?';

        var actions = document.createElement('div');
        actions.className = 'delete-confirm__actions';

        var cancelButton = document.createElement('button');
        cancelButton.className = 'delete-confirm__button delete-confirm__button--cancel';
        cancelButton.type = 'button';
        cancelButton.textContent = 'Annuler';

        var confirmButton = document.createElement('button');
        confirmButton.className = 'delete-confirm__button delete-confirm__button--delete';
        confirmButton.type = 'button';
        confirmButton.textContent = 'Supprimer';

        actions.appendChild(cancelButton);
        actions.appendChild(confirmButton);
        box.appendChild(title);
        box.appendChild(text);
        box.appendChild(actions);
        overlay.appendChild(box);

        return {
            overlay: overlay,
            cancelButton: cancelButton,
            confirmButton: confirmButton
        };
    }

    function openDeleteConfirm(modal) {
        previousFocus = document.activeElement;
        modal.overlay.classList.add('delete-confirm--visible');
        modal.cancelButton.focus();
    }

    function closeDeleteConfirm(modal) {
        modal.overlay.classList.remove('delete-confirm--visible');
        pendingForm = null;

        if (previousFocus !== null) {
            previousFocus.focus();
        }
    }
});
