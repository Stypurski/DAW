const params = new URLSearchParams(window.location.search);
const idAdm = params.get("id");

if(idAdm){
    document.getElementById("id").value = idAdm;

    fetch("adm_devolvedor.php?id=" + encodeURIComponent(idAdm))
        .then(response => response.json())
        .then(adm =>{
            if(adm.id){
                document.getElementById("id").value = adm.id;
                document.getElementById("email").value = adm.email;
            }
        })
        .catch(erro =>{
          
        });
}

document.getElementById("editar_adm").addEventListener("submit", function (e){
  
    e.preventDefault();

    const formData = new FormData(this);

    fetch("editar_adm.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";
          
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "Erro ao processar a solicitação.";
            msg.style.display = "block";
          
        });
});
