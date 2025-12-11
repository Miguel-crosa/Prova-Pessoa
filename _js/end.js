
async function buscarCep() {
    const cepInput = document.getElementById('ceep').value;

    const cep = cepInput.replace(/\D/g, '');

    if (cep.length !== 8) {
        alert("Formato de CEP inválido.");
        return;
    }

    try {
        const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
        const data = await response.json();

        if (data.erro) {
            alert("CEP não encontrado.");
            limparFormulario();
            return;
        }

        document.getElementById('logradouro').value = data.logradouro;
        document.getElementById('bairro').value = data.bairro;
        document.getElementById('localidade').value = data.localidade;
        document.getElementById('obs').value = "Estado: " + data.uf;

    } catch (error) {
        console.error("Erro ao buscar CEP:", error);
        alert("Erro ao conectar com a API.");
    }
}

function limparFormulario() {
    document.getElementById('logradouro').value = "";
    document.getElementById('bairro').value = "";
    document.getElementById('localidade').value = "";
    document.getElementById('uf').value = "";
}