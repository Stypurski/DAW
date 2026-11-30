function carregarAdms(){
  
    fetch("listar_adms.php")
        .then(response => response.json())
        .then(adms =>{
            const tbody = document.getElementById("tabela_adms");
            tbody.innerHTML = "";

            adms.forEach(adm =>{
                tbody.innerHTML += `
                    <tr>
                        <td>${adm.id}</td>
                        <td>${adm.email}</td>
                        <td>
                            <a href="editar_adm.html?id=${adm.id}">Editar</a>
                            <button type="button" onclick="excluirAdm(${adm.id})">Excluir</button>
                        </td>
                    </tr>
                `;
            });
          
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "Erro ao carregar administradores.";
            msg.style.display = "block";
          
        });
}

function excluirAdm(id){
  
    if(!confirm("Deseja excluir este administrador?")) return;

    const formData = new FormData();
    formData.append("id", id);

    fetch("excluir_adm.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";
            carregarAdms();
          
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "Erro ao excluir administrador.";
            msg.style.display = "block";
          
        });
}

window.onload = carregarAdms;
