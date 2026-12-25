<?php
session_start();
$id = $_SESSION['user_id'];
echo $id;
?> 


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CovoitGo — F1 Edition | RB19 Review & Live Animation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,500;0,700;1,500;1,700&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet" />

  <style>
    /* ============================================
       COVOITGO — F1 EDITION DESIGN SYSTEM
       ============================================ */
    :root {
      --rb-navy: #0B1020;
      --rb-navy-light: #131B36;
      --rb-card: #162040;
      --f1-red: #E10600;
      --f1-red-hover: #FF1E14;
      --rb-yellow: #FFD700;
      --text-white: #F8FAFC;
      --text-muted: #94A3B8;
      --border-color: rgba(255, 255, 255, 0.09);
      --aero-cyan: #22D3EE;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Outfit', sans-serif;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      background-color: var(--rb-navy);
      background-image:
        radial-gradient(circle at 88% 8%, rgba(225, 6, 0, 0.18) 0%, transparent 42%),
        radial-gradient(circle at 8% 85%, rgba(255, 215, 0, 0.10) 0%, transparent 38%);
      color: var(--text-white);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      background: rgba(11, 16, 32, 0.92);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 3px solid var(--f1-red);
      padding: 0.95rem 5%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      font-family: 'Chakra Petch', sans-serif;
      font-size: clamp(1.35rem, 3vw, 1.85rem);
      font-weight: 700;
      font-style: italic;
      color: #fff;
      text-decoration: none;
      text-transform: uppercase;
      letter-spacing: 1px;
      display: inline-flex;
      align-items: center;
    }
    .logo span { color: var(--rb-yellow); }
    .logo .f1-num {
      background: var(--f1-red);
      color: #fff;
      font-size: 0.72rem;
      padding: 2px 7px;
      border-radius: 3px;
      margin-left: 7px;
      font-style: normal;
      letter-spacing: 0.5px;
    }

    .nav-links {
      display: flex;
      gap: 1.25rem;
      align-items: center;
      flex-wrap: wrap;
    }
    .nav-links a {
      color: var(--text-muted);
      text-decoration: none;
      font-family: 'Chakra Petch', sans-serif;
      font-weight: 700;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      transition: color 0.2s ease;
    }
    .nav-links a:hover { color: var(--rb-yellow); }

    /* Slanted F1 Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      padding: 0.65rem 1.2rem;
      border: none;
      cursor: pointer;
      font-family: 'Chakra Petch', sans-serif;
      font-weight: 700;
      font-style: italic;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      font-size: 0.84rem;
      text-decoration: none;
      clip-path: polygon(8px 0, 100% 0, calc(100% - 8px) 100%, 0 100%);
      transition: transform 0.16s ease, background 0.2s ease, opacity 0.2s ease, box-shadow 0.2s ease;
      user-select: none;
      -webkit-tap-highlight-color: transparent;
    }
    .btn:hover { transform: translateY(-2px); }
    .btn:active { transform: translateY(0); }

    .btn-red {
      background: var(--f1-red);
      color: #fff;
    }
    .btn-red:hover, .btn-red.active {
      background: var(--f1-red-hover);
      box-shadow: 0 0 18px rgba(225, 6, 0, 0.5);
    }

    .btn-yellow {
      background: var(--rb-yellow);
      color: #0B1020;
    }
    .btn-yellow:hover, .btn-yellow.active {
      box-shadow: 0 0 18px rgba(255, 215, 0, 0.45);
    }

    .btn-dark {
      background: var(--rb-card);
      color: var(--text-white);
      border: 1px solid rgba(255, 255, 255, 0.14);
    }
    .btn-dark:hover {
      background: #1f2d59;
    }
    .btn-dark.active-aero {
      background: rgba(34, 211, 238, 0.18);
      color: var(--aero-cyan);
      box-shadow: 0 0 14px rgba(34, 211, 238, 0.35);
    }
    .btn-dark.active-sound {
      background: rgba(255, 215, 0, 0.18);
      color: var(--rb-yellow);
    }

    /* Container */
    .container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 5%;
    }

    /* Hero Section */
    .hero {
      padding: 2.5rem 5% 1.4rem;
      text-align: center;
    }
    .hero-tag {
      display: inline-block;
      background: rgba(255, 215, 0, 0.12);
      border: 1px solid var(--rb-yellow);
      color: var(--rb-yellow);
      font-family: 'Chakra Petch', sans-serif;
      font-weight: 700;
      font-style: italic;
      font-size: 0.78rem;
      padding: 0.3rem 1rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 0.9rem;
    }
    .hero h1 {
      font-family: 'Chakra Petch', sans-serif;
      font-size: clamp(1.85rem, 4.4vw, 3.3rem);
      font-style: italic;
      font-weight: 700;
      text-transform: uppercase;
      line-height: 1.08;
      margin-bottom: 0.55rem;
    }
    .hero h1 span { color: var(--f1-red); }
    .hero p {
      color: var(--text-muted);
      font-size: 1rem;
      max-width: 660px;
      margin: 0 auto;
    }

    /* ============================================
       STAGE & TELEMETRY HUD
       ============================================ */
    .stage-wrapper {
      margin: 1.2rem auto 2.5rem;
      background: var(--rb-navy-light);
      border: 1px solid var(--border-color);
      border-top: 3px solid var(--rb-yellow);
      box-shadow: 0 24px 55px rgba(0, 0, 0, 0.55);
      overflow: hidden;
    }

    /* Top Telemetry Bar */
    .hud-bar {
      display: grid;
      grid-template-columns: auto 1fr auto auto;
      align-items: center;
      gap: 1rem;
      padding: 0.75rem 1.2rem;
      background: rgba(11, 16, 32, 0.88);
      border-bottom: 1px solid var(--border-color);
    }

    .hud-speed-block {
      display: flex;
      align-items: baseline;
      gap: 0.35rem;
    }
    .hud-speed {
      font-family: 'Chakra Petch', sans-serif;
      font-size: clamp(1.7rem, 3.2vw, 2.3rem);
      font-weight: 700;
      font-style: italic;
      color: var(--text-white);
      line-height: 1;
      min-width: 3.1ch;
    }
    .hud-unit {
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.76rem;
      color: var(--rb-yellow);
      font-weight: 700;
      text-transform: uppercase;
    }

    .hud-gear {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--f1-red);
      color: #fff;
      font-family: 'Chakra Petch', sans-serif;
      font-weight: 700;
      font-style: italic;
      font-size: 1.05rem;
      padding: 0.25rem 0.65rem;
      margin-left: 0.5rem;
      clip-path: polygon(5px 0, 100% 0, calc(100% - 5px) 100%, 0 100%);
    }

    /* Steering-Wheel RPM LED Bar */
    .rpm-leds-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.25rem;
    }
    .rpm-leds {
      display: flex;
      gap: 5px;
      align-items: center;
    }
    .led {
      width: 11px;
      height: 11px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.12);
      transition: background 0.06s linear, box-shadow 0.06s linear;
    }
    .led.green { background: #22C55E; box-shadow: 0 0 8px #22C55E; }
    .led.red { background: #EF4444; box-shadow: 0 0 8px #EF4444; }
    .led.purple { background: #A855F7; box-shadow: 0 0 10px #C084FC; }
    .rpm-label {
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.68rem;
      color: var(--text-muted);
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .hud-badges {
      display: flex;
      gap: 0.45rem;
      flex-wrap: wrap;
      justify-content: flex-end;
    }
    .hud-pill {
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.75rem;
      font-weight: 700;
      padding: 0.24rem 0.65rem;
      background: var(--rb-card);
      border: 1px solid var(--border-color);
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .hud-pill.drs-open {
      background: rgba(34, 197, 94, 0.2);
      border-color: #22C55E;
      color: #4ADE80;
    }
    .hud-pill.braking {
      background: rgba(225, 6, 0, 0.25);
      border-color: var(--f1-red);
      color: #FF6B6B;
    }

    .hud-timer {
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--rb-yellow);
      text-align: right;
      min-width: 82px;
    }

    /* Canvas Container */
    .canvas-stage {
      position: relative;
      width: 100%;
      height: clamp(270px, 44vw, 430px);
      background: #070B16;
      overflow: hidden;
    }
    #rb19Canvas {
      display: block;
      width: 100%;
      height: 100%;
    }

    /* Subtle Throttle / Brake Bar Strip */
    .telemetry-strip {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 1rem;
      padding: 0.6rem 1.2rem;
      background: rgba(11, 16, 32, 0.92);
      border-top: 1px solid var(--border-color);
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.78rem;
    }
    .mini-meter {
      display: flex;
      align-items: center;
      gap: 0.55rem;
    }
    .mini-meter span {
      color: var(--text-muted);
      min-width: 68px;
      text-transform: uppercase;
      font-weight: 700;
    }
    .mini-track {
      flex: 1;
      height: 6px;
      background: rgba(255, 255, 255, 0.08);
      overflow: hidden;
    }
    .mini-fill {
      height: 100%;
      width: 0%;
      transition: width 0.08s linear;
    }
    .fill-throttle { background: #22C55E; }
    .fill-brake { background: var(--f1-red); }
    .mini-val {
      color: #fff;
      font-weight: 700;
      min-width: 34px;
      text-align: right;
    }

    /* Interactive Control Bar */
    .controls-bar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 0.8rem;
      padding: 1rem 1.2rem;
      background: var(--rb-navy-light);
      border-top: 1px solid var(--border-color);
    }
    .control-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.55rem;
    }

    .tire-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      background: var(--rb-navy);
      color: var(--text-muted);
      border: 1px solid var(--border-color);
      padding: 0.45rem 0.8rem;
      cursor: pointer;
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      transition: all 0.18s ease;
    }
    .tire-btn .dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
    }
    .tire-btn[data-compound="soft"] .dot { background: #E10600; }
    .tire-btn[data-compound="medium"] .dot { background: #FFD700; }
    .tire-btn[data-compound="hard"] .dot { background: #F8FAFC; }
    .tire-btn.active {
      color: #fff;
      border-color: var(--rb-yellow);
      background: #1B274D;
    }

    /* ============================================
       SECTIONS & CARDS
       ============================================ */
    section.block {
      margin: 0 auto 3.8rem;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.6rem;
      border-bottom: 1px solid var(--border-color);
      padding-bottom: 0.75rem;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .section-header h2 {
      font-family: 'Chakra Petch', sans-serif;
      font-style: italic;
      font-size: clamp(1.35rem, 2.8vw, 1.75rem);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .badge-count {
      background: var(--f1-red);
      color: #fff;
      font-family: 'Chakra Petch', sans-serif;
      font-weight: 700;
      padding: 0.25rem 0.85rem;
      font-size: 0.82rem;
      text-transform: uppercase;
      clip-path: polygon(6px 0, 100% 0, calc(100% - 6px) 100%, 0 100%);
    }

    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
      gap: 1.4rem;
    }

    .f1-card {
      background: var(--rb-card);
      border: 1px solid var(--border-color);
      border-top: 3px solid var(--rb-yellow);
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 1rem;
      transition: transform 0.24s ease, border-color 0.24s ease, box-shadow 0.24s ease;
    }
    .f1-card:hover {
      transform: translateY(-5px);
      border-top-color: var(--f1-red);
      box-shadow: 0 16px 32px rgba(0, 0, 0, 0.45);
    }

    .card-kicker {
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.74rem;
      font-weight: 700;
      color: var(--rb-yellow);
      letter-spacing: 1.5px;
      text-transform: uppercase;
    }
    .f1-card h3 {
      font-family: 'Chakra Petch', sans-serif;
      font-style: italic;
      font-size: 1.25rem;
      text-transform: uppercase;
      color: #fff;
    }
    .f1-card p {
      color: var(--text-muted);
      font-size: 0.93rem;
      line-height: 1.55;
    }

    /* Rating Bars */
    .rating-list {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      margin-top: auto;
      padding-top: 0.6rem;
      border-top: 1px solid var(--border-color);
    }
    .rating-item {
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
    }
    .rating-head {
      display: flex;
      justify-content: space-between;
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.8rem;
      font-weight: 700;
    }
    .rating-head span:last-child {
      color: var(--rb-yellow);
    }
    .bar-bg {
      height: 7px;
      background: var(--rb-navy);
      overflow: hidden;
    }
    .bar-fill {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, var(--f1-red), var(--rb-yellow));
      transition: width 1.1s cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* ============================================
       REVIEW / AVIS SECTION
       ============================================ */
    .review-layout {
      display: grid;
      grid-template-columns: 1fr 1.55fr;
      gap: 1.5rem;
      align-items: start;
    }

    .review-form-card {
      background: var(--rb-card);
      border: 1px solid var(--border-color);
      border-left: 4px solid var(--f1-red);
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .review-form-card h3 {
      font-family: 'Chakra Petch', sans-serif;
      font-style: italic;
      text-transform: uppercase;
      font-size: 1.2rem;
    }

    .form-field {
      display: flex;
      flex-direction: column;
      gap: 0.35rem;
    }
    .form-field label {
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.78rem;
      text-transform: uppercase;
      color: var(--text-muted);
      font-weight: 700;
    }
    .form-field input,
    .form-field textarea {
      background: var(--rb-navy);
      border: 1px solid var(--border-color);
      color: #fff;
      padding: 0.75rem 0.9rem;
      font-size: 0.93rem;
      outline: none;
      resize: vertical;
      transition: border-color 0.2s;
    }
    .form-field input:focus,
    .form-field textarea:focus {
      border-color: var(--rb-yellow);
    }

    .star-picker {
      display: flex;
      gap: 0.35rem;
      align-items: center;
    }
    .star-btn {
      background: none;
      border: none;
      font-size: 1.65rem;
      line-height: 1;
      cursor: pointer;
      color: rgba(255, 255, 255, 0.2);
      transition: transform 0.15s, color 0.15s;
    }
    .star-btn.lit {
      color: var(--rb-yellow);
    }
    .star-btn:hover {
      transform: scale(1.18);
    }

    .reviews-list {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1rem;
    }
    .review-item {
      background: var(--rb-card);
      border: 1px solid var(--border-color);
      border-top: 2px solid var(--rb-yellow);
      padding: 1.25rem;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }
    .review-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.8rem;
      flex-wrap: wrap;
    }
    .reviewer {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .avatar {
      width: 38px;
      height: 38px;
      background: linear-gradient(135deg, var(--f1-red), #8C0400);
      color: #fff;
      font-family: 'Chakra Petch', sans-serif;
      font-weight: 700;
      font-size: 0.95rem;
      display: flex;
      align-items: center;
      justify-content: center;
      clip-path: polygon(6px 0, 100% 0, calc(100% - 6px) 100%, 0 100%);
      flex-shrink: 0;
    }
    .reviewer-name {
      font-weight: 700;
      font-size: 0.95rem;
    }
    .demo-tag {
      font-family: 'Chakra Petch', sans-serif;
      font-size: 0.68rem;
      color: var(--rb-yellow);
      text-transform: uppercase;
      letter-spacing: 0.6px;
    }
    .stars-display {
      color: var(--rb-yellow);
      font-size: 1rem;
      letter-spacing: 2px;
    }
    .review-text {
      color: #CBD5E1;
      font-size: 0.92rem;
      line-height: 1.5;
    }

    footer {
      text-align: center;
      padding: 1.7rem 5%;
      border-top: 1px solid var(--border-color);
      color: var(--text-muted);
      font-size: 0.85rem;
      margin-top: auto;
    }

    /* Responsive Adjustments */
    @media (max-width: 900px) {
      .review-layout {
        grid-template-columns: 1fr;
      }
      .hud-bar {
        grid-template-columns: 1fr 1fr;
      }
      .rpm-leds-wrap {
        grid-column: 1 / -1;
        order: -1;
      }
      .hud-timer {
        display: none;
      }
    }
    @media (max-width: 600px) {
      .navbar {
        flex-direction: column;
        gap: 0.7rem;
      }
      .telemetry-strip {
        grid-template-columns: 1fr;
        gap: 0.45rem;
      }
      .controls-bar {
        justify-content: center;
      }
      .control-group {
        justify-content: center;
      }
    }
  </style>
</head>
<body>

  <!-- Sticky Glassmorphic Navbar -->
  <nav class="navbar">
    <a href="#stage" class="logo">Covoit<span>Go</span><span class="f1-num">#1</span></a>
    <div class="nav-links">
      <a href="#stage">Live Animation</a>
      <a href="#review">RB19 Review</a>
      <a href="#avis">Avis</a>
    </div>
  </nav>

  <!-- Hero Heading -->
  <header class="hero">
    <div class="hero-tag">RB19 • #1 Max Verstappen • Live Preview</div>
    <h1>Max Verstappen au volant de la <span>RB19</span></h1>
    <p>Animation interactive 60fps de la Red Bull Racing RB19 avec télémétrie en direct, flux aérodynamique, étincelles du fond plat et espace Review / Avis.</p>
  </header>

  <main class="container">

    <!-- SECTION 1: LIVE ANIMATION STAGE -->
    <section id="stage" class="stage-wrapper" aria-label="Animation interactive RB19">
      <!-- Top Telemetry HUD -->
      <div class="hud-bar">
        <div class="hud-speed-block">
          <span class="hud-speed" id="hudSpeed">294</span>
          <span class="hud-unit">km/h</span>
          <span class="hud-gear" id="hudGear">G7</span>
        </div>

        <div class="rpm-leds-wrap">
          <div class="rpm-leds" id="rpmLeds">
            <span class="led"></span><span class="led"></span><span class="led"></span>
            <span class="led"></span><span class="led"></span><span class="led"></span>
            <span class="led"></span><span class="led"></span><span class="led"></span>
            <span class="led"></span><span class="led"></span><span class="led"></span>
          </div>
          <span class="rpm-label" id="rpmLabel">11 450 RPM</span>
        </div>

        <div class="hud-badges">
          <span class="hud-pill" id="hudDrs">DRS: CLOSED</span>
          <span class="hud-pill" id="hudTire">MEDIUM C3</span>
        </div>

        <div class="hud-timer" id="hudTimer">00:00.0</div>
      </div>

      <!-- Canvas Stage -->
      <div class="canvas-stage">
        <canvas id="rb19Canvas"></canvas>
      </div>

      <!-- Bottom Telemetry Strip -->
      <div class="telemetry-strip">
        <div class="mini-meter">
          <span>Throttle</span>
          <div class="mini-track"><div class="mini-fill fill-throttle" id="barThrottle"></div></div>
          <strong class="mini-val" id="valThrottle">92%</strong>
        </div>
        <div class="mini-meter">
          <span>Brake</span>
          <div class="mini-track"><div class="mini-fill fill-brake" id="barBrake"></div></div>
          <strong class="mini-val" id="valBrake">0%</strong>
        </div>
        <div class="mini-meter">
          <span>Distance</span>
          <div class="mini-track"><div class="mini-fill" style="background: var(--rb-yellow); width: 100%;" id="barDist"></div></div>
          <strong class="mini-val" id="valDist" style="min-width: 54px;">0.00 km</strong>
        </div>
      </div>

      <!-- Interactive Controls -->
      <div class="controls-bar">
        <div class="control-group">
          <button type="button" class="btn btn-red" id="btnDrs">⚡ DRS Boost</button>
          <button type="button" class="btn btn-yellow" id="btnBrake">🛑 Freiner / Brake</button>
        </div>

        <div class="control-group" role="group" aria-label="Sélection des pneus">
          <button type="button" class="tire-btn" data-compound="soft"><span class="dot"></span>Soft (C5)</button>
          <button type="button" class="tire-btn active" data-compound="medium"><span class="dot"></span>Medium (C3)</button>
          <button type="button" class="tire-btn" data-compound="hard"><span class="dot"></span>Hard (C1)</button>
        </div>

        <div class="control-group">
          <button type="button" class="btn btn-dark" id="btnAero">🌊 Aero Flow</button>
          <button type="button" class="btn btn-dark" id="btnSound">🔊 Son V6: OFF</button>
          <button type="button" class="btn btn-dark" id="btnPause">⏸ Pause</button>
        </div>
      </div>
    </section>

    <!-- SECTION 2: RB19 TECHNICAL REVIEW CARDS -->
    <section id="review" class="block">
      <div class="section-header">
        <h2>RB19 — Analyse & Review</h2>
        <span class="badge-count">F1 Edition</span>
      </div>

      <div class="cards-grid" id="techCards">
        <article class="f1-card">
          <div class="card-kicker">01 • Châssis & Flux</div>
          <h3>Aérodynamique & Effet de sol</h3>
          <p>Les pontons sculptés avec undercut profond guident l'air proprement vers le diffuseur arrière. L'ensemble génère un appui constant tout en réduisant fortement la traînée dès l'ouverture du volet DRS.</p>
          <div class="rating-list">
            <div class="rating-item">
              <div class="rating-head"><span>Appui aérodynamique</span><span>9.8 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="98%"></div></div>
            </div>
            <div class="rating-item">
              <div class="rating-head"><span>Efficacité DRS</span><span>9.9 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="99%"></div></div>
            </div>
            <div class="rating-item">
              <div class="rating-head"><span>Stabilité virages rapides</span><span>9.6 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="96%"></div></div>
            </div>
          </div>
        </article>

        <article class="f1-card">
          <div class="card-kicker">02 • Power Unit</div>
          <h3>Moteur & ERS</h3>
          <p>Le bloc Honda RBPT V6 Turbo-Hybride se distingue par une excellente motricité en sortie de virage et une gestion fluide du déploiement électrique ERS sur les longues lignes droites.</p>
          <div class="rating-list">
            <div class="rating-item">
              <div class="rating-head"><span>Déploiement ERS</span><span>9.6 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="96%"></div></div>
            </div>
            <div class="rating-item">
              <div class="rating-head"><span>Relance & motricité</span><span>9.5 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="95%"></div></div>
            </div>
            <div class="rating-item">
              <div class="rating-head"><span>Fiabilité globale</span><span>9.7 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="97%"></div></div>
            </div>
          </div>
        </article>

        <article class="f1-card">
          <div class="card-kicker">03 • Pilote #1</div>
          <h3>Pilotage Max Verstappen #1</h3>
          <p>Au volant de la RB19, Max Verstappen combine freinages tardifs ultra-précis, vitesse de passage en entrée de courbe et préservation exemplaire des gommes sur les longs relais.</p>
          <div class="rating-list">
            <div class="rating-item">
              <div class="rating-head"><span>Précision au freinage</span><span>9.9 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="99%"></div></div>
            </div>
            <div class="rating-item">
              <div class="rating-head"><span>Gestion des pneus</span><span>9.7 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="97%"></div></div>
            </div>
            <div class="rating-item">
              <div class="rating-head"><span>Régularité de rythme</span><span>9.9 / 10</span></div>
              <div class="bar-bg"><div class="bar-fill" data-width="99%"></div></div>
            </div>
          </div>
        </article>
      </div>
    </section>

    <!-- SECTION 3: INTERACTIVE REVIEW / AVIS MODULE -->
    <section id="avis" class="block">
      <div class="section-header">
        <h2>Review & Avis</h2>
        <span class="badge-count" id="reviewCount">3 Avis</span>
      </div>

      <div class="review-layout">
        <!-- Submit Form -->
        <form class="review-form-card" id="reviewForm">
          <h3>Laisser un avis</h3>

          <div class="form-field">
            <label>Note (1 à 5 étoiles)</label>
            <div class="star-picker" id="starPicker" aria-label="Choisir une note">
              <button type="button" class="star-btn lit" data-val="1">★</button>
              <button type="button" class="star-btn lit" data-val="2">★</button>
              <button type="button" class="star-btn lit" data-val="3">★</button>
              <button type="button" class="star-btn lit" data-val="4">★</button>
              <button type="button" class="star-btn lit" data-val="5">★</button>
            </div>
          </div>

          <div class="form-field">
            <label for="revName">Votre nom (optionnel)</label>
            <input type="text" id="revName" placeholder="Ex: Yassine #33" maxlength="40" />
          </div>

          <div class="form-field">
            <label for="revComment">Votre commentaire</label>
            <textarea id="revComment" rows="3" placeholder="Partagez votre avis sur la RB19 ou l'animation..." required maxlength="280"></textarea>
          </div>

          <button type="submit" class="btn btn-yellow">Publier l'avis</button>
        </form>

        <!-- Reviews List -->
         <?php
         $review = $pdo->query("SELECT * FROM reviews WHERE ")
         ?>
        <div class="reviews-list" id="reviewsList">
          <article class="review-item">
            <div class="review-top">
              <div class="reviewer">
          <article class="review-item">
            <div class="review-top">
              <div class="reviewer">
                <div class="avatar">SP</div>
                <div>
                  <div class="reviewer-name">Salma El Idrissi</div>
                  <div class="demo-tag">Exemple démo</div>
                </div>
              </div>
              <div class="stars-display" aria-label="5 étoiles">★★★★★</div>
            </div>
            <p class="review-text">J'adore l'option Aero Flow qui montre les lignes d'air autour du halo et de l'aileron arrière. L'interface est ultra fluide même sur téléphone.</p>
          </article>

          <article class="review-item">
            <div class="review-top">
              <div class="reviewer">
                <div class="avatar">RB</div>
                <div>
                  <div class="reviewer-name">Amine Tahiri</div>
                  <div class="demo-tag">Exemple démo</div>
                </div>
              </div>
              <div class="stars-display" aria-label="4 étoiles">★★★★☆</div>
             <p class="review-text">Le freinage avec les disques rouges incandescents et la lumière ERS qui clignote est super réaliste. Très belle présentation technique de la RB19.</p>
          </article>
        </div>
      </div>
    </section>

  </main>

  <footer>
    © 2026 CovoitGo — F1 Edition #1 | RB19 Animated Showcase
  </footer>

  <script>
    (() => {
      // ============================================
      // 1. CANVAS & HIGH-DPI SETUP
      // ============================================
      const canvas = document.getElementById('rb19Canvas');
      const ctx = canvas.getContext('2d');

      let cw = 1000;
      let ch = 400;

      function resizeCanvas() {
        const rect = canvas.parentElement.getBoundingClientRect();
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        cw = Math.max(300, rect.width);
        ch = Math.max(240, rect.height);
        canvas.width = Math.round(cw * dpr);
        canvas.height = Math.round(ch * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }

      window.addEventListener('resize', resizeCanvas);
      resizeCanvas();

      // ============================================
      // 2. SIMULATION STATE
      // ============================================
      const COMPOUNDS = {
        soft:   { label: 'SOFT C5',   color: '#E10600' },
        medium: { label: 'MEDIUM C3', color: '#FFD700' },
        hard:   { label: 'HARD C1',   color: '#F8FAFC' }
      };

      const state = {
        running: true,
        drsOpen: false,
        braking: false,
        aeroFlow: false,
        soundOn: false,
        compound: 'medium',
        speed: 288,         // km/h
        targetSpeed: 288,
        rpm: 11200,
        gear: 7,
        throttle: 90,
        brake: 0,
        wheelAngle: 0,
        trackOffset: 0,
        elapsed: 0,
        distanceKm: 0,
        drsFlap: 0,         // 0 closed -> 1 open
        pitch: 0,           // car dive/squat
        bumpY: 0,
        helmetJitter: 0,
        brakeGlow: 0,
        sparks: [],
        speedLines: []
      };

      // Pre-seed speed lines
      for (let i = 0; i < 28; i++) {
        state.speedLines.push({
          x: Math.random() * 1400,
          y: Math.random(),
          len: 50 + Math.random() * 120,
          alpha: 0.08 + Math.random() * 0.22,
          layer: Math.random() > 0.35 ? 1 : 0
        });
      }

      // ============================================
      // 3. OPTIONAL WEB AUDIO V6 ENGINE SYNTH
      // ============================================
      let audioCtx = null;
      let engineOsc = null;
      let engineOsc2 = null;
      let engineGain = null;

      function toggleSound() {
        state.soundOn = !state.soundOn;
        const btn = document.getElementById('btnSound');
        if (state.soundOn) {
          if (!audioCtx) {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            if (!AudioContextClass) return;
            audioCtx = new AudioContextClass();
            engineOsc = audioCtx.createOscillator();
            engineOsc2 = audioCtx.createOscillator();
            const filter = audioCtx.createBiquadFilter();
            engineGain = audioCtx.createGain();

            engineOsc.type = 'sawtooth';
            engineOsc2.type = 'triangle';
            filter.type = 'lowpass';
            filter.frequency.value = 680;
            engineGain.gain.value = 0.0;

            engineOsc.connect(filter);
            engineOsc2.connect(filter);
            filter.connect(engineGain);
            engineGain.connect(audioCtx.destination);

            engineOsc.start();
            engineOsc2.start();
          }
          if (audioCtx.state === 'suspended') audioCtx.resume();
          btn.textContent = '🔊 Son V6: ON';
          btn.classList.add('active-sound');
        } else {
          if (engineGain && audioCtx) {
            engineGain.gain.setTargetAtTime(0, audioCtx.currentTime, 0.05);
          }
          btn.textContent = '🔊 Son V6: OFF';
          btn.classList.remove('active-sound');
        }
      }

      function updateEngineAudio() {
        if (!audioCtx || !engineGain || !engineOsc || !engineOsc2) return;
        const now = audioCtx.currentTime;
        if (!state.soundOn || !state.running) {
          engineGain.gain.setTargetAtTime(0, now, 0.06);
          return;
        }
        const baseFreq = 95 + (state.rpm / 15000) * 240;
        engineOsc.frequency.setTargetAtTime(baseFreq, now, 0.04);
        engineOsc2.frequency.setTargetAtTime(baseFreq * 1.98, now, 0.04);
        const vol = 0.032 + (state.throttle / 100) * 0.025;
        engineGain.gain.setTargetAtTime(vol, now, 0.06);
      }

      // ============================================
      // 4. DOM CONTROLS & HUD REFERENCES
      // ============================================
      const hudSpeed = document.getElementById('hudSpeed');
      const hudGear = document.getElementById('hudGear');
      const hudDrs = document.getElementById('hudDrs');
      const hudTire = document.getElementById('hudTire');
      const hudTimer = document.getElementById('hudTimer');
      const rpmLabel = document.getElementById('rpmLabel');
      const ledEls = Array.from(document.querySelectorAll('#rpmLeds .led'));
      const barThrottle = document.getElementById('barThrottle');
      const valThrottle = document.getElementById('valThrottle');
      const barBrake = document.getElementById('barBrake');
      const valBrake = document.getElementById('valBrake');
      const valDist = document.getElementById('valDist');

      const btnDrs = document.getElementById('btnDrs');
      const btnBrake = document.getElementById('btnBrake');
      const btnAero = document.getElementById('btnAero');
      const btnSound = document.getElementById('btnSound');
      const btnPause = document.getElementById('btnPause');
      const tireBtns = Array.from(document.querySelectorAll('.tire-btn'));

      btnDrs.addEventListener('click', () => {
        state.drsOpen = !state.drsOpen;
        if (state.drsOpen) state.braking = false;
        btnDrs.classList.toggle('active', state.drsOpen);
        btnBrake.classList.remove('active');
      });

      btnBrake.addEventListener('click', () => {
        state.braking = !state.braking;
        if (state.braking) {
          state.drsOpen = false;
          btnDrs.classList.remove('active');
        }
        btnBrake.classList.toggle('active', state.braking);
      });

      btnAero.addEventListener('click', () => {
        state.aeroFlow = !state.aeroFlow;
        btnAero.classList.toggle('active-aero', state.aeroFlow);
      });

      btnSound.addEventListener('click', toggleSound);

      btnPause.addEventListener('click', () => {
        state.running = !state.running;
        btnPause.textContent = state.running ? '⏸ Pause' : '▶ Play';
      });

      tireBtns.forEach((b) => {
        b.addEventListener('click', () => {
          tireBtns.forEach((x) => x.classList.remove('active'));
          b.classList.add('active');
          state.compound = b.dataset.compound;
          hudTire.textContent = COMPOUNDS[state.compound].label;
        });
      });

      // ============================================
      // 5. UPDATE PHYSICS & TELEMETRY
      // ============================================
      function update(dt) {
        if (!state.running) return;

        state.elapsed += dt;
        const t = state.elapsed;

        // Target speed based on state
        if (state.braking) {
          state.targetSpeed = 128;
          state.throttle += (0 - state.throttle) * Math.min(1, dt * 8);
          state.brake += (96 - state.brake) * Math.min(1, dt * 9);
          state.brakeGlow += (1 - state.brakeGlow) * Math.min(1, dt * 6);
        } else if (state.drsOpen) {
          state.targetSpeed = 342 + Math.sin(t * 2.2) * 3;
          state.throttle += (100 - state.throttle) * Math.min(1, dt * 7);
          state.brake += (0 - state.brake) * Math.min(1, dt * 10);
          state.brakeGlow += (0 - state.brakeGlow) * Math.min(1, dt * 3);
        } else {
          state.targetSpeed = 292 + Math.sin(t * 1.1) * 8;
          state.throttle += (88 - state.throttle) * Math.min(1, dt * 5);
          state.brake += (0 - state.brake) * Math.min(1, dt * 10);
          state.brakeGlow += (0 - state.brakeGlow) * Math.min(1, dt * 3);
        }

        const accelRate = state.braking ? 3.1 : 1.7;
        state.speed += (state.targetSpeed - state.speed) * Math.min(1, dt * accelRate);
        state.distanceKm += (state.speed / 3600) * dt;

        // Gear & RPM calculation
        const gearThresholds = [0, 95, 130, 165, 200, 235, 270, 305, 360];
        let g = 1;
        for (let i = 1; i <= 8; i++) {
          if (state.speed >= gearThresholds[i - 1]) g = i;
        }
        state.gear = g;
        const low = gearThresholds[g - 1];
        const high = gearThresholds[g];
        const ratio = Math.max(0, Math.min(1, (state.speed - low) / (high - low)));
        state.rpm = Math.round(9200 + ratio * 3800 + (state.drsOpen && g === 8 ? 1100 : 0));

        // DRS flap animation
        const flapTarget = state.drsOpen ? 1 : 0;
        state.drsFlap += (flapTarget - state.drsFlap) * Math.min(1, dt * 10);

        // Suspension pitch & road bump micro-vibration
        const targetPitch = state.braking ? 0.022 : (state.drsOpen ? -0.011 : 0);
        state.pitch += (targetPitch - state.pitch) * Math.min(1, dt * 7);
        state.bumpY = (Math.sin(t * 28) * 0.7 + Math.sin(t * 47) * 0.5) * (state.speed / 300);
        state.helmetJitter = Math.sin(t * 36) * 0.9 * (state.speed / 300);

        // Scroll & wheel rotation
        const pxPerSec = (state.speed / 3.6) * 14;
        state.trackOffset += pxPerSec * dt;
        state.wheelAngle += (pxPerSec / 34) * dt;

        // Titanium skid-block sparks at high speed or on DRS
        const sparkChance = state.drsOpen ? 0.85 : (state.speed > 265 ? 0.35 : 0.05);
        if (Math.random() < sparkChance) {
          const count = state.drsOpen ? 3 : 1;
          for (let i = 0; i < count; i++) {
            state.sparks.push({
              x: -95 - Math.random() * 45,
              y: -3 - Math.random() * 4,
              vx: -(260 + Math.random() * 340) * (state.speed / 280),
              vy: -(18 + Math.random() * 80),
              life: 0.22 + Math.random() * 0.28,
              maxLife: 0.5,
              size: 1.4 + Math.random() * 2.2
            });
          }
        }

        for (let i = state.sparks.length - 1; i >= 0; i--) {
          const s = state.sparks[i];
          s.x += s.vx * dt;
          s.y += s.vy * dt;
          s.vy += 260 * dt; // gravity
          if (s.y > 2) {
            s.y = 2;
            s.vy *= -0.35;
          }
          s.life -= dt;
          if (s.life <= 0) state.sparks.splice(i, 1);
        }

        // Speed lines
        for (const l of state.speedLines) {
          l.x -= (l.layer === 1 ? 1.45 : 0.8) * pxPerSec * dt;
          if (l.x + l.len < -20) {
            l.x = cw + Math.random() * 220;
            l.y = Math.random() * 0.78;
          }
        }

        // Update Audio
        updateEngineAudio();

        // Update DOM HUD
        hudSpeed.textContent = Math.round(state.speed);
        hudGear.textContent = 'G' + state.gear;
        rpmLabel.textContent = state.rpm.toLocaleString('fr-FR') + ' RPM';

        hudDrs.textContent = state.drsOpen ? 'DRS: OPEN' : (state.braking ? 'BRAKING' : 'DRS: CLOSED');
        hudDrs.className = 'hud-pill' + (state.drsOpen ? ' drs-open' : (state.braking ? ' braking' : ''));

        const mins = Math.floor(state.elapsed / 60);
        const secs = state.elapsed % 60;
        hudTimer.textContent = `${String(mins).padStart(2, '0')}:${secs < 10 ? '0' : ''}${secs.toFixed(1)}`;

        barThrottle.style.width = `${Math.round(state.throttle)}%`;
        valThrottle.textContent = `${Math.round(state.throttle)}%`;
        barBrake.style.width = `${Math.round(state.brake)}%`;
        valBrake.textContent = `${Math.round(state.brake)}%`;
        valDist.textContent = `${state.distanceKm.toFixed(2)} km`;

        // Steering-wheel RPM LEDs
        const litCount = Math.round(((state.rpm - 8800) / 4800) * ledEls.length);
        const blink = Math.floor(state.elapsed * 16) % 2 === 0;
        ledEls.forEach((led, idx) => {
          led.className = 'led';
          if (idx < litCount) {
            if (idx < 4) led.classList.add('green');
            else if (idx < 8) led.classList.add('red');
            else if (blink || litCount < ledEls.length) led.classList.add('purple');
          }
        });
      }

      // ============================================
      // 6. DRAWING: PARALLAX NIGHT CIRCUIT
      // ============================================
      function drawCircuit(roadY) {
        // Sky gradient
        const skyGrad = ctx.createLinearGradient(0, 0, 0, roadY);
        skyGrad.addColorStop(0, '#050814');
        skyGrad.addColorStop(0.55, '#0B1228');
        skyGrad.addColorStop(1, '#162040');
        ctx.fillStyle = skyGrad;
        ctx.fillRect(0, 0, cw, roadY);

        // Distant stars / ambient night glow
        ctx.fillStyle = 'rgba(255, 215, 0, 0.06)';
        ctx.beginPath();
        ctx.ellipse(cw * 0.65, roadY - 25, cw * 0.45, 70, 0, 0, Math.PI * 2);
        ctx.fill();

        // Distant Grandstand Silhouette (slow parallax)
        const gsOffset = -(state.trackOffset * 0.1) % 340;
        ctx.fillStyle = '#0D142B';
        for (let x = gsOffset - 340; x < cw + 340; x += 340) {
          ctx.fillRect(x, roadY - 110, 260, 110);
          // Grandstand roof overhang
          ctx.fillStyle = '#182449';
          ctx.beginPath();
          ctx.moveTo(x - 16, roadY - 110);
          ctx.lineTo(x + 276, roadY - 110);
          ctx.lineTo(x + 260, roadY - 126);
          ctx.lineTo(x + 2, roadY - 126);
          ctx.closePath();
          ctx.fill();
          // Subtle crowd window lights
          ctx.fillStyle = 'rgba(255, 255, 255, 0.05)';
          for (let wy = roadY - 94; wy < roadY - 25; wy += 16) {
            ctx.fillRect(x + 14, wy, 232, 4);
          }
          ctx.fillStyle = '#0D142B';
        }

        // Floodlight Poles & Lens Streaks (medium parallax)
        const poleSpacing = 290;
        const poleOffset = -(state.trackOffset * 0.28) % poleSpacing;
        for (let x = poleOffset - poleSpacing; x < cw + poleSpacing; x += poleSpacing) {
          // Pole
          ctx.strokeStyle = '#24315A';
          ctx.lineWidth = 4;
          ctx.beginPath();
          ctx.moveTo(x, roadY - 38);
          ctx.lineTo(x + 14, roadY - 175);
          ctx.stroke();

          // Light bar
          ctx.fillStyle = '#FFFFFF';
          ctx.fillRect(x + 2, roadY - 180, 32, 6);

          // Soft light cone
          const cone = ctx.createRadialGradient(x + 18, roadY - 176, 4, x + 18, roadY - 120, 150);
          cone.addColorStop(0, 'rgba(255, 248, 210, 0.24)');
          cone.addColorStop(1, 'rgba(255, 248, 210, 0)');
          ctx.fillStyle = cone;
          ctx.beginPath();
          ctx.arc(x + 18, roadY - 140, 150, 0, Math.PI * 2);
          ctx.fill();
        }

        // Trackside Catch Fence / Barrier (faster parallax)
        ctx.fillStyle = '#131C38';
        ctx.fillRect(0, roadY - 38, cw, 38);
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.08)';
        ctx.lineWidth = 1;
        const fenceOff = -(state.trackOffset * 0.55) % 48;
        for (let x = fenceOff - 48; x < cw + 48; x += 48) {
          ctx.beginPath();
          ctx.moveTo(x, roadY - 38);
          ctx.lineTo(x, roadY);
          ctx.stroke();
        }
        // Barrier top red/yellow sponsor band
        ctx.fillStyle = '#E10600';
        ctx.fillRect(0, roadY - 22, cw, 5);
        ctx.fillStyle = '#FFD700';
        ctx.fillRect(0, roadY - 17, cw, 2);

        // Asphalt Surface
        const roadGrad = ctx.createLinearGradient(0, roadY, 0, ch);
        roadGrad.addColorStop(0, '#141926');
        roadGrad.addColorStop(0.25, '#0F131E');
        roadGrad.addColorStop(1, '#080A11');
        ctx.fillStyle = roadGrad;
        ctx.fillRect(0, roadY, cw, ch - roadY);

        // Scrolling Red & White F1 Kerbs (Top edge of road)
        const kerbW = 46;
        const kerbOff = -(state.trackOffset * 0.95) % (kerbW * 2);
        for (let x = kerbOff - kerbW * 2; x < cw + kerbW * 2; x += kerbW) {
          const idx = Math.round((x - kerbOff) / kerbW);
          ctx.fillStyle = idx % 2 === 0 ? '#E10600' : '#F1F5F9';
          ctx.beginPath();
          ctx.moveTo(x, roadY);
          ctx.lineTo(x + kerbW, roadY);
          ctx.lineTo(x + kerbW - 10, roadY + 12);
          ctx.lineTo(x - 10, roadY + 12);
          ctx.closePath();
          ctx.fill();
        }

        // Dashed Asphalt Racing Line
        const dashW = 70;
        const dashGap = 95;
        const total = dashW + dashGap;
        const dashOff = -(state.trackOffset * 1.15) % total;
        ctx.fillStyle = 'rgba(255, 255, 255, 0.22)';
        const lineY = roadY + (ch - roadY) * 0.56;
        for (let x = dashOff - total; x < cw + total; x += total) {
          ctx.fillRect(x, lineY, dashW, 3);
        }

        // Background Speed Lines
        for (const l of state.speedLines) {
          const sy = l.y * ch;
          const speedScale = Math.max(0.35, state.speed / 280);
          ctx.strokeStyle = state.drsOpen
            ? `rgba(255, 215, 0, ${l.alpha * speedScale})`
            : `rgba(248, 250, 252, ${l.alpha * speedScale})`;
          ctx.lineWidth = l.layer === 1 ? 1.8 : 1;
          ctx.beginPath();
          ctx.moveTo(l.x, sy);
          ctx.lineTo(l.x + l.len * speedScale, sy);
          ctx.stroke();
        }
      }

      // ============================================
      // 7. DRAWING: RED BULL RACING RB19 (#1)
      // ============================================
      function drawWheel(x, y, radius, tireColor) {
        ctx.save();
        ctx.translate(x, y);

        // Tire shadow glow on ground
        ctx.fillStyle = 'rgba(0,0,0,0.45)';
        ctx.beginPath();
        ctx.ellipse(0, radius + 1, radius * 1.05, 5, 0, 0, Math.PI * 2);
        ctx.fill();

        // Brake disc incandescent glow (behind wheel cover)
        if (state.brakeGlow > 0.05) {
          const glow = ctx.createRadialGradient(0, 0, radius * 0.1, 0, 0, radius * 0.65);
          glow.addColorStop(0, `rgba(255, 110, 20, ${state.brakeGlow * 0.95})`);
          glow.addColorStop(0.6, `rgba(225, 20, 0, ${state.brakeGlow * 0.65})`);
          glow.addColorStop(1, 'rgba(225, 0, 0, 0)');
          ctx.fillStyle = glow;
          ctx.beginPath();
          ctx.arc(0, 0, radius * 0.65, 0, Math.PI * 2);
          ctx.fill();
        }

        // Rubber Slick Tire
        ctx.fillStyle = '#12141A';
        ctx.beginPath();
        ctx.arc(0, 0, radius, 0, Math.PI * 2);
        ctx.fill();

        // Tire Compound Ring (Pirelli-style)
        ctx.strokeStyle = tireColor;
        ctx.lineWidth = 3.2;
        ctx.beginPath();
        ctx.arc(0, 0, radius - 5.5, 0, Math.PI * 2);
        ctx.stroke();

        // Inner Aero Wheel Cover
        ctx.fillStyle = '#0D1324';
        ctx.beginPath();
        ctx.arc(0, 0, radius * 0.62, 0, Math.PI * 2);
        ctx.fill();

        // Rotating Motion Spokes / Red Accent Stripe
        ctx.save();
        ctx.rotate(state.wheelAngle);
        const speedBlur = Math.min(1, state.speed / 300);
        for (let i = 0; i < 4; i++) {
          ctx.rotate(Math.PI / 2);
          ctx.strokeStyle = i % 2 === 0
            ? `rgba(225, 6, 0, ${0.85 - speedBlur * 0.25})`
            : `rgba(255, 255, 255, ${0.28 + speedBlur * 0.12})`;
          ctx.lineWidth = 3;
          ctx.beginPath();
          ctx.moveTo(radius * 0.18, 0);
          ctx.lineTo(radius * 0.56, 0);
          ctx.stroke();
        }
        ctx.restore();

        // Center Wheel Nut
        ctx.fillStyle = '#E10600';
        ctx.beginPath();
        ctx.arc(0, 0, 6.2, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#FFD700';
        ctx.beginPath();
        ctx.arc(0, 0, 2.5, 0, Math.PI * 2);
        ctx.fill();

        ctx.restore();
      }

      function drawAeroStreamlines() {
        if (!state.aeroFlow) return;
        const t = state.elapsed;
        const paths = [
          { y0: -18, pts: [[-260, -18], [-150, -35], [-40, -68], [55, -82], [135, -72], [225, -42]], color: '#22D3EE' },
          { y0: -32, pts: [[-260, -32], [-120, -48], [-10, -86], [70, -96], [150, -88], [235, -62]], color: '#FFD700' },
          { y0: -6,  pts: [[-260, -6],  [-170, -12], [-70, -36], [30, -52], [125, -58], [215, -24]], color: '#38BDF8' },
          { y0: -50, pts: [[-260, -50], [-80, -64], [15, -104], [110, -106], [230, -96]], color: '#22D3EE' }
        ];

        ctx.save();
        ctx.lineCap = 'round';
        paths.forEach((p, idx) => {
          // Reverse coordinates so nose points right -> flow goes right to left
          ctx.strokeStyle = p.color;
          ctx.globalAlpha = 0.65;
          ctx.lineWidth = 2;
          ctx.setLineDash([28, 18]);
          ctx.lineDashOffset = (t * 280 + idx * 19);

          ctx.beginPath();
          const rev = [...p.pts].map(([x, y]) => [-x, y]);
          ctx.moveTo(rev[0][0], rev[0][1]);
          for (let i = 1; i < rev.length; i++) {
            const xc = (rev[i - 1][0] + rev[i][0]) / 2;
            const yc = (rev[i - 1][1] + rev[i][1]) / 2;
            ctx.quadraticCurveTo(rev[i - 1][0], rev[i - 1][1], xc, yc);
          }
          const last = rev[rev.length - 1];
          ctx.lineTo(last[0], last[1]);
          ctx.stroke();
        });
        ctx.restore();
      }

      function drawRB19(cx, cy, scale) {
        const tireColor = COMPOUNDS[state.compound].color;

        ctx.save();
        ctx.translate(cx, cy + state.bumpY);
        ctx.scale(scale, scale);

        // Aero Airflow behind/around car
        drawAeroStreamlines();

        // Titanium Skid-Block Sparks (flying backwards = negative X)
        for (const s of state.sparks) {
          const alpha = Math.max(0, s.life / s.maxLife);
          ctx.strokeStyle = `rgba(255, ${180 + Math.floor(alpha * 75)}, 40, ${alpha})`;
          ctx.lineWidth = s.size;
          ctx.beginPath();
          ctx.moveTo(s.x, s.y);
          ctx.lineTo(s.x - s.vx * 0.032, s.y - s.vy * 0.02);
          ctx.stroke();
        }

        // Car Pitch transform (around center)
        ctx.save();
        ctx.rotate(state.pitch);

        // Ground-contact shadow under floor
        ctx.fillStyle = 'rgba(0, 0, 0, 0.55)';
        ctx.beginPath();
        ctx.ellipse(0, 3, 215, 9, 0, 0, Math.PI * 2);
        ctx.fill();

        // 1. Carbon Floor Edge & Diffuser
        ctx.fillStyle = '#090D16';
        ctx.beginPath();
        ctx.moveTo(-165, -2);
        ctx.lineTo(135, -2);
        ctx.lineTo(155, -8);
        ctx.lineTo(125, -14);
        ctx.lineTo(-155, -14);
        ctx.lineTo(-188, -22);
        ctx.closePath();
        ctx.fill();
        // Floor red/yellow accent edge
        ctx.strokeStyle = 'rgba(225, 6, 0, 0.65)';
        ctx.lineWidth = 1.6;
        ctx.beginPath();
        ctx.moveTo(-130, -3);
        ctx.lineTo(118, -3);
        ctx.stroke();

        // 2. Rear Wing & Swan-Neck Pylon + Animated DRS Flap
        ctx.fillStyle = '#141B2D';
        // Pylon
        ctx.beginPath();
        ctx.moveTo(-165, -36);
        ctx.lineTo(-185, -86);
        ctx.lineTo(-173, -86);
        ctx.lineTo(-154, -36);
        ctx.closePath();
        ctx.fill();
        // Rear Wing Endplate
        ctx.fillStyle = '#0D1838';
        ctx.beginPath();
        ctx.moveTo(-212, -96);
        ctx.lineTo(-168, -96);
        ctx.lineTo(-166, -40);
        ctx.lineTo(-206, -46);
        ctx.closePath();
        ctx.fill();
        ctx.strokeStyle = '#FFD700';
        ctx.lineWidth = 1.6;
        ctx.stroke();
        // Main fixed plane
        ctx.fillStyle = '#E10600';
        ctx.fillRect(-208, -74, 38, 6);
        // Animated DRS Upper Flap
        ctx.save();
        ctx.translate(-172, -88);
        ctx.rotate(state.drsFlap * 0.56); // opens upward!
        ctx.fillStyle = state.drsOpen ? '#22C55E' : '#FFD700';
        ctx.fillRect(-34, -4, 36, 7);
        ctx.restore();

        // 3. Rear ERS Rain Light (blinks under braking)
        const ersBlink = state.braking && Math.floor(state.elapsed * 18) % 2 === 0;
        ctx.fillStyle = ersBlink ? '#FF1E14' : '#7A0A06';
        ctx.fillRect(-194, -22, 6, 12);
        if (ersBlink) {
          const ersGlow = ctx.createRadialGradient(-192, -16, 2, -192, -16, 30);
          ersGlow.addColorStop(0, 'rgba(255, 30, 20, 0.9)');
          ersGlow.addColorStop(1, 'rgba(255, 30, 20, 0)');
          ctx.fillStyle = ersGlow;
          ctx.beginPath();
          ctx.arc(-192, -16, 30, 0, Math.PI * 2);
          ctx.fill();
        }

        // 4. Main Monocoque, Engine Cover & Sculpted Sidepod (Deep Matte Navy #0D1838)
        const bodyGrad = ctx.createLinearGradient(0, -88, 0, -6);
        bodyGrad.addColorStop(0, '#162657');
        bodyGrad.addColorStop(0.55, '#0D1838');
        bodyGrad.addColorStop(1, '#080F24');

        ctx.fillStyle = bodyGrad;
        ctx.beginPath();
        ctx.moveTo(-165, -24);
        ctx.lineTo(-148, -56);
        ctx.lineTo(-92, -80);     // shark fin / engine cover
        ctx.lineTo(-22, -86);     // airbox
        ctx.lineTo(-2, -74);      // behind cockpit
        ctx.lineTo(18, -54);      // cockpit rim
        ctx.lineTo(75, -46);      // front bulkhead
        ctx.lineTo(175, -22);     // nose slope
        ctx.lineTo(222, -12);     // nose tip
        ctx.lineTo(212, -6);
        ctx.lineTo(105, -14);
        ctx.lineTo(-145, -14);
        ctx.closePath();
        ctx.fill();

        // Bright Yellow Airbox & Nose Cone Tip (#FFD700)
        ctx.fillStyle = '#FFD700';
        ctx.beginPath();
        ctx.moveTo(-26, -86);
        ctx.lineTo(-4, -84);
        ctx.lineTo(-10, -71);
        ctx.lineTo(-28, -73);
        ctx.closePath();
        ctx.fill();

        ctx.beginPath();
        ctx.moveTo(184, -20);
        ctx.lineTo(222, -12);
        ctx.lineTo(212, -6);
        ctx.lineTo(182, -10);
        ctx.closePath();
        ctx.fill();

        // Sculpted Sidepod Undercut
        ctx.fillStyle = '#0A122C';
        ctx.beginPath();
        ctx.moveTo(64, -40);
        ctx.quadraticCurveTo(10, -34, -68, -22);
        ctx.lineTo(-108, -14);
        ctx.lineTo(58, -14);
        ctx.closePath();
        ctx.fill();

        // Dynamic Red Bull Crimson Swoosh & Accent Stripe (#E10600)
        ctx.fillStyle = '#E10600';
        ctx.beginPath();
        ctx.moveTo(-125, -46);
        ctx.quadraticCurveTo(-55, -74, -20, -68);
        ctx.quadraticCurveTo(-45, -52, -98, -32);
        ctx.closePath();
        ctx.fill();

        // Sidepod charging swoosh
        ctx.fillStyle = '#E10600';
        ctx.beginPath();
        ctx.moveTo(46, -34);
        ctx.quadraticCurveTo(0, -30, -48, -22);
        ctx.lineTo(-28, -17);
        ctx.quadraticCurveTo(16, -24, 52, -26);
        ctx.closePath();
        ctx.fill();

        // Yellow sun disc motif on engine cover
        ctx.fillStyle = 'rgba(255, 215, 0, 0.85)';
        ctx.beginPath();
        ctx.arc(-58, -56, 12, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#E10600';
        ctx.beginPath();
        ctx.ellipse(-56, -54, 10, 4.5, -0.25, 0, Math.PI * 2);
        ctx.fill();

        // Prominent "#1" Number on Engine Cover & Nose
        ctx.save();
        ctx.font = 'italic 700 20px "Chakra Petch", sans-serif';
        ctx.fillStyle = '#FFFFFF';
        ctx.fillText('1', -116, -52);
        ctx.font = 'italic 700 13px "Chakra Petch", sans-serif';
        ctx.fillStyle = '#FFD700';
        ctx.fillText('1', 120, -25);
        ctx.restore();

        // 5. Max Verstappen Helmet inside Cockpit
        ctx.save();
        const inertia = state.braking ? 2.5 : (state.drsOpen ? -1.8 : 0);
        ctx.translate(16 + inertia, -54 + state.helmetJitter);
        // Helmet shell (White / Gold / Red)
        ctx.fillStyle = '#F8FAFC';
        ctx.beginPath();
        ctx.arc(0, 0, 12.5, 0, Math.PI * 2);
        ctx.fill();
        // Gold top band
        ctx.fillStyle = '#FFD700';
        ctx.beginPath();
        ctx.arc(-1, -3, 10.5, Math.PI * 1.1, Math.PI * 1.9);
        ctx.fill();
        // Red lion/racing stripe accent
        ctx.fillStyle = '#E10600';
        ctx.fillRect(-10, 1, 14, 4);
        // Dark blue visor
        ctx.fillStyle = '#0F172A';
        ctx.beginPath();
        ctx.moveTo(2, -5);
        ctx.lineTo(12, -2);
        ctx.lineTo(11, 4);
        ctx.lineTo(2, 3);
        ctx.closePath();
        ctx.fill();
        ctx.restore();

        // 6. Halo Cockpit Protection
        ctx.strokeStyle = '#1E293B';
        ctx.lineWidth = 4.5;
        ctx.beginPath();
        ctx.moveTo(-2, -60);
        ctx.quadraticCurveTo(28, -72, 60, -48);
        ctx.stroke();
        ctx.strokeStyle = '#0B1020';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(46, -54);
        ctx.lineTo(52, -46);
        ctx.stroke();

        // 7. Front Wing Multi-Element Flaps
        ctx.fillStyle = '#0D1838';
        ctx.beginPath();
        ctx.moveTo(192, -10);
        ctx.lineTo(234, -8);
        ctx.lineTo(232, -2);
        ctx.lineTo(186, -2);
        ctx.closePath();
        ctx.fill();
        ctx.fillStyle = '#E10600';
        ctx.fillRect(194, -12, 34, 3);
        ctx.fillStyle = '#FFD700';
        ctx.fillRect(216, -8, 16, 2.5);

        ctx.restore(); // end pitch

        // 8. Front & Rear Wide Slick Pirelli-Style Wheels
        drawWheel(-140, -29, 31, tireColor);
        drawWheel(135, -27, 29, tireColor);

        ctx.restore();
      }

      // ============================================
      // 8. MAIN 60FPS RENDER LOOP
      // ============================================
      let lastTime = performance.now();

      function frame(now) {
        const dt = Math.min(0.05, (now - lastTime) / 1000);
        lastTime = now;

        update(dt);

        const roadY = ch * 0.72;
        ctx.clearRect(0, 0, cw, ch);

        drawCircuit(roadY);

        // Scale RB19 smoothly to fit mobile & desktop cleanly
        const carScale = Math.min(1.22, Math.max(0.56, cw / 660));
        const carX = cw * 0.50;
        const carY = roadY + 26 * carScale;
        drawRB19(carX, carY, carScale);

        requestAnimationFrame(frame);
      }

      requestAnimationFrame(frame);

      // ============================================
      // 9. ANIMATE REVIEW RATING BARS
      // ============================================
      const barFills = document.querySelectorAll('.bar-fill');
      setTimeout(() => {
        barFills.forEach((bar) => {
          bar.style.width = bar.dataset.width;
        });
      }, 250);

      // ============================================
      // 10. INTERACTIVE REVIEW / AVIS MODULE
      // ============================================
      let selectedRating = 5;
      const starBtns = Array.from(document.querySelectorAll('#starPicker .star-btn'));
      const reviewForm = document.getElementById('reviewForm');
      const reviewsList = document.getElementById('reviewsList');
      const reviewCount = document.getElementById('reviewCount');

      function updateStars(val) {
        selectedRating = val;
        starBtns.forEach((btn) => {
          btn.classList.toggle('lit', Number(btn.dataset.val) <= val);
        });
      }

      starBtns.forEach((btn) => {
        btn.addEventListener('click', () => updateStars(Number(btn.dataset.val)));
      });

      function updateReviewCounter() {
        const total = reviewsList.querySelectorAll('.review-item').length;
        reviewCount.textContent = `${total} Avis`;
      }

      function escapeHtml(str) {
        return str
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }

      reviewForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const nameInput = document.getElementById('revName');
        const commentInput = document.getElementById('revComment');
        const comment = commentInput.value.trim();
        if (!comment) return;

        const name = nameInput.value.trim() || 'Pilote Anonyme';
        const initials = name
          .split(/\s+/)
          .slice(0, 2)
          .map((w) => w[0] ? w[0].toUpperCase() : '')
          .join('') || 'F1';

        const starsStr = '★'.repeat(selectedRating) + '☆'.repeat(5 - selectedRating);

        const card = document.createElement('article');
        card.className = 'review-item';
        card.innerHTML = `
          <div class="review-top">
            <div class="reviewer">
              <div class="avatar">${escapeHtml(initials)}</div>
              <div>
                <div class="reviewer-name">${escapeHtml(name)}</div>
                <div class="demo-tag">À l'instant</div>
              </div>
            </div>
            <div class="stars-display" aria-label="${selectedRating} étoiles">${starsStr}</div>
          </div>
          <p class="review-text">${escapeHtml(comment)}</p>
        `;

        reviewsList.prepend(card);
        updateReviewCounter();

        nameInput.value = '';
        commentInput.value = '';
        updateStars(5);
      });
    })();
  </script>
</body>
</html>