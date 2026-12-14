<?php

function escapeNewsValue($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatNewsDate($value)
{
    $timestamp = strtotime((string) $value);

    return $timestamp === false ? '' : date('d.m.Y', $timestamp);
}

function newsArticleUrl($slug)
{
    return '/aktuelles/news/' . rawurlencode((string) $slug);
}

$newsFile = __DIR__ . '/news.json';
$newsJson = file_get_contents($newsFile);

if ($newsJson === false) {
    throw new RuntimeException('Die News-Datei konnte nicht gelesen werden.');
}

try {
    $newsItems = json_decode($newsJson, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    throw new RuntimeException('Die News-Datei enthält kein gültiges JSON.', 0, $exception);
}

if (!is_array($newsItems)) {
    throw new RuntimeException('Die News-Datei enthält kein gültiges News-Array.');
}

usort($newsItems, static function ($a, $b) {
    return strtotime($b['date'] ?? '') <=> strtotime($a['date'] ?? '');
});

$requestError = null;
$requestedArticle = $_GET['article'] ?? '';

if (!is_string($requestedArticle)) {
    http_response_code(400);
    $requestError = 'Die angeforderte Artikeladresse ist ungültig.';
    $requestedArticle = '';
}

$requestedArticle = trim($requestedArticle, '/');
$article = null;

if ($requestedArticle !== '') {
    foreach ($newsItems as $newsItem) {
        if (($newsItem['slug'] ?? '') === $requestedArticle) {
            $article = $newsItem;
            break;
        }
    }

    if ($article === null) {
        http_response_code(404);
    }
}

$itemsPerPage = 10;
$pageInput = $_GET['page'] ?? '1';
$page = is_scalar($pageInput)
    ? filter_var((string) $pageInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : false;

if ($page === false) {
    http_response_code(400);
    $requestError = 'Die angeforderte News-Seite ist ungültig.';
    $page = 1;
}

$totalPages = max(1, (int) ceil(count($newsItems) / $itemsPerPage));

if ($article === null && $requestedArticle === '' && $page > $totalPages) {
    http_response_code(404);
    $requestError = 'Diese News-Seite wurde nicht gefunden.';
    $page = $totalPages;
}

$pageItems = array_slice($newsItems, ($page - 1) * $itemsPerPage, $itemsPerPage);
$pageTitle = $article !== null
    ? ($article['title'] ?? 'Aktuelles aus dem Verein')
    : ($requestedArticle !== '' ? 'Artikel nicht gefunden' : 'Aktuelles aus dem Verein');
$pageDescription = $article !== null
    ? ($article['excerpt'] ?? '')
    : 'Alle Neuigkeiten und Nachrichten des VfL Neunheim 1968 e.V.';
?>
<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#b10000">
    <meta name="description" content="<?= escapeNewsValue($pageDescription) ?>">
    <title><?= escapeNewsValue($pageTitle) ?> – VfL Neunheim 1968 e.V.</title>
    <link rel="icon" href="/img/vfl/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/fontawesome.css">
    <link rel="stylesheet" href="/aktuelles/news/news.css">
  </head>
  <body>
    <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>
    <nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top" aria-label="Hauptnavigation">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/#start" aria-label="VfL Neunheim – Startseite">
          <img src="/img/vfl/logo-white.svg" class="brand-mark" alt="">
          <span class="brand-name">
            VfL Neunheim
            <small>1968 e.V.</small>
          </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#hauptmenue" aria-controls="hauptmenue" aria-expanded="false" aria-label="Navigation öffnen">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="hauptmenue">
          <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
            <li class="nav-item"><a class="nav-link" href="/#verein">Unser VfL</a></li>
            <li class="nav-item"><a class="nav-link" href="/#sport">Sport &amp; Abteilungen</a></li>
            <li class="nav-item"><a class="nav-link active" href="/#news" aria-current="page">Aktuelles</a></li>
            <li class="nav-item"><a class="nav-link" href="/#termine">Termine</a></li>
            <li class="nav-item"><a class="nav-link" href="/#foerderverein">Förderverein</a></li>
            <li class="nav-item"><a class="nav-link" href="/#kontakt">Kontakt</a></li>
            <li class="nav-item ms-lg-2"><a class="btn btn-colored btn-sm px-3" href="https://www.vfl-neunheim.de/unser-vfl/formulare-downloads/" target="_blank" rel="noopener">Mitglied werden <i class="fa-solid fa-arrow-turn-up" aria-hidden="true"></i></a></li>
          </ul>
        </div>
      </div>
    </nav>

    <main id="inhalt">
      <section class="news-section section-pad news-page">
        <div class="container">
          <?php if ($requestError !== null): ?>
            <p class="news-message" role="status"><?= escapeNewsValue($requestError) ?></p>
          <?php endif; ?>

          <?php if ($article !== null): ?>
            <?php
              $dateValue = (string) ($article['date'] ?? '');
              $content = is_array($article['content'] ?? null) ? $article['content'] : [];
              $contentHasImages = false;
              foreach ($content as $contentBlock) {
                  if (is_string($contentBlock) && preg_match('/<img\b/i', $contentBlock)) {
                      $contentHasImages = true;
                      break;
                  }
              }
            ?>
            <article class="news-article">
              <a class="news-back-link" href="/aktuelles/news/"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Alle Neuigkeiten</a>
              <header class="news-article-header">
                <p class="section-kicker"><?= escapeNewsValue($article['department'] ?? 'VfL Neunheim') ?></p>
                <h1 class="section-title"><?= escapeNewsValue($article['title'] ?? '') ?></h1>
                <?php if ($dateValue !== ''): ?>
                  <time class="news-date" datetime="<?= escapeNewsValue($dateValue) ?>"><?= escapeNewsValue(formatNewsDate($dateValue)) ?></time>
                <?php endif; ?>
                <?php if (!empty($article['excerpt'])): ?>
                  <p class="news-article-excerpt"><?= escapeNewsValue($article['excerpt']) ?></p>
                <?php endif; ?>
              </header>

              <div class="news-article-content">
                <?php foreach ($content as $contentBlock): ?>
                  <?php if (is_string($contentBlock)): ?>
                    <?= $contentBlock ?>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>

              <?php if (!$contentHasImages && !empty($article['images']) && is_array($article['images'])): ?>
                <div class="news-article-gallery" aria-label="Bilder zum Artikel">
                  <?php foreach ($article['images'] as $image): ?>
                    <?php if (is_string($image) && $image !== ''): ?>
                      <?php $imagePath = preg_replace('#^/aktuelles/news//aktuelles/news/#', '/aktuelles/news/', $image); ?>
                      <img src="<?= escapeNewsValue($imagePath) ?>" alt="<?= escapeNewsValue($article['title'] ?? '') ?>" loading="lazy">
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </article>
          <?php elseif ($requestedArticle !== ''): ?>
            <div class="news-empty-state">
              <p class="section-kicker">Aktuelles aus dem Verein</p>
              <h1 class="section-title">Artikel nicht gefunden.</h1>
              <p class="muted-copy">Der gewünschte Beitrag ist nicht verfügbar.</p>
              <a class="text-link" href="/aktuelles/news/">Zur Übersicht <i class="fa-solid fa-arrow-turn-up" aria-hidden="true"></i></a>
            </div>
          <?php else: ?>
            <header class="news-page-header">
              <p class="section-kicker">VfL Neunheim 1968 e.V.</p>
              <h1 class="section-title">Aktuelles aus dem <em>Verein.</em></h1>
              <p class="muted-copy">Neuigkeiten, Rückblicke und Informationen aus unserem Vereinsleben.</p>
            </header>

            <?php if (count($pageItems) > 0): ?>
              <div class="row g-4">
                <?php foreach ($pageItems as $news): ?>
                  <?php
                    $dateValue = (string) ($news['date'] ?? '');
                    $slug = (string) ($news['slug'] ?? '');
                  ?>
                  <div class="col-md-6">
                    <article class="news-list-card">
                      <div class="news-list-meta">
                        <span class="news-category"><?= escapeNewsValue($news['department'] ?? 'VfL Neunheim') ?></span>
                        <?php if ($dateValue !== ''): ?>
                          <time datetime="<?= escapeNewsValue($dateValue) ?>"><?= escapeNewsValue(formatNewsDate($dateValue)) ?></time>
                        <?php endif; ?>
                      </div>
                      <h2><a href="<?= escapeNewsValue(newsArticleUrl($slug)) ?>"><?= escapeNewsValue($news['title'] ?? '') ?></a></h2>
                      <?php if (!empty($news['excerpt'])): ?>
                        <p><?= escapeNewsValue($news['excerpt']) ?></p>
                      <?php endif; ?>
                      <a class="news-read-more" href="<?= escapeNewsValue(newsArticleUrl($slug)) ?>">Weiterlesen <i class="fa-solid fa-arrow-turn-up" aria-hidden="true"></i></a>
                    </article>
                  </div>
                <?php endforeach; ?>
              </div>

              <?php if ($totalPages > 1): ?>
                <nav class="news-pagination" aria-label="Seitennavigation">
                  <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>" aria-label="Vorherige Seite"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></a>
                  <?php endif; ?>
                  <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
                    <?php if ($pageNumber === $page): ?>
                      <span class="is-current" aria-current="page"><?= $pageNumber ?></span>
                    <?php else: ?>
                      <a href="?page=<?= $pageNumber ?>" aria-label="Seite <?= $pageNumber ?>"><?= $pageNumber ?></a>
                    <?php endif; ?>
                  <?php endfor; ?>
                  <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>" aria-label="Nächste Seite"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                  <?php endif; ?>
                </nav>
              <?php endif; ?>
            <?php else: ?>
              <p class="news-empty-state">Aktuell gibt es keine Neuigkeiten.</p>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </section>
    </main>

    <footer class="site-footer">
      <div class="container">
        <div class="row align-items-center gy-3">
          <div class="col-md-6">
            <a class="footer-brand" href="/#start"><img src="/img/vfl/logo.svg" class="brand-mark" alt=""><span>VfL Neunheim 1968 e.V.</span></a>
            <p class="footer-caption mb-0">Sport verbindet. Seit 1968.</p>
          </div>
          <div class="col-md-6 text-md-end">
            <a href="https://www.vfl-neunheim.de/" target="_blank" rel="noopener">Bisherige Website</a>
            <span class="footer-divider">·</span>
            <a href="https://www.vfl-neunheim.de/unser-vfl/formulare-downloads/" target="_blank" rel="noopener">Formulare &amp; Downloads</a>
            <p class="footer-caption mt-3 mb-0">© <span id="jahr"><?= date('Y') ?></span> VfL Neunheim 1968 e.V.</p>
          </div>
        </div>
      </div>
    </footer>

    <script src="/js/bootstrap.bundle.min.js"></script>
    <script src="/js/main.js"></script>
  </body>
</html>
