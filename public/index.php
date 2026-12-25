<?php

declare(strict_types=1);

$config = require __DIR__ . '/../app/config.php';
$pages = require __DIR__ . '/../app/pages.php';

require_once __DIR__ . '/../app/visit-counter.php';

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function pageUrl(string $page): string
{
    if ($page === 'home') {
        return 'index.php';
    }

    return 'index.php?page=' . rawurlencode($page);
}

$currentPage = isset($_GET['page']) ? (string) $_GET['page'] : 'home';
$isNotFound = !array_key_exists($currentPage, $pages);

if ($isNotFound) {
    http_response_code(404);
    $currentPage = 'home';
}

$page = $pages[$currentPage];

$siteName = (string) $config['site']['name'];
$shortName = (string) $config['site']['short_name'];
$displayVersion = h((string) $config['site']['display_version']);
$siteBrand = (string) $config['site']['brand'];
$siteTagline = (string) $config['site']['tagline'];
$siteDomain = (string) $config['site']['domain'];
$publicIp = (string) $config['site']['public_ip'];
$environment = (string) $config['site']['environment'];

$pageTitle = (string) ($page['seo_title'] ?? ($currentPage === 'home'
    ? 'KUZAI - THE LOCAL AI'
    : (string) $page['title'] . ' - ' . $siteName));

$metaDescription = (string) ($page['meta_description']
    ?? 'KUZAI AI - a self-hosted local artificial intelligence project by Kusanagi8200.');

$baseUrl = rtrim($siteDomain, '/');
$canonicalUrl = $currentPage === 'home'
    ? $baseUrl . '/'
    : $baseUrl . '/index.php?page=' . rawurlencode($currentPage);

$githubUrl = (string) $config['repository']['url'];
$githubLabel = (string) $config['repository']['label'];
$socialLinks = is_array($config['social_links']) ? $config['social_links'] : [];

$websiteId = $baseUrl . '/#website';
$developerId = $baseUrl . '/#developer';
$softwareId = $baseUrl . '/#software';

$seoGraph = [
    [
        '@type' => 'WebSite',
        '@id' => $websiteId,
        'url' => $baseUrl . '/',
        'name' => 'KUZAI AI',
        'description' => 'Official website of KUZAI AI, a self-hosted local AI project developed by Kusanagi8200 within THE KUZ NETWORK.',
        'inLanguage' => (string) $config['site']['language'],
        'creator' => ['@id' => $developerId],
    ],
    [
        '@type' => 'Person',
        '@id' => $developerId,
        'name' => 'Kusanagi8200',
        'url' => 'https://github.com/Kusanagi8200',
        'sameAs' => [
            'https://github.com/Kusanagi8200',
            'https://www.linkedin.com/in/nathanael-d-851075341/',
        ],
    ],
    [
        '@type' => 'WebPage',
        '@id' => $canonicalUrl . '#webpage',
        'url' => $canonicalUrl,
        'name' => $pageTitle,
        'description' => $metaDescription,
        'inLanguage' => (string) $config['site']['language'],
        'isPartOf' => ['@id' => $websiteId],
        'author' => ['@id' => $developerId],
    ],
];

if ($currentPage === 'home') {
    $seoGraph[2]['about'] = ['@id' => $softwareId];
    $seoGraph[] = [
        '@type' => 'SoftwareSourceCode',
        '@id' => $softwareId,
        'name' => 'KUZAI AI',
        'url' => $baseUrl . '/',
        'description' => 'A self-hosted local artificial intelligence control layer with local inference, file analysis, web search, TTS, and Git-RAG.',
        'codeRepository' => 'https://github.com/Kusanagi8200/KUZAI-CHAT',
        'creator' => ['@id' => $developerId],
    ];
}

$seoJsonLd = json_encode(
    ['@context' => 'https://schema.org', '@graph' => $seoGraph],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);

$visitCount = incrementVisitCounter(
    __DIR__ . '/../var/visits.sqlite'
);

$visitCountDisplay = $visitCount !== null
    ? str_pad((string) $visitCount, 4, '0', STR_PAD_LEFT)
    : '------';

?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="<?= h((string) $metaDescription) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="application-name" content="<?= h($siteName) ?>">
    <meta name="theme-color" content="#000000">
    <?php if ($isNotFound): ?>
    <meta name="robots" content="noindex,follow">
    <?php else: ?>
    <link rel="canonical" href="<?= h($canonicalUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="KUZAI AI">
    <meta property="og:title" content="<?= h($pageTitle) ?>">
    <meta property="og:description" content="<?= h($metaDescription) ?>">
    <meta property="og:url" content="<?= h($canonicalUrl) ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= h($pageTitle) ?>">
    <meta name="twitter:description" content="<?= h($metaDescription) ?>">
    <?php if ($seoJsonLd !== false): ?>
    <script type="application/ld+json"><?= $seoJsonLd ?></script>
    <?php endif; ?>
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/style.css?v=148">
</head>
<body class="page-<?= h($currentPage) ?><?= in_array($currentPage, ['application-demo', 'mini-kuzai', 'kuzcoin'], true) ? ' page-kuz-network' : '' ?>">
    <div class="site-shell">
        <header class="site-header" aria-label="Main header">
            <a class="brand-mark" href="<?= h(pageUrl('home')) ?>" aria-label="Back to home">
                <img
                    class="brand-mark__logo"
                    src="assets/img/kuz_network_logo_transparent.png"
                    alt="KUZ Network logo"
                    width="112"
                    height="112"
                >
            </a>

            <div class="header-title-block" aria-label="Project title">
                <h1 class="header-title-block__title">KUZAI - THE LOCAL AI</h1>
                <p class="header-title-block__meta">A KUZ NETWORK SOLUTION - <?= $displayVersion ?></p>
            </div>

            <div class="site-header__right-spacer" aria-hidden="true"></div>
        </header>

        <main class="site-main">
            <?php if ($currentPage === 'home'): ?>
                <section class="hero" aria-labelledby="heroTitle">
                    <div class="hero__inner">
<div class="hero__statement hero__statement--single">
                            <p class="hero__statement-single hero__statement-dynamic">LOCAL AI IS NOT JUST ABOUT RUNNING A MODEL / IT IS ABOUT OWNING THE FULL STACK</p>
                        </div>

                        <section class="hero__evolution-panel" aria-label="KUZAI AI project overview">
                            <p class="hero__evolution-line">
                                KUZAI AI IS A PRIVATE, SELF-HOSTED CONTROL LAYER FOR LOCAL ARTIFICIAL INTELLIGENCE
                            </p>

                            <p class="hero__evolution-line">
                                LOCAL CHAT / FILE ANALYSIS / WEB SEARCH / LOCAL TTS / CUSTOM SYSTEM PROMPT / CUSTOM LLM PROFILES / GIT-RAG
                            </p>

                            <p class="hero__evolution-line">
                                OPENAI-COMPATIBLE LOCAL INFERENCE THROUGH EXTENSA WITH QWEN4-35B-A3B, NVFP4 AND DFLASH2
                            </p>

                            <p class="hero__evolution-line">
                                PROMPTS, FILES, REPOSITORIES, SEARCH CONTEXT, VOICE OUTPUT, AND RUNTIME SERVICES REMAIN UNDER LOCAL CONTROL
                            </p>

                            <p class="hero__evolution-line">
                                THE STACK IS OPEN, AUDITABLE, REPRODUCIBLE, AND BUILT FROM REPLACEABLE COMPONENTS
                            </p>

                            <p class="hero__evolution-line">
                                DEVELOPED BY KUSANAGI8200 WITHIN THE KUZ NETWORK / OFFICIAL WEBSITE: HTTPS://KUZAI.ORG
                            </p>
                        </section>

                        <nav class="home-nav" aria-label="Primary navigation">
                            <a class="home-nav__item home-nav__item--direct" href="<?= h(pageUrl('kuz-network')) ?>">
                                <span>KUZAI / WHITE PAPER</span>
                            </a>

                            <a class="home-nav__item home-nav__item--direct" href="<?= h(pageUrl('mini-kuzai')) ?>">
                                <span>MINI-KUZAI / LLM FROM SCRATCH</span>
                            </a>

                            <a class="home-nav__item home-nav__item--direct" href="<?= h(pageUrl('application-demo')) ?>">
                                <span>KUZAI / APP DEMO</span>
                            </a>

                            <a class="home-nav__item home-nav__item--direct" href="<?= h(pageUrl('kuzcoin')) ?>">
                                <span>KUZCOIN / CRYPTO-LAB</span>
                            </a>

                            <div class="home-nav__group home-nav__group--capabilities">
                                <div class="home-nav__links-row">
                                    <span class="home-nav__links-label">KUZAI / FUNCTIONALITIES</span>

                                    <button
                                        class="home-nav__plus"
                                        type="button"
                                        data-home-toggle
                                        aria-expanded="false"
                                        aria-controls="homeCapabilitiesSubmenu"
                                    >
                                        +
                                    </button>
                                </div>

                                <div
                                    class="home-nav__submenu home-nav__submenu--capabilities"
                                    id="homeCapabilitiesSubmenu"
                                    hidden
                                >
                                    <span class="home-nav__subitem home-nav__subitem--static">LOCAL CHAT / PRIVATE CONVERSATIONS WITH LOCAL MODELS</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">LOCAL INFERENCE / RUN AI MODELS WITHOUT CLOUD DEPENDENCY</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">FILE ANALYSIS / ANALYZE CODE, LOGS, DATA, AND DOCUMENTS LOCALLY</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">WEB SEARCH / ADD LIVE WEB CONTEXT THROUGH LOCAL SEARXNG</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">LOCAL TTS / TURN AI RESPONSES INTO A PRIVATE SYNTHETIC VOICE</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">CUSTOM SYSTEM PROMPT / DEFINE THE MODEL ROLE, RULES, AND TONE</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">CUSTOM LLM PROFILES / SAVE AND ACTIVATE PURPOSE-BUILT AI BEHAVIORS</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">GIT-RAG / EXPLORE REPOSITORIES WITH PROJECT-AWARE CONTEXT</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">LOCAL STORAGE / KEEP FILES, SETTINGS, AND DATA ON YOUR MACHINE</span>
                                    <span class="home-nav__subitem home-nav__subitem--static">RUNTIME CONTROL / MANAGE MODELS AND SERVICES FROM ONE INTERFACE</span>
                                </div>
                            </div>


                            <div class="home-nav__group">
                                <div class="home-nav__links-row">
                                    <span class="home-nav__links-label">THE KUZ NETWORK PROJECT / REPOSITORY</span>

                                    <button
                                        class="home-nav__plus"
                                        type="button"
                                        data-home-toggle
                                        aria-label="Toggle KUZ Network repositories"
                                        aria-expanded="false"
                                        aria-controls="homeRepositoriesSubmenu"
                                    >
                                        +
                                    </button>
                                </div>

                                <div class="home-nav__submenu" id="homeRepositoriesSubmenu" hidden>
                                    <a class="home-nav__subitem" href="https://github.com/Kusanagi8200" target="_blank" rel="noopener noreferrer">THE KUZ NETWORK GIT-LAB</a>
                                    <a class="home-nav__subitem" href="https://github.com/Kusanagi8200/KUZAI.ORG-VS2" target="_blank" rel="noopener noreferrer">KUZAI.ORG WEB SITE</a>
                                    <a class="home-nav__subitem" href="https://github.com/Kusanagi8200/KUZAI-CHAT" target="_blank" rel="noopener noreferrer">KUZAI APPLICATION</a>
                                    <a class="home-nav__subitem" href="https://github.com/Kusanagi8200/Mini-Kuzai" target="_blank" rel="noopener noreferrer">MINI-KUZAI LLM</a>
                                </div>
                            </div>

                            <div class="home-nav__group">
                                <div class="home-nav__links-row">
                                    <span class="home-nav__links-label">LINKS</span>

                                    <button
                                        class="home-nav__plus"
                                        type="button"
                                        id="homeLinksToggle"
                                        data-home-toggle
                                        aria-expanded="false"
                                        aria-controls="homeLinksSubmenu"
                                    >
                                        +
                                    </button>
                                </div>

                                <div class="home-nav__submenu" id="homeLinksSubmenu" hidden>
                                    <?php foreach ($socialLinks as $link): ?>
                                        <?php
                                            $label = isset($link['label']) ? (string) $link['label'] : '';
                                            $url = isset($link['url']) ? (string) $link['url'] : '#';

                                            if (strcasecmp($label, 'LinkedIn') !== 0) {
                                                continue;
                                            }
                                        ?>

                                        <a
                                            class="home-nav__subitem"
                                            href="<?= h($url) ?>"
                                            <?= $url !== '#' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                                        >
                                            <?= h($label) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="home-nav__group">
                                <div class="home-nav__links-row">
                                    <span class="home-nav__links-label">KONTAKT</span>

                                    <button
                                        class="home-nav__plus"
                                        type="button"
                                        data-home-toggle
                                        aria-expanded="false"
                                        aria-controls="homeContactSubmenu"
                                    >
                                        +
                                    </button>
                                </div>

                                <div class="home-nav__submenu" id="homeContactSubmenu" hidden>
                                    <a class="home-nav__subitem" href="mailto:admin@kuzai.org">
                                        ADMIN@KUZAI.ORG
                                    </a>
                                </div>
                            </div>
                        </nav>                        </nav>
                    </div>
                </section>
            <?php else: ?>
                <section class="content-page" aria-labelledby="pageTitle">
                    <?php $pageKicker = trim((string) ($page['kicker'] ?? $siteBrand)); ?>
                    <?php if ($pageKicker !== ''): ?>
                    <p class="content-page__kicker">
                        <?= h($pageKicker) ?>
                    </p>
                    <?php endif; ?>

                    <h1 class="content-page__title" id="pageTitle">
                        <?= h((string) $page['title']) ?>
                    </h1>

                    <?php if (
                        !empty($page['application_demo'])
                        && is_array($page['application_demo'])
                    ): ?>
                        <?php
                            $applicationDemo = $page['application_demo'];
                        ?>

                        <article class="application-demo-preview">
                            <div class="application-demo-preview__text">
                                <?php foreach ((array) ($applicationDemo['presentation'] ?? []) as $paragraph): ?>
                                    <p class="application-demo-preview__paragraph"><?= h((string) $paragraph) ?></p>
                                <?php endforeach; ?>
                            </div>

                            <a
                                class="application-demo-preview__link"
                                href="/demo/"
                            >
                                <span>
                                    <?= h((string) ($applicationDemo['link_label'] ?? 'GO TO KUZAI APPLICATION DEMO')) ?>
                                </span>

                                <small>
                                    <?= h((string) ($applicationDemo['link_status'] ?? 'AVAILABLE')) ?>
                                </small>
                            </a>
                        </article>

                    <?php elseif (!empty($page['whitepaper']) && is_array($page['whitepaper'])): ?>
                        <?php
                            $whitepaper = $page['whitepaper'];

                            $whitepaperSections = is_array($whitepaper['sections'] ?? null)
                                ? $whitepaper['sections']
                                : [];
                        ?>

                        <article class="white-paper">
                            <?php if (!empty($whitepaper['intro'])): ?>
                                <p class="white-paper__lead">
                                    <?= h((string) $whitepaper['intro']) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($whitepaper['meta']) && is_array($whitepaper['meta'])): ?>
                                <dl class="white-paper__meta-grid">
                                    <?php foreach ($whitepaper['meta'] as $meta): ?>
                                        <?php if (!is_array($meta)): ?>
                                            <?php continue; ?>
                                        <?php endif; ?>

                                        <div class="white-paper__meta-item">
                                            <dt>
                                                <?= h((string) ($meta['label'] ?? '')) ?>
                                            </dt>

                                            <dd>
                                                <?= h((string) ($meta['value'] ?? '')) ?>
                                            </dd>
                                        </div>
                                    <?php endforeach; ?>
                                </dl>
                            <?php endif; ?>

                            <?php if ($whitepaperSections): ?>
                                <nav class="white-paper__toc" id="whitePaperContents" aria-label="White paper contents">
                                    <p class="white-paper__toc-title">0. CONTENTS</p>

                                    <div class="white-paper__toc-grid">
                                        <?php foreach ($whitepaperSections as $section): ?>
                                            <?php
                                                if (!is_array($section)) {
                                                    continue;
                                                }

                                                $sectionId = (string) ($section['id'] ?? '');
                                                $sectionTitle = (string) ($section['title'] ?? '');

                                                if ($sectionId === '' || $sectionTitle === '') {
                                                    continue;
                                                }
                                            ?>

                                            <a href="#<?= h($sectionId) ?>">
                                                <?= h($sectionTitle) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </nav>
                            <?php endif; ?>

                            <div class="white-paper__sections">
                                <?php foreach ($whitepaperSections as $section): ?>
                                    <?php
                                        if (!is_array($section)) {
                                            continue;
                                        }

                                        $sectionId = (string) ($section['id'] ?? '');
                                        $sectionTitle = (string) ($section['title'] ?? '');
                                    ?>

                                    <section
                                        class="white-paper__section"
                                        <?php if ($sectionId !== ''): ?>
                                            id="<?= h($sectionId) ?>"
                                        <?php endif; ?>
                                    >
                                        <?php if ($sectionTitle !== ''): ?>
                                            <h2 class="white-paper__section-title">
                                                <span><?= h($sectionTitle) ?></span>

                                                <a
                                                    class="white-paper__section-back"
                                                    href="#whitePaperContents"
                                                    aria-label="Back to contents"
                                                    title="Back to contents"
                                                >
                                                    ↑
                                                </a>
                                            </h2>
                                        <?php endif; ?>

                                        <?php if (!empty($section['paragraphs']) && is_array($section['paragraphs'])): ?>
                                            <?php foreach ($section['paragraphs'] as $paragraph): ?>
                                                <p><?= h((string) $paragraph) ?></p>
                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                        <?php if (!empty($section['quote'])): ?>
                                            <blockquote class="white-paper__quote">
                                                <?= h((string) $section['quote']) ?>
                                            </blockquote>
                                        <?php endif; ?>

                                        <?php if (!empty($section['features']) && is_array($section['features'])): ?>
                                            <div class="white-paper__feature-grid">
                                                <?php foreach ($section['features'] as $feature): ?>
                                                    <?php if (!is_array($feature)): ?>
                                                        <?php continue; ?>
                                                    <?php endif; ?>

                                                    <article class="white-paper__feature">
                                                        <h3>
                                                            <?= h((string) ($feature['title'] ?? '')) ?>
                                                        </h3>

                                                        <p>
                                                            <?= h((string) ($feature['text'] ?? '')) ?>
                                                        </p>
                                                    </article>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($section['items']) && is_array($section['items'])): ?>
                                            <ul class="white-paper__list">
                                                <?php foreach ($section['items'] as $item): ?>
                                                    <li><?= h((string) $item) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>

                                        <?php if (($section['id'] ?? '') === 'architecture'): ?>
                                            <div
                                                class="architecture-text-flow"
                                                aria-label="KUZAI local AI system flow"
                                            >
                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        MAIN REQUEST FLOW
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        USER / BROWSER
                                                        <span aria-hidden="true">→</span>
                                                        KUZAI WEB INTERFACE
                                                        <span aria-hidden="true">→</span>
                                                        APACHE2 / PHP API
                                                        <span aria-hidden="true">→</span>
                                                        REQUEST CONTEXT ASSEMBLY
                                                        <span aria-hidden="true">→</span>
                                                        LOCAL EXTENSA / QWEN4 INFERENCE
                                                        <span aria-hidden="true">→</span>
                                                        TEXT RESPONSE
                                                        <span aria-hidden="true">→</span>
                                                        BROWSER DISPLAY / OPTIONAL LOCAL TTS
                                                    </p>
                                                </div>

                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        OPTIONAL CONTEXT SOURCES
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        CUSTOM LLM PROFILE
                                                        <span aria-hidden="true">/</span>
                                                        FILE UPLOAD CONTEXT
                                                        <span aria-hidden="true">/</span>
                                                        SEARXNG WEB SEARCH CONTEXT
                                                        <span aria-hidden="true">/</span>
                                                        GIT-RAG REPOSITORY CONTEXT
                                                    </p>

                                                    <p class="architecture-text-flow__note">
                                                        OPTIONAL CONTEXT IS ADDED ONLY WHEN THE
                                                        CORRESPONDING MODULE IS ENABLED OR SELECTED.
                                                    </p>
                                                </div>

                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        LOCAL SUPPORTING SERVICES
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        EXTENSA / QWEN4 — PRIVATE LOCAL API
                                                        <span aria-hidden="true">/</span>
                                                        SEARXNG — 127.0.0.1:8888
                                                        <span aria-hidden="true">/</span>
                                                        GIT-RAG — 127.0.0.1:8890
                                                        <span aria-hidden="true">/</span>
                                                        PIPER TTS WITH ESPEAK FALLBACK
                                                    </p>
                                                </div>
                                            </div>
                                        <?php elseif (($section['id'] ?? '') === 'web-search'): ?>
                                            <div
                                                class="architecture-text-flow web-search-text-flow"
                                                aria-label="KUZAI web search and source context flow"
                                            >
                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        WEB SEARCH REQUEST FLOW
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        USER QUERY
                                                        <span aria-hidden="true">→</span>
                                                        KUZAI WEB SEARCH API
                                                        <span aria-hidden="true">→</span>
                                                        LOCAL SEARXNG INSTANCE
                                                        <span aria-hidden="true">→</span>
                                                        RESULT FILTERING AND SOURCE EXTRACTION
                                                        <span aria-hidden="true">→</span>
                                                        OPTIONAL WEB CONTEXT
                                                    </p>
                                                </div>

                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        SEARCH MODE
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        WEB OFF
                                                        <span aria-hidden="true">—</span>
                                                        LOCAL MODEL KNOWLEDGE AND LOCAL CONTEXT ONLY
                                                        <span aria-hidden="true">/</span>
                                                        WEB ON
                                                        <span aria-hidden="true">—</span>
                                                        AUTOMATIC SEARCH BEFORE FINAL GENERATION
                                                    </p>

                                                    <p class="architecture-text-flow__note">
                                                        WEB SEARCH IS OPTIONAL AND IS USED ONLY WHEN
                                                        THE WEB MODE IS ENABLED.
                                                    </p>
                                                </div>

                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        FINAL GENERATION
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        LOCAL CONTEXT
                                                        <span aria-hidden="true">+</span>
                                                        OPTIONAL WEB CONTEXT
                                                        <span aria-hidden="true">→</span>
                                                        LOCAL EXTENSA / QWEN4 INFERENCE
                                                        <span aria-hidden="true">→</span>
                                                        TEXT RESPONSE WITH SOURCE URLS
                                                    </p>

                                                    <p class="architecture-text-flow__note">
                                                        SEARCH RESULTS MAY COME FROM EXTERNAL ENGINES,
                                                        BUT FINAL ANSWER GENERATION REMAINS LOCAL.
                                                    </p>
                                                </div>
                                            </div>
                                        <?php elseif (($section['id'] ?? '') === 'data-flow'): ?>
                                            <div
                                                class="architecture-text-flow data-flow-text-flow"
                                                aria-label="KUZAI complete request data flow"
                                            >
                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        REQUEST CONTEXT
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        BASE SYSTEM PROMPT
                                                        <span aria-hidden="true">+</span>
                                                        ACTIVE CUSTOM PROFILE
                                                        <span aria-hidden="true">+</span>
                                                        CONVERSATION HISTORY
                                                        <span aria-hidden="true">+</span>
                                                        USER PROMPT
                                                    </p>

                                                    <p class="architecture-text-flow__note">
                                                        THESE ELEMENTS FORM THE STANDARD CONTEXT OF
                                                        EACH LOCAL GENERATION REQUEST.
                                                    </p>
                                                </div>

                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        OPTIONAL CONTEXT
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        UPLOADED FILE CONTEXT
                                                        <span aria-hidden="true">/</span>
                                                        WEB SEARCH CONTEXT
                                                        <span aria-hidden="true">/</span>
                                                        GIT-RAG REPOSITORY CONTEXT
                                                    </p>

                                                    <p class="architecture-text-flow__note">
                                                        EACH OPTIONAL SOURCE IS ADDED ONLY WHEN IT IS
                                                        SELECTED, AVAILABLE, AND RELEVANT.
                                                    </p>
                                                </div>

                                                <div class="architecture-text-flow__group">
                                                    <p class="architecture-text-flow__title">
                                                        FINAL RESPONSE FLOW
                                                    </p>

                                                    <p class="architecture-text-flow__line">
                                                        ASSEMBLED REQUEST CONTEXT
                                                        <span aria-hidden="true">→</span>
                                                        LOCAL EXTENSA / QWEN4 INFERENCE
                                                        <span aria-hidden="true">→</span>
                                                        TEXT RESPONSE
                                                        <span aria-hidden="true">→</span>
                                                        BROWSER DISPLAY
                                                        <span aria-hidden="true">/</span>
                                                        OPTIONAL LOCAL TTS
                                                    </p>

                                                    <p class="architecture-text-flow__note">
                                                        FINAL MODEL INFERENCE AND RESPONSE GENERATION
                                                        REMAIN LOCAL.
                                                    </p>
                                                </div>
                                            </div>
                                        <?php elseif (($section['id'] ?? '') === 'deployment'): ?>
                                            <?php
                                            $deploymentRows = [];

                                            $deploymentLines = preg_split(
                                                '/\R/',
                                                trim((string) ($section['code'] ?? ''))
                                            );

                                            if (is_array($deploymentLines)) {
                                                foreach ($deploymentLines as $deploymentLine) {
                                                    $deploymentLine = trim($deploymentLine);

                                                    if ($deploymentLine === '') {
                                                        continue;
                                                    }

                                                    $deploymentParts = preg_split(
                                                        '/\s{2,}/',
                                                        $deploymentLine,
                                                        2
                                                    );

                                                    if (
                                                        !is_array($deploymentParts)
                                                        || count($deploymentParts) !== 2
                                                    ) {
                                                        continue;
                                                    }

                                                    $deploymentRows[] = [
                                                        'label' => trim($deploymentParts[0]),
                                                        'value' => trim($deploymentParts[1]),
                                                    ];
                                                }
                                            }
                                            ?>

                                            <?php if ($deploymentRows): ?>
                                                <dl class="deployment-stack-grid">
                                                    <?php foreach ($deploymentRows as $deploymentRow): ?>
                                                        <div class="deployment-stack-item">
                                                            <dt><?= h($deploymentRow['label']) ?></dt>
                                                            <dd><?= h($deploymentRow['value']) ?></dd>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </dl>
                                            <?php endif; ?>
                                        <?php elseif (!empty($section['code'])): ?>
                                            <pre class="white-paper__diagram"><?= h((string) $section['code']) ?></pre>
                                        <?php endif; ?>
                                    </section>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php else: ?>
                        <?php $pageBody = trim((string) ($page['body'] ?? '')); ?>

                        <?php if ($pageBody !== ''): ?>
                            <p class="content-page__body">
                                <?= h($pageBody) ?>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if (!empty($page['link'])): ?>
                        <a
                            class="button button-secondary"
                            href="<?= h((string) $page['link']) ?>"
                        >
                            <?= h((string) ($page['link_label'] ?? $page['link'])) ?>
                        </a>
                    <?php endif; ?>

                    <a class="button button-secondary" href="<?= h(pageUrl('home')) ?>">
                        BACK HOME
                    </a>
                </section>
            <?php endif; ?>
        </main>

        <footer class="site-footer site-footer--dynamic" aria-label="KUZ Network footer">
        <div class="site-footer__inner">
            <p class="site-footer__text">THE KUZ NETWORK - @2026 / BUILD LOCAL / KEEP CONTROL / OWN THE STACK / VIEWS <?= h($visitCountDisplay) ?></p>
        </div>
    </footer>
    </div>

    <div class="menu-modal" id="mainMenuModal" role="dialog" aria-modal="true" aria-label="Main menu" aria-hidden="true">
        <div class="menu-modal__panel">
            <div class="menu-modal__top">
                <a class="menu-brand" href="<?= h(pageUrl('home')) ?>" aria-label="Back to home">
                    <img
                        class="menu-brand__logo"
                        src="assets/img/kuz_network_logo_transparent.png"
                        alt="KUZ Network logo"
                        width="112"
                        height="112"
                    >

                    <span class="menu-brand__copy">
                        <span class="menu-brand__title">KUZAI</span>
                        <span class="menu-brand__main">A KUZ NETWORK SOLUTION - <?= $displayVersion ?></span>
                        <span class="menu-brand__sub">/ OFFICIAL PROJECT WEBSITE /</span>
                    </span>
                </a>

                <button class="menu-close" type="button" id="menuClose">
                    CLOSE
                </button>
            </div>

            <nav class="modal-nav" aria-label="Modal navigation">
                <a class="modal-nav__item" href="<?= h(pageUrl('kuz-network')) ?>">
                    KUZAI AI / WHITE PAPER
                </a>

                <a class="modal-nav__item" href="<?= h(pageUrl('application-demo')) ?>">
                    APPLICATION DEMO
                </a>

                <a class="modal-nav__item" href="<?= h(pageUrl('kuzcoin')) ?>">
                    KUZCOIN / CRYPTO-LAB
                </a>

                <a class="modal-nav__item" href="<?= h(pageUrl('mini-kuzai')) ?>">
                    MINI-KUZAI / LLM FROM SCRATCH
                </a>

                <a class="modal-nav__item" href="<?= h($githubUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= h($githubLabel) ?>
                </a>
<div class="modal-nav__group">
                    <div class="modal-nav__links-row">
                        <span class="modal-nav__links-label">LINKS</span>

                        <button class="modal-nav__plus" type="button" id="linksToggle" aria-expanded="false" aria-controls="linksSubmenu">
                            +
                        </button>
                    </div>

                    <div class="modal-nav__submenu" id="linksSubmenu" hidden>
                        <?php foreach ($socialLinks as $link): ?>
                            <?php
                                $label = isset($link['label']) ? (string) $link['label'] : '';
                                $url = isset($link['url']) ? (string) $link['url'] : '#';

                                if ($label === '') {
                                    continue;
                                }
                            ?>
                            <a class="modal-nav__subitem" href="<?= h($url) ?>" <?= $url !== '#' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                                <?= h($label) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <script src="assets/js/menu.js?v=76"></script>
</body>
</html>
