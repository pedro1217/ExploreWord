
document.addEventListener("DOMContentLoaded", function () {
    const resumo = document.getElementById("resumoCalculo");

    if (!resumo) return;

    const tipo = resumo.dataset.tipo;
    const preco = Number(resumo.dataset.preco);

    const entrada = document.getElementById("dataEntrada");
    const saida = document.getElementById("dataSaida");
    const pessoas = document.getElementById("quantidadePessoas");

    const descricao = document.getElementById("resumoDescricao");
    const subtotal = document.getElementById("resumoSubtotal");
    const total = document.getElementById("resumoValorTotal");

    const moeda = new Intl.NumberFormat("pt-BR", {
        style: "currency",
        currency: "BRL"
    });

    function calcularReserva() {
        const quantidade = Number(pessoas.value);

        if (
            !Number.isInteger(quantidade) ||
            quantidade < 1 ||
            quantidade > 20 ||
            !Number.isFinite(preco)
        ) {
            descricao.textContent = "Informe a quantidade de pessoas";
            subtotal.textContent = "—";
            total.textContent = "—";
            return;
        }

        if (tipo === "pacote") {
            const valor = preco * quantidade;

            descricao.textContent =
                `${quantidade} ${quantidade === 1 ? "pessoa" : "pessoas"} × ${moeda.format(preco)}`;

            subtotal.textContent = moeda.format(valor);
            total.textContent = moeda.format(valor);
            return;
        }

        if (!entrada.value || !saida.value) {
            descricao.textContent = "Selecione as datas";
            subtotal.textContent = "—";
            total.textContent = "—";
            return;
        }

        const inicio = Date.parse(entrada.value + "T00:00:00Z");
        const fim = Date.parse(saida.value + "T00:00:00Z");

        const diarias = Math.round(
            (fim - inicio) / (1000 * 60 * 60 * 24)
        );

        if (
            !Number.isFinite(diarias) ||
            diarias <= 0
        ) {
            descricao.textContent = "Verifique as datas";
            subtotal.textContent = "—";
            total.textContent = "—";
            return;
        }

        const valor = preco * diarias;

        descricao.textContent =
            `${diarias} ${diarias === 1 ? "diária" : "diárias"} × ${moeda.format(preco)}`;

        subtotal.textContent = moeda.format(valor);
        total.textContent = moeda.format(valor);
    }

    entrada.addEventListener("change", calcularReserva);
    saida.addEventListener("change", calcularReserva);
    pessoas.addEventListener("input", calcularReserva);

    calcularReserva();
});
