/*
    Gestion des messages flash.

    Le message est généré côté PHP après une redirection.
    JavaScript ajoute seulement du confort d'utilisation :
    - fermeture au clic ;
    - disparition automatique après quelques secondes.
*/

document.addEventListener('DOMContentLoaded', function () {
    const flashMessages = document.querySelectorAll('.flash-popup__message');

    flashMessages.forEach(function (message) {
        const closeButton = message.querySelector('.flash-popup__close');

        if (closeButton !== null) {
            closeButton.addEventListener('click', function () {
                hideFlashMessage(message);
            });
        }

        setTimeout(function () {
            hideFlashMessage(message);
        }, 5000);
    });

    function hideFlashMessage(message) {
        message.classList.add('is-hidden');

        setTimeout(function () {
            message.remove();
        }, 250);
    }
});
