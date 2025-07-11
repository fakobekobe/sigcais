// Les variables locales
let P_URL = 'versement'; // A modifier *******
let NOM_FORM = "inscrire_type_form_"; // A modifier *******
let texteTitre = "Ajouter une inscription"; // A modifier *******
const ID_TYPE_FORM = "form_type_inscrire";
const NOM_TABLE = "dataTableInscription";

// Fonction de sauvegarde de la date d'enregistrement
function getDateEnre()
{
    if(dateEnre)
    {
        let date = $('#inscrire_type_form_dateInscription');
        date.val(dateEnre);
    }else{  
        let date = $('#inscrire_type_form_dateInscription');      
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

// Les nouvelles fonctions
// Action supprimer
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
// On lance la fonction
cible_versement();
