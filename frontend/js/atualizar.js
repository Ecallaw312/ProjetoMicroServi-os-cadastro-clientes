const campoId = document.getElementById("idCliente");
const formAtualizar = document.getElementById("formAtualizar");
const mensagemAtualizar = document.getElementById("mensagem");

function mostrarMensagem(texto, tipo = "erro") {
    mensagemAtualizar.textContent = texto;
    mensagemAtualizar.className = "mensagem " + tipo;
}


async function buscarCliente() {
    const id = campoId.value.trim();
    if (!id || Number(id) < 1) {
        mostrarMensagem("Informe um ID válido.");
        formAtualizar.classList.add("oculto");
        return;
    }

    try {
        const resposta = await fetch(`../backend/cliente/consultar.php?id=${encodeURIComponent(id)}`);
        const resultado = await resposta.json();
        if (!resposta.ok || !resultado.sucesso) throw new Error(resultado.mensagem || "Cliente não encontrado.");
        const cliente = resultado.cliente;
        document.getElementById("id").value = cliente.id;
        document.getElementById("nome").value = cliente.nome;
        document.getElementById("endereco").value = cliente.endereco;
        document.getElementById("telefone").value = cliente.telefone;
        document.getElementById("email").value = cliente.email;
        formAtualizar.classList.remove("oculto");
        mostrarMensagem("Cliente carregado. Faça as alterações e salve.", "sucesso");
    } catch (erro) {
        formAtualizar.classList.add("oculto");
        mostrarMensagem(erro.message);
    }
}

document.getElementById("btnBuscar").addEventListener("click", buscarCliente);
campoId.addEventListener("keydown", event => {
    if (event.key === "Enter") buscarCliente();
});
document.getElementById("btnCancelar").addEventListener("click", () => {
    formAtualizar.classList.add("oculto");
    mensagemAtualizar.textContent = "";
});
formAtualizar.addEventListener("submit", async event => {
    event.preventDefault();
    const dados = new FormData(formAtualizar);
    try {
        const resposta = await fetch("../backend/cliente/atualizar.php", { method: "POST", body: dados });
        const resultado = await resposta.json();
        if (!resposta.ok || !resultado.sucesso) throw new Error(resultado.mensagem || "Não foi possível atualizar.");
        mostrarMensagem(resultado.mensagem, "sucesso");
    } catch (erro) {
        mostrarMensagem(erro.message);
    }
});
