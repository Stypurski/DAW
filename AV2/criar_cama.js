document.getElementById("tipo").addEventListener("change", function (){
  
    const campoPosicao = document.getElementById("campo_posicao");

    if(this.value === "beliche"){
        campoPosicao.style.display = "block";
    }else{
        campoPosicao.style.display = "none";
    }
});


document.getElementById("criar_cama").addEventListener("submit", function (e){
  
    e.preventDefault();

    const formData = new FormData(this);

    fetch("criar_cama.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";

            this.reset();
            document.getElementById("campo_posicao").style.display = "block";
         
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "Erro ao processar a solicitação.";
            msg.style.display = "block";
         
        });
  
});
