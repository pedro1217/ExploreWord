
<?php
session_start();

function escapar($valor)
{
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
    <title>Pacotes Turísticos | ExploreWorld</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>



<?php require __DIR__ . '/includes/navbar.php'; ?>


<section class="pacotes-pagina">
    <div class="container py-5">
 
<div class="pacotes-cabecalho">
    <h1>Explore nossos <span>pacotes turísticos</span></h1>
    <p>Encontre experiências incríveis para sua próxima viagem.</p>
</div>

<div class="pacotes-busca">
    <input
        type="text"
        id="buscarPacote"
        class="form-control form-control-lg"
        placeholder="🔍 Pesquisar pacote ou destino..."
        aria-label="Pesquisar pacote ou destino"
    >
</div>


    <div class="row g-4" id="listaPacotes">

        <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://th.bing.com/th/id/R.58c7cd07743a65337c18c919bcaa1fc5?rik=TJqBfegI01c7Gw&riu=http%3a%2f%2fwww.getsready.com%2fwp-content%2fuploads%2f2016%2f08%2fRio-de-Janeiro-an-amazing-part-in-brazil.jpg&ehk=Dx7YdRlKPvbF%2fRsGg%2fGXOhSNQyYcyiqFKpqr7IoS3s8%3d&risl=&pid=ImgRaw&r=0"
                     class="card-img-top" alt="Paisagem do Rio de Janeiro">
                <div class="card-body">
                    <h5 class="card-title">Rio de Janeiro</h5>
                    <p class="text-muted">Rio de Janeiro - RJ</p>
                    <p>4 dias de viagem com hospedagem e passeio turístico.</p>
                    <h5 class="text-primary">R$ 1.200 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=1"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://d18m3re1tsq8hv.cloudfront.net/wp-content/uploads/2019/07/gramado-02.jpg"
                     class="card-img-top" alt="Paisagem turística">
                <div class="card-body">
                    <h5 class="card-title">Gramado</h5>
                    <p class="text-muted">Gramado - RS</p>
                    <p>3 dias de viagem com hospedagem e passeio pela cidade.</p>
                    <h5 class="text-primary">R$ 950 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=2"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://todosdestinos.com/wp-content/uploads/2018/12/porto-seguro.jpg"
                     class="card-img-top" alt="Praia tropical">
                <div class="card-body">
                    <h5 class="card-title">Porto Seguro</h5>
                    <p class="text-muted">Porto Seguro - BA</p>
                    <p>5 dias de viagem com hospedagem e atividades turísticas.</p>
                    <h5 class="text-primary">R$ 1.500 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=3"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://th.bing.com/th/id/R.6100de16c97e69cb3e07ceeea98a33d5?rik=umEU3xW7sCaR5g&pid=ImgRaw&r=0"
                     class="card-img-top" alt="Praia tropical">
                <div class="card-body">
                    <h5 class="card-title">Maceió</h5>
                    <p class="text-muted">Alagoas - AL</p>
                    <p>4 dias de viagem com hospedagem Destino famoso pelas praias e piscinas naturais.</p>
                    <h5 class="text-primary">R$ 3.500 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=4"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://uploads.grupodicas.com/2024/03/campos-do-jordao-panoramica-640x400.jpg"
                     class="card-img-top" alt="Praia tropical">
                <div class="card-body">
                    <h5 class="card-title">Campos do Jordão</h5>
                    <p class="text-muted">Serra da Mantiqueira - SP</p>
                    <p>6 dias de viagem com hospedagem Cidade turística conhecida pelo clima de montanha.</p>
                    <h5 class="text-primary">R$ 3.200 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=5"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

         <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://images.squarespace-cdn.com/content/v1/55f0284be4b031210ec90d65/1468628873300-Y6SGW4XF58VQ5840IOXY/AdobeStock_76769464+-+Paris+Skyline.jpeg"
                     class="card-img-top" alt="Praia tropical">
                <div class="card-body">
                    <h5 class="card-title">Paris</h5>
                    <p class="text-muted">França - FRA</p>
                    <p>7 dias de viagem com hospedagem Capital francesa conhecida pela Torre Eiffel e pelo Museu do Louvre.</p>
                    <h5 class="text-primary">R$ 5.200 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=6"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

    </div>

    <p id="semPacotes" class="text-center text-muted mt-4 d-none">
        Nenhum pacote encontrado.
    </p>
        </div>
</section>


<?php require __DIR__ . '/includes/footer.php'; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
