const formCadastro = document.getElementById("formCadastro");
const mensagemCadastro = document.getElementById("mensagem");


formCadastro.addEventListener("submit", async (event) => {
    event.preventDefault();
    const dados = new FormData(formCadastro);

    try {
        const resposta = await fetch("../backend/cliente/cadastrar.php", {
            method: "POST",
            body: dados
        });
        const resultado = await resposta.json();
        if (!resposta.ok || !resultado.sucesso) throw new Error(resultado.mensagem || "Não foi possível cadastrar.");

        mensagemCadastro.textContent = resultado.mensagem;
        mensagemCadastro.className = "mensagem sucesso";
        formCadastro.reset();
    } catch (erro) {
        mensagemCadastro.textContent = erro.message;
        mensagemCadastro.className = "mensagem erro";
    }
});
