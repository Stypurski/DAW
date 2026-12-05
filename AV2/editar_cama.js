const params = new URLSearchParams(window.location.search);
const idCama = params.get("id");


function atualizarCampoPosicao(){
    
    const tipo = document.getElementById("tipo").value;
    const campoPosicao = document.getElementById("campo_posicao");

    if(tipo === "beliche"){
        
        campoPosicao.style.display = "block";
    }else{
        
        campoPosicao.style.display = "none";
    }
}


document.getElementById("tipo").addEventListener("change", atualizarCampoPosicao);


if(idCama){
    
    document.getElementById("id").value = idCama;

    fetch("cama_devolvedor.php?id=" + encodeURIComponent(idCama))
        .then(response => response.json())
        .then(cama =>{
            
            if(cama.id){
                
                document.getElementById("id").value = cama.id;
                document.getElementById("id_quarto").value = cama.id_quarto;
                document.getElementById("tipo").value = cama.tipo;
                
                if(cama.posicao){
                    
                    document.getElementById("posicao").value = cama.posicao;
                }
                
                document.getElementById("localizacao").value = cama.localizacao;
                document.getElementById("status").value = cama.status;
                atualizarCampoPosicao();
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
