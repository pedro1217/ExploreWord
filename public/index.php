
<?php
session_start();

require_once __DIR__ . '/../config/conexao.php';

$sql = "SELECT id, nome, estado, descricao, imagem
        FROM destinos
        ORDER BY id ASC
        LIMIT 6";

$consulta = $pdo->query($sql);
$destinos = $consulta->fetchAll();

/* HOTÉIS EM DESTAQUE */

$sqlHoteis = "
    SELECT
        h.id,
        h.nome,
        h.descricao,
        h.imagem,
        d.nome AS destino,
        d.estado,
        MIN(q.preco_diaria) AS preco_diaria
    FROM hoteis h
    INNER JOIN destinos d
        ON h.destino_id = d.id
    LEFT JOIN quartos q
        ON q.hotel_id = h.id
    GROUP BY
        h.id,
        h.nome,
        h.descricao,
        h.imagem,
        d.nome,
        d.estado
    ORDER BY h.id ASC
    LIMIT 4
";

$consultaHoteis = $pdo->query($sqlHoteis);
$hoteisDestaque = $consultaHoteis->fetchAll();


/* PACOTES TURÍSTICOS EM DESTAQUE */

$sqlPacotes = "
    SELECT
        p.id,
        p.titulo,
        p.descricao,
        p.duracao_dias,
        p.preco_pessoa,
        p.imagem,
        d.nome AS destino,
        d.estado
    FROM pacotes p
    INNER JOIN destinos d
        ON p.destino_id = d.id
    ORDER BY p.id ASC
    LIMIT 4
";

$consultaPacotes = $pdo->query($sqlPacotes);
$pacotesDestaque = $consultaPacotes->fetchAll();


function escapar($valor) {
    return htmlspecialchars(
        (string) ($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExploreWorld | Descubra seu próximo destino</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-explore">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <span class="logo-explore">🌍 Explore<span>World</span></span>
            <small class="logo-subtitle">
                VIAGENS QUE CONECTAM VOCÊ AO MUNDO
            </small>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="hoteis.php">Hotéis</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pacotes.php">Pacotes</a>
                </li>

<?php if (isset($_SESSION['usuario_id'])): ?>
    <li class="nav-item">
        <a class="nav-link" href="minhas_reservas.php">
            Minhas Reservas
        </a>
    </li>
<?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="#sobre">Sobre</a>
                </li>

                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li class="nav-item">
                        <span class="nav-link">
                            Olá, <?= htmlspecialchars(
                                $_SESSION['usuario_nome'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>!
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-login" href="logout.php">Sair</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="cadastro.php">Cadastre-se</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-login" href="login.php">Entrar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>


<!-- HERO -->

<section class="hero-rio">
    <div class="container hero-rio-content">
        <div class="row">
            <div class="col-lg-8">
                <h1>
                    Explore o mundo<br>
                    <span>com a gente!</span>
                </h1>

                <p>
                    Encontre hotéis, pacotes turísticos e planeje
                    sua próxima viagem de forma simples e segura.
                </p>
            </div>
        </div>

        <div class="search-travel">
            <div class="search-tabs">
                <button type="button" class="search-tab active" data-search="hoteis">
                    🛏 Hotéis
                </button>
                <button type="button" class="search-tab" data-search="pacotes">
                    ✈ Pacotes
                </button>
            </div>

            <form action="hoteis.php" method="GET" id="formBuscaViagem">
                <div class="search-travel-fields">
                    <div class="search-destination">
                        <label for="destino">Destino</label>
                        <input type="text" id="destino" name="destino"
                               placeholder="Para onde você deseja viajar?"
                               required>
                    </div>

                    <button type="submit" class="btn-travel-search">
                        🔍 Buscar viagens
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- DESTINOS POPULARES -->
<section class="destinos-section">
    <div class="container">

        <div class="section-heading">
            <div>
                <h2>
                    Destinos <span>populares</span>
                </h2>
                <p>
                    Descubra lugares incríveis para sua próxima viagem.
                </p>
            </div>

            <a href="hoteis.php" class="ver-todos">
                Explorar destinos →
            </a>
        </div>

        <div class="row g-4">

            <?php foreach ($destinos as $destino): ?>

                <?php
                    $imagensDestinos = [
                        'Rio de Janeiro' =>
                            'https://images.unsplash.com/photo-1483729558449-99ef09a8c325?w=700',

                        'Gramado' =>
                            'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=700',

                        'Porto Seguro' =>
                            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=700'
                    ];

$imagem = $imagensDestinos[$destino['nome']]
    ?? 'https://images.unsplash.com/photo-1500534623283-312aade485b7?w=700';

                ?>

                <div class="col-lg-4 col-md-6">
                    <a
                        href="hoteis.php?destino=<?= urlencode($destino['nome']) ?>"
                        class="destino-card"
                    >

                        
<img
    src="<?= escapar($imagem) ?>"
    alt="<?= escapar($destino['nome']) ?>"
    loading="lazy"
    onerror="this.onerror=null;this.src='https://placehold.co/700x450/eaf2f8/0066c5?text=ExploreWorld';"
>


                        <div class="destino-info">
                            <h3>
                                <?= escapar($destino['nome']) ?>
                            </h3>

                            <p>
                                📍 <?= escapar($destino['estado']) ?>, Brasil
                            </p>
                        </div>

                    </a>
                </div>

            <?php endforeach; ?>

        </div>

        <?php if (empty($destinos)): ?>
            <p class="text-center text-muted mt-4">
                Nenhum destino cadastrado.
            </p>
        <?php endif; ?>

    </div>
</section>


<!-- HOTÉIS EM DESTAQUE -->
<section class="hoteis-destaque">
    <div class="container">

        <div class="section-heading">
            <div>
                <h2>Hotéis em <span>destaque</span></h2>
                <p>Encontre a hospedagem ideal para sua viagem.</p>
            </div>

            <a href="hoteis.php" class="ver-todos">
                Ver todos os hotéis →
            </a>
        </div>

        <div class="row g-4">

            <?php foreach ($hoteisDestaque as $hotel): ?>

                <?php
                $fotosHoteis = [
                    'Hotel Paraíso' =>
                        'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800',

                    'Hotel Montanhas' =>
                        'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800',

                    'Resort Sol Nascente' =>
                        'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800'
                ];

                $fotoHotel = $fotosHoteis[$hotel['nome']]
                    ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800';
                ?>

                <div class="col-lg-4 col-md-6">
                    <div class="card hotel-destaque-card h-100">

                        <img
                            src="<?= escapar($fotoHotel) ?>"
                            alt="<?= escapar($hotel['nome']) ?>"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='https://placehold.co/800x500/eaf2f8/0066c5?text=ExploreWorld';"
                        >

                        <div class="card-body">

                            <h3>
                                <?= escapar($hotel['nome']) ?>
                            </h3>

                            <p class="hotel-local">
                                📍 <?= escapar($hotel['destino']) ?>
                                - <?= escapar($hotel['estado']) ?>
                            </p>

                            <div class="hotel-card-bottom">

                                <div>
                                    <small>A partir de</small>

                                    <strong>
                                        <?php if ($hotel['preco_diaria'] !== null): ?>

                                            R$ <?= number_format(
                                                (float) $hotel['preco_diaria'],
                                                2,
                                                ',',
                                                '.'
                                            ) ?>

                                            <span>/ noite</span>

                                        <?php else: ?>

                                            Consulte valores

                                        <?php endif; ?>
                                    </strong>
                                </div>

                                <a
                                    href="reserva.php?tipo=hotel&id=<?= (int) $hotel['id'] ?>"
                                    class="btn-hotel-detalhes"
                                >
                                    Reservar
                                </a>

                            </div>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

        <?php if (empty($hoteisDestaque)): ?>
            <p class="text-center text-muted mt-4">
                Nenhum hotel cadastrado.
            </p>
        <?php endif; ?>

    </div>
</section>


<!-- PACOTES TURÍSTICOS EM DESTAQUE -->
<section class="pacotes-destaque">
    <div class="container">

        <div class="section-heading">
            <div>
                <h2>Pacotes <span>turísticos</span></h2>
                <p>Descubra experiências para sua próxima viagem.</p>
            </div>

            <a href="pacotes.php" class="ver-todos">
                Ver todos os pacotes →
            </a>
        </div>

        <div class="row g-4">

            <?php foreach ($pacotesDestaque as $pacote): ?>

                <?php
                $fotosPacotes = [
                    'Rio de Janeiro' =>
                        'https://images.unsplash.com/photo-1483729558449-99ef09a8c325?w=800',

                    'Gramado' =>
                        'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800',

                    'Porto Seguro' =>
                        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800'
                ];

                $fotoPacote = $fotosPacotes[$pacote['destino']]
                    ?? 'https://images.unsplash.com/photo-1500534623283-312aade485b7?w=800';
                ?>

                <div class="col-lg-4 col-md-6">
                    <div class="card pacote-destaque-card h-100">

                        <img
                            src="<?= escapar($fotoPacote) ?>"
                            alt="<?= escapar($pacote['titulo']) ?>"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='https://placehold.co/800x500/eaf2f8/0066c5?text=ExploreWorld';"
                        >

                        <div class="card-body">

                            <h3>
                                <?= escapar($pacote['titulo']) ?>
                            </h3>

                            <p class="pacote-local">
                                📍 <?= escapar($pacote['destino']) ?>
                                - <?= escapar($pacote['estado']) ?>
                            </p>

                            <p class="pacote-duracao">
                                📅 <?= (int) $pacote['duracao_dias'] ?> dias
                            </p>

                            <div class="pacote-card-bottom">
                                <div>
                                    <small>Por pessoa, a partir de</small>

                                    <strong>
                                        R$ <?= number_format(
                                            (float) $pacote['preco_pessoa'],
                                            2,
                                            ',',
                                            '.'
                                        ) ?>
                                    </strong>
                                </div>

                                <a
                                    href="reserva.php?tipo=pacote&id=<?= (int) $pacote['id'] ?>"
                                    class="btn-pacote-detalhes"
                                >
                                    Reservar
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

        <?php if (empty($pacotesDestaque)): ?>
            <p class="text-center text-muted mt-4">
                Nenhum pacote turístico cadastrado.
            </p>
        <?php endif; ?>

    </div>
</section>


<!-- PLANEJAMENTO POR ORÇAMENTO -->
<section class="orcamento-section" id="planejar">
    <div class="container">

        <div class="orcamento-banner">
            <div class="orcamento-conteudo">

                <span class="orcamento-etiqueta">
                    🌍 PLANEJE SUA PRÓXIMA AVENTURA
                </span>

                <h2>
                    Planeje sua viagem
                    <span>pelo seu orçamento</span>
                </h2>

                <p>
                    Informe quanto pretende gastar e descubra
                    pacotes turísticos que cabem no seu bolso.
                </p>

                <form action="orcamento.php"
                      method="GET"
                      class="orcamento-form">

                    <div class="orcamento-campo">
                        <label for="valor_orcamento">
                            Seu orçamento total
                        </label>

                        <input
                            type="number"
                            id="valor_orcamento"
                            name="valor"
                            placeholder="Ex.: 2500"
                            min="1"
                            step="0.01"
                            required
                        >
                    </div>

                    <div class="orcamento-campo">
                        <label for="quantidade_pessoas">
                            Quantidade de pessoas
                        </label>

                        <input
                            type="number"
                            id="quantidade_pessoas"
                            name="pessoas"
                            value="2"
                            min="1"
                            max="20"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-orcamento">
                        🔍 Encontrar viagens
                    </button>

                </form>
            </div>
        </div>

    </div>
</section>


<!-- SERVIÇOS -->
<section class="container services-section py-5">
    <div class="text-center mb-5">
        <span class="section-label">EXPLORE NOSSAS OPÇÕES</span>
        <h2 class="section-title">Sua viagem começa aqui</h2>
        <p class="section-description">
            Tudo o que você precisa para planejar momentos inesquecíveis.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card service-card h-100">
                <div class="card-body">
                    <div class="service-icon">🏨</div>
                    <h3>Hotéis</h3>
                    <p>
                        Encontre hospedagens confortáveis
                        nos destinos que você deseja conhecer.
                    </p>
                    <a href="hoteis.php" class="service-link">
                        Explorar hotéis <span>→</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card h-100">
                <div class="card-body">
                    <div class="service-icon">✈️</div>
                    <h3>Pacotes turísticos</h3>
                    <p>
                        Descubra pacotes e experiências para
                        aproveitar ainda mais sua viagem.
                    </p>
                    <a href="pacotes.php" class="service-link">
                        Ver pacotes <span>→</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card h-100">
                <div class="card-body">
                    <div class="service-icon">💳</div>
                    <h3>Seu orçamento</h3>
                    <p>
                        Planeje sua viagem considerando
                        quanto você pretende gastar.
                    </p>
                    <a href="#sobre" class="service-link">
                        Saiba mais <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SOBRE -->
<section id="sobre" class="about-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="section-label">CONHEÇA O EXPLOREWORLD</span>
                <h2>Viajar pode ser mais simples.</h2>
                <p>
                    O ExploreWorld é uma plataforma criada para
                    facilitar o planejamento de viagens, reunindo
                    hotéis, pacotes turísticos e recomendações
                    de acordo com seu orçamento.
                </p>
                <a href="hoteis.php" class="btn btn-primary">
                    Começar a explorar
                </a>
            </div>
            <div class="col-lg-5">
                <div class="about-highlight">
                    <span>🌍</span>
                    <h3>Explore mais possibilidades</h3>
                    <p>
                        Encontre opções para transformar
                        seus planos em novas experiências.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white py-4">
    <div class="container text-center">
        <p class="mb-0">
            &copy; 2026 ExploreWorld — Projeto de Desenvolvimento de Sistemas
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
