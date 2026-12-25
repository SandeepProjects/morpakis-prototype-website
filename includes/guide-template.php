<?php
/**
 * MORPHAKIS CYPRIOT FOODS — SHARED BILINGUAL GUIDE RENDERER
 * Renders one guide article from data/guides.php with Article & BreadcrumbList JSON-LD
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function render_guide_page(string $guideKey): void
{
    $guidesFile = __DIR__ . '/../data/guides.php';
    $guides = file_exists($guidesFile) ? require $guidesFile : [];
    $guide = $guides[$guideKey] ?? null;

    if (!$guide) {
        http_response_code(404);
        require_once __DIR__ . '/header.php';
        echo '<section class="section section-cream"><div class="container"><h1>Not found</h1></div></section>';
        require_once __DIR__ . '/footer.php';
        return;
    }

    $title = CURRENT_LANG === 'el' ? $guide['title_el'] : $guide['title_en'];
    $summary = CURRENT_LANG === 'el' ? $guide['summary_el'] : $guide['summary_en'];
    $lead = CURRENT_LANG === 'el' ? $guide['lead_el'] : $guide['lead_en'];

    $pageTitle = $title . ' | ' . SITE_NAME;
    $pageDescription = $summary;
    $pageOgImage = abs_asset_clean($guide['image']);
    $activeNav = 'recipes';

    $langQuery = CURRENT_LANG === 'el' ? '?lang=el' : '';
    $canonicalUrl = abs_url($guide['file'] . $langQuery);

    require_once __DIR__ . '/header.php';
    ?>

    <!-- Header -->
    <div class="page-hero">
        <div class="container">
            <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs">
                <a href="<?= url('/index.php' . $langQuery) ?>"><?= e(t('Home', 'Αρχική')) ?></a>
                <span class="breadcrumbs-sep" aria-hidden="true">/</span>
                <a href="<?= url('/guides.php' . $langQuery) ?>"><?= e(t('Guides', 'Οδηγοί')) ?></a>
                <span class="breadcrumbs-sep" aria-hidden="true">/</span>
                <span class="breadcrumbs-current"><?= e($title) ?></span>
            </nav>
            <h1 class="page-hero-title"><?= e($title) ?></h1>
            <p class="page-hero-lead"><?= e($lead) ?></p>
        </div>
    </div>

    <!-- Article Body -->
    <section class="section section-white">
        <div class="container container-wide-inner">
            <div class="guide-article-layout">
                <article class="guide-article-body">
                    <?php foreach ($guide['sections'] as $section):
                        $heading = CURRENT_LANG === 'el' ? $section['heading_el'] : $section['heading_en'];
                        $paragraphs = CURRENT_LANG === 'el' ? $section['paragraphs_el'] : $section['paragraphs_en'];
                    ?>
                        <section class="guide-section">
                            <h2><?= e($heading) ?></h2>
                            <?php foreach ($paragraphs as $para): ?>
                                <p><?= e($para) ?></p>
                            <?php endforeach; ?>
                        </section>
                    <?php endforeach; ?>

                    <div class="guide-products-panel">
                        <h2><?= e(t('Matching Morphakis products', 'Σχετικά προϊόντα Μορφάκης')) ?></h2>
                        <div class="guide-product-links">
                            <?php foreach ($guide['product_slugs'] as $slug):
                                $p = find_product_by_slug($slug);
                                if (!$p) continue;
                                $pName = CURRENT_LANG === 'el' ? $p['name_el'] : $p['name_en'];
                                $sizes = array_map('format_pack_size', $p['pack_sizes']);
                                $sizeText = count($sizes) > 1
                                    ? ($sizes[0] . ' – ' . $sizes[count($sizes) - 1])
                                    : ($sizes[0] ?? '');
                            ?>
                                <a href="<?= e(url('/product.php?slug=' . urlencode($slug) . ($langQuery !== '' ? '&lang=el' : ''))) ?>" class="guide-product-link-card">
                                    <strong><?= e($pName) ?></strong>
                                    <?php if ($sizeText !== ''): ?>
                                        <span class="pack-mono"><?= e($sizeText) ?></span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <aside class="guide-sidebar">
                    <div class="guide-image-card">
                        <img src="<?= asset($guide['image']) ?>" alt="<?= e($title) ?>" width="360" height="360" decoding="async">
                    </div>

                    <div class="guide-sidebar-box">
                        <h3><?= e(t('More guides', 'Περισσότεροι οδηγοί')) ?></h3>
                        <ul class="guide-sidebar-links">
                            <?php foreach ($guides as $otherKey => $other):
                                if ($otherKey === $guideKey) continue;
                                $otherTitle = CURRENT_LANG === 'el' ? $other['title_el'] : $other['title_en'];
                            ?>
                                <li>
                                    <a href="<?= e(url($other['file'] . $langQuery)) ?>"><?= e($otherTitle) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?= e(url('/guides.php' . $langQuery)) ?>" class="btn btn-secondary btn-sm btn-block">
                            <?= e(t('All pantry guides', 'Όλοι οι οδηγοί')) ?>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Schema.org Article & BreadcrumbList JSON-LD (Company as publisher; no invented author) -->
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $title,
        'description' => $summary,
        'url' => $canonicalUrl,
        'image' => abs_asset_clean($guide['image']),
        'inLanguage' => CURRENT_LANG === 'el' ? 'el-CY' : 'en-GB',
        'publisher' => [
            '@type' => 'Organization',
            'name' => COMPANY_LEGAL_NAME_EN,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => abs_asset_clean('/assets/brand/logo-nav.png'),
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?>
    </script>
    <script type="application/ld+json">
    <?= render_breadcrumb_schema([
        ['name' => t('Home', 'Αρχική'), 'url' => '/index.php' . $langQuery],
        ['name' => t('Guides', 'Οδηγοί'), 'url' => '/guides.php' . $langQuery],
        ['name' => $title, 'url' => $guide['file'] . $langQuery],
    ]) ?>
    </script>

    <?php
    require_once __DIR__ . '/footer.php';
}
