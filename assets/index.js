const formModifier = document.getElementById("form-modifier");
const modifierClient = document.querySelectorAll(".modifier-client");
const annulerModification = document.getElementById("annuler-modification");


modifierClient.forEach(function (bouton) {
    bouton.addEventListener("click", function () {
        document.getElementById("ref-modification").value = bouton.dataset.ref;
        document.getElementById("nom-modification").value = bouton.dataset.nom;
        document.getElementById("prenom-modification").value = bouton.dataset.prenom;
        document.getElementById("telephone-modification").value = bouton.dataset.telephone;
        document.getElementById("email-modification").value = bouton.dataset.email;
        document.getElementById("ville-modification").value = bouton.dataset.ville;
        document.getElementById("date_permis-modification").value = bouton.dataset.datePermis;
        document.getElementById("source-modification").value = bouton.dataset.source;
        document.getElementById("remarque-modification").value = bouton.dataset.remarque;
        formModifier.classList.remove("hidden");
    });
});

annulerModification.addEventListener("click", function(){
    formModifier.classList.add("hidden");
});

