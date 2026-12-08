<?php
require_once __DIR__ . '/../includes/microcms.php';

$microcmsData = microcms_fetch_articles();
$columnArticles = $microcmsData['contents'];

$columnCategories = [];
foreach ($columnArticles as $columnArticle) {
    foreach (microcms_norm_categories($columnArticle['category'] ?? null) as $cat) {
        if (!in_array($cat, $columnCategories, true)) {
            $columnCategories[] = $cat;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>コラム｜鍼灸サロンAcus｜広島県福山市</title>
  <meta name="description" content="鍼灸サロンAcusのコラム。首こり・頭痛、美容鍼、鍼灸についての情報など、お役立ち情報をお届けします。広島県福山市の鍼灸サロン。">
  <link rel="icon" type="image/png" href="../img/favicon.png">
  <link rel="apple-touch-icon" href="../img/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500&family=Noto+Serif+JP:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/common.css">
  <style>
    .col-filter {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 52px;
    }
    .col-filter-btn {
      padding: 8px 22px;
      font-size: 12px;
      font-weight: 400;
      letter-spacing: .12em;
      color: var(--sub);
      background: transparent;
      border: 1px solid rgba(107,101,96,.35);
      border-radius: 2px;
      cursor: pointer;
      transition: all .2s;
      font-family: 'Noto Sans JP', sans-serif;
    }
    .col-filter-btn:hover {
      color: var(--dark);
      border-color: var(--dark);
    }
    .col-filter-btn.active {
      color: #fff;
      background: var(--dark);
      border-color: var(--dark);
    }

    .col-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 48px 32px;
    }
    @media (max-width: 900px) {
      .col-grid { grid-template-columns: repeat(2, 1fr); gap: 36px 20px; }
    }
    @media (max-width: 560px) {
      .col-grid { grid-template-columns: 1fr; gap: 32px; }
    }

    .col-card {
      text-decoration: none;
      color: inherit;
      display: block;
      overflow: hidden;
    }
    .col-card-thumb {
      width: 100%;
      height: 220px;
      object-fit: cover;
      display: block;
      margin-bottom: 16px;
      background: var(--cream);
      overflow: hidden;
    }
    .col-card-thumb-ph {
      width: 100%;
      aspect-ratio: 16 / 9;
      background: var(--cream);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }
    .col-card-thumb-ph span {
      font-size: 10px;
      letter-spacing: .3em;
      color: rgba(107,101,96,.5);
      text-transform: uppercase;
    }
    .col-card-meta {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 10px;
    }
    .col-tag {
      font-size: 10px;
      font-weight: 400;
      letter-spacing: .1em;
      color: var(--accent);
      border: 1px solid var(--accent);
      padding: 3px 10px;
      border-radius: 1px;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .col-date {
      font-size: 11px;
      letter-spacing: .08em;
      color: var(--sub);
    }
    .col-title {
      font-size: 15px;
      font-weight: 400;
      letter-spacing: .04em;
      line-height: 1.75;
      color: var(--dark);
      transition: color .2s;
    }
    .col-card:hover .col-title { color: var(--accent); }

    .col-state {
      grid-column: 1 / -1;
      text-align: center;
      padding: 80px 0;
      color: var(--sub);
      font-size: 13px;
      letter-spacing: .12em;
    }
    .col-spinner {
      display: block;
      width: 30px;
      height: 30px;
      border: 2px solid rgba(107,101,96,.2);
      border-top-color: var(--accent);
      border-radius: 50%;
      animation: spin .7s linear infinite;
      margin: 0 auto 20px;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
  </style>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-BJNHNDB2DZ"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-BJNHNDB2DZ');
  </script>
  <link rel="canonical" href="https://acus-fukuyama.com/column/">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="鍼灸サロンAcus">
  <meta property="og:locale" content="ja_JP">
  <meta property="og:title" content="コラム｜鍼灸サロンAcus｜広島県福山市">
  <meta property="og:description" content="鍼灸サロンAcusのコラム。首こり・頭痛、美容鍼、鍼灸についての情報など、お役立ち情報をお届けします。広島県福山市の鍼灸サロン。">
  <meta property="og:url" content="https://acus-fukuyama.com/column/">
  <meta property="og:image" content="https://acus-fukuyama.com/img/hero.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="コラム｜鍼灸サロンAcus｜広島県福山市">
  <meta name="twitter:description" content="鍼灸サロンAcusのコラム。首こり・頭痛、美容鍼、鍼灸についての情報など、お役立ち情報をお届けします。広島県福山市の鍼灸サロン。">
  <meta name="twitter:image" content="https://acus-fukuyama.com/img/hero.jpg">
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "HealthAndBeautyBusiness",
  "name": "鍼灸サロンAcus",
  "alternateName": "アキューズ",
  "url": "https://acus-fukuyama.com",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "春日池6-23",
    "addressLocality": "福山市",
    "addressRegion": "広島県",
    "postalCode": "721-0917",
    "addressCountry": "JP"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 34.4851,
    "longitude": 133.3625
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Wednesday","Thursday","Friday"],
      "opens": "10:00",
      "closes": "19:30"
    },
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Saturday","Sunday","PublicHolidays"],
      "opens": "10:00",
      "closes": "17:00"
    }
  ],
  "priceRange": "¥¥",
  "image": "https://acus-fukuyama.com/img/hero.jpg",
  "sameAs": [
    "https://lin.ee/wasvy2y"
  ]
}
  </script>
</head>
<body>

<header id="hdr">
  <div class="hdr-in">
    <a href="../index.php" class="hdr-logo"><img src="../img/logo.png" alt="鍼灸サロンAcus" width="160" height="46"></a>
    <nav class="hdr-nav">
      <a href="../index.php">トップ</a>
      <a href="../menu.php">メニュー・料金</a>
      <a href="../staff.php">スタッフ</a>
      <a href="index.php" class="active">コラム</a>
      <a href="../access.php">アクセス</a>
      <a href="../faq.php">よくある質問</a>
    </nav>
    <div class="hdr-cta">
      <a href="https://lin.ee/wasvy2y" class="btn-line-h" target="_blank" rel="noopener">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.12 2 11.2c0 4.02 2.67 7.46 6.45 8.93.47.17.4.46.3.96l-.19 1.07c-.06.33-.3 1.28 1.12.7 1.43-.59 7.68-4.52 10.47-7.75A9.01 9.01 0 0 0 22 11.2C22 6.12 17.52 2 12 2z"/></svg>
        LINE
      </a>
      <a href="https://edisone.jp/salonacus/" class="btn-rsv-h" target="_blank" rel="noopener">予約する</a>
    </div>
    <button class="hdr-toggle" id="hdr-toggle" aria-label="メニューを開く" aria-expanded="false" aria-controls="drawer"><span></span><span></span><span></span></button>
  </div>
</header>
<div id="drawer">
  <nav class="drw-nav">
    <a href="../index.php" onclick="closeDrawer()">トップ</a>
    <a href="../menu.php" onclick="closeDrawer()">メニュー・料金</a>
    <a href="../staff.php" onclick="closeDrawer()">スタッフ</a>
    <a href="index.php" onclick="closeDrawer()">コラム</a>
    <a href="../access.php" onclick="closeDrawer()">アクセス</a>
    <a href="../faq.php" onclick="closeDrawer()">よくある質問</a>
  </nav>
  <div class="drw-cta">
    <a href="https://edisone.jp/salonacus/" class="drw-rsv" target="_blank" rel="noopener">オンライン予約</a>
    <a href="https://lin.ee/wasvy2y" class="drw-line" target="_blank" rel="noopener">LINE お問い合わせ</a>
  </div>
</div>

<div class="page-hero">
  <div class="wrap">
    <p style="font-size:10px;letter-spacing:.3em;color:rgba(240,235,224,.38);margin-bottom:12px;">COLUMN</p>
    <h1>コラム</h1>
    <p>鍼灸と健康についての情報をお届けします</p>
  </div>
</div>

<section class="sec">
  <div class="wrap">
    <div class="col-filter" id="js-filter" role="group" aria-label="カテゴリ絞り込み">
      <button class="col-filter-btn active" data-cat="">すべて</button>
<?php foreach ($columnCategories as $cat): ?>
      <button class="col-filter-btn" data-cat="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?></button>
<?php endforeach; ?>
    </div>
    <div class="col-grid" id="js-grid">
<?php if (!$columnArticles): ?>
      <div class="col-state">記事がありません</div>
<?php else: foreach ($columnArticles as $columnArticle):
      $artCats  = microcms_norm_categories($columnArticle['category'] ?? null);
      $artThumb = $columnArticle['thumbnail']['url'] ?? null;
      $artDate  = $columnArticle['publishedAt'] ?? '';
      $artId    = htmlspecialchars($columnArticle['id'] ?? '', ENT_QUOTES, 'UTF-8');
      $artTitle = htmlspecialchars($columnArticle['title'] ?? '', ENT_QUOTES, 'UTF-8');
?>
      <a class="col-card" href="<?= $artId ?>/" data-cat="<?= htmlspecialchars(implode(',', $artCats), ENT_QUOTES, 'UTF-8') ?>">
<?php if ($artThumb): ?>
        <img class="col-card-thumb" src="<?= htmlspecialchars($artThumb, ENT_QUOTES, 'UTF-8') ?>?w=600" alt="<?= $artTitle ?>" loading="lazy">
<?php else: ?>
        <div class="col-card-thumb-ph"><span>Column</span></div>
<?php endif; ?>
        <div class="col-card-meta">
<?php foreach ($artCats as $cat): ?>
          <span class="col-tag"><?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?></span>
<?php endforeach; ?>
<?php if ($artDate): ?>
          <span class="col-date"><?= htmlspecialchars(microcms_format_date_dot($artDate), ENT_QUOTES, 'UTF-8') ?></span>
<?php endif; ?>
        </div>
        <p class="col-title"><?= $artTitle ?></p>
      </a>
<?php endforeach; endif; ?>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="ftr-in">
      <div>
        <a href="../index.php" class="ftr-logo"><img src="../img/logo.png" alt="鍼灸サロンAcus" width="160" height="52"></a>
        <p class="ftr-addr">美容と眠りの鍼灸サロン<br>〒721-0917<br>広島県福山市春日池6-23</p>
      </div>
      <div class="ftr-cols">
        <div class="ftr-col">
          <h4>Site</h4>
          <ul>
            <li><a href="../index.php">トップ</a></li>
            <li><a href="../menu.php">メニュー・料金</a></li>
            <li><a href="../staff.php">スタッフ</a></li>
            <li><a href="index.php">コラム</a></li>
            <li><a href="../access.php">アクセス</a></li>
            <li><a href="../faq.php">よくある質問</a></li>
          </ul>
        </div>
        <div class="ftr-col">
          <h4>Reserve</h4>
          <ul>
            <li><a href="https://edisone.jp/salonacus/" target="_blank" rel="noopener">オンライン予約</a></li>
            <li><a href="https://lin.ee/wasvy2y" target="_blank" rel="noopener">LINE 公式</a></li>
          </ul>
        </div>
        <div class="ftr-col">
          <h4>SNS</h4>
          <ul>
            <li><a href="https://www.instagram.com/mari_acus/" target="_blank" rel="noopener">Instagram（鈴木）</a></li>
            <li><a href="https://www.instagram.com/kanae.harikyu/" target="_blank" rel="noopener">Instagram（佐藤）</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="ftr-btm">
      <span>&copy; 2013 鍼灸サロンAcus. All rights reserved.</span>
      <span>Fukuyama, Hiroshima</span>
    </div>
  </div>
</footer>

<button class="back-top" id="back-top" aria-label="トップへ戻る">
  <svg viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>
</button>

<script>
  /* 旧・クライアントサイドfetch処理（PHPサーバー側出力に移行したため無効化。確認後に削除予定）
  const API_KEY  = document.querySelector('meta[name="microcms-api-key"]').content;
  const ENDPOINT = 'https://acusfukuyama.microcms.io/api/v1/colum?orders=-publishedAt&limit=100';

  function normCats(cat) {
    if (!cat) return [];
    return (Array.isArray(cat) ? cat : [cat]).map(c => c.trim()).filter(Boolean);
  }
  function esc(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }
  function fmtDate(iso) {
    const d = new Date(iso);
    return `${d.getFullYear()}.${String(d.getMonth()+1).padStart(2,'0')}.${String(d.getDate()).padStart(2,'0')}`;
  }
  (async () => {
    const grid   = document.getElementById('js-grid');
    const filter = document.getElementById('js-filter');
    try {
      const res = await fetch(ENDPOINT, { headers: { 'X-MICROCMS-API-KEY': API_KEY } });
      if (!res.ok) throw new Error(res.status);
      const { contents = [] } = await res.json();

      const cats = [...new Set(contents.flatMap(a => normCats(a.category)))];
      filter.innerHTML = [
        '<button class="col-filter-btn active" data-cat="">すべて</button>',
        ...cats.map(c => `<button class="col-filter-btn" data-cat="${esc(c)}">${esc(c)}</button>`)
      ].join('');

      if (!contents.length) {
        grid.innerHTML = '<div class="col-state">記事がありません</div>';
        return;
      }
      grid.innerHTML = contents.map(a => {
        const cs  = normCats(a.category);
        const img = a.thumbnail
          ? `<img class="col-card-thumb" src="${esc(a.thumbnail.url)}?w=600" alt="${esc(a.title)}" loading="lazy">`
          : `<div class="col-card-thumb-ph"><span>Column</span></div>`;
        const tags = cs.map(c => `<span class="col-tag">${esc(c)}</span>`).join('');
        const date = a.publishedAt ? `<span class="col-date">${fmtDate(a.publishedAt)}</span>` : '';
        return `<a class="col-card" href="${esc(a.id)}/" data-cat="${esc(cs.join(','))}">
  ${img}
  <div class="col-card-meta">${tags}${date}</div>
  <p class="col-title">${esc(a.title)}</p>
</a>`;
      }).join('\n');
      setupFilter();
    } catch {
      grid.innerHTML = '<div class="col-state">記事を取得できませんでした</div>';
    }
  })();
  */

  function setupFilter() {
    document.getElementById('js-filter').addEventListener('click', e => {
      const btn = e.target.closest('.col-filter-btn');
      if (!btn) return;
      document.querySelectorAll('.col-filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.dataset.cat;
      document.querySelectorAll('#js-grid .col-card').forEach(card => {
        const cs = card.dataset.cat ? card.dataset.cat.split(',') : [];
        card.style.display = (cat === '' || cs.includes(cat)) ? '' : 'none';
      });
    });
  }
  setupFilter();

  const toggle = document.getElementById('hdr-toggle');
  const drawer = document.getElementById('drawer');
  function closeDrawer() {
    drawer.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
  }
  toggle.addEventListener('click', () => {
    const open = drawer.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
  });
  const hdr = document.getElementById('hdr');
  const bt = document.getElementById('back-top');
  window.addEventListener('scroll', () => {
    hdr.classList.toggle('scrolled', window.scrollY > 40);
    bt.classList.toggle('vis', window.scrollY > 300);
  }, { passive: true });
  bt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  const obs = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('vis'); obs.unobserve(e.target); }
  }), { threshold: .12 });
  document.querySelectorAll('.r').forEach(el => obs.observe(el));
</script>
</body>
</html>