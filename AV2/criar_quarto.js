document.getElementById("criar_quarto").addEventListener("submit", function (e){
  
    e.preventDefault();

    const formData = new FormData(this);

    fetch("criar_quarto.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";

            this.reset();
         
        })
        .catch(erro =>{
          
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO solicitacao nao pode ser atendida";
            msg.style.display = "block";
         
        });
});
