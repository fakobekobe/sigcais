// Les variables globales
let texteTitre = 'Ajouter une année scolaire';
let texteBtn = '<i class="typcn typcn-plus"></i> Ajouter';
let id_modifier = 0;

// Action ajouter
function action_ajouter() {
    // Les variables globales
    const NOM_FORMULAIRE = 'form_type';
    const NOM_BTN_AJOUTER = 'ajouter';
    const NOM_BTN_ANNULER = 'annulerajouter';
    const PREFIX_CHAMP = 'anneescolaire_type_form_';
    const PREFIX_URL = '/anneescolaire/modifier/'
    let loader = $('#bloc-loader');

    let btn = $('#' + NOM_BTN_AJOUTER);

    btn.on('click', function (e) {
        e.preventDefault();

        // Affichage du chargement
        imageChargement(loader, 'flex');

        let form = $('#' + NOM_FORMULAIRE);
        let URL = form[0].action;

        let data = new FormData(form[0]);
        if(id_modifier)
        {
            URL = PREFIX_URL + id_modifier;
        }

        fetch(URL, {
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

    const traitement_succes = function () {

        let form = $('#' + NOM_FORMULAIRE);
        let title = 'Enregistrement !';
        let text = 'Votre enregistrement a été effectué avec succès.';

        // On modifie le titre et le texte lorsque c'est une modification
        if(id_modifier)
        {
            title = 'Modification !';
            text = 'Votre modification a été effectuée avec succès.';
        }

        form[0].reset();
        $('#' + NOM_BTN_ANNULER).trigger('click');

        Swal.fire({
            title: title,
            text: text,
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


    const imageChargement = function (loader, css) {
        loader.css({
            display: css
        });
    };
}
// Exécution de la fonction de l'action ajouter
action_ajouter();

// Action liste
function action_liste() {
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

}
// Exécution de la fonction de l'action liste
action_liste();

// Action supprimer
function action_supprimer() {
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

}
// Exécution de la fonction de l'action supprimer
action_supprimer();

// Action check
function action_check() {
    // Les variables globales
    const NOM_TABLEAU = 'dataTable';
    const NOM_TITRE = 'ajouterBackdropLabel';
    const NOM_BTN = 'ajouter';
    let table = $('#' + NOM_TABLEAU);

    table.on('click', '.editBtn', function (e) {
        e.preventDefault();

        // On sauvegarde et on modifie le titre du formulaire
        let titre = $('#' + NOM_TITRE);
        texteTitre = titre.html();
        titre.text("Modifier une année scolaire");

        // On sauvegarde et on modifie le bouton du formulaire
        let Btn = $('#' + NOM_BTN);
        texteBtn = Btn.html();
        Btn.html('<i class="typcn typcn-edit"></i> Modifier');

        let $form = new FormData();
        const id = this.dataset.id;
        $form.append('id', id);
        const URL = "/anneescolaire/check/" + id;

        fetch(URL, {
            method: 'POST',
            body: $form
        })
            .then(reponse => reponse.json())
            .then(json => traitementJson(json))
            ;

        const traitementJson = function (data) {
            switch (data.code) {
                case 'SUCCES':
                    traitement_succes(data.objet);
                    break;

                case 'ECHEC':
                    traitement_echec(data.message);
                    break;
            }
        };

        const traitement_succes = function (objet) {
            // On sauvegarde l'id dans la variable globale pour la modification
            id_modifier = objet.id;

            // On initialise le champ avec la données
            let annee = $('#anneescolaire_type_form_annee');
            annee.val(objet.annee);
            annee.focus();
        };


        const traitement_echec = function (message) {
            Swal.fire({
                title: "Traitement !",
                text: message,
                icon: "danger",
                timer: 1500
            });
        };

    });
}
// Exécution de la fonction de l'action check
action_check();

// BTN fermer le formulaire
function fermer_formulaire() {
    let btn = $('#annulerajouter');

    btn.on('click', function (e) {
        // On initialise le formulaire
        initialiser();

        // On supprime les erreurs du formulaire
        suppressionErreurs()
    });
}
// On exécute le traitement du bouton de fermeture
fermer_formulaire();

// BTN close formulaire
function close_formulaire() {
    let btn = $('#close-form');
    btn.on('click', function (e) {
        // On initialise le formulaire
        initialiser();

        // On supprime les erreurs du formulaire
        suppressionErreurs()
    });
}
// On exécute le traitement du bouton de close
close_formulaire();

// Fonction de suppression des erreurs du formulaire
function suppressionErreurs() {
    let div = $('.invalid-feedback');
    div.each(function () {
        $(this).remove();
    });

    let input = $('.is-invalid');
    input.each(function () {
        $(this).removeClass("is-invalid");
    });
}

// Fonction d'initialisation du formulaire
function initialiser() {
    const NOM_TITRE = 'ajouterBackdropLabel';
    const NOM_BTN = 'ajouter';

    let titre = $('#' + NOM_TITRE);
    titre.text(texteTitre);

    let Btn = $('#' + NOM_BTN);
    Btn.html(texteBtn);

    // On initialise le champ avec la données
    let annee = $('#anneescolaire_type_form_annee');
    annee.val('');

    // In initialise la variable pour la modification (On annulle la modification)
    id_modifier = 0;
}


function ok()
{
    alert("Bonjour");
}

export {ok};