const params = new URLSearchParams(window.location.search);
const idCama = params.get("id");

if(idCama){
    document.getElementById("id").value = idCama;

    fetch("cama_devolvedor.php?id=" + encodeURIComponent(idCama))
        .then(response => response.json())
        .then(cama =>{
            if(cama.id){
                document.getElementById("id").value = cama.id;
                document.getElementById("id_quarto").value = cama.id_quarto;
                document.getElementById("status").value = cama.status;
            }
        })
        .catch(erro =>{
          
        });
}

document.getElementById("editar_cama").addEventListener("submit", function (e){
  
    e.preventDefault();

    const formData = new FormData(this);

    fetch("editar_cama.php", { method: "POST", body: formData })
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
