<?php
/**
 * MORPHAKIS CYPRIOT FOODS — GUIDES INDEX
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Cypriot Pantry & Serving Guides', 'Οδηγοί Κυπριακής Κουζίνας & Σερβιρίσματος') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Short practical guides on pickled caper leaves (kapparomata), Cypriot spoon sweets, piccalilli mustard pickle, and building a traditional meze table.',
    'Σύντομοι πρακτικοί οδηγοί για τα φύλλα κάππαρης, τα κυπριακά γλυκά του κουταλιού, τις πίκλες μουστάρδας και το σερβίρισμα του κυπριακού μεζέ.'
);
$activeNav = 'recipes';

$guides = require __DIR__ . '/../data/guides.php';
$langQuery = CURRENT_LANG === 'el' ? '?lang=el' : '';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header -->
<div class="page-hero">
    <div class="container">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs">
            <a href="<?= url('/index.php' . $langQuery) ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e(t('Guides', 'Οδηγοί')) ?></span>
        </nav>
        <h1 class="page-hero-title">
            <?= e(t('Cypriot pantry & serving guides', 'Οδηγοί κυπριακής κουζίνας & σερβιρίσματος')) ?>
        </h1>
        <p class="page-hero-lead">
            <?= e(t(
                'Plain, practical answers about traditional Cypriot preserves, how each product differs in the jar, and simple ways to serve them at home or in foodservice.',
                'Καθαρές, πρακτικές πληροφορίες για τα παραδοσιακά κυπριακά προϊόντα μας, τις διαφορές τους και τους τρόπους σερβιρίσματος στο σπίτι και στην εστίαση.'
            )) ?>
        </p>
    </div>
</div>

<!-- Guides Grid -->
<section class="section section-white">
    <div class="container container-wide-inner">
        <div class="guides-grid">
            <?php foreach ($guides as $guide):
                $title = CURRENT_LANG === 'el' ? $guide['title_el'] : $guide['title_en'];
                $summary = CURRENT_LANG === 'el' ? $guide['summary_el'] : $guide['summary_en'];
            ?>
                <article class="guide-index-card">
                    <div class="guide-index-media">
                        <img src="<?= asset($guide['image']) ?>" alt="<?= e($title) ?>" width="220" height="220" decoding="async" loading="lazy">
                    </div>
                    <div class="guide-index-body">
                        <h2 class="guide-index-title">
                            <a href="<?= e(url($guide['file'] . $langQuery)) ?>"><?= e($title) ?></a>
                        </h2>
                        <p class="editorial-copy"><?= e($summary) ?></p>
                        <div class="guide-index-footer">
                            <a href="<?= e(url($guide['file'] . $langQuery)) ?>" class="btn btn-secondary btn-sm">
                                <?= e(t('Read guide', 'Ανάγνωση οδηγού')) ?>
                                <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php' . $langQuery],
    ['name' => t('Guides', 'Οδηγοί'), 'url' => '/guides.php' . $langQuery],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
