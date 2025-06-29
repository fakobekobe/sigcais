// Les variables locales
let P_URL = 'anneescolaire';
let NOM_CHAMP = "anneescolaire_type_form_annee";
let texteTitre = 'Ajouter une année scolaire';

// Appel des fonctions d'action-------------

// Exécution de la fonction de l'action ajouter
action_ajouter('anneescolaire_type_form_', P_URL);

// Exécution de la fonction de l'action liste
action_liste(P_URL);

// Exécution de la fonction de l'action supprimer
action_supprimer(P_URL);

// Exécution de la fonction de l'action check
action_check(P_URL, NOM_CHAMP, "annee", "Modifier une année scolaire");

// On exécute le traitement du bouton de fermeture
fermer_formulaire(NOM_CHAMP);

// On exécute le traitement du bouton de close
close_formulaire(NOM_CHAMP);

