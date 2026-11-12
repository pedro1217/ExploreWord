
document.addEventListener("DOMContentLoaded", function () {
    const campoBusca = document.getElementById("buscarHotel");

    if (campoBusca) {
        // Aproveita a pesquisa feita na página inicial.
        const parametros = new URLSearchParams(window.location.search);
        const destino = parametros.get("destino");

        if (destino) {
            campoBusca.value = destino;
        }

        const cards = document.querySelectorAll(".hotel-card");
        const semResultados = document.getElementById("semResultados");

        function filtrarHoteis() {
            const busca = campoBusca.value.toLowerCase().trim();
            let encontrados = 0;

            cards.forEach(function (card) {
                const texto = card.textContent.toLowerCase();
                const corresponde = texto.includes(busca);

                card.classList.toggle("d-none", !corresponde);

                if (corresponde) {
                    encontrados++;
                }
            });

            semResultados.classList.toggle(
                "d-none",
                encontrados > 0
            );
        }

        campoBusca.addEventListener("input", filtrarHoteis);
        filtrarHoteis();
    }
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

    // Validação do login
    const formLogin = document.getElementById("formLogin");

    if (formLogin) {
        formLogin.addEventListener("submit", function (event) {
            event.preventDefault();

            document.getElementById("mensagemLogin").innerHTML =
                '<div class="alert alert-info">Formulário validado! A autenticação será implementada na próxima etapa.</div>';
        });
    }

    // Validação do cadastro
    const formCadastro = document.getElementById("formCadastro");

    if (formCadastro) {
        formCadastro.addEventListener("submit", function (event) {
            event.preventDefault();

            const senha = document.getElementById("senhaCadastro").value;
            const confirmar = document.getElementById("confirmarSenha").value;
            const mensagem = document.getElementById("mensagemCadastro");

            if (senha !== confirmar) {
                mensagem.innerHTML =
                    '<div class="alert alert-danger">As senhas não coincidem.</div>';
                return;
            }

            mensagem.innerHTML =
                '<div class="alert alert-info">Formulário validado! O cadastro no banco será implementado na próxima etapa.</div>';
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
        event.preventDefault();

        if (entrada.value < dataLocal) {
            mensagem.innerHTML =
                '<div class="alert alert-danger">A data de entrada não pode ser anterior a hoje.</div>';
            return;
        }

        if (saida.value <= entrada.value) {
            mensagem.innerHTML =
                '<div class="alert alert-danger">A data de saída deve ser posterior à data de entrada.</div>';
            return;
        }

        mensagem.innerHTML =
            '<div class="alert alert-info">Informações validadas! A reserva será integrada ao banco de dados na próxima etapa.</div>';
    });
});
