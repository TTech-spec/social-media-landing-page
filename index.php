<?php
// relab — Influencer Short Video Agency (first UI draft)
$img = fn($id, $w = 600) => "https://images.unsplash.com/photo-$id?auto=format&fit=crop&w=$w&q=80";

$nav = ['About', 'Services', 'Case Studies', 'Blog'];

$influencers = [
  ['Jack Daniels', '180K Followers', 'ig', 'https://randomuser.me/api/portraits/men/32.jpg'],
  ['Leo Carter', '200K Subscribers', 'yt', 'https://randomuser.me/api/portraits/men/45.jpg'],
  ['Mason Reed', '168K Followers', 'tt', 'https://randomuser.me/api/portraits/men/67.jpg'],
];

$creatorsCollage = [
  ['travel', '1507525428034-b723cf961d3e', 'c1'],
  ['beauty', '1506794778202-cad84cf45f1d', 'c2'],
  ['technology', '1529156069898-49953e39b3ac', 'c3'],
  ['lifestyle', '1500648767791-00dcc994a43e', 'c4'],
];

$services = [
  ['Short-Form Video Production', ['TikTok', 'YouTube'], 'Create engaging vertical videos tailored for today\'s fastest-growing platforms. From creative direction to final delivery, we produce content that captures attention and drives results.', 'orange', '+320 Followers', '1539571696357-5a69c17a67c6'],
  ['Creator Partnerships', ['TikTok', 'Instagram'], 'We connect your brand with carefully selected creators whose audience, style, and voice align with your campaign objectives.', 'lime', '120+ Creators', '1517841905240-472988babdf9'],
  ['Creator-Led Content', ['UGC', 'Reels'], 'Authentic, creator-made videos that feel native to the feed and earn trust with your audience.', 'cloud', '', '1494790108377-be9c29b29330'],
  ['Campaign Strategy', ['Strategy', 'Analytics'], 'Data-backed campaign planning that turns briefs into measurable growth across every short-form channel.', 'violet', '4.8x ROI', '1507003211169-0a1dd7228f2d'],
];

$steps = ['Strategy & Discovery', 'Creator Matching', 'Production', 'Launch & Optimize'];

$brands = ['≋ Stripe', '◐ Oval', 'ʬ Wave', '◉ Orbit', '▲ Peak', '✦ Nova'];

$community = ['1500648767791-00dcc994a43e', '1506794778202-cad84cf45f1d', '1534528741775-53994a69daeb', '1531123897727-8f129e1688ce', '1507003211169-0a1dd7228f2d'];

$plans = [
  ['Basic Campaign', '$2,500', '/month', ['3 creator videos', '1 platform', 'Basic creator matching', 'Monthly report', 'Email support'], false],
  ['Growth Campaign', '$5,000', '/month', ['8 creator videos', '3 platforms', 'Premium creator matching', 'Campaign strategy', 'Bi-weekly reporting'], true],
  ['Custom Campaign', 'Custom', '', ['Unlimited videos', 'All platforms', 'Dedicated team', 'Full-funnel strategy', '24/7 support'], false],
];

$testimonials = [
  ['Relab completely changed how we approach influencer marketing. The content felt authentic and the numbers spoke for themselves.', 'Sarah Kim', 'CMO, Glowly', 44],
  ['We saw a 3x lift in engagement in the first month. Their creator network is unmatched.', 'David Chen', 'Founder, Brewly', 22],
  ['From strategy to delivery, everything was seamless. Our TikTok presence exploded.', 'Emma Rossi', 'Head of Growth, Lumo', 65],
  ['The campaign generated over 2M organic views. Best agency partnership we\'ve had.', 'Marcus Lee', 'Brand Lead, Kinfolk', 12],
  ['They understand short-form like nobody else. Every video felt native to the platform.', 'Priya Shah', 'Marketing Director, Veda', 68],
  ['Clear reporting, fast turnaround and creators who actually care about the product.', 'Tom Walker', 'CEO, Stackd', 52],
];

$posts = [
  ['How To Hook Viewers In The First 3 Seconds', '1502602898657-3e91760cbb34'],
  ['Choosing The Right KPIs For Your Next Creator Campaign', '1556228578-8c89e6adf883'],
];

function icon($p) {
  $icons = [
    'ig' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
    'yt' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8zM9.7 15.1V8.9l5.8 3.1z"/></svg>',
    'tt' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-1.8-2.5V9.7a5.7 5.7 0 1 0 4.9 5.7V9a7.4 7.4 0 0 0 4.3 1.4V7.3a4.3 4.3 0 0 1-3.2-1.5z"/></svg>',
    'arrow' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17 17 7M8 7h9v9"/></svg>',
    'user' => '<svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0z"/></svg>',
  ];
  return $icons[$p] ?? '';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>relab — Influencer Short Video Agency</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="topbar"><span class="spark">⚡</span> <b>150+ VERIFIED CREATORS</b> &nbsp;READY FOR YOUR NEXT CAMPAIGN <span class="spark">⚡</span></div>

<div class="page">
  <header class="nav">
    <a class="logo" href="#">relab</a>
    <nav><?php foreach ($nav as $n): ?><a href="#"><?= $n ?></a><?php endforeach; ?></nav>
    <a class="btn-pill" href="#">Schedule a Call <span class="circ"><?= icon('arrow') ?></span></a>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div class="blobs" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
    <h1>
      <span class="emoji">👋</span>Influencer<br>
      Short Video<span class="emoji sm">💫</span>
      <small class="est">● Est in 2023<br>&nbsp;&nbsp;Based in Montreal</small>
    </h1>
    <div class="agency-wrap">
      <span class="agency">AGENCY</span>
      <span class="trusted">💫 <span>Trusted by<br><b>80+ Influencers</b></span></span>
    </div>
    <p class="lead">We connect brands with high-performing creators to produce short-form content that drives awareness, engagement, and measurable growth.</p>
  </section>

  <!-- STATS CARD -->
  <section class="stats" data-reveal>
    <div class="portrait">
      <div class="ring"></div>
      <img src="<?= $img('1531427186611-ecfd6d936c79', 500) ?>" alt="Creator">
      <canvas class="torus t-a" data-tilt="1.1"></canvas><canvas class="torus t-b" data-tilt="0.3"></canvas>
      <span class="cool">💗 Cool!</span>
    </div>
    <div class="stats-top">
      <div>
        <div class="big"><b>80+</b><span>Creators to help brands scale through authentic short-form content.</span></div>
        <span class="tag">Performance Driven</span>
      </div>
      <div class="right">
        <div class="socials"><span class="s ig"><?= icon('ig') ?></span><span class="s tt"><?= icon('tt') ?></span><span class="s yt"><?= icon('yt') ?></span></div>
        <span class="tag">Multi-Platform Reach</span>
      </div>
    </div>
    <div class="influencers">
      <?php foreach ($influencers as $i => [$name, $meta, $p, $av]): ?>
      <div class="inf <?= $i === 0 ? 'active' : '' ?>">
        <img src="<?= $av ?>" alt="<?= $name ?>">
        <div><b><?= $name ?></b><small><?= icon('user') ?> <?= $meta ?></small></div>
        <span class="pi"><?= icon($p) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- CREATORS FOR EVERY BRAND -->
  <section class="brands-hero" data-reveal>
    <div class="blobs light" aria-hidden="true"><i></i><i></i><i></i></div>
    <?php foreach ($creatorsCollage as [$label, $id, $cls]): ?>
      <figure class="col <?= $cls ?>"><img src="<?= $img($id, 400) ?>" alt=""><figcaption><?= $label ?></figcaption></figure>
    <?php endforeach; ?>
    <h2>Creators<br>For Every Brand</h2>
  </section>

  <!-- SERVICES -->
  <section class="services" data-reveal>
    <span class="tag dot">Our Services</span>
    <div class="sec-head">
      <h2>Creator Solutions</h2>
      <div class="arrows"><button class="btn-ghost" data-dir="-1">← Prev</button><button class="btn-ghost" data-dir="1">Next →</button></div>
    </div>
    <div class="slider" id="slider">
      <?php foreach ($services as [$title, $tags, $desc, $color, $badge, $id]): ?>
      <article class="svc">
        <div class="svc-text">
          <div class="chips"><?php foreach ($tags as $t): ?><span><?= $t ?></span><?php endforeach; ?></div>
          <h3><?= $title ?></h3>
          <p><?= $desc ?></p>
          <a class="btn-pill sm" href="#">Start a Project <span class="circ"><?= icon('arrow') ?></span></a>
        </div>
        <div class="svc-media <?= $color ?>">
          <?php if ($color === 'cloud'): ?>
            <div class="tagcloud"><?php foreach (['UGC Videos', 'Brand Content', 'Product Reviews', 'Influencer Ads', 'Reels', 'Unboxing'] as $t): ?><span><?= $t ?></span><?php endforeach; ?></div>
          <?php else: ?>
            <img src="<?= $img($id, 400) ?>" alt="">
            <span class="badge"><?= $badge ?></span>
            <canvas class="torus t-svc" data-tilt="0.6"></canvas>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- PROCESS -->
  <section class="process" data-reveal>
    <div class="proc-text">
      <span class="tag dark">Our Process</span>
      <h2>How We Turn<br>Ideas Into<br>Results</h2>
      <p>A proven four-step framework that takes your brand from first brief to viral-ready short-form content.</p>
      <div class="steps"><?php foreach ($steps as $k => $s): ?><span class="<?= $k === 0 ? 'on' : '' ?>">0<?= $k + 1 ?></span><?php endforeach; ?></div>
    </div>
    <div class="proc-cards">
      <div class="pc back"></div><div class="pc mid"></div>
      <div class="pc front">
        <b>Strategy &amp; Discovery</b>
        <small>We dig into your audience, goals and competitors to shape a winning creative brief.</small>
        <img src="<?= $img('1574258495973-f010dfbb5371', 500) ?>" alt="">
      </div>
    </div>
  </section>

  <!-- TRUSTED BRANDS -->
  <section class="trusted-brands" data-reveal>
    <div class="tb-head">
      <h2>120+<br><span>Trusted Brands</span></h2>
      <a class="btn-pill sm" href="#">Schedule a Call <span class="circ"><?= icon('arrow') ?></span></a>
    </div>
    <div class="logos"><?php foreach ($brands as $b): ?><div><?= $b ?></div><?php endforeach; ?></div>
    <div class="quote">
      <p>“From our very first campaign, relab delivered authentic content that our audience genuinely loved.”</p>
      <div class="who"><img src="https://randomuser.me/api/portraits/men/41.jpg" alt=""><span><b>Alex Martin</b><small>Founder, Orbit</small></span></div>
    </div>
  </section>

  <!-- CTA BAND -->
  <section class="cta-band" data-reveal>
    <div class="blobs light" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
    <span class="mini-logo">relab</span>
    <h2>Ready To Grow<br>With Short Videos?</h2>
    <a class="btn-pill sm" href="#">Schedule a Call <span class="circ"><?= icon('arrow') ?></span></a>
  </section>

  <!-- COMMUNITY -->
  <section class="community" data-reveal>
    <h2>Creator<br>Community</h2>
    <div class="ghost">listen(+)</div>
    <div class="comm-row">
      <?php foreach ($community as $k => $id): ?>
        <img class="cm cm<?= $k ?>" src="<?= $img($id, 300) ?>" alt="">
      <?php endforeach; ?>
    </div>
    <p class="muted">A growing network of 150+ verified creators across lifestyle, beauty, tech, travel and more — ready to tell your story.</p>
  </section>

  <!-- PRICING -->
  <section class="pricing" data-reveal>
    <span class="tag">Pricing Plans</span>
    <h2>Find The Right<br>Campaign</h2>
    <div class="plans">
      <?php foreach ($plans as [$name, $price, $per, $feats, $hot]): ?>
      <div class="plan <?= $hot ? 'hot' : '' ?>">
        <div class="ph"><span><?= $name ?></span><?php if ($hot): ?><em>Popular</em><?php endif; ?></div>
        <div class="price"><?= $price ?><small><?= $per ?></small></div>
        <b class="wi">What's included</b>
        <ul><?php foreach ($feats as $f): ?><li><?= $f ?></li><?php endforeach; ?></ul>
        <a class="btn-dark" href="#">Get Started <span class="circ"><?= icon('arrow') ?></span></a>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="testimonials" data-reveal>
    <div class="toggle"><span>Results</span><label class="sw"><input type="checkbox" checked><i></i></label><span>Stories</span></div>
    <h2>Trusted By Brands That Want<br>More Than Views</h2>
    <div class="t-grid">
      <?php foreach ($testimonials as [$q, $n, $r, $av]): ?>
      <div class="t-card">
        <p>“<?= $q ?>”</p>
        <div class="who"><img src="https://randomuser.me/api/portraits/<?= $av % 2 ? 'men' : 'women' ?>/<?= $av ?>.jpg" alt=""><span><b><?= $n ?></b><small><?= $r ?></small></span></div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- BLOG -->
  <section class="blog" data-reveal>
    <div class="blog-left">
      <span class="tag">Blog</span>
      <h2>Insights From<br>The Creator<br>Economy</h2>
      <a class="btn-pill sm" href="#">View All Posts <span class="circ"><?= icon('arrow') ?></span></a>
    </div>
    <div class="posts">
      <?php foreach ($posts as [$t, $id]): ?>
      <a class="post" href="#"><div><span class="tag">Creator Marketing</span><h4><?= $t ?></h4></div><img src="<?= $img($id, 400) ?>" alt=""></a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="final" data-reveal>
    <div class="final-text">
      <h2>Ready To<br>Launch Next<br>Campaign?</h2>
      <p>Let's build short-form content your audience can't scroll past.</p>
      <a class="btn-pill sm light" href="#">Schedule a Call <span class="circ"><?= icon('arrow') ?></span></a>
    </div>
    <img src="<?= $img('1529156069898-49953e39b3ac', 900) ?>" alt="">
  </section>

  <footer class="foot"><span class="logo">relab</span><span>© <?= date('Y') ?> relab. All rights reserved.</span></footer>
</div>

<script src="assets/vendor/three.min.js"></script>
<script src="assets/vendor/motion.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
