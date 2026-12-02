import { enviarEmail } from "../enviarEmail.js"

function iniciarCapturaFormulario() {

    const formulario = document.getElementById("form-contato")

    formulario.addEventListener("submit", async (event) => {
        event.preventDefault()

        const nome = document.getElementById("nome")
        const email = document.getElementById("email")
        const fone = document.getElementById("fone")
        const assunto = document.getElementById("assunto")
        const mensagem = document.getElementById("mensagem")

        if (nome.value === "" || email.value === "" || fone.value === "" || assunto.value === "" || mensagem.value === "") {
            mensagemGenerica("Todos os campos são obrigatórios!");
            return true
        }

        const dados = {
            nome: nome.value,
            email: email.value,
            fone: fone.value,
            assunto: assunto.value,            
            mensagem: mensagem.value
        }

        mensagemEspera("Aguarde", "Enviando email...", 5000)

        const confirmacao = await enviarEmail(dados)

        if (confirmacao.status) {
            // A frase vem do Controller.
            mensagemGenerica(confirmacao.mensagem);
            formulario.reset()

        } else {
             mensagemGenerica(` Erro:  ${confirmacao.mensagem}`);
        }

    })
}


iniciarCapturaFormulario()