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
function getDateEnre(ID_DATE = 'inscrire_type_form_dateInscription')
{
    if(dateEnre)
    {
        let date = $('#' + ID_DATE);
        date.val(dateEnre);
    }else{  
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
        inscription_tab.attr('aria-selected','false');
        inscription.removeClass('show active');

        versement_tab.addClass('active text-danger');
        versement_tab.attr('aria-selected','true');
        versement.addClass('show active');
    });
}

// Initialisation du formulaire et du statut
function execute_initialisation(ID_FORM, ID_DATE, CHAMP_IGNORE = null)
{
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
            if(element.type != 'hidden')
            {
                if(!IGNORE_CHAMP || IGNORE_CHAMP != element.getAttribute('id'))
                {
                    element.value = '';
                }                      
            }
        } else if (element.nodeName.toLowerCase() == 'select') {
            let options = Array.from(element.options);
            // Selection de select
            options.forEach((o, i) => {
                if (o.value == '') element.selectedIndex = i;
            });
        }else if (element.nodeName.toLowerCase() == 'textarea') {
            element.value = "";
        }
    });

    // Appel de la fonction pour initialiser la date
    getDateEnre(ID_DATE);
}

function initialisation_statut(ETAT = 0)
{
    let texte = $('#statut_texte'),
        icon = $('#statut_icon');
    const c_info = 'typcn-info',
        c_down = 'typcn-thumbs-down',
        c_up = 'typcn-thumbs-up';

    switch (ETAT)
    {
        case 0: // Défaut        
            texte.text("AUCUN STATUT");
            icon.removeClass(c_down + ' ' + c_up);
            icon.addClass(c_info);
            break;
        case 1: // En cours
            texte.text("EN COURS");
            icon.removeClass(c_info + ' ' + c_up);
            icon.addClass(c_down);
            break;
        case 2: // Soldé
            texte.text("EN COURS");
            icon.removeClass(c_info + ' ' + c_down);
            icon.addClass(c_up);
            break;
    }
}

// Action rechercher le matricule
function action_rechercher_matricule(URL, NOM_CHAMP, ID_FORM, ID_DATE, IGNORE_CHAMP) {
    // Les variables globales
    const NOM_BTN = 'btn_matricule_versement';
    let Btn = $('#' + NOM_BTN),
        champ_recherche = $('#' + NOM_CHAMP + 'matricule'),
        matricule = ''; 

    Btn.on('click',  function (e) {
        e.preventDefault();
        matricule = champ_recherche.val();
        if(matricule == '')
        {
            traitement_echec ('Veuillez renseigner un matricule.');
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
            $.each(objet, function (label, valeur) {
                champ = document.getElementById(id_nom_champ + label);
                champ.value = valeur;                
            });
        };

        function traitement_echec (message) {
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

// Exécution de la fonction de l'action ajouter
action_ajouter(NOM_FORM_VERSEMENT, P_URL_VERSEMENT, ID_FORM_, NOM_TABLE_VERSEMENT, BTN_AJOUTER_VERSEMENT);

// On lance les fonctions -------------------------
cible_versement();
annuler_formulaire(ID_BTN_ANNULER, ID_FORM_, ID_DATE_);
action_rechercher_matricule(P_URL_VERSEMENT, NOM_FORM_VERSEMENT, ID_FORM_, ID_DATE_, CHAMP_IGNORE);
