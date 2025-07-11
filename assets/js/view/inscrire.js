// Les variables locales
let P_URL = 'versement'; // A modifier *******
let NOM_FORM = "inscrire_type_form_"; // A modifier *******
let texteTitre = "Ajouter une inscription"; // A modifier *******
const ID_TYPE_FORM = "form_type_inscrire";

// Fonction de sauvegarde de la date d'enregistrement
function getDateEnre()
{
    if(dateEnre)
    {
        let date = $('#operation_type_form_dateEnre');
        date.val(dateEnre);
    }else{  
        let date = $('#operation_type_form_dateEnre');      
        dateEnre = date.val();
    }
}


// Appel des fonctions d'action-------------

// Exécution de la fonction de l'action ajouter
action_ajouter(NOM_FORM, P_URL, ID_TYPE_FORM);

// Exécution de la fonction de l'action liste
action_liste(P_URL);

// Exécution de la fonction de l'action supprimer
action_supprimer(P_URL);

// Exécution de la fonction de l'action check
action_check(P_URL, NOM_FORM, "Modifier une inscription", check_select); // A modifier *******

// On exécute le traitement du bouton de fermeture
fermer_formulaire();

// On exécute le traitement du bouton de close
close_formulaire();

