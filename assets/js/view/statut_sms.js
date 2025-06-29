// Les variables locales
let P_URL = 'statut-sms'; // A modifier *******
let NOM_CHAMP = "statut_sms_type_form_statut"; // A modifier *******
let texteTitre = 'Ajouter un statut'; // A modifier *******

// Appel des fonctions d'action-------------

// Exécution de la fonction de l'action ajouter
action_ajouter('statut_sms_type_form_', P_URL); // A modifier *******

// Exécution de la fonction de l'action liste
action_liste(P_URL);

// Exécution de la fonction de l'action supprimer
action_supprimer(P_URL);

// Exécution de la fonction de l'action check
action_check(P_URL, NOM_CHAMP, "statut", "Modifier un statut"); // A modifier *******

// On exécute le traitement du bouton de fermeture
fermer_formulaire(NOM_CHAMP);

// On exécute le traitement du bouton de close
close_formulaire(NOM_CHAMP);

