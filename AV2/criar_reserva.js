function carregarDadosReserva(){

  
    fetch("listar_clientes.php")
        .then(response => response.json())
        .then(clientes =>{
            const selectCliente = document.getElementById("id_cliente");
            selectCliente.innerHTML = `<option value="">Selecione um cliente</option>`;

            clientes.forEach(cliente =>{
                selectCliente.innerHTML += `<option value="${cliente.id}">${cliente.nome} (${cliente.cpf})</option>`;
            });
        })
        .catch(erro =>{
            document.getElementById("id_cliente").innerHTML = `<option value="">Erro ao carregar clientes</option>`;
        });

  
    fetch("listar_camas.php")
        .then(response => response.json())
        .then(camas =>{
            const selectCama = document.getElementById("id_cama");
            selectCama.innerHTML = `<option value="">Selecione uma cama</option>`;

            const disponiveis = camas.filter(cama => cama.status === "disponivel");
          

            if(disponiveis.length === 0){
                selectCama.innerHTML = `<option value="">Nenhuma cama disponivel</option>`;
                return;
            }

            disponiveis.forEach(cama =>{
                selectCama.innerHTML += `<option value="${cama.id}">Quarto ${cama.numero_quarto} - ${cama.tipo} (${cama.posicao}) - ${cama.localizacao}</option>`;
            });
        })
        .catch(erro =>{
            document.getElementById("id_cama").innerHTML = `<option value="">ERRO ao carregar camas</option>`;
        });
}


document.getElementById("criar_reserva").addEventListener("submit", function (e){
  
    e.preventDefault();

    const formData = new FormData(this);

    fetch("criar_reserva.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";

            if(resposta.sucesso){
              
                this.reset();
                carregarDadosReserva();
            }
        })
        .catch(erro =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO ao processar a solicitacao";
            msg.style.display = "block";
        });
});

window.onload = carregarDadosReserva;
