<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title']); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?= htmlspecialchars($data['article']['excerpt']); ?>">
    <meta name="author" content="<?= htmlspecialchars($data['article']['author_name']); ?>">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="<?= htmlspecialchars($data['article']['title']); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($data['article']['excerpt']); ?>">
    <?php $og_image = !empty($data['article']['featured_image']) ? BASEURL . '/' . $data['article']['featured_image'] : BASEURL . '/img/image1.jpg'; ?>
    <meta property="og:image" content="<?= $og_image; ?>">
    <meta property="og:type" content="article">
    
    <!-- Canonical URL -->
    <?php $canonical_url = BASEURL . '/artikel/' . date('Y/m/d', strtotime($data['article']['created_at'])) . '/' . $data['article']['id'] . '/' . $data['article']['slug']; ?>
    <link rel="canonical" href="<?= $canonical_url; ?>">

    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "headline": "<?= htmlspecialchars($data['article']['title']); ?>",
      "image": [
        "<?= $og_image; ?>"
       ],
      "datePublished": "<?= date('c', strtotime($data['article']['created_at'])); ?>",
      "author": [{
          "@type": "Person",
          "name": "<?= htmlspecialchars($data['article']['author_name']); ?>"
        }]
    }
    </script>
    
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/layout.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/favicon.png" type="image/x-icon">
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
                    <a href="<?= htmlspecialchars($data['settings']['header_cta_link'] ?? '#'); ?>" class="btn-cta" style="margin: 0; padding: 6px 16px; font-size: 14px;"><?= htmlspecialchars($data['settings']['header_cta_text'] ?? 'Dukung Kami'); ?></a>
                </div>
                <div class="currentdate">
                    <?= date('l, d F Y'); ?>
                </div>
            </div>
        </header>
        <div class="read-content">
            <?php $bg_src = !empty($data['article']['featured_image']) ? BASEURL . '/' . $data['article']['featured_image'] : BASEURL . '/img/image1.jpg'; ?>
            <div class="read-content-header" style="background-image: url('<?= $bg_src; ?>');">
                <div class="read-content-header-overlay"></div>
                <div class="article-meta-title def-width">
                    <div class="read-category-publish">
                        <a class="content-category" href="<?= BASEURL; ?>/kategori/<?= htmlspecialchars($data['article']['category_slug'] ?? ''); ?>">
                            <?= htmlspecialchars($data['article']['category_name'] ?? 'Uncategorized'); ?>
                        </a>
                        <span>•</span>
                        <div class="release-date">
                            <?= date('d F Y', strtotime($data['article']['created_at'])); ?>
                        </div>
                    </div>
                    <h1 class="headline-title">
                        <?= htmlspecialchars($data['article']['title']); ?>
                    </h1>
                    <h3><?= htmlspecialchars($data['article']['excerpt']); ?></h3>
                    <div class="scroll-icon">
                        <img src="<?= BASEURL; ?>/img/ico-arrow-article.svg" alt="Scroll">
                    </div>
                </div>
            </div>
        </div>
        
        <?php if(!empty($data['sections'])): ?>
        <div class="content-card-list-wrap def-width">
            <h3>Isi konten:</h3>
            <ul class="content-chapter">
                <?php foreach($data['sections'] as $sec): ?>
                <li><a href="#<?= $sec['slug']; ?>"><?= htmlspecialchars($sec['title']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <article class="def-width">
            <?php foreach($data['sections'] as $sec): ?>
                <h2 id="<?= $sec['slug']; ?>"><?= htmlspecialchars($sec['title']); ?></h2>
                <?= $sec['content']; // HTML is allowed here ?>
            <?php endforeach; ?>
            
            <?php if(empty($data['sections'])): ?>
                <p>Belum ada konten untuk artikel ini.</p>
            <?php endif; ?>
        </article>

        <?php if(!empty($data['sources'])): ?>
        <div class="content-card-list-wrap content-card-list-wrap-border def-width">
            <h3>Sumber kredibel:</h3>
            <ul class="content-chapter">
                <?php foreach($data['sources'] as $src): ?>
                <li>
                    <?php if(!empty($src['source_url'])): ?>
                        <a href="<?= htmlspecialchars($src['source_url']); ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($src['source_name']); ?></a>
                    <?php else: ?>
                        <?= htmlspecialchars($src['source_name']); ?>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="notification-content notification-content-light def-width">
            <p class="notification-text">
                <b><?= htmlspecialchars($data['settings']['support_title'] ?? '🌟 Prospektiv Supporter'); ?></b>
                <br><br>
                <?= $data['settings']['support_description'] ?? 'Dukung kami agar bisa terus menulis informasi independen.'; ?>
            </p>
            <a href="<?= htmlspecialchars($data['settings']['support_button_link'] ?? '#'); ?>" class="btn-cta"><?= htmlspecialchars($data['settings']['support_button_text'] ?? 'Dukung Prospektiv'); ?></a>
        </div>
        
        <?php if(!empty($data['popular_articles'])): ?>
        <div class="article-reco def-width">
            <h2>🔥 Populer Lainnya</h2>
            <?php foreach($data['popular_articles'] as $pop_article): ?>
            <div class="list-content">
                <div class="meta-details-wrap">
                    <a class="content-category" href="<?= BASEURL; ?>/kategori/<?= htmlspecialchars($pop_article['category_slug'] ?? ''); ?>">
                        <?= htmlspecialchars($pop_article['category_name'] ?? 'Uncategorized'); ?>
                    </a>
                    <div class="release-date">
                        <?= date('d F Y', strtotime($pop_article['created_at'])); ?>
                    </div>
                </div>
                <?php $pop_url = BASEURL . '/artikel/' . date('Y/m/d', strtotime($pop_article['created_at'])) . '/' . $pop_article['id'] . '/' . $pop_article['slug']; ?>
                <a class="list-content-title" href="<?= $pop_url; ?>">
                    <?= htmlspecialchars($pop_article['title']); ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="b-separator"></div>
    </div>
</body>
</html>
