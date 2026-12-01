document.addEventListener("DOMContentLoaded", function () {
    const buscarHotel = document.getElementById("buscarHotel");
    const cards = document.querySelectorAll(".hotel-card");
    const semResultados = document.getElementById("semResultados");

    if (!buscarHotel || !semResultados) {
        return;
    }

    function filtrarHoteis() {
        const pesquisa = buscarHotel.value
            .trim()
            .toLocaleLowerCase("pt-BR").normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        let encontrados = 0;

        cards.forEach(function (card) {
            const texto = card.textContent
                .toLocaleLowerCase("pt-BR").normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            const corresponde = texto.includes(pesquisa);
            card.classList.toggle("d-none", !corresponde);
            if (corresponde) {
                encontrados++;
            }
        });
        semResultados.classList.toggle("d-none", encontrados > 0);
    }

    buscarHotel.addEventListener("input", filtrarHoteis);
    const parametros = new URLSearchParams(window.location.search);
    const destino = parametros.get("destino");
    if (destino) {
        buscarHotel.value = destino;
    }
    filtrarHoteis();
});

 document.addEventListener("DOMContentLoaded", function () {
    const campoPacote = document.getElementById("buscarPacote");
    if (campoPacote) {
        const cards = document.querySelectorAll(".pacote-card");
        const semPacotes = document.getElementById("semPacotes");
        campoPacote.addEventListener("input", function () {
            const busca = campoPacote.value.toLowerCase().trim();
            let encontrados = 0;
            cards.forEach(function (card) {
                const texto = card.textContent.toLowerCase();
                const corresponde = texto.includes(busca);
                card.classList.toggle("d-none", !corresponde);
                if (corresponde) {
                    encontrados++;
                }
            });
            semPacotes.classList.toggle("d-none", encontrados > 0);
        });
    }
});

 document.addEventListener("DOMContentLoaded", function () {
    const formReserva = document.getElementById("formReserva");
    if (!formReserva) return;

    const entrada = document.getElementById("dataEntrada");
    const saida = document.getElementById("dataSaida");
    const tipo = document.getElementById("tipoReserva");
    const mensagem = document.getElementById("mensagemReserva");
    const hoje = new Date();
    const dataLocal = new Date(
        hoje.getTime() - hoje.getTimezoneOffset() * 60000
    ).toISOString().split("T")[0];

    entrada.min = dataLocal;
    saida.min = dataLocal;
    const parametros = new URLSearchParams(window.location.search);
    const tipoSelecionado = parametros.get("tipo");
    if (tipoSelecionado === "hotel" || tipoSelecionado === "pacote") {
        tipo.value = tipoSelecionado;
    }

    entrada.addEventListener("change", function () {
        saida.min = entrada.value || dataLocal;
        if (saida.value && saida.value <= entrada.value) {
            saida.value = "";
        }
    });

    formReserva.addEventListener("submit", function (event) {
        mensagem.innerHTML = "";
        if (entrada.value < dataLocal) {
            event.preventDefault();
            mensagem.innerHTML =
                '<div class="alert alert-danger">A data de entrada não pode ser anterior a hoje.</div>';
            return;
        }
        if (saida.value <= entrada.value) {
            event.preventDefault();
            mensagem.innerHTML =
                '<div class="alert alert-danger">A data de saída deve ser posterior à data de entrada.</div>';
            return;
        }
        // Se os dados estiverem corretos,
        // permite que o formulário seja enviado ao PHP.
    });
});


document.addEventListener('DOMContentLoaded', function () {

    const abas = document.querySelectorAll('.search-tab');
    const formulario = document.getElementById('formBuscaViagem');

    if (!formulario) return;

    abas.forEach(function (aba) {

        aba.addEventListener('click', function () {

            abas.forEach(function (item) {
                item.classList.remove('active');
            });

            aba.classList.add('active');

            if (aba.dataset.search === 'hoteis') {
                formulario.action = 'hoteis.php';
            } else {
                formulario.action = 'pacotes.php';
            }

        });

    });

});
