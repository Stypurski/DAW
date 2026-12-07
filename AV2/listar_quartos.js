function carregarQuartos(){
  
    fetch("listar_quartos.php")
        .then(response => response.json())
        .then(quartos =>{
          
            const tbody = document.getElementById("tabela_quartos");
            tbody.innerHTML = "";
          

            quartos.forEach(quarto =>{
                tbody.innerHTML += `
                    <tr>
                        <td>${quarto.id}</td>
                        <td>${quarto.numero}</td>
                        <td>${quarto.capacidade}</td>
                        <td>${quarto.banheiro}</td>
                        <td>${quarto.sol}</td>
                        <td>R$ ${Number(quarto.valor_diaria).toFixed(2).replace(".", ",")}</td>
                        <td>${quarto.descricao || "-"}</td>
                        <td>
                            <a href="editar_quarto.html?id=${quarto.id}">Editar</a>
                            <button type="button" onclick="excluirQuarto(${quarto.id})">Excluir</button>
                        </td>
                    </tr>
                `;
            });
          
        })
        .catch(erro =>{
          
            const msg = document.getElementById("mensagem");
            msg.textContent = "Erro ao carregar quartos.";
            msg.style.display = "block";
          
        });
}

function excluirQuarto(id){
  
    if(!confirm("Deseja excluir este quarto?")) return;

    const formData = new FormData();
    formData.append("id", id);

    fetch("excluir_quarto.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";
            carregarQuartos();
          
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO ao excluir quarto.";
            msg.style.display = "block";
          
        });
}

window.onload = carregarQuartos;
