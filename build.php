<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pdo = Database::getConnection($config);
$repository = new ProductRepository($pdo);
$generator = new StaticGenerator($config['static_output_dir']);

$products = $repository->all();
$totalProducts = count($products);

if (isset($_GET['action']) && $_GET['action'] === 'step') {
    $chunkSize = max(1, min(20, (int) ($_GET['limit'] ?? 4)));
    $offset = max(0, (int) ($_GET['offset'] ?? 0));

    $progress = min($offset + $chunkSize, $totalProducts);
    $percent = $totalProducts === 0 ? 100 : (int) round(($progress / $totalProducts) * 100);
    $completed = $progress >= $totalProducts;

    $staticFile = null;
    if ($completed) {
        $absolutePath = $generator->generateHomePage($products);
        $relative = str_replace(__DIR__, '', $absolutePath);
        $relative = str_replace('\\', '/', $relative);
        $relative = '/' . ltrim($relative, '/');
        $staticFile = $relative;
    }

    header('Content-Type: application/json');
    echo json_encode([
        'total' => $totalProducts,
        'processed' => $progress,
        'percent' => $percent,
        'completed' => $completed,
        'nextOffset' => $progress,
        'staticFile' => $staticFile ? str_replace(__DIR__, '', $staticFile) : null,
    ]);
    exit;
}

$pageTitle = 'Amazon Like — Gerador estático';

require __DIR__ . '/templates/header.php';
?>
<main class="content build-page" data-build-page="1">
    <section class="build-panel">
        <div>
            <p class="kicker">Pipeline estático</p>
            <h1>Gerar HTML a partir do banco</h1>
            <p>Execute o builder em AJAX, acompanhe o progresso e receba o link final.</p>
            <button class="primary-btn" id="startBuild">Iniciar geração</button>
        </div>
        <div class="build-progress">
            <div class="progress-headline">
                <span>Produtos totais</span>
                <strong><?= $totalProducts; ?></strong>
            </div>
            <div class="progress-bar">
                <div class="progress-value" id="progressValue" style="width: 0%"></div>
            </div>
            <div class="progress-stats">
                <span id="progressPercent">0%</span>
                <span id="progressCount">0 / <?= $totalProducts; ?></span>
            </div>
            <div class="progress-log" id="progressLog"></div>
            <div class="build-result hidden" id="buildResult">
                <p>HTML gerado com sucesso!</p>
                <a id="buildLink" href="/static/index.html" target="_blank" rel="noopener">Abrir arquivo estático</a>
            </div>
        </div>
    </section>
</main>
<?php
require __DIR__ . '/templates/footer.php';
