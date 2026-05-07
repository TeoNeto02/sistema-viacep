const cepInput = document.getElementById('cep');
const statusDiv = document.getElementById('status');

cepInput.addEventListener('blur', async () => {

    let cep = cepInput.value.replace(/\D/g, '');

    if (cep.length !== 8) {
        statusDiv.innerHTML = 'CEP inválido.';
        statusDiv.style.color = 'red';
        return;
    }

    statusDiv.innerHTML = 'Consultando CEP...';
    statusDiv.style.color = '#2563eb';

    try {

        const resposta = await fetch(`https://viacep.com.br/ws/${cep}/json/`);

        const dados = await resposta.json();

        if (dados.erro) {
            statusDiv.innerHTML = 'CEP não encontrado.';
            statusDiv.style.color = 'red';
            return;
        }

        document.getElementById('logradouro').value = dados.logradouro;
        document.getElementById('bairro').value = dados.bairro;
        document.getElementById('cidade').value = dados.localidade;
        document.getElementById('estado').value = dados.uf;

        statusDiv.innerHTML = 'CEP encontrado com sucesso!';
        statusDiv.style.color = 'green';

    } catch (erro) {

        statusDiv.innerHTML = 'Erro ao consultar API.';
        statusDiv.style.color = 'red';

    }

});
