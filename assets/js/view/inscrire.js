// Les variables locales
let P_URL = 'versement'; // A modifier *******
let P_URL_VERSEMENT = 'versements'; // A modifier *******
let NOM_FORM = "inscription_type_form_"; // A modifier *******
let NOM_FORM_VERSEMENT = "versement_type_form_"; // A modifier *******
let texteTitre = "Ajouter une inscription"; // A modifier *******
const ID_TYPE_FORM = "form_type_inscription",
    NOM_TABLE = "dataTableInscription",
    NOM_TABLE_VERSEMENT = "dataTableVersement",
    ID_BTN_ANNULER = "annuler_versement",
    CHAMP_IGNORE = NOM_FORM_VERSEMENT + 'matricule',
    ID_FORM_ = 'form_type_versement',
    ID_DATE_ = NOM_FORM_VERSEMENT + 'dateVersement',
    BTN_AJOUTER_VERSEMENT = "ajouter_versement";

// Fonction de sauvegarde de la date d'enregistrement
function getDateEnre(ID_DATE = 'inscrire_type_form_dateInscription') {
    if (dateEnre) {
        let date = $('#' + ID_DATE);
        date.val(dateEnre);
    } else {
        let date = $('#' + ID_DATE);
        dateEnre = date.val();
    }
}

// Appel des fonctions d'action-------------

// Exécution de la fonction de l'action ajouter
action_ajouter(NOM_FORM, P_URL, ID_TYPE_FORM, NOM_TABLE);

// Exécution de la fonction de l'action liste
action_liste(P_URL, NOM_TABLE);

// Exécution de la fonction de l'action supprimer
action_supprimer(P_URL, NOM_TABLE);

// Exécution de la fonction de l'action check
action_check(P_URL, NOM_FORM, "Modifier une inscription", null, NOM_TABLE); // A modifier *******

// On exécute le traitement du bouton de fermeture
fermer_formulaire();

// On exécute le traitement du bouton de close
close_formulaire();

// Gestion des versements ---------------------------------------------------------
// Les nouvelles fonctions ---------------------------
// Ciblage onglet versement
function cible_versement(NOM_TABLEAU = 'dataTableInscription') {
    // Les variables globales
    let table = $('#' + NOM_TABLEAU);

    table.on('click', '.versementBtn', function (e) {
        e.preventDefault();

        let inscription_tab = $('#inscription-tab'),
            versement_tab = $('#versement-tab'),
            inscription = $('#inscription'),
            versement = $('#versement'),
            form = $('#form_description'),
            id = this.dataset.id;

        inscription_tab.removeClass('active text-danger');
        inscription_tab.attr('aria-selected', 'false');
        inscription.removeClass('show active');

        versement_tab.addClass('active text-danger');
        versement_tab.attr('aria-selected', 'true');
        versement.addClass('show active');
    });
}

// Initialisation du formulaire et du statut
function execute_initialisation(ID_FORM, ID_DATE, CHAMP_IGNORE = null) {
    // On initialise le formulaire
    initialiser_data(ID_FORM, ID_DATE, CHAMP_IGNORE);

    // On initialise le statut
    initialisation_statut();
}

// BTN annuler formulaire
function annuler_formulaire(ID_BTN, ID_FORM, ID_DATE) {
    let btn = $('#' + ID_BTN);
    btn.on('click', function (e) {
        // On initialise le formulaire et le statut
        execute_initialisation(ID_FORM, ID_DATE)
    });
}

// Fonction d'initialisation du formulaire
function initialiser_data(ID_FORM, ID_DATE, IGNORE_CHAMP = null) {

    // On initialise le formulaire avec la données
    let FORM = document.getElementById(ID_FORM);

    $.each(FORM, function (i, element) {
        if (element.nodeName.toLowerCase() == 'input') {
            if (element.type != 'hidden') {
                if (!IGNORE_CHAMP || IGNORE_CHAMP != element.getAttribute('id')) {
                    element.value = '';
                }
            }
        } else if (element.nodeName.toLowerCase() == 'select') {
            let options = Array.from(element.options);
            // Selection de select
            options.forEach((o, i) => {
                if (o.value == '') element.selectedIndex = i;
            });
        } else if (element.nodeName.toLowerCase() == 'textarea') {
            element.value = "";
        }
    });

    // On initialise les infos
    const td_total_versements = $('#td_total_versements'),
        td_scolarite_total = $('#td_scolarite_total'),
        td_total_verse = $('#td_total_verse'),
        td_remise = $('#td_remise'),
        td_reste_payer = $('#td_reste_payer');

    td_total_versements.text('');
    td_scolarite_total.text('');
    td_total_verse.text('');
    td_remise.text('');
    td_reste_payer.text('');

    // Appel de la fonction pour initialiser la date
    getDateEnre(ID_DATE);
}

function initialisation_statut(ETAT = 0) {
    let texte = $('#statut_texte'),
        icon = $('#statut_icon');
    const c_info = 'typcn-info',
        c_down = 'typcn-thumbs-down',
        c_up = 'typcn-thumbs-up';

    switch (ETAT) {
        case 0: // Défaut        
            texte.text("AUCUN STATUT");
            texte.css({
                color: 'black'
            });
            icon.removeClass(c_down + ' ' + c_up);
            icon.addClass(c_info);
            icon.css({
                color: 'black'
            });
            break;
        case 1: // En cours
            texte.text("EN COURS");
            texte.css({
                color: 'red'
            });
            icon.removeClass(c_info + ' ' + c_up);
            icon.addClass(c_down);
            icon.css({
                color: 'red'
            });
            break;
        case 2: // Soldé
            texte.text("SOLDE");
            texte.css({
                color: 'green'
            });
            icon.removeClass(c_info + ' ' + c_down);
            icon.addClass(c_up);
            icon.css({
                color: 'green'
            });
            break;
    }
}

// Action rechercher le matricule
function action_rechercher_matricule(URL, NOM_CHAMP, ID_FORM, ID_DATE, IGNORE_CHAMP, TABLE_NOM) {
    // Les variables globales
    const NOM_BTN = 'btn_matricule_versement';
    let Btn = $('#' + NOM_BTN),
        champ_recherche = $('#' + NOM_CHAMP + 'matricule'),
        matricule = '';

    Btn.on('click', function (e) {
        e.preventDefault();
        matricule = champ_recherche.val();
        if (matricule == '') {
            traitement_echec('Veuillez renseigner un matricule.');
            return;
        }

        let $form = new FormData();
        $form.append('matricule', matricule);
        let URL_FETCH = "/" + URL + "/check/" + matricule;

        fetch(URL_FETCH, {
            method: 'POST',
            body: $form
        })
            .then(reponse => reponse.json())
            .then(json => traitementJson(json))
            ;

        const traitementJson = function (data) {
            switch (data.code) {
                case 'SUCCES':
                    traitement_succes(data.objet, NOM_CHAMP);
                    break;

                case 'ECHEC':
                    traitement_echec(data.message);
                    break;
            }
        };

        // Définition des fonctions
        const traitement_succes = function (objet, id_nom_champ) {
            let champ = null;
            // On initialise les champs avec la données
            $.each(objet.objet, function (label, valeur) {
                champ = document.getElementById(id_nom_champ + label);
                champ.value = valeur;
            });

            // On initialise les infos
            const td_total_versements = $('#td_total_versements'),
                td_scolarite_total = $('#td_scolarite_total'),
                td_total_verse = $('#td_total_verse'),
                td_remise = $('#td_remise'),
                td_reste_payer = $('#td_reste_payer'),
                devise = ' F';
            let etat = 0;

            td_total_versements.text(objet.infos.totalVersement);
            td_scolarite_total.text(objet.infos.scolariteTotal + devise);
            td_total_verse.text(objet.infos.totalVerse + devise);
            td_remise.text(objet.infos.remise + devise);
            td_reste_payer.text(objet.infos.restePayer + devise);

            etat = parseInt(objet.infos.restePayer) ? 1 : 2;
            // On initialise le statut
            initialisation_statut(etat);
            // On affiche la liste dans le tableau
            action_liste_versement(URL,ID_FORM, TABLE_NOM);
        };

        function traitement_echec(message) {
            Swal.fire({
                title: "Traitement !",
                text: message,
                icon: "error",
                timer: 1500
            });

            // On initialise le formulaire et le statut
            execute_initialisation(ID_FORM, ID_DATE, IGNORE_CHAMP);
        }
    });
}

const traitement_echec_versement = function (erreurs = null) {
    let errors = '';
    $.each(erreurs, function (key, valeur) {
        errors += valeur + "\n";
    });

    Swal.fire({
        title: 'Erreur',
        text: errors,
        icon: "error",
        timer: 3000
    });
};

// Action liste
function action_liste_versement(URL, NOM_FORM, NOM_TABLEAU = 'dataTable') {
    // Les variables globales
    let URL_FETCH = "/" + URL + "/liste",
        table = $('#' + NOM_TABLEAU),
        form = $('#' + NOM_FORM),
        formdata = new FormData(form[0]);

    //formdata.append('id', );

    fetch(URL_FETCH, {
        method: 'POST',
        body: formdata
    })
        .then(reponse => reponse.json())
        .then(json => traitementJson(json));

    const traitementJson = function (data) {
        if(!id_disabled)
        {
            getId_disabled();
        }

        // Appel de la fonction d'enregistrement de la date
        getDateEnre();

        switch (data.code) {
            case 'SUCCES':
                console.log(data.data);
                return;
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


// On lance les fonctions -------------------------
cible_versement();
annuler_formulaire(ID_BTN_ANNULER, ID_FORM_, ID_DATE_);
action_rechercher_matricule(P_URL_VERSEMENT, NOM_FORM_VERSEMENT, ID_FORM_, ID_DATE_, CHAMP_IGNORE, NOM_TABLE_VERSEMENT);
action_ajouter(
    NOM_FORM_VERSEMENT, 
    P_URL_VERSEMENT, 
    ID_FORM_, 
    NOM_TABLE_VERSEMENT, 
    BTN_AJOUTER_VERSEMENT, 
    traitement_echec_versement
);