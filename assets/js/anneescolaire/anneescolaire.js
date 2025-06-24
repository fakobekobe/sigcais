let btn = $('#ajouter');
btn.on('click', function(e){
    e.preventDefault();
    let form = $('#form_annee');

    let data = new FormData(form[0]);
    
    fetch(form[0].action, {
        method: 'POST',
        body: data,
    })
    .then(reponse => reponse.json())
    .then(json => alert(json.erreur.annee));
});