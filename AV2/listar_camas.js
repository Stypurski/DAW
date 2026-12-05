function carregarCamas(){
  
    fetch("listar_camas.php")
        .then(response => response.json())
        .then(camas =>{
            const tbody = document.getElementById("tabela_camas");
            tbody.innerHTML = "";

            camas.forEach(cama =>{
                tbody.innerHTML += `
                    <tr>
                        <td>${cama.id}</td>
                        <td>${cama.id_quarto}</td>
                        <td>${cama.tipo}</td>
                        <td>${cama.posicao ?? "-"}</td>
                        <td>${cama.localizacao}</td>
                        <td>${cama.status}</td>
                        <td>
                            <a href="editar_cama.html?id=${cama.id}">Editar</a>
                            <button type="button" onclick="excluirCama(${cama.id})">Excluir</button>
                        </td>
                    </tr>
                `;
            });
          
        })
      
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO ao carregar camas";
            msg.style.display = "block";
          
        });
}


function excluirCama(id){
  
    if(!confirm("Deseja excluir esta cama?")) return;

    const formData = new FormData();
    formData.append("id", id);

  
    fetch("excluir_cama.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";
            carregarCamas();
          
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO ao excluir cama.";
            msg.style.display = "block";
          
        });
}

window.onload = carregarCamas;
