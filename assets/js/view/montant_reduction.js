// Les variables locales
let P_URL = 'montant-reduction'; // A modifier *******
let NOM_CHAMP = "montant_reduction_type_form_montant"; // A modifier *******
let texteTitre = 'Ajouter un montant de réduction'; // A modifier *******

// Appel des fonctions d'action-------------

// Exécution de la fonction de l'action ajouter
action_ajouter('montant_reduction_type_form_', P_URL); // A modifier *******

// Exécution de la fonction de l'action liste
action_liste(P_URL);

// Exécution de la fonction de l'action supprimer
action_supprimer(P_URL);

// Exécution de la fonction de l'action check
action_check(P_URL, NOM_CHAMP, "montant", "Modifier un montant de réduction"); // A modifier *******

// On exécute le traitement du bouton de fermeture
fermer_formulaire(NOM_CHAMP);

// On exécute le traitement du bouton de close
close_formulaire(NOM_CHAMP);

