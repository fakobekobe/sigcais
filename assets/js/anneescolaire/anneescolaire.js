// Action ajouter
(function () {
    // Les variables globales
    const NOM_FORMULAIRE = 'form_annee';
    const NOM_BTN_AJOUTER = 'ajouter';
    const NOM_BTN_ANNULER = 'annulerajouter';
    const PREFIX_CHAMP = 'anneescolaire_type_form_';
    let loader = $('#bloc-loader');

    let btn = $('#' + NOM_BTN_AJOUTER);

    btn.on('click', function (e) {
        e.preventDefault();

        // Affichage du chargement
        imageChargement(loader, 'flex');

        let form = $('#' + NOM_FORMULAIRE);

        let data = new FormData(form[0]);

        fetch(form[0].action, {
            method: 'POST',
            body: data,
        })
            .then(reponse => reponse.json())
            .then(json => traitementJson(json));
    });

    const traitementJson = function (data) {
        // Annulation du chargement
        imageChargement(loader, 'none');

        // On supprime toutes les erreurs
        suppressionErreurs();

        switch (data.code) {
            case 'SUCCES':
                traitement_succes();
                break;

            case 'ECHEC':
                traitement_echec(data.erreurs);
                break;
        }
    };

    const traitement_succes = function (erreurs) {

        let form = $('#' + NOM_FORMULAIRE);
        form[0].reset();
        $('#' + NOM_BTN_ANNULER).trigger('click');

        Swal.fire({
            title: "Enregistrement !",
            text: "Votre enregistrement a été effectué avec succès.",
            icon: "success",
            timer: 1500
        });

        // On charge les nouvelles données avec la fonction de l'action liste
        action_liste();
    };


    const traitement_echec = function (erreurs) {
        if (erreurs.length == 0) return;

        $.each(erreurs, function (key, valeur) {
            // On récupère le champ cible
            let input = $('#' + PREFIX_CHAMP + key);
            input.addClass("is-invalid");

            $.each(valeur, function (i, message) {
                // On créé une div pour afficher le message d'erreur
                creerDiv(input, message);
            });
        });
    };

    const creerDiv = function (cible, message) {
        // Créér un div pour afficher l'erreur
        let div = $('<div />');
        div.attr({
            class: "invalid-feedback d-block"
        });

        // On ajoute le message
        div.text(message);

        // Ajouter l'élément
        cible.after(div);
    };

    const suppressionErreurs = function () {
        let div = $('.invalid-feedback');
        div.each(function () {
            $(this).remove();
        });

        let input = $('.is-invalid');
        input.each(function () {
            $(this).removeClass("is-invalid");
        });
    };


    const imageChargement = function (loader, css) {
        loader.css({
            display: css
        });
    };
})();

// Action liste
function action_liste () {
    // Les variables globales
    const NOM_TABLEAU = 'dataTable';
    const URL = "/anneescolaire/liste";
    let table = $('#' + NOM_TABLEAU);

    fetch(URL)
        .then(reponse => reponse.json())
        .then(json => traitementJson(json));

    const traitementJson = function (data) {
        switch (data.code) {
            case 'SUCCES':
                traitement_succes(data.html);
                break;

            case 'ECHEC':
                traitement_echec();
                break;
        }
    };

    const traitement_succes = function (html) {
        tableau_data(table, html);
    };


    const traitement_echec = function () {
        tableau_vide(NOM_TABLEAU, table)
    };

    const tableau_vide = function (nom_tableau, table) {
        let tbody = $('#' + nom_tableau + ' tbody');
        tbody.remove();
        table.DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Aucune données disponible",
                "info": "De _START_ à _END_ sur _TOTAL_ lignes",
                "infoEmpty": "De 0 à 0 sur 0 lignes",
                "infoFiltered": "(filtré depuis les _MAX_ lignes)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Affiche _MENU_ lignes",
                "loadingRecords": "Chargement...",
                "processing": "",
                "search": "Recherche:",
                "zeroRecords": "Aucune données trouvée",
                "paginate": {
                    "first": "Premier",
                    "last": "Dernier",
                    "next": "Suivant",
                    "previous": "Précédent"
                },
                "aria": {
                    "orderable": "Trier par cette colonne",
                    "orderableReverse": "Trie décroissant par cette colonne"
                }
            },
            destroy: true
        });
    };

    /* Cette methode récupère une chaine de caractère bien spécifique,
       la transforme en tableau pour le DataTable
    */
    function formater_donnees(donnees) {
        var datas = [], i = 0, t = null, data = "";
        data = donnees.split("!x!");
        data.forEach(e => {
            t = e.split(";x;");
            datas[i] = t;
            i++;
        });

        return datas;
    }

    const tableau_data = function (table, reponse) {
        const donnees = formater_donnees(reponse);
        table.DataTable({
            data: donnees,
            language: {
                "decimal": "",
                "emptyTable": "Aucune données disponible",
                "info": "De _START_ à _END_ sur _TOTAL_ lignes",
                "infoEmpty": "De 0 à 0 sur 0 lignes",
                "infoFiltered": "(filtré depuis les _MAX_ lignes)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Affiche _MENU_ lignes",
                "loadingRecords": "Chargement...",
                "processing": "",
                "search": "Recherche:",
                "zeroRecords": "Aucune données trouvée",
                "paginate": {
                    "first": "Premier",
                    "last": "Dernier",
                    "next": "Suivant",
                    "previous": "Précédent"
                },
                "aria": {
                    "orderable": "Trier par cette colonne",
                    "orderableReverse": "Trie décroissant par cette colonne"
                }
            },
            //buttons: ['copy', 'csv', 'excel', 'pdf', 'print'] 
            processing: true,
            destroy: true

        });
    };

};

// Exécution de la fonction de l'action liste
action_liste();

// Action supprimer
(function () {
    // Les variables globales
    const NOM_TABLEAU = 'dataTable';
    let table = $('#' + NOM_TABLEAU);

    table.on('click', '.deleteBtn', function (e) {
        e.preventDefault();
        Swal.fire({
            title: "Voulez-vous supprimer cette ligne ?",
            text: this.dataset.nom,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Oui, j\'en suis sûre !",
            cancelButtonText: "Annuler",
        }).then((result) => {
            if (result.isConfirmed) {

                const URL = "/anneescolaire/supprimer/" + this.dataset.id;
                let data = new FormData();
                data.append('id', this.dataset.id);

                fetch(URL, {
                    method: 'POST',
                    body: data
                })
                    .then(reponse => reponse.json())
                    .then(json => traitementJson(json))

            }
        });
    });

    const traitementJson = function (data) {
        switch (data.code) {
            case 'SUCCES':
                traitement_succes(data.message);
                break;

            case 'ECHEC':
                traitement_echec(data.message);
                break;
        }
    };

    const traitement_succes = function (message) {
        Swal.fire({
            title: "Supression !",
            text: message,
            icon: "success",
            timer: 1500
        });

        // On charge les nouvelles données avec la fonction de l'action liste
        action_liste();
    };


    const traitement_echec = function (message) {
        Swal.fire({
            title: "Supression !",
            text: message,
            icon: "danger",
            timer: 1500
        });
    };

})();