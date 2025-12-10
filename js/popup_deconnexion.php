<script defer>
let button = document.querySelector("a#logout")
    button.addEventListener("click",(e)=> {
    // Création du fond du modal
    const modal = document.createElement("div");
    modal.className = "modal fade show d-block";
    modal.style.backgroundColor = "rgba(0,0,0,0.5)";
    modal.style.position = "fixed";
    modal.style.top = "0";
    modal.style.left = "0";
    modal.style.width = "100%";
    modal.style.height = "100%";
    modal.style.zIndex = "1050";
    const id = button.value;
    // HTML du contenu du modal
    modal.innerHTML = `
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Confirmation</h5>
                    <button type="button" class="btn-close" id="modalClose"></button>
                </div>

                <div class="modal-body">
                    Êtes-vous sûr de vouloir vous deconnecter ?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="modalCancel">Annuler</button>
                    <a href="index.php?traitement=deconnexion" class="btn btn-danger">Oui, se deconnecter</a>
                </div>

            </div>
        </div>
    `;
    
    // Ajouter la popup au body
    document.body.appendChild(modal);
    // Boutons pour fermer le modal
    document.getElementById("modalClose").addEventListener("click",()=>{
        modal.remove();
    })
    
    document.getElementById("modalCancel").addEventListener("click",()=>{
        modal.remove();
    })

    // Fermer en cliquant sur le fond noir
    let modal_block = document.querySelector(".modal-dialog");
    modal.addEventListener("click", function (e) {
        if (e.target != modal_block){
            modal.remove();
        } 
            
    });
});
</script>