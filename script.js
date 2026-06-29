function abrirModal() { document.getElementById("modal").style.display = "block"; }
function fecharModal() { document.getElementById("modal").style.display = "none"; }


function abrirModalLogin() { document.getElementById("modal-login").style.display = "block"; }
function fecharModalLogin() { document.getElementById("modal-login").style.display = "none"; }

function abrirModalCadastro() { document.getElementById("modal-cadastro").style.display = "block"; }
function fecharModalCadastro() { document.getElementById("modal-cadastro").style.display = "none"; }

window.onclick = function(event) {
    const modalAgendamento = document.getElementById("modal");
    const modalLogin = document.getElementById("modal-login");
    const modalCadastro = document.getElementById("modal-cadastro");

    if (event.target === modalAgendamento) { modalAgendamento.style.display = "none"; }
    if (event.target === modalLogin) { modalLogin.style.display = "none"; }
    if (event.target === modalCadastro) { modalCadastro.style.display = "none"; }
}


const servicosPorCategoria = {
    cabelos: ["Cortes", "Coloração", "Hidratação"],
    unhas: ["Manicure", "Pedicure", "Esmaltação"],
    estetica_facial: ["Limpeza de pele", "Hidratação facial"], 
    sobrancelhas: ["Design", "Henna"],
    maquiagem: ["Social", "Festas", "Noivas"]
};

function atualizarServicos() {
    const categoriaSelect = document.getElementById("categoria");
    const servicoSelect = document.getElementById("servico");
    const categoriaSelecionada = categoriaSelect.value;

    if (categoriaSelecionada && servicosPorCategoria[categoriaSelecionada]) {
        servicoSelect.disabled = false;
        servicoSelect.innerHTML = '<option value="">Selecione um serviço</option>';

        servicosPorCategoria[categoriaSelecionada].forEach(function(servico) {
            const option = document.createElement("option");
            option.value = servico;
            option.textContent = servico;
            servicoSelect.appendChild(option);
        });
    } else {
        servicoSelect.disabled = true;
        servicoSelect.innerHTML = '<option value="">Selecione primeiro a categoria</option>';
    }
}