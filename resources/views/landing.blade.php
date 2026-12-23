<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tracer Study | SMK Mitra Industri MM2100</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <style>
    :root {
      --primary: #4e73df;
      --primary-dark: #224abe;
      --primary-deep: #1a3a96;
      --primary-soft: #eef2ff;
      --bg-body: #f8f9fc;
      --surface: #ffffff;
      --text-main: #1f2937;
      --text-secondary: #5a5c69;
      --text-muted: #6e707e;
      --border: #e3e6f0;
      --success: #1cc88a;
      --info: #36b9cc;
      --warning: #f6c23e;
      --danger: #e74a3b;
      --shadow-card: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.08);
      --radius: 0.75rem;
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 88px;
    }

    body {
      margin: 0;
      font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: var(--bg-body);
      color: var(--text-main);
      line-height: 1.6;
    }

    /* ================= NAVBAR ================= */
    .navbar-site {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--border);
      box-shadow: 0 2px 12px rgba(34, 74, 190, 0.06);
    }

    .navbar-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0.7rem 1.5rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      position: relative;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      text-decoration: none;
      color: var(--text-main);
    }

    .brand img {
      width: 42px;
      height: 42px;
      object-fit: contain;
      flex-shrink: 0;
    }

    .brand-text {
      display: flex;
      flex-direction: column;
      line-height: 1.15;
    }

    .brand-title {
      font-size: 0.98rem;
      font-weight: 800;
      color: var(--primary-dark);
    }

    .brand-subtitle {
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--text-muted);
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 0.35rem;
    }

    .nav-link-item {
      color: var(--text-secondary);
      text-decoration: none;
      font-size: 0.92rem;
      font-weight: 700;
      padding: 0.5rem 0.9rem;
      border-radius: 0.5rem;
      transition: background-color 0.15s ease, color 0.15s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      border: none;
      background: transparent;
      cursor: pointer;
      font-family: inherit;
    }

    .nav-link-item:hover {
      background: var(--primary-soft);
      color: var(--primary-dark);
    }

    .nav-dropdown {
      position: relative;
    }

    .nav-dropdown-menu {
      position: absolute;
      top: calc(100% + 0.45rem);
      right: 0;
      min-width: 210px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 0.65rem;
      box-shadow: 0 10px 28px rgba(31, 41, 55, 0.12);
      padding: 0.45rem;
      display: none;
      flex-direction: column;
      z-index: 1020;
    }

    .nav-dropdown.open .nav-dropdown-menu {
      display: flex;
    }

    .nav-dropdown-menu a {
      color: var(--text-secondary);
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 600;
      padding: 0.55rem 0.8rem;
      border-radius: 0.45rem;
      display: flex;
      align-items: center;
      gap: 0.55rem;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .nav-dropdown-menu a i {
      width: 1rem;
      text-align: center;
      color: var(--primary);
    }

    .nav-dropdown-menu a:hover {
      background: var(--primary-soft);
      color: var(--primary-dark);
    }

    .nav-divider {
      width: 1px;
      height: 24px;
      background: var(--border);
      margin: 0 0.35rem;
    }

    .nav-cta {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.52rem 1.05rem;
      border-radius: 0.5rem;
      font-size: 0.88rem;
      font-weight: 700;
      text-decoration: none;
      color: #fff;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      box-shadow: 0 4px 12px rgba(34, 74, 190, 0.25);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .nav-cta:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(34, 74, 190, 0.32);
    }

    .burger {
      display: none;
      width: 38px;
      height: 38px;
      border-radius: 0.5rem;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--primary-dark);
      font-size: 1.1rem;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    /* ================= HERO ================= */
    .hero {
      position: relative;
      background: url('{{ asset('assets/image/smk_mitra.jpg') }}') center/cover no-repeat;
      min-height: 360px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero .overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.35);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2.5rem 1.25rem;
      color: #fff;
    }

    .hero h1 {
      margin: 0;
      font-size: clamp(2rem, 4.5vw, 3rem);
      font-weight: 800;
      letter-spacing: 1.5px;
      line-height: 1.15;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
    }

    .hero-subtitle {
      margin-top: 0.45rem;
      font-size: clamp(0.95rem, 2vw, 1.15rem);
      font-weight: 600;
      color: rgba(255, 255, 255, 0.95);
      letter-spacing: 0.8px;
      text-shadow: 0 1px 6px rgba(0, 0, 0, 0.45);
    }

    .hero-actions {
      margin-top: 1.75rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 0.85rem;
    }

    .hero-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.75rem 1.75rem;
      border-radius: 999px;
      font-size: 0.95rem;
      font-weight: 700;
      text-decoration: none;
      border: none;
      cursor: pointer;
      font-family: inherit;
      transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .hero-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
    }

    .hero-btn-primary {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .hero-btn-warning {
      background: var(--warning);
      color: #1f2937;
    }

    .hero-btn-success {
      background: var(--success);
      color: #fff;
    }

    .hero-btn-outline {
      background: rgba(255, 255, 255, 0.14);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .hero-btn-outline:hover {
      background: rgba(255, 255, 255, 0.24);
    }

    /* ================= MAIN CONTENT ================= */
    .main-wrap {
      max-width: 1140px;
      margin: 2rem auto 3rem;
      padding: 0 1.25rem;
    }

    .section-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow-card);
      padding: 2.25rem 2.5rem;
      margin-bottom: 2rem;
      scroll-margin-top: 88px;
    }

    .section-heading {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      margin-bottom: 1.25rem;
    }

    .section-title {
      margin: 0;
      color: var(--primary-dark);
      font-size: 1.65rem;
      font-weight: 800;
      letter-spacing: 0.2px;
    }

    .section-subtitle {
      margin: 0.25rem 0 0;
      color: var(--text-muted);
      font-size: 0.92rem;
    }

    .about-card p {
      margin: 0 0 1rem;
      color: var(--text-secondary);
      font-size: 0.96rem;
      line-height: 1.8;
    }

    .about-card h5 {
      margin: 1.25rem 0 0.75rem;
      color: var(--primary-dark);
      font-size: 1rem;
      font-weight: 700;
    }

    .about-list {
      margin: 0 0 1.25rem;
      padding-left: 1.35rem;
      color: var(--text-secondary);
      font-size: 0.95rem;
    }

    .about-list li {
      margin-bottom: 0.5rem;
      line-height: 1.65;
    }

    .tagline {
      margin: 1.5rem 0 0;
      text-align: center;
      color: var(--primary-dark);
      font-size: 1rem;
      font-weight: 800;
      letter-spacing: 0.6px;
      padding: 0.85rem 1rem;
      background: var(--primary-soft);
      border-radius: 0.6rem;
    }

    /* ================= SLIDER HASIL TRACER ================= */
    .slider-controls {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .slider-btn {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--primary-dark);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .slider-btn:hover:not(:disabled) {
      background: var(--primary-soft);
      border-color: var(--primary);
    }

    .slider-btn:disabled {
      opacity: 0.4;
      cursor: not-allowed;
    }

    .slider-viewport {
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      scroll-behavior: smooth;
      scrollbar-width: none;
      -ms-overflow-style: none;
      padding: 0.25rem 0.1rem 0.75rem;
    }

    .slider-viewport::-webkit-scrollbar {
      display: none;
    }

    .slider-track {
      display: grid;
      grid-auto-flow: column;
      grid-auto-columns: calc((100% - 2.5rem) / 3);
      gap: 1.25rem;
    }

    .recap-card {
      scroll-snap-align: start;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .recap-card:hover {
      transform: translateY(-3px);
      border-color: #c7d2fe;
      box-shadow: 0 10px 24px rgba(34, 74, 190, 0.1);
    }

    .recap-card-header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: #fff;
      padding: 1.15rem 1.25rem;
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 0.75rem;
    }

    .recap-card-header h3 {
      margin: 0;
      font-size: 1.05rem;
      font-weight: 800;
    }

    .recap-year {
      font-size: 0.78rem;
      color: rgba(255, 255, 255, 0.88);
      font-weight: 600;
      margin-top: 0.15rem;
      display: block;
    }

    .recap-pill {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 999px;
      padding: 0.2rem 0.65rem;
      font-size: 0.74rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .recap-card-body {
      padding: 1.15rem 1.25rem 1.25rem;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    .recap-stats {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.55rem;
      margin-bottom: 1rem;
    }

    .recap-stat-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.45rem 0.65rem;
      border-radius: 0.5rem;
      background: var(--bg-body);
      border: 1px solid var(--border);
      font-size: 0.82rem;
    }

    .recap-stat-item.full {
      grid-column: 1 / -1;
    }

    .recap-stat-label {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      color: var(--text-secondary);
      font-weight: 600;
    }

    .recap-stat-val {
      font-weight: 800;
      color: var(--text-main);
    }

    .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      flex-shrink: 0;
    }

    .progress-wrap {
      margin-bottom: 1rem;
    }

    .progress-meta {
      display: flex;
      justify-content: space-between;
      font-size: 0.76rem;
      font-weight: 700;
      color: var(--text-muted);
      margin-bottom: 0.3rem;
    }

    .progress-bar-bg {
      height: 7px;
      border-radius: 999px;
      background: #eaecf4;
      overflow: hidden;
    }

    .progress-bar-fill {
      height: 100%;
      border-radius: 999px;
      background: linear-gradient(90deg, var(--primary) 0%, var(--primary-dark) 100%);
    }

    .btn-detail {
      margin-top: auto;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      width: 100%;
      padding: 0.65rem 1rem;
      border: none;
      border-radius: 0.5rem;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: #fff;
      font-family: inherit;
      font-size: 0.88rem;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .btn-detail:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(34, 74, 190, 0.25);
    }

    .slider-dots {
      display: flex;
      justify-content: center;
      gap: 0.45rem;
      margin-top: 0.85rem;
    }

    .slider-dot {
      width: 9px;
      height: 9px;
      border-radius: 999px;
      border: none;
      background: #d1d5db;
      cursor: pointer;
      transition: width 0.2s ease, background-color 0.2s ease;
      padding: 0;
    }

    .slider-dot.active {
      width: 24px;
      background: var(--primary-dark);
    }

    .empty-recap {
      text-align: center;
      padding: 2.5rem 1rem;
      color: var(--text-muted);
      background: var(--bg-body);
      border: 1px dashed #d1d5db;
      border-radius: var(--radius);
    }

    .empty-recap i {
      font-size: 2rem;
      color: var(--primary);
      margin-bottom: 0.65rem;
    }

    /* ================= MODAL DETAIL ================= */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(17, 24, 39, 0.55);
      backdrop-filter: blur(2px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      z-index: 2000;
    }

    .modal-backdrop.open {
      display: flex;
    }

    .modal-box {
      background: var(--surface);
      border-radius: var(--radius);
      width: 100%;
      max-width: 520px;
      overflow: hidden;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
      animation: modalIn 0.18s ease-out;
    }

    @keyframes modalIn {
      from { opacity: 0; transform: translateY(10px) scale(0.98); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal-header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: #fff;
      padding: 1.15rem 1.4rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .modal-header h4 {
      margin: 0;
      font-size: 1.1rem;
      font-weight: 800;
    }

    .modal-close {
      background: rgba(255, 255, 255, 0.18);
      border: none;
      color: #fff;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      cursor: pointer;
      font-size: 1rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .modal-close:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    .modal-body {
      padding: 1.4rem;
    }

    .modal-summary {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.75rem;
      margin-bottom: 1.25rem;
    }

    .modal-kpi {
      background: var(--bg-body);
      border: 1px solid var(--border);
      border-radius: 0.6rem;
      padding: 0.75rem 0.65rem;
      text-align: center;
    }

    .modal-kpi strong {
      display: block;
      font-size: 1.2rem;
      font-weight: 800;
      color: var(--primary-dark);
    }

    .modal-kpi span {
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--text-muted);
      text-transform: uppercase;
    }

    .modal-row {
      margin-bottom: 0.85rem;
    }

    .modal-row-head {
      display: flex;
      justify-content: space-between;
      font-size: 0.88rem;
      font-weight: 700;
      color: var(--text-secondary);
      margin-bottom: 0.3rem;
    }

    .modal-note {
      margin-top: 1rem;
      padding: 0.7rem 0.85rem;
      background: var(--primary-soft);
      border-radius: 0.5rem;
      font-size: 0.8rem;
      color: var(--primary-dark);
      font-weight: 600;
    }

    /* ================= FOOTER ================= */
    .footer {
      background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-deep) 100%);
      color: #fff;
      padding: 3.5rem 1.5rem 1.5rem;
      margin-top: 3rem;
    }

    .footer-container {
      max-width: 1140px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1.15fr 0.8fr 0.8fr 1.35fr;
      gap: 2.5rem;
      text-align: left;
    }

    .footer-col h3 {
      margin: 0 0 1.1rem;
      font-size: 1.05rem;
      font-weight: 800;
      letter-spacing: 0.3px;
      position: relative;
      padding-bottom: 0.5rem;
    }

    .footer-col h3::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 34px;
      height: 3px;
      border-radius: 2px;
      background: rgba(255, 255, 255, 0.45);
    }

    .footer-list {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .footer-list li {
      margin-bottom: 0.7rem;
      font-size: 0.9rem;
      line-height: 1.55;
      color: rgba(255, 255, 255, 0.88);
    }

    .footer-link,
    .footer-item {
      display: flex;
      align-items: flex-start;
      gap: 0.65rem;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      transition: color 0.15s ease, transform 0.15s ease;
    }

    .footer-link i,
    .footer-item i {
      width: 1rem;
      text-align: center;
      margin-top: 0.25rem;
      flex-shrink: 0;
      color: rgba(255, 255, 255, 0.75);
    }

    .footer-link:hover {
      color: #fff;
      transform: translateX(3px);
    }

    .footer-link:hover i {
      color: #fff;
    }

    .footer-email {
      word-break: break-word;
    }

    .footer-bottom {
      max-width: 1140px;
      margin: 2.5rem auto 0;
      padding-top: 1.25rem;
      border-top: 1px solid rgba(255, 255, 255, 0.18);
      text-align: center;
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.82);
    }

    .footer-bottom a {
      color: #fff;
      font-weight: 700;
      text-decoration: none;
    }

    .footer-bottom a:hover {
      text-decoration: underline;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 960px) {
      .slider-track {
        grid-auto-columns: calc((100% - 1.25rem) / 2);
      }

      .footer-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
      }
    }

    @media (max-width: 820px) {
      .burger {
        display: inline-flex;
      }

      .nav-links {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        box-shadow: 0 12px 24px rgba(31, 41, 55, 0.12);
        padding: 0.85rem 1.25rem 1.1rem;
        display: none;
        flex-direction: column;
        align-items: stretch;
        gap: 0.3rem;
      }

      .nav-links.active {
        display: flex;
      }

      .nav-divider {
        display: none;
      }

      .nav-link-item {
        justify-content: space-between;
        padding: 0.65rem 0.85rem;
      }

      .nav-dropdown-menu {
        position: static;
        box-shadow: none;
        border: none;
        background: var(--bg-body);
        margin-top: 0.25rem;
      }

      .nav-cta {
        justify-content: center;
        margin-top: 0.35rem;
      }
    }

    @media (max-width: 640px) {
      .section-card {
        padding: 1.5rem 1.25rem;
      }

      .slider-track {
        grid-auto-columns: 100%;
      }

      .modal-summary {
        grid-template-columns: 1fr;
      }

      .footer-container {
        grid-template-columns: 1fr;
        gap: 1.75rem;
      }
    }
  </style>
</head>
<body>

<header class="navbar-site">
  <div class="navbar-inner">
    <a href="{{ route('landing') }}" class="brand">
      <img src="{{ asset('assets/image/LogoMitra.png') }}" alt="Logo SMK Mitra Industri">
      <span class="brand-text">
        <span class="brand-title">SMK Mitra Industri MM2100</span>
        <span class="brand-subtitle">Portal Tracer Study</span>
      </span>
    </a>

    <button type="button" class="burger" id="burgerBtn" aria-label="Toggle Menu">
      <i class="fas fa-bars"></i>
    </button>

    <nav class="nav-links" id="navLinks">
      <a href="#tentang" class="nav-link-item">Tentang</a>
      <a href="#hasil-tracer" class="nav-link-item">Hasil Tracer</a>
      <div class="nav-dropdown" id="schoolDropdown">
        <button type="button" class="nav-link-item" id="schoolDropdownBtn" aria-expanded="false">
          <span>Website Sekolah</span>
          <i class="fas fa-chevron-down" style="font-size: 0.72rem;"></i>
        </button>
        <div class="nav-dropdown-menu">
          <a href="https://smkind-mm2100.sch.id/" target="_blank" rel="noopener"><i class="fas fa-home"></i> Beranda</a>
          <a href="https://smkind-mm2100.sch.id/profile/" target="_blank" rel="noopener"><i class="fas fa-school"></i> Profil Sekolah</a>
          <a href="https://smkind-mm2100.sch.id/fasilitas/" target="_blank" rel="noopener"><i class="fas fa-building"></i> Fasilitas</a>
          <a href="https://sites.google.com/view/perpustakaandigitalsmkmitraind/" target="_blank" rel="noopener"><i class="fas fa-book"></i> Perpustakaan</a>
          <a href="https://osismitraindustri.simdif.com/" target="_blank" rel="noopener"><i class="fas fa-users"></i> OSIS</a>
        </div>
      </div>

      <span class="nav-divider"></span>

      @auth
        @php
          $navDashboardUrl = in_array(auth()->user()->role, ['admin', 'kepsek'], true)
            ? route('admin.dashboard')
            : route('alumni.dashboard');
        @endphp
        <a href="{{ $navDashboardUrl }}" class="nav-cta">
          <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
      @else
        <a href="{{ route('login') }}" class="nav-cta">
          <i class="fas fa-sign-in-alt"></i> Login Alumni
        </a>
      @endauth
    </nav>
  </div>
</header>

<section class="hero">
  <div class="overlay">
    <h1>TRACER STUDY</h1>
    <div class="hero-subtitle">SMK MITRA INDUSTRI MM2100</div>

    <div class="hero-actions">
      @auth
        @php
          $dashboardUrl = in_array(auth()->user()->role, ['admin', 'kepsek'], true)
            ? route('admin.dashboard')
            : route('alumni.dashboard');
        @endphp
        <a href="{{ $dashboardUrl }}" class="hero-btn hero-btn-primary">
          <i class="fas fa-arrow-right"></i> Ke Halaman {{ auth()->user()->role }}
        </a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline; margin:0;">
          @csrf
          <button type="submit" class="hero-btn hero-btn-outline">
            <i class="fas fa-sign-out-alt"></i> Logout
          </button>
        </form>
      @else
        <a href="{{ route('admin.login') }}" class="hero-btn hero-btn-warning">
          <i class="fas fa-user-shield"></i> Login Admin
        </a>
        <a href="{{ route('login') }}" class="hero-btn hero-btn-success">
          <i class="fas fa-user-graduate"></i> Login Alumni
        </a>
      @endauth
    </div>
  </div>
</section>

<main class="main-wrap">
  <section class="section-card about-card" id="tentang">
    <div class="section-heading">
      <div>
        <h2 class="section-title">Tentang <i>Tracer Study</i></h2>
        <p class="section-subtitle">Jembatan informasi antara alumni dan pengembangan mutu pendidikan sekolah.</p>
      </div>
    </div>

    <p>
      SMK Mitra Industri MM2100 terus berkomitmen untuk meningkatkan kualitas pendidikan dan relevansi lulusannya dengan dunia kerja serta pendidikan tinggi melalui program <i>Tracer Study</i>. Program ini bertujuan untuk melacak dan menganalisis jejak alumni setelah lulus dari sekolah, guna mendapatkan data yang akurat terkait keberhasilan lulusan dalam dunia kerja, wirausaha, maupun melanjutkan pendidikan ke jenjang yang lebih tinggi.
    </p>

    <h5>Melalui <i>Tracer Study</i>, SMK Mitra Industri dapat mengumpulkan informasi mengenai:</h5>
    <ul class="about-list">
      <li>Status aktivitas alumni (bekerja, kuliah, wirausaha, magang/luar negeri, atau belum bekerja/kuliah).</li>
      <li>Kesesuaian kompetensi yang didapat selama di sekolah dengan pekerjaan atau studi saat ini.</li>
      <li>Masukan dari alumni untuk meningkatkan mutu pendidikan dan kurikulum di sekolah.</li>
      <li>Tantangan dan peluang yang dihadapi alumni di dunia kerja maupun perguruan tinggi.</li>
    </ul>

    <p>
      Hasil dari <i>Tracer Study</i> ini menjadi bahan evaluasi dan acuan bagi sekolah dalam menyusun kurikulum yang lebih relevan, meningkatkan program pelatihan, serta memperkuat kerja sama dengan dunia industri. Mohon kesediaan alumni untuk mengisi kuesioner melalui tautan yang telah disediakan.
    </p>

    <div class="tagline">SMK MITRA INDUSTRI MM2100, PASTI BISA!</div>
  </section>

  <section class="section-card" id="hasil-tracer">
    <div class="section-heading">
      <div>
        <h2 class="section-title">Hasil <i>Tracer Study</i></h2>
        <p class="section-subtitle">Rekapan penyebaran alumni per angkatan yang sudah mengisi kuesioner aktif.</p>
      </div>
      @if($angkatan_recap->count() > 1)
        <div class="slider-controls">
          <button type="button" class="slider-btn" id="sliderPrev" aria-label="Geser Kiri">
            <i class="fas fa-chevron-left"></i>
          </button>
          <button type="button" class="slider-btn" id="sliderNext" aria-label="Geser Kanan">
            <i class="fas fa-chevron-right"></i>
          </button>
        </div>
      @endif
    </div>

    @if($angkatan_recap->isNotEmpty())
      <div class="slider-viewport" id="sliderViewport">
        <div class="slider-track" id="sliderTrack">
          @foreach($angkatan_recap as $recap)
            <article class="recap-card">
              <div class="recap-card-header">
                <div>
                  <h3>Angkatan {{ $recap['nomor_angkatan'] }}</h3>
                  <span class="recap-year">Masuk {{ $recap['tahun_masuk'] }} &ndash; Lulus {{ $recap['tahun_lulus'] }}</span>
                </div>
                <span class="recap-pill">{{ $recap['total_mengisi'] }} Mengisi</span>
              </div>

              <div class="recap-card-body">
                <div class="recap-stats">
                  <div class="recap-stat-item">
                    <span class="recap-stat-label"><span class="dot" style="background: var(--primary);"></span> Bekerja</span>
                    <span class="recap-stat-val">{{ $recap['counts']['bekerja'] }}</span>
                  </div>
                  <div class="recap-stat-item">
                    <span class="recap-stat-label"><span class="dot" style="background: var(--success);"></span> Kuliah</span>
                    <span class="recap-stat-val">{{ $recap['counts']['kuliah'] }}</span>
                  </div>
                  <div class="recap-stat-item">
                    <span class="recap-stat-label"><span class="dot" style="background: var(--info);"></span> Wirausaha</span>
                    <span class="recap-stat-val">{{ $recap['counts']['wirausaha'] }}</span>
                  </div>
                  <div class="recap-stat-item">
                    <span class="recap-stat-label"><span class="dot" style="background: var(--warning);"></span> Magang/LN</span>
                    <span class="recap-stat-val">{{ $recap['counts']['magang'] }}</span>
                  </div>
                  <div class="recap-stat-item full">
                    <span class="recap-stat-label"><span class="dot" style="background: var(--danger);"></span> Belum Bekerja / Kuliah</span>
                    <span class="recap-stat-val">{{ $recap['counts']['belum'] }}</span>
                  </div>
                </div>

                <div class="progress-wrap">
                  <div class="progress-meta">
                    <span>Partisipasi ({{ $recap['total_mengisi'] }}/{{ $recap['total_alumni'] }} alumni)</span>
                    <span>{{ $recap['persen_partisipasi'] }}%</span>
                  </div>
                  <div class="progress-bar-bg">
                    <div class="progress-bar-fill" style="width: {{ $recap['persen_partisipasi'] }}%;"></div>
                  </div>
                </div>

                <button type="button" class="btn-detail" data-recap='@json($recap)'>
                  <i class="fas fa-chart-pie"></i> Lihat Detail
                </button>
              </div>
            </article>
          @endforeach
        </div>
      </div>

      @if($angkatan_recap->count() > 1)
        <div class="slider-dots" id="sliderDots"></div>
      @endif
    @else
      <div class="empty-recap">
        <i class="fas fa-chart-bar"></i>
        <p style="margin: 0; font-weight: 700; color: var(--text-secondary);">Belum ada rekapan angkatan yang ditampilkan.</p>
        <p style="margin: 0.25rem 0 0; font-size: 0.88rem;">Data akan muncul otomatis setelah alumni mulai mengisi kuesioner.</p>
      </div>
    @endif
  </section>
</main>

<div class="modal-backdrop" id="recapModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal-box">
    <div class="modal-header">
      <h4 id="modalTitle">Detail Rekapan Angkatan</h4>
      <button type="button" class="modal-close" id="modalCloseBtn" aria-label="Tutup">&times;</button>
    </div>
    <div class="modal-body" id="modalBody"></div>
  </div>
</div>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-col">
      <h3>Sosial Media</h3>
      <ul class="footer-list">
        <li>
          <a class="footer-link" href="https://www.youtube.com/channel/UCXyS8encGuXjGfzZdpOHPYw" target="_blank" rel="noopener">
            <i class="fab fa-youtube"></i>
            <span>SMK Mitra Industri (Official)</span>
          </a>
        </li>
        <li>
          <a class="footer-link" href="https://www.instagram.com/mitra_industri/?hl=id" target="_blank" rel="noopener">
            <i class="fab fa-instagram"></i>
            <span>Mitra Industri (Kab. Bekasi)</span>
          </a>
        </li>
        <li>
          <a class="footer-link" href="https://www.instagram.com/mitra_industri_02/" target="_blank" rel="noopener">
            <i class="fab fa-instagram"></i>
            <span>Mitra_Industri_02 (Kab. Pati)</span>
          </a>
        </li>
        <li>
          <a class="footer-link" href="https://www.facebook.com/SmkMitraIndustriMM2100/" target="_blank" rel="noopener">
            <i class="fab fa-facebook"></i>
            <span>SMK Mitra Industri</span>
          </a>
        </li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Laman</h3>
      <ul class="footer-list">
        <li>
          <a class="footer-link" href="https://smkind-mm2100.sch.id/" target="_blank" rel="noopener">
            <i class="fas fa-home"></i>
            <span>Home</span>
          </a>
        </li>
        <li>
          <a class="footer-link" href="https://smkind-mm2100.sch.id/profile/" target="_blank" rel="noopener">
            <i class="fas fa-user"></i>
            <span>Profil</span>
          </a>
        </li>
        <li>
          <a class="footer-link" href="https://smkind-mm2100.sch.id/fasilitas/" target="_blank" rel="noopener">
            <i class="fas fa-building"></i>
            <span>Fasilitas</span>
          </a>
        </li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Link</h3>
      <ul class="footer-list">
        <li>
          <a class="footer-link" href="https://smkmitraindustrimm2100.com/login/" target="_blank" rel="noopener">
            <i class="fas fa-book"></i>
            <span>Akademik</span>
          </a>
        </li>
        <li>
          <a class="footer-link" href="https://smkind-mm2100.sch.id/ppdb/" target="_blank" rel="noopener">
            <i class="fas fa-file-signature"></i>
            <span>PPDB</span>
          </a>
        </li>
        <li>
          <a class="footer-link" href="https://bkk.smkmitraindustrimm2100.com/" target="_blank" rel="noopener">
            <i class="fas fa-search"></i>
            <span>BKK</span>
          </a>
        </li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Kontak</h3>
      <ul class="footer-list">
        <li>
          <a class="footer-link" href="tel:02189983961">
            <i class="fas fa-phone"></i>
            <span>(021) 8998-3961</span>
          </a>
        </li>
        <li>
          <a class="footer-link" href="mailto:smkmitraindustrimm2100@smkind-mm2100.sch.id">
            <i class="fas fa-envelope"></i>
            <span class="footer-email">smkmitraindustrimm2100@smkind-mm2100.sch.id</span>
          </a>
        </li>
        <li>
          <div class="footer-item">
            <i class="fas fa-map-marker-alt"></i>
            <span>Kawasan Industri MM2100 Jl. Kalimantan Blok DD 1-1, Danau Indah, Kec. Cikarang Barat, Kabupaten Bekasi, Jawa Barat 17530</span>
          </div>
        </li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    Copyright &copy; Tracer Study 2026 &middot; <a href="https://polmind.ac.id/" target="_blank" rel="noopener">Politeknik Mitra Industri - Team NT</a>
  </div>
</footer>

<script>
  (function () {
    const burgerBtn = document.getElementById('burgerBtn');
    const navLinks = document.getElementById('navLinks');
    const schoolDropdown = document.getElementById('schoolDropdown');
    const schoolDropdownBtn = document.getElementById('schoolDropdownBtn');

    burgerBtn?.addEventListener('click', function () {
      navLinks?.classList.toggle('active');
    });

    schoolDropdownBtn?.addEventListener('click', function (e) {
      e.stopPropagation();
      const isOpen = schoolDropdown?.classList.toggle('open');
      this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function () {
      schoolDropdown?.classList.remove('open');
      schoolDropdownBtn?.setAttribute('aria-expanded', 'false');
    });

    navLinks?.querySelectorAll('a[href^="#"]').forEach(function (link) {
      link.addEventListener('click', function () {
        navLinks.classList.remove('active');
      });
    });

    // Slider Hasil Tracer Study
    const viewport = document.getElementById('sliderViewport');
    const track = document.getElementById('sliderTrack');
    const prevBtn = document.getElementById('sliderPrev');
    const nextBtn = document.getElementById('sliderNext');
    const dotsWrap = document.getElementById('sliderDots');

    if (viewport && track) {
      const cards = Array.from(track.querySelectorAll('.recap-card'));

      function getStepWidth() {
        if (!cards.length) return 320;
        const gap = parseFloat(getComputedStyle(track).gap || '20');
        return cards[0].getBoundingClientRect().width + gap;
      }

      function updateControls() {
        const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth - 2);
        if (prevBtn) prevBtn.disabled = viewport.scrollLeft <= 2;
        if (nextBtn) nextBtn.disabled = viewport.scrollLeft >= maxScroll;

        if (dotsWrap) {
          const activeIndex = Math.min(cards.length - 1, Math.round(viewport.scrollLeft / getStepWidth()));
          dotsWrap.querySelectorAll('.slider-dot').forEach(function (dot, idx) {
            dot.classList.toggle('active', idx === activeIndex);
          });
        }
      }

      if (dotsWrap && cards.length > 1) {
        cards.forEach(function (_, idx) {
          const dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'slider-dot' + (idx === 0 ? ' active' : '');
          dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
          dot.addEventListener('click', function () {
            viewport.scrollTo({ left: idx * getStepWidth(), behavior: 'smooth' });
          });
          dotsWrap.appendChild(dot);
        });
      }

      prevBtn?.addEventListener('click', function () {
        viewport.scrollBy({ left: -getStepWidth(), behavior: 'smooth' });
      });

      nextBtn?.addEventListener('click', function () {
        viewport.scrollBy({ left: getStepWidth(), behavior: 'smooth' });
      });

      viewport.addEventListener('scroll', updateControls, { passive: true });
      window.addEventListener('resize', updateControls);
      updateControls();
    }

    // Modal Detail Rekapan
    const modal = document.getElementById('recapModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalBody = document.getElementById('modalBody');
    const modalCloseBtn = document.getElementById('modalCloseBtn');

    function closeModal() {
      modal?.classList.remove('open');
    }

    document.querySelectorAll('.btn-detail[data-recap]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        let data;
        try {
          data = JSON.parse(this.dataset.recap);
        } catch (e) {
          return;
        }

        modalTitle.textContent = 'Rekapan Alumni Angkatan ' + data.nomor_angkatan + ' (' + data.tahun_masuk + ' - ' + data.tahun_lulus + ')';

        const rows = [
          { label: 'Bekerja', count: data.counts.bekerja, pct: data.percentages.bekerja, color: '#4e73df' },
          { label: 'Kuliah', count: data.counts.kuliah, pct: data.percentages.kuliah, color: '#1cc88a' },
          { label: 'Wirausaha', count: data.counts.wirausaha, pct: data.percentages.wirausaha, color: '#36b9cc' },
          { label: 'Bekerja LN / Magang', count: data.counts.magang, pct: data.percentages.magang, color: '#f6c23e' },
          { label: 'Belum Bekerja / Kuliah', count: data.counts.belum, pct: data.percentages.belum, color: '#e74a3b' }
        ];

        const noteHtml = data.total_paralel > 0
          ? '<div class="modal-note"><i class="fas fa-info-circle"></i> Terdapat ' + data.total_paralel + ' alumni dengan aktivitas paralel aktif (mis. Bekerja sambil Kuliah), sehingga dihitung pada masing-masing jalur aktivitasnya.</div>'
          : '';

        modalBody.innerHTML =
          '<div class="modal-summary">' +
            '<div class="modal-kpi"><strong>' + data.total_alumni + '</strong><span>Alumni Aktif</span></div>' +
            '<div class="modal-kpi"><strong>' + data.total_mengisi + '</strong><span>Sudah Mengisi</span></div>' +
            '<div class="modal-kpi"><strong>' + data.persen_partisipasi + '%</strong><span>Partisipasi</span></div>' +
          '</div>' +
          rows.map(function (r) {
            return (
              '<div class="modal-row">' +
                '<div class="modal-row-head">' +
                  '<span>' + r.label + '</span>' +
                  '<span>' + r.count + ' alumni (' + r.pct + '%)</span>' +
                '</div>' +
                '<div class="progress-bar-bg">' +
                  '<div class="progress-bar-fill" style="width:' + r.pct + '%; background:' + r.color + ';"></div>' +
                '</div>' +
              '</div>'
            );
          }).join('') +
          noteHtml;

        modal.classList.add('open');
      });
    });

    modalCloseBtn?.addEventListener('click', closeModal);
    modal?.addEventListener('click', function (e) {
      if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeModal();
    });
  })();
</script>
</body>
</html>
