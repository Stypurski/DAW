const params = new URLSearchParams(window.location.search);
const idQuarto = params.get("id");


if(idQuarto){
  
    document.getElementById("id").value = idQuarto;

    fetch("quarto_devolvedor.php?id=" + encodeURIComponent(idQuarto))
        .then(response => response.json())
        .then(quarto =>{
            if(quarto.id){
              
                document.getElementById("id").value = quarto.id;
                document.getElementById("numero").value = quarto.numero;
                document.getElementById("capacidade").value = quarto.capacidade;
                document.getElementById("banheiro").value = quarto.banheiro;
                document.getElementById("sol").value = quarto.sol;
                document.getElementById("valor_diaria").value = quarto.valor_diaria;
                document.getElementById("descricao").value = quarto.descricao ?? "";
            }
        })
        .catch(erro =>{
          
        });
}


document.getElementById("editar_quarto").addEventListener("submit", function (e){
  
    e.preventDefault();

    const formData = new FormData(this);

    fetch("editar_quarto.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";
          
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO ao processar a solicitacao";
            msg.style.display = "block";
          
        });
});
