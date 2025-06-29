// Les variables locales
let P_URL = 'classe';
let NOM_CHAMP = "classe_type_form_classe";
let texteTitre = 'Ajouter une classe';

// Appel des fonctions d'action-------------

// Exécution de la fonction de l'action ajouter
action_ajouter('classe_type_form_', P_URL);

// Exécution de la fonction de l'action liste
action_liste(P_URL);

// Exécution de la fonction de l'action supprimer
action_supprimer(P_URL);

// Exécution de la fonction de l'action check
action_check(P_URL, NOM_CHAMP, "classe", "Modifier une classe");

// On exécute le traitement du bouton de fermeture
fermer_formulaire(NOM_CHAMP);

// On exécute le traitement du bouton de close
close_formulaire(NOM_CHAMP);

