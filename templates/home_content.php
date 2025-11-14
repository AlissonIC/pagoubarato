<?php
/** @var array<int, array<string, mixed>> $productsForView */
/** @var string $searchTerm */
?>
<main class="content">
    <section class="hero" id="ofertas">
        <div>
            <p class="kicker">Tecnologia de alto nível</p>
            <h1>Vitrine pronta para virar estática e escalar</h1>
            <p>Renderize páginas ultra rápidas a partir do banco de dados e acompanhe tudo em tempo real.</p>
            <div class="hero-actions">
                <a class="primary-btn" href="/build.php">Gerar HTML estático</a>
                <a class="ghost-btn" href="#produtos">Ver produtos</a>
            </div>
        </div>
        <div class="hero-metric">
            <strong>~90ms</strong>
            <span>tempo médio por página</span>
        </div>
    </section>

    <form class="search-bar" id="categorias" method="get" action="/">
        <div class="input-wrapper">
            <label for="productSearch">Buscar produtos</label>
            <input type="search" name="q" id="productSearch" placeholder="Busque por nome ou descrição" value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="results-hint">
            <?= count($productsForView); ?> produtos disponíveis
        </div>
        <button class="ghost-btn" type="submit">Buscar</button>
    </form>

    <section class="product-grid" id="produtos">
        <?php if (empty($productsForView)): ?>
            <div class="empty-state">
                <strong>Nenhum produto encontrado.</strong>
                <p>Tente ajustar sua busca ou aguarde novos cadastros.</p>
            </div>
        <?php else: ?>
            <?php foreach ($productsForView as $product): ?>
                <article class="product-card" data-name="<?= htmlspecialchars(mb_strtolower($product['name'] . ' ' . $product['description'], 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="product-image">
                        <img src="<?= htmlspecialchars($product['image_url'] ?? 'https://via.placeholder.com/320x200?text=Produto', ENT_QUOTES, 'UTF-8'); ?>"
                             alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>"
                             loading="lazy">
                    </div>
                    <div class="product-body">
                        <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="product-footer">
                            <span class="price">R$ <?= number_format((float) $product['price'], 2, ',', '.'); ?></span>
                            <button class="ghost-btn">Detalhes</button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
