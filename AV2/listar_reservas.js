function carregarReservas(){
  
    fetch("listar_reservas.php")
        .then(response => response.json())
        .then(reservas =>{
            const tbody = document.getElementById("tabela_reservas");
            tbody.innerHTML = "";

            reservas.forEach(reserva =>{
                const acoes = reserva.status === "ativa"
                    ? `<button type="button" onclick="alterarStatusReserva(${reserva.id}, 'finalizada')">Check-out</button>
                       <button type="button" onclick="alterarStatusReserva(${reserva.id}, 'cancelada')">Cancelar</button>`
                    : "-";

                tbody.innerHTML += `
                    <tr>
                        <td>${reserva.id}</td>
                        <td>${reserva.nome_cliente}</td>
                        <td>Quarto ${reserva.numero_quarto} - Vaga #${reserva.id_cama} (${reserva.tipo_cama}, ${reserva.posicao_cama}) [Cartão ****${reserva.cartao_final}]</td>
                        <td>${reserva.data_entrada}</td>
                        <td>${reserva.data_saida} (${reserva.dias}d)</td>
                        <td>${reserva.status}</td>
                        <td>${acoes}</td>
                    </tr>
                `;
            });
          
        })
        .catch(erro =>{
          
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO ao carregar reservas";
            msg.style.display = "block";
          
        });
}


function alterarStatusReserva(id, status){
  
    const texto = status === "finalizada" ? "finalizar (check-out)" : "cancelar";
    if(!confirm(`Deseja ${texto} esta reserva?`)) return;

    const formData = new FormData();
    formData.append("id", id);
    formData.append("status", status);

  
    fetch("finalizar_reserva.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            const msg = document.getElementById("mensagem");
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";
            carregarReservas();
          
        })
        .catch(erro =>{
          
            const msg = document.getElementById("mensagem");
            msg.textContent = "ERRO ao atualizar reserva.";
            msg.style.display = "block";
          
        });
}

window.onload = carregarReservas;
