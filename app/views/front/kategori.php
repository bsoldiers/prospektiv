<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title']); ?></title>
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/layout.css">
    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($data['title']); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= BASEURL; ?>/kategori/<?= htmlspecialchars($data['category']['slug']); ?>">
    <meta property="og:description" content="Daftar artikel pada kategori <?= htmlspecialchars($data['category']['name']); ?>.">
    <link rel="canonical" href="<?= BASEURL; ?>/kategori/<?= htmlspecialchars($data['category']['slug']); ?>">
</head>
<body>
    <div class="canvas">
        <header>
            <div class="header-wrap layout-flex def-width">
                <div class="brandlogo">
                    <a href="<?= BASEURL; ?>">
                        <img src="<?= BASEURL; ?>/img/prospektiv-logo.svg" alt="Prospektiv.id">
                    </a>
                </div>
                <div class="header-cta">
                    <a href="<?= htmlspecialchars($data['settings']['header_cta_link'] ?? '#'); ?>" class="btn-cta" style="margin:0;padding:6px 16px;font-size:14px;">
                        <?= htmlspecialchars($data['settings']['header_cta_text'] ?? 'Dukung Kami'); ?>
                    </a>
                </div>
                <div class="currentdate">
                    <?= date('l, d F Y'); ?>
                </div>
            </div>
        </header>

        <div class="main-content def-width">
            <h2 class="category-title" style="margin-bottom:24px; font-size:24px; font-weight:800; color:#0f172a;">
                <?= htmlspecialchars($data['category']['name']); ?>
            </h2>

            <?php if (!empty($data['articles'])): ?>
                <div class="article-list">
                    <?php foreach ($data['articles'] as $article): ?>
                        <?php
                        $article_url = BASEURL . '/artikel/' . date('Y/m/d', strtotime($article['created_at'])) . '/' . $article['id'] . '/' . $article['slug'];
                        ?>
                        <div class="list-content">
                            <div class="meta-details-wrap">
                                <a class="content-category" href="<?= BASEURL; ?>/kategori/<?= htmlspecialchars($article['category_slug'] ?? ''); ?>">
                                    <?= htmlspecialchars($article['category_name'] ?? 'Uncategorized'); ?>
                                </a>
                                <div class="release-date">
                                    <?= date('d F Y', strtotime($article['created_at'])); ?>
                                </div>
                            </div>
                            <a class="list-content-title" href="<?= $article_url; ?>">
                                <?= htmlspecialchars($article['title']); ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Belum ada artikel dalam kategori ini.</p>
            <?php endif; ?>
        </div>

        <div class="b-separator"></div>
    </div>
</body>
</html>
