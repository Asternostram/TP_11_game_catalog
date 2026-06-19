/*
    Gestion de l'interface des relations dans le formulaire de jeu.

    La vue affiche des listes déroulantes et des bulles sélectionnées.
    JavaScript ne remplace pas les validations côté serveur : il améliore seulement
    la manipulation de l'interface et crée les champs cachés attendus par le traitement PHP.
*/

document.addEventListener('DOMContentLoaded', function () {
    initRelationBuilders();
    initPriceBuilder();
});

function initRelationBuilders() {
    /*
        Chaque bloc data-relation-builder fonctionne de la même manière.
        Les attributs data-* permettent de réutiliser ce script pour les genres,
        les thèmes et les plateformes sans créer trois scripts séparés.
    */
    var builders = document.querySelectorAll('[data-relation-builder]');

    builders.forEach(function (builder) {
        var select = builder.querySelector('[data-relation-select]');
        var addButton = builder.querySelector('[data-relation-add]');
        var list = builder.querySelector('[data-relation-list]');
        var hiddenName = builder.dataset.hiddenName;

        if (select === null || addButton === null || list === null || hiddenName === undefined) {
            return;
        }

        refreshDisabledOptions(select, list, 'data-relation-pill-value');

        addButton.addEventListener('click', function () {
            var value = select.value;
            var selectedOption = select.options[select.selectedIndex];

            if (value === '' || selectedOption === undefined || hasSelectedValue(list, value, 'data-relation-pill-value')) {
                return;
            }

            var pill = document.createElement('span');
            pill.className = 'admin-pill';
            pill.setAttribute('data-relation-pill-value', value);
            pill.append(document.createTextNode(selectedOption.textContent.trim()));

            /*
                Le champ caché garde l'id de l'élément sélectionné.
                L'administrateur voit le libellé, mais le contrôleur reçoit
                l'identifiant nécessaire pour synchroniser la table de liaison.
            */
            var hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = hiddenName;
            hiddenInput.value = value;

            var removeButton = document.createElement('button');
            removeButton.className = 'admin-pill__remove';
            removeButton.type = 'button';
            removeButton.setAttribute('data-relation-remove', '');
            removeButton.textContent = '×';

            pill.append(hiddenInput, removeButton);
            list.appendChild(pill);

            select.value = '';
            refreshDisabledOptions(select, list, 'data-relation-pill-value');
        });

        /*
            La suppression utilise une délégation d'événement.
            L'écouteur est placé sur la liste afin de fonctionner aussi avec
            les bulles ajoutées après le chargement de la page.
        */
        list.addEventListener('click', function (event) {
            if (!event.target.matches('[data-relation-remove]')) {
                return;
            }

            event.target.closest('.admin-pill').remove();
            refreshDisabledOptions(select, list, 'data-relation-pill-value');
        });
    });
}

function initPriceBuilder() {
    /*
        Les prix sont une relation particulière : la liaison entre un jeu
        et un distributeur contient aussi une valeur, le prix.
    */
    var builder = document.querySelector('[data-price-builder]');

    if (builder === null) {
        return;
    }

    var select = builder.querySelector('[data-price-select]');
    var priceInput = builder.querySelector('[data-price-input]');
    var addButton = builder.querySelector('[data-price-add]');
    var list = builder.querySelector('[data-price-list]');

    if (select === null || priceInput === null || addButton === null || list === null) {
        return;
    }

    refreshDisabledOptions(select, list, 'data-price-row-value');

    addButton.addEventListener('click', function () {
        var distributorId = select.value;
        var selectedOption = select.options[select.selectedIndex];
        var price = priceInput.value.trim();

        if (
            distributorId === '' ||
            selectedOption === undefined ||
            price === '' ||
            hasSelectedValue(list, distributorId, 'data-price-row-value')
        ) {
            return;
        }

        var row = document.createElement('div');
        row.className = 'admin-price-pill';
        row.setAttribute('data-price-row-value', distributorId);

        /*
            Le nom distributeurs[] indique quels distributeurs sont présents.
            Le nom prix[id] associe ensuite chaque prix au bon distributeur.
        */
        var hiddenDistributorInput = document.createElement('input');
        hiddenDistributorInput.type = 'hidden';
        hiddenDistributorInput.name = 'distributeurs[]';
        hiddenDistributorInput.value = distributorId;

        var label = document.createElement('span');
        label.className = 'admin-price-pill__label';
        label.textContent = selectedOption.textContent.trim();

        var priceField = document.createElement('input');
        priceField.className = 'admin-price-pill__input';
        priceField.type = 'number';
        priceField.step = '0.01';
        priceField.min = '0';
        priceField.name = 'prix[' + distributorId + ']';
        priceField.value = price;
        priceField.required = true;

        var removeButton = document.createElement('button');
        removeButton.className = 'admin-pill__remove';
        removeButton.type = 'button';
        removeButton.setAttribute('data-price-remove', '');
        removeButton.textContent = '×';

        row.append(hiddenDistributorInput, label, priceField, removeButton);
        list.appendChild(row);

        select.value = '';
        priceInput.value = '';
        refreshDisabledOptions(select, list, 'data-price-row-value');
    });

    list.addEventListener('click', function (event) {
        if (!event.target.matches('[data-price-remove]')) {
            return;
        }

        event.target.closest('.admin-price-pill').remove();
        refreshDisabledOptions(select, list, 'data-price-row-value');
    });
}

function hasSelectedValue(list, value, attributeName) {
    /*
        Array.from() transforme la collection HTML en tableau,
        ce qui permet d'utiliser some() pour détecter rapidement un doublon.
    */
    return Array.from(list.children).some(function (item) {
        return item.getAttribute(attributeName) === value;
    });
}

function refreshDisabledOptions(select, list, attributeName) {
    /*
        Les options déjà ajoutées sont désactivées dans la liste déroulante.
        L'interface évite ainsi les doublons avant même l'envoi du formulaire.
    */
    var selectedValues = Array.from(list.children).map(function (item) {
        return item.getAttribute(attributeName);
    });

    Array.from(select.options).forEach(function (option) {
        if (option.value === '') {
            option.disabled = false;
            return;
        }

        option.disabled = selectedValues.includes(option.value);
    });
}
