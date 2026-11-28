const corpoTabela = document.getElementById("listaClientes");
const campoPesquisa = document.getElementById("pesquisa");
const mensagemConsulta = document.getElementById("mensagem");


async function carregarClientes(filtro = "") {
    corpoTabela.innerHTML = '<tr><td colspan="6" class="vazio">Carregando...</td></tr>';
    try {
        const url = "../backend/cliente/listar.php" + (filtro ? "?busca=" + encodeURIComponent(filtro) : "");
        const resposta = await fetch(url);
        const resultado = await resposta.json();
        if (!resposta.ok || !resultado.sucesso) throw new Error(resultado.mensagem || "Erro ao carregar clientes.");

        if (!resultado.clientes.length) {
            corpoTabela.innerHTML = '<tr><td colspan="6" class="vazio">Nenhum cliente encontrado.</td></tr>';
            return;
        }

        corpoTabela.innerHTML = resultado.clientes.map(cliente => `
            <tr>
                <td>${cliente.id}</td>
                <td>${escapar(cliente.nome)}</td>
                <td>${escapar(cliente.endereco)}</td>
                <td>${escapar(cliente.telefone)}</td>
                <td>${escapar(cliente.email)}</td>
                <td><button class="botao botao-excluir" data-id="${cliente.id}" data-nome="${escapar(cliente.nome)}">Excluir</button></td>
            </tr>`).join("");
    } catch (erro) {
        corpoTabela.innerHTML = '<tr><td colspan="6" class="vazio">Falha ao carregar a lista.</td></tr>';
        mensagemConsulta.textContent = erro.message;
        mensagemConsulta.className = "mensagem erro";
    }
}


function escapar(valor) {
    return String(valor ?? "").replace(/[&<>'"]/g, caractere => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", "'": "&#39;", '"': "&quot;"
    }[caractere]));
}


corpoTabela.addEventListener("click", async (event) => {
    const botao = event.target.closest("button[data-id]");
    if (!botao) return;
    const id = botao.dataset.id;
    if (!confirm(`Deseja excluir o cliente ${botao.dataset.nome}?`)) return;

    const dados = new FormData();
    dados.append("id", id);
    try {
        const resposta = await fetch("../backend/cliente/excluir.php", { method: "POST", body: dados });
        const resultado = await resposta.json();
        if (!resposta.ok || !resultado.sucesso) throw new Error(resultado.mensagem || "Não foi possível excluir.");
        mensagemConsulta.textContent = resultado.mensagem;
        mensagemConsulta.className = "mensagem sucesso";
        carregarClientes(campoPesquisa.value.trim());
    } catch (erro) {
        mensagemConsulta.textContent = erro.message;
        mensagemConsulta.className = "mensagem erro";
    }
});

document.getElementById("btnPesquisar").addEventListener("click", () => carregarClientes(campoPesquisa.value.trim()));
document.getElementById("btnLimpar").addEventListener("click", () => {
    campoPesquisa.value = "";
    mensagemConsulta.textContent = "";
    carregarClientes();
});
campoPesquisa.addEventListener("keydown", event => {
    if (event.key === "Enter") carregarClientes(campoPesquisa.value.trim());
});
carregarClientes();
