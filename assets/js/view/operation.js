// Les variables locales
let P_URL = 'operation'; // A modifier *******
let NOM_FORM = "operation_type_form_"; // A modifier *******
let texteTitre = "Ajouter une opération"; // A modifier *******
const URL_SELECT = "type-operation";
const PLACEHOLDER = "Type";

// Appel des fonctions d'action-------------

// Exécution de la fonction de l'action ajouter
action_ajouter(NOM_FORM, P_URL); 

// Exécution de la fonction de l'action liste
action_liste(P_URL);

// Exécution de la fonction de l'action supprimer
action_supprimer(P_URL);

// Exécution de la fonction de l'action check
action_check(P_URL, NOM_FORM, "Modifier une opération"); // A modifier *******

// On exécute le traitement du bouton de fermeture
fermer_formulaire();

// On exécute le traitement du bouton de close
close_formulaire();

// On initialise le contenu du champ select
initialiser_select("operation_type_form_categorie", "operation_type_form_type", URL_SELECT, PLACEHOLDER)

