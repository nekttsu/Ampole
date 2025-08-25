async function carregarTransacoes() {
    try {
        const response = await fetch("http://localhost:8080/transacoes.php");
        const transacoes = await response.json();

        const tabela = document.getElementById("tabela-transacoes");
        tabela.innerHTML = "";

        transacoes.forEach(t => {
            const tr = document.createElement("tr");

            tr.innerHTML = `
                <td>${t.id}</td>
                <td>${t.descricao}</td>
                <td class="${t.valor >= 0 ? 'positivo' : 'negativo'}">R$ ${parseFloat(t.valor).toFixed(2)}</td>
                <td>${new Date(t.data).toLocaleDateString("pt-BR")}</td>
            `;

            tabela.appendChild(tr);
        });
    } catch (err) {
        console.error("Erro ao carregar transações:", err);
    }
}

carregarTransacoes();
