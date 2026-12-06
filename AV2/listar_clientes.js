function carregarClientes(){
  
    fetch("listar_clientes.php")
        .then(response => response.json())
        .then(clientes =>{
            const tbody = document.getElementById("tabela_clientes");
            tbody.innerHTML = "";

            clientes.forEach(cliente =>{
                tbody.innerHTML += `
                    <tr>
                        <td>${cliente.id}</td>
                        <td>${cliente.nome}</td>
                        <td>${cliente.cpf}</td>
                        <td>${cliente.telefone}</td>
                        <td>${cliente.email || "-"}</td>
                    </tr>
                `;
            });
          
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO ao carregar clientes";
            msg.style.display = "block";
          
        });
}

window.onload = carregarClientes;
