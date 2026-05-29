function processar_formulario(){

    // Obtendo os campos

    const nome = document.querySelector("#nome").value;

    const data_nascimento =
        document.querySelector("#data_nascimento").value;

    const email =
        document.querySelector("#email").value;

    const telefone =
        document.querySelector("#telefone").value;

    const idade =
        document.querySelector("#idade").value;

    const cor =
        document.querySelector("#cor").value;

    const pais =
        document.querySelector("#pais").value;

    const comentarios =
        document.querySelector("#comentarios").value;

    // Obtendo checkboxes marcados

    const habilidades_marcadas =
        document.querySelectorAll(
            'input[name="habilidades"]:checked'
        );

    let habilidades = [];

    habilidades_marcadas.forEach((item)=>{
        habilidades.push(item.value);
    });

    // Exibir os dados

    const resultado =
        document.querySelector("#resultado");

    resultado.innerHTML = `
        <h3>Dados Recebidos:</h3>

        <p><strong>Nome:</strong> ${nome}</p>

        <p><strong>Data de Nascimento:</strong>
        ${data_nascimento}</p>

        <p><strong>Email:</strong> ${email}</p>

        <p><strong>Telefone:</strong> ${telefone}</p>

        <p><strong>Idade:</strong> ${idade}</p>

        <p><strong>Cor favorita:</strong> ${cor}</p>

        <p><strong>País:</strong> ${pais}</p>

        <p><strong>Habilidades:</strong>
        ${habilidades.join(", ")}</p>

        <p><strong>Comentários:</strong>
        ${comentarios}</p>
    `;

    // Mensagem

    alert("Formulário enviado com sucesso!");

    // Impede recarregar a página

    return false;
}

