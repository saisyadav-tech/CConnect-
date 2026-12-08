<?php
$pageTitle = "CivicConnect | Your Area, Your Voice";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Report local problems, track complaints and help improve your neighbourhood with CivicConnect.">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php" aria-label="CivicConnect home">
      <span class="brand-mark">C</span><span>Civic<span class="brand-blue">Connect</span></span>
    </a>
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <nav class="main-nav" id="mainNav">
      <a class="active" href="index.php">Home</a>
      <a href="#how-it-works">How it works</a>
      <a href="#issues">Explore issues</a>
      <a href="contact.php">Contact</a>
    </nav>
    <div class="nav-actions">
      <a class="login-link" href="auth/login.php">Log in</a>
      <a class="btn btn-primary btn-small" href="auth/register.php">Join CivicConnect</a>
    </div>
  </div>
</header>

<main>
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow"><span class="eyebrow-dot"></span> A better neighbourhood starts with you</span>
        <h1>Your area.<br><span>Your voice.</span> Real change.</h1>
        <p class="hero-text">Report local problems, share honest feedback and follow the progress. Together, we can make our neighbourhoods cleaner, safer and better for everyone.</p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="auth/register.php">Report a problem <span aria-hidden="true">→</span></a>
          <a class="btn btn-outline" href="#how-it-works">See how it works</a>
        </div>
        <div class="trust-row">
          <div class="avatar-stack" aria-hidden="true"><span>R</span><span>A</span><span>S</span></div>
          <p><strong>Community-powered</strong><br><small>Every report helps your area improve.</small></p>
        </div>
      </div>
      <div class="hero-visual">
        <div class="visual-glow"></div>
        <div class="city-card">
          <div class="city-top"><span class="live-dot"></span> COMMUNITY IMPACT <span class="city-menu">•••</span></div>
          <div class="city-title">Let's improve our streets</div>
          <div class="mini-map">
            <div class="map-road road-one"></div><div class="map-road road-two"></div>
            <div class="map-block block-one"></div><div class="map-block block-two"></div>
            <div class="map-block block-three"></div><div class="map-block block-four"></div>
            <span class="map-pin pin-one">●</span><span class="map-pin pin-two">●</span><span class="map-pin pin-three">●</span>
          </div>
          <div class="issue-preview">
            <div class="issue-icon amber">☀</div><div class="issue-info"><strong>Street light repair</strong><small>Reported in Green Park</small></div><span class="status status-progress">In progress</span>
          </div>
          <div class="issue-preview">
            <div class="issue-icon blue">⌁</div><div class="issue-info"><strong>Road pothole</strong><small>Reported in Lake Road</small></div><span class="status status-open">Submitted</span>
          </div>
          <div class="impact-strip"><div><strong>One voice</strong><small>can start change</small></div><span class="impact-arrow">↗</span></div>
        </div>
        <div class="floating-note"><span class="check-circle">✓</span><div><strong>Your report matters</strong><small>Keep your community informed</small></div></div>
      </div>
    </div>
  </section>

  <section class="stats-section">
    <div class="container stats-grid">
      <div><strong>01</strong><span>Report local issues</span></div>
      <div><strong>02</strong><span>Track progress</span></div>
      <div><strong>03</strong><span>Share community feedback</span></div>
      <div><strong>04</strong><span>Build better neighbourhoods</span></div>
    </div>
  </section>

  <section class="section" id="issues">
    <div class="container">
      <div class="section-heading">
        <span class="eyebrow">WHAT CAN YOU REPORT?</span>
        <h2>Small issues deserve <span>attention.</span></h2>
        <p>Help bring everyday neighbourhood problems to the attention of the people responsible for addressing them.</p>
      </div>
      <div class="issue-grid">
        <article class="category-card"><div class="category-icon icon-yellow">☼</div><h3>Street lights</h3><p>Broken lights and dark streets that need attention.</p><a href="auth/login.php">Report an issue <span>→</span></a></article>
        <article class="category-card"><div class="category-icon icon-orange">▰</div><h3>Roads & potholes</h3><p>Damaged roads, potholes and unsafe surfaces.</p><a href="auth/login.php">Report an issue <span>→</span></a></article>
        <article class="category-card"><div class="category-icon icon-green">♻</div><h3>Garbage & cleaning</h3><p>Uncollected waste and public cleanliness concerns.</p><a href="auth/login.php">Report an issue <span>→</span></a></article>
        <article class="category-card"><div class="category-icon icon-blue">≈</div><h3>Water & drainage</h3><p>Water leaks, supply problems and blocked drains.</p><a href="auth/login.php">Report an issue <span>→</span></a></article>
        <article class="category-card"><div class="category-icon icon-purple">⚑</div><h3>Road safety</h3><p>Missing signs, damaged speed breakers and hazards.</p><a href="auth/login.php">Report an issue <span>→</span></a></article>
        <article class="category-card"><div class="category-icon icon-pink">♡</div><h3>Public spaces</h3><p>Issues in parks, footpaths and shared spaces.</p><a href="auth/login.php">Report an issue <span>→</span></a></article>
      </div>
    </div>
  </section>

  <section class="how-section" id="how-it-works">
    <div class="container how-grid">
      <div class="how-copy"><span class="eyebrow">SIMPLE. TRANSPARENT. COMMUNITY-LED.</span><h2>Making your voice <span>count</span> is easy.</h2><p>From the first report to the latest update, CivicConnect helps citizens stay informed and involved.</p><a class="btn btn-primary" href="auth/register.php">Get started <span>→</span></a></div>
      <div class="steps">
        <div class="step"><span class="step-number">1</span><div><h3>Create your account</h3><p>Join with your basic details and choose your locality.</p></div></div>
        <div class="step"><span class="step-number">2</span><div><h3>Report or review an issue</h3><p>Describe the problem, add its location and upload a photo if useful.</p></div></div>
        <div class="step"><span class="step-number">3</span><div><h3>Follow the progress</h3><p>Use your complaint reference to see status updates and responses.</p></div></div>
      </div>
    </div>
  </section>

  <section class="cta-section">
    <div class="container cta-box"><div><span class="eyebrow">YOUR COMMUNITY NEEDS YOUR VOICE</span><h2>See a problem? Help make it better.</h2><p>Be part of a community that cares about where it lives.</p></div><a class="btn btn-white" href="auth/register.php">Join CivicConnect <span>→</span></a></div>
  </section>
</main>

<footer class="site-footer" id="contact">
  <div class="container footer-main">
    <div><a class="brand footer-brand" href="index.php"><span class="brand-mark">C</span><span>Civic<span class="brand-blue">Connect</span></span></a><p>A community platform for reporting local issues and sharing feedback to help create better neighbourhoods.</p></div>
    <div class="footer-links"><strong>Explore</strong><a href="#how-it-works">How it works</a><a href="#issues">Report categories</a><a href="contact.php">Contact</a></div>
    <div class="footer-links"><strong>Account</strong><a href="auth/login.php">Citizen login</a><a href="auth/register.php">Create account</a><a href="admin/login.php">Admin login</a></div>
  </div>
  <div class="container footer-bottom"><span>© <?= date("Y") ?> CivicConnect. All rights reserved.</span><span>Built for better communities.</span></div>
</footer>
<script src="assets/js/script.js"></script>
</body>
</html>
