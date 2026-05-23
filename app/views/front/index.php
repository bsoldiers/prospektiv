<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title']); ?></title>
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
        
        <div class="main-content def-width">
            <?php if(!empty($data['articles'])): ?>
                <?php 
                $headline = $data['articles'][0]; 
                $others = array_slice($data['articles'], 1);
                ?>
                <!-- Headline Article -->
                <div class="headline-content">
                    <?php $headline_url = BASEURL . '/artikel/' . date('Y/m/d', strtotime($headline['created_at'])) . '/' . $headline['id'] . '/' . $headline['slug']; ?>
                    <a href="<?= $headline_url; ?>" class="headline-img-link" style="display: block;">
                        <div class="headline-img">
                            <?php $img_src = !empty($headline['featured_image']) ? BASEURL . '/' . $headline['featured_image'] : BASEURL . '/img/image1.jpg'; ?>
                            <img src="<?= $img_src; ?>" alt="<?= htmlspecialchars($headline['title']); ?>">
                        </div>
                    </a>
                    <div class="meta-details-wrap">
                        <a class="content-category" href="<?= BASEURL; ?>/kategori/<?= htmlspecialchars($headline['category_slug'] ?? ''); ?>">
                            <?= htmlspecialchars($headline['category_name'] ?? 'Uncategorized'); ?>
                        </a>
                        <div class="release-date">
                            <?= date('d F Y', strtotime($headline['created_at'])); ?>
                        </div>
                    </div>
                    <a class="headline-title" href="<?= $headline_url; ?>">
                        <?= htmlspecialchars($headline['title']); ?>
                    </a>
                </div>
                
            <!-- Other Articles -->
            <?php foreach($others as $index => $article): ?>
                <?php if($index == 2): // Insert notification after 3rd article (headline + 2 others) ?>
                <div class="notification-content">
                    <p class="notification-text">
                        <?= $data['settings']['about_us_text'] ?? '👋 Dari editor:<br><br>Selamat datang di Prospektiv.id'; ?>
                    </p>
                </div>
                <?php endif; ?>

                <div class="list-content">
                    <div class="meta-details-wrap">
                        <a class="content-category" href="<?= BASEURL; ?>/kategori/<?= htmlspecialchars($article['category_slug'] ?? ''); ?>">
                            <?= htmlspecialchars($article['category_name'] ?? 'Uncategorized'); ?>
                        </a>
                        <div class="release-date">
                            <?= date('d F Y', strtotime($article['created_at'])); ?>
                        </div>
                    </div>
                    <?php $article_url = BASEURL . '/artikel/' . date('Y/m/d', strtotime($article['created_at'])) . '/' . $article['id'] . '/' . $article['slug']; ?>
                    <a class="list-content-title" href="<?= $article_url; ?>">
                        <?= htmlspecialchars($article['title']); ?>
                    </a>
                </div>
            <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada artikel yang dipublish.</p>
            <?php endif; ?>
            
            <!-- Area for infinite scroll trigger -->
            <div id="load-more-trigger" style="text-align:center; padding: 20px; color: #777;">Loading more...</div>
        </div>
        
        <div class="b-separator"></div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let currentPage = 2; // Assuming page 1 is already rendered
            let isLoading = false;
            let hasMore = true;
            const trigger = document.getElementById('load-more-trigger');

            // Hide trigger if no initial articles
            if(!trigger) return;

            const loadMoreArticles = async () => {
                if (isLoading || !hasMore) return;
                isLoading = true;

                try {
                    const response = await fetch(`<?= BASEURL; ?>/api/articles?page=${currentPage}&limit=5`);
                    const result = await response.json();

                    if(result.status === 'success') {
                        if(result.data.length > 0) {
                            result.data.forEach(article => {
                                const html = `
                                    <div class="list-content">
                                        <div class="meta-details-wrap">
                                            <a class="content-category" href="${article.category_url}">
                                                ${article.category_name}
                                            </a>
                                            <div class="release-date">
                                                ${article.release_date}
                                            </div>
                                        </div>
                                        <a class="list-content-title" href="${article.url}">
                                            ${article.title}
                                        </a>
                                    </div>
                                `;
                                trigger.insertAdjacentHTML('beforebegin', html);
                            });
                            currentPage++;
                        }
                        
                        hasMore = result.has_more;
                        if(!hasMore) {
                            trigger.innerHTML = "Tidak ada artikel lagi.";
                        }
                    }
                } catch (error) {
                    console.error("Error fetching articles:", error);
                } finally {
                    isLoading = false;
                }
            };

            // Intersection Observer for infinite scrolling
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    loadMoreArticles();
                }
            }, {
                rootMargin: '0px 0px 200px 0px', // Trigger 200px before reaching the end
            });

            if (trigger) observer.observe(trigger);
        });
    </script>
</body>
</html>
