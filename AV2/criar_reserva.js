function carregarClientes(){
  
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
}


function formatarData(data){
  
    const partes = data.split(" ")[0].split("-");
    return `${partes[2]}/${partes[1]}/${partes[0]}`;
}


function formatarValor(valor){
  
    return Number(valor).toFixed(2).replace(".", ",");
}


function atualizarTotal(){
  
    const selecionadas = document.querySelectorAll('input[name="camas[]"]:checked');
    const dias = parseInt(document.getElementById("dias").value) || 0;
    const totalInfo = document.getElementById("total_info");

    if(selecionadas.length === 0){
      
        totalInfo.textContent = "";
        return;
    }

    let total = 0;

    selecionadas.forEach(cb =>{
        total += parseFloat(cb.dataset.valor) * dias;
    });

    totalInfo.textContent = `Total: R$ ${formatarValor(total)} (${selecionadas.length} vaga(s) x ${dias} dia(s))`;
}


function selecionarTodasDoQuarto(numeroQuarto){
  
    const checkboxes = document.querySelectorAll(`input[name="camas[]"][data-quarto="${numeroQuarto}"]`);
    const todasMarcadas = Array.from(checkboxes).every(cb => cb.checked);
  
    checkboxes.forEach(cb => cb.checked = !todasMarcadas);
    atualizarTotal();
}


document.getElementById("dias").addEventListener("input", atualizarTotal);


document.getElementById("btn_consultar").addEventListener("click", function (){
  
    const dataEntrada = document.getElementById("data_entrada").value;
    const dias = document.getElementById("dias").value;
    const banheiro = document.getElementById("filtro_banheiro").value;
    const msg = document.getElementById("mensagem");
    const listaVagas = document.getElementById("lista_vagas");

  
    if(!dataEntrada || dias < 1){
      
        msg.textContent = "Informe a data de entrada e a quantidade de dias de estadia";
        msg.style.display = "block";
        return;
    }

    msg.style.display = "none";
    document.getElementById("total_info").textContent = "";

    const url = `consultar_disponibilidade.php?data_entrada=${encodeURIComponent(dataEntrada)}&dias=${encodeURIComponent(dias)}&banheiro=${encodeURIComponent(banheiro)}`;

  
    fetch(url)
        .then(response => response.json())
        .then(dados =>{
            document.getElementById("periodo_info").textContent = `Periodo: Entrada ${formatarData(dados.inicio)} (12:00) saida ${formatarData(dados.fim)} (12:00)`;

          
            if(dados.vagas.length === 0){
              
                listaVagas.innerHTML = `<span style="color: #777; font-size: 0.9em;">Nenhuma vaga disponivel no periodo inserido</span>`;
                return;
            }
          

            const porQuarto = {};
            dados.vagas.forEach(v =>{
              
                if(!porQuarto[v.numero_quarto]){
                  
                    porQuarto[v.numero_quarto] = { info: v, camas: [] };
                }
              
                porQuarto[v.numero_quarto].camas.push(v);
            });

          
            listaVagas.innerHTML = "";

            Object.keys(porQuarto).forEach(numQuarto =>{
                const grupo = porQuarto[numQuarto];
                const q = grupo.info;
                const txtBanheiro = q.banheiro === "sim" ? "Com banheiro" : "Sem banheiro";
                const txtSol = q.sol === "nenhum" ? "Sem sol" : `Sol da ${q.sol}`;
                const txtDesc = q.descricao ? ` - ${q.descricao}` : "";

                let htmlGrupo = ` <div style="margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #eee;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <strong>Quarto ${numQuarto} (${q.capacidade} vagas, ${txtBanheiro}, ${txtSol}${txtDesc})</strong>
                            <button type="button" onclick="selecionarTodasDoQuarto('${numQuarto}')" style="width: auto; padding: 4px 8px; font-size: 0.8em;">Marcar/Desmarcar todas</button>
                        </div>
                `;

                grupo.camas.forEach(c =>{
                    const txtPosicao = c.posicao ? ` (${c.posicao})` : "";

                    htmlGrupo += `
                        <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; margin: 4px 0; cursor: pointer;">
                            <input type="checkbox" name="camas[]" value="${c.id}" data-quarto="${numQuarto}" data-valor="${c.valor_diaria}" onchange="atualizarTotal()" style="width: auto; margin: 0;">
                            <span>Vaga #${c.id} - ${c.tipo}${txtPosicao}, ${c.localizacao} - R$ ${formatarValor(c.valor_diaria)}/dia</span>
                        </label>
                    `;
                });

              
                htmlGrupo += `</div>`;
                listaVagas.innerHTML += htmlGrupo;
            });
        })
        .catch(erro =>{
          
            msg.textContent = "ERRO ao consultar disponibilidade";
            msg.style.display = "block";
        });
});



document.getElementById("criar_reserva").addEventListener("submit", function (e){
    e.preventDefault();

    const selecionadas = document.querySelectorAll('input[name="camas[]"]:checked');
    const msg = document.getElementById("mensagem");

    if(selecionadas.length === 0){
      
        msg.textContent = "Selecione pelo menos uma cama para realizar a reserva";
        msg.style.display = "block";
        return;
    }

    const formData = new FormData(this);

  
    fetch("criar_reserva.php", { method: "POST", body: formData })
        .then(response => response.json())
        .then(resposta =>{
            msg.textContent = resposta.mensagem;
            msg.style.display = "block";

            if(resposta.sucesso){
                this.reset();
                document.getElementById("lista_vagas").innerHTML = `<span style="color: #777; font-size: 0.9em;">Consulte o periodo atual </span>`;
                document.getElementById("periodo_info").textContent = "";
                document.getElementById("total_info").textContent = "";
            }
        })
        .catch(erro =>{
            msg.textContent = "ERRO ao processar a reserva";
            msg.style.display = "block";
        });
});

window.onload = carregarClientes;
