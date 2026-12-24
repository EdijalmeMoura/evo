<?php
/**
 * EVO Soluções Protéticas — páginas reais do Blog com SEO e Open Graph (WhatsApp/Google).
 * Rotas via .htaccess:
 *   /blog            -> lista todos os artigos publicados
 *   /blog/{slug}     -> artigo completo com meta tags próprias e JSON-LD BlogPosting
 */
declare(strict_types=1);

require __DIR__ . '/_inc/site.php';

$posts = evo_posts();
$rawSlug = isset($_GET['slug']) && is_string($_GET['slug']) ? trim($_GET['slug']) : '';

// Listagem /blog
if ($rawSlug === '') {
    $canonical = evo_abs_url('blog');
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'Blog EVO Soluções Protéticas',
        'description' => 'Artigos sobre prótese dentária, fluxo digital, materiais protéticos e parceria entre clínica e laboratório.',
        'url' => $canonical,
        'publisher' => [
            '@type' => 'DentalLaboratory',
            'name' => 'EVO Soluções Protéticas',
            'logo' => ['@type' => 'ImageObject', 'url' => evo_abs_url('images/logo-evo-escura.png')],
        ],
    ];

    ob_start();
    ?>
    <main id="conteudo" class="blog-index-page">
      <div class="blog-index-wrap">
        <a class="article-back" href="<?= evo_h(evo_url('')) ?>">← Voltar ao início</a>
        <div class="eyebrow dark"><span class="eyebrow-line"></span>IDEIAS E CONHECIMENTO</div>
        <h1>Blog da <em>EVO</em></h1>
        <p class="blog-index-lead">Conteúdos sobre prótese dentária, fluxo digital, materiais e a parceria entre consultório e laboratório.</p>
        <?php if (!$posts): ?>
          <p class="blog-empty">Novos conteúdos serão publicados em breve.</p>
        <?php else: ?>
          <div class="article-grid blog-index-grid">
            <?php foreach ($posts as $p):
                $href = evo_url('blog/' . rawurlencode($p['slug']));
                $img  = evo_safe_asset($p['image']);
            ?>
              <article class="article-card">
                <a class="article-image" href="<?= evo_h($href) ?>" aria-label="Ler: <?= evo_h($p['title']) ?>" tabindex="-1">
                  <img src="<?= evo_h($img) ?>" alt="<?= evo_h($p['title']) ?>" loading="lazy" width="400" height="200" />
                  <span class="article-arrow" aria-hidden="true">↗</span>
                </a>
                <div class="article-meta">
                  <span><?= evo_h($p['category']) ?></span>
                  <time<?= $p['iso'] ? ' datetime="' . evo_h($p['iso']) . '"' : '' ?>><?= evo_h($p['date']) ?> · <?= evo_read_minutes($p) ?> min</time>
                </div>
                <h3><a class="article-title" href="<?= evo_h($href) ?>"><?= evo_h($p['title']) ?></a></h3>
                <p><?= evo_h($p['summary']) ?></p>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </main>
    <?php
    $main = (string)ob_get_clean();
    evo_render_page([
        'title'       => 'Blog — EVO Soluções Protéticas',
        'description' => 'Artigos sobre prótese dentária, fluxo digital, materiais protéticos e parceria entre consultório e laboratório.',
        'canonical'   => $canonical,
        'active_nav'  => 'Blog',
        'json_ld'     => $jsonLd,
    ], $main);
    exit;
}

// Artigo individual /blog/{slug}
$idx = null;
foreach ($posts as $i => $p) {
    if ($p['slug'] === $rawSlug) {
        $idx = $i;
        break;
    }
}

if ($idx === null) {
    ob_start();
    ?>
    <main id="conteudo" class="article-page">
      <div class="article-wrap">
        <a class="article-back" href="<?= evo_h(evo_url('blog')) ?>">← Ver todos os artigos</a>
        <h1>Artigo não encontrado</h1>
        <p class="article-lead">O endereço pode ter mudado ou o artigo ainda não foi publicado. Confira os conteúdos mais recentes no blog da EVO.</p>
        <a class="button button-light form-submit article-404-btn" href="<?= evo_h(evo_url('blog')) ?>">Ir para o blog</a>
      </div>
    </main>
    <?php
    evo_render_page([
        'title'       => 'Artigo não encontrado — EVO Soluções Protéticas',
        'description' => 'O artigo procurado não foi encontrado.',
        'canonical'   => evo_abs_url('blog'),
        'robots'      => 'noindex, follow',
        'active_nav'  => 'Blog',
        'status'      => 404,
    ], (string)ob_get_clean());
    exit;
}

$post = $posts[$idx];
$prev = $idx > 0 ? $posts[$idx - 1] : null;
$next = $idx + 1 < count($posts) ? $posts[$idx + 1] : null;
$canonical = evo_abs_url('blog/' . rawurlencode($post['slug']));
$coverAbs = evo_safe_abs_asset($post['image']);
$coverSrc = evo_safe_asset($post['image']);
$shareWa  = 'https://wa.me/?text=' . rawurlencode($post['title'] . ' ' . $canonical);
$readMin  = evo_read_minutes($post);

$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BlogPosting',
            'headline' => $post['title'],
            'description' => $post['summary'],
            'image' => [$coverAbs],
            'articleSection' => $post['category'],
            'inLanguage' => 'pt-BR',
            'datePublished' => $post['iso'] ?: null,
            'dateModified' => $post['iso'] ?: null,
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonical],
            'author' => ['@type' => 'Organization', 'name' => 'EVO Soluções Protéticas'],
            'publisher' => [
                '@type' => 'DentalLaboratory',
                'name' => 'EVO Soluções Protéticas',
                'logo' => ['@type' => 'ImageObject', 'url' => evo_abs_url('images/logo-evo-escura.png')],
            ],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => evo_abs_url('')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => evo_abs_url('blog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $canonical],
            ],
        ],
    ],
];
// Remove campos nulos para JSON-LD limpo
$jsonLd['@graph'][0] = array_filter($jsonLd['@graph'][0], fn($v) => $v !== null);

ob_start();
?>
    <main id="conteudo" class="article-page">
      <article class="article-wrap">
        <a class="article-back" href="<?= evo_h(evo_url('blog')) ?>">← Voltar ao blog</a>
        <div class="article-meta">
          <span><?= evo_h($post['category']) ?></span>
          <time<?= $post['iso'] ? ' datetime="' . evo_h($post['iso']) . '"' : '' ?>><?= evo_h($post['date']) ?> · <?= $readMin ?> min de leitura</time>
        </div>
        <h1><?= evo_h($post['title']) ?></h1>
        <p class="article-lead"><?= evo_h($post['summary']) ?></p>
        <img class="article-cover" src="<?= evo_h($coverSrc) ?>" alt="<?= evo_h($post['title']) ?>" />
        <div class="article-body">
<?php foreach ($post['content'] as $block):
    if (is_array($block) && !empty($block['image'])):
        $bImg = evo_safe_asset((string)$block['image']);
        $bAlt = (string)($block['alt'] ?? '');
        $bCap = (string)($block['caption'] ?? '');
?>
          <figure class="article-figure">
            <img src="<?= evo_h($bImg) ?>" alt="<?= evo_h($bAlt) ?>" loading="lazy" />
            <?php if ($bCap !== ''): ?><figcaption><?= evo_h($bCap) ?></figcaption><?php endif; ?>
          </figure>
<?php
    else:
        $text = is_string($block) ? $block : (string)($block['text'] ?? '');
        if (str_starts_with($text, '## ')): ?>
          <h2><?= evo_h(substr($text, 3)) ?></h2>
        <?php elseif (str_starts_with($text, '> ')): ?>
          <blockquote><?= evo_h(substr($text, 2)) ?></blockquote>
        <?php else: ?>
          <p><?= evo_h($text) ?></p>
        <?php endif;
    endif;
endforeach; ?>
        </div>
        <div class="article-share">
          <span>COMPARTILHAR</span>
          <a href="<?= evo_h($shareWa) ?>" target="_blank" rel="noreferrer">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            WhatsApp
          </a>
          <button type="button" data-copy-url="<?= evo_h($canonical) ?>">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            Copiar link
          </button>
        </div>
        <div class="article-cta">
          <strong>Quer conversar sobre o seu caso?</strong>
          <a class="under-link" href="<?= evo_h(evo_url('') . '#contato') ?>">Fale com a equipe EVO →</a>
        </div>
        <nav class="article-pager" aria-label="Outros artigos">
          <?php if ($prev): ?>
            <a href="<?= evo_h(evo_url('blog/' . rawurlencode($prev['slug']))) ?>"><small>← ANTERIOR</small><span><?= evo_h($prev['title']) ?></span></a>
          <?php else: ?>
            <span></span>
          <?php endif; ?>
          <?php if ($next): ?>
            <a class="is-next" href="<?= evo_h(evo_url('blog/' . rawurlencode($next['slug']))) ?>"><small>PRÓXIMO →</small><span><?= evo_h($next['title']) ?></span></a>
          <?php else: ?>
            <span></span>
          <?php endif; ?>
        </nav>
      </article>
    </main>
<?php
evo_render_page([
    'title'        => $post['title'] . ' — EVO Soluções Protéticas',
    'description'  => $post['summary'],
    'canonical'    => $canonical,
    'og_type'      => 'article',
    'og_image'     => $coverAbs,
    'og_image_alt' => $post['title'],
    'active_nav'   => 'Blog',
    'article_meta' => ['published' => $post['iso'], 'section' => $post['category']],
    'json_ld'      => $jsonLd,
], (string)ob_get_clean());
