async function enviarEmail(dados){
    const resultado = await fetch("index.php?pagina=enviar",{
        method: "POST",
        body: JSON.stringify(dados)
    })
    const resposta = await resultado.json()
    return resposta
}
export {enviarEmail}