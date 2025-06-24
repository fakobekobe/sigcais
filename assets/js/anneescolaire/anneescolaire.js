(function(){
    // Les variables globales
    const NOM_FORMULAIRE = 'form_annee';
    const NOM_BTN_AJOUTER = 'ajouter';
    const NOM_BTN_ANNULER = 'annulerajouter';
    const PREFIX_CHAMP = 'anneescolaire_type_form_';
    let loader = $('#bloc-loader');

    let btn = $('#' + NOM_BTN_AJOUTER);

    btn.on('click', function (e) {
        e.preventDefault();

        // Affichage du chargement
        imageChargement(loader, 'flex');

        let form = $('#' + NOM_FORMULAIRE);

        let data = new FormData(form[0]);

        fetch(form[0].action, {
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

    const traitement_succes = function (erreurs) {

        let form = $('#' + NOM_FORMULAIRE);
        form[0].reset();
        $('#' + NOM_BTN_ANNULER).trigger('click');

        Swal.fire({
            title: "Enregistrement !",
            text: "Votre enregistrement a été effectué avec succès.",
            icon: "success",
            timer: 1500
        });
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

    const suppressionErreurs = function () {
        let div = $('.invalid-feedback');
        div.each(function () {
            $(this).remove();
        });

        let input = $('.is-invalid');
        input.each(function () {
            $(this).removeClass("is-invalid");
        });
    };


    const imageChargement = function(loader, css){
        loader.css({
            display: css
        });
    };
})();
