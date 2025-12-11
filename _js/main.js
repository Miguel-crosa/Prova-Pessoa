let botao1 = document.getElementById("botao1");
let pessoasFisicas = document.getElementById("pessoasFisicas");
let pessoasJuridicas = document.getElementById("pessoasJuridicas");
let enviar = document.querySelector("input[type='submit']");
let areaEscolha = document.getElementById("area-escolha");

botao1.addEventListener('click', () => {
    let escolhas = document.getElementById("escolhas").value;

    if (escolhas == "pessoaFisica") {
        pessoasFisicas.classList.add('ativo');
        areaEscolha.style.display = "none";
        botao1.style.display = "none";
        enviar.style.display = "block";
    } else if (escolhas == "pessoaJuridica") {
        pessoasJuridicas.classList.add('ativo');
        areaEscolha.style.display = "none";
        botao1.style.display = "none";
        enviar.style.display = "block";
    } else {
        alert("Erro: Escolha uma opção válida");
    }
});

