<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#fff5eb">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <title>Muhammad Ali Khan — Web Solutions Developer</title>
  <style>
    /* ---------- RESET & BASE ---------- */
    *, *::before, *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    html {
      overflow-x: hidden;
      overflow-y: auto;
      height: auto;
      scroll-behavior: smooth;
      -webkit-text-size-adjust: 100%;
      text-size-adjust: 100%;
    }

    body {
      overflow-x: hidden;
      width: 100%;
      min-height: 100%;
      position: relative;
    }

    img, video, canvas, svg {
      display: block;
      max-width: 100%;
      height: auto;
    }

    /* ---------- CSS VARIABLES ---------- */
    :root {
      --bg-deep: linear-gradient(135deg, #fff5eb 0%, #ffe8d9 50%, #fff0e6 100%);
      --bg-midnight: #ffede0;
      --bg-card: rgba(255, 248, 240, 0.95);
      --bg-surface: rgba(255, 245, 235, 0.9);
      --border-subtle: rgba(255, 140, 0, 0.2);
      --text-primary: #1a1a1a;
      --text-secondary: #4a4a4a;
      --text-muted: #6b6b6b;
      --accent: #f97316;
      --accent-light: rgba(249, 115, 22, 0.1);
      --shadow-sm: 0 8px 20px rgba(0,0,0,0.08);
      --shadow-lg: 0 20px 35px -12px rgba(0,0,0,0.15);
      --radius-card: 24px;
      --radius-md: 18px;
      --transition: all 0.3s cubic-bezier(0.2, 0, 0, 1);
      --navbar-height: 64px;

      /* Safe area insets for notched devices */
      --safe-left: env(safe-area-inset-left, 0px);
      --safe-right: env(safe-area-inset-right, 0px);
      --safe-top: env(safe-area-inset-top, 0px);
      --safe-bottom: env(safe-area-inset-bottom, 0px);
    }

    body {
      background: var(--bg-deep);
      color: var(--text-primary);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      line-height: 1.45;
      font-weight: 400;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    /* No text shadow on light background */
    h1, h2, h3, h4, p, span, a,
    .text-secondary, .text-muted, .hero-desc,
    .project-description, .testimonial-text, .client-name {
      text-shadow: none;
    }

    /* ---------- TYPOGRAPHY ---------- */
    h1, h2, h3, h4,
    .section-label, .text-secondary, .text-muted,
    .hero-desc, .trust-badge span, .project-description,
    .outcome, .tech-tag, .pill, .step-number,
    .client-name, .social-link, .footer p {
      color: #1a1a1a;
    }

    h1 {
      font-size: clamp(2rem, 5.5vw, 4rem);
      font-weight: 600;
      letter-spacing: -0.02em;
      line-height: 1.2;
    }

    h2 {
      font-size: clamp(1.5rem, 3.5vw, 2.5rem);
      margin-bottom: 1rem;
      letter-spacing: -0.01em;
      line-height: 1.25;
    }

    h3 {
      font-size: clamp(1.1rem, 2.5vw, 1.4rem);
      font-weight: 500;
      letter-spacing: -0.01em;
    }

    .section-label {
      font-size: 0.72rem;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: var(--accent) !important;
      font-weight: 600;
      margin-bottom: 1rem;
      display: inline-block;
    }

    .text-secondary { color: #4a4a4a !important; }
    .text-muted     { color: #6b6b6b !important; }

    /* ---------- LAYOUT ---------- */
    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding-left:  max(1.5rem, calc(env(safe-area-inset-left) + 1rem));
      padding-right: max(1.5rem, calc(env(safe-area-inset-right) + 1rem));
    }

    section {
      padding: 4rem 0;
      border-bottom: 1px solid var(--border-subtle);
    }

    /* ============================================================
       NAVBAR — FIXED (always visible, har device pe)
       ============================================================ */
    .navbar {
      position: fixed;           /* fixed instead of sticky */
      top: 0;
      left: 0;
      right: 0;
      z-index: 9999;
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      background: rgba(255, 245, 235, 0.97);
      border-bottom: 1px solid var(--border-subtle);
      height: var(--navbar-height);
      display: flex;
      align-items: center;
      transition: box-shadow 0.3s ease;
      /* safe area top padding for notched phones */
      padding-top: env(safe-area-inset-top, 0px);
    }

    /* When page is scrolled, add subtle shadow */
    .navbar.scrolled {
      box-shadow: 0 2px 20px rgba(0,0,0,0.08);
    }

    .nav-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      padding-left:  max(1.5rem, calc(env(safe-area-inset-left) + 1rem));
      padding-right: max(1.5rem, calc(env(safe-area-inset-right) + 1rem));
      gap: 1rem;
    }

    /* Push main content below fixed navbar */
    main {
      padding-top: var(--navbar-height);
    }

    .logo {
      font-size: clamp(1rem, 3vw, 1.3rem);
      font-weight: 600;
      background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      letter-spacing: -0.02em;
      flex-shrink: 0;
      white-space: nowrap;
    }

    .nav-links {
      display: flex;
      gap: 1.5rem;
      align-items: center;
      flex-wrap: nowrap;
    }

    .nav-links a {
      color: #4a4a4a;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
      transition: var(--transition);
      white-space: nowrap;
    }

    .nav-links a:hover { color: var(--accent); }

    /* ---------- BUTTONS ---------- */
    .btn-cta {
      background: var(--accent-light);
      border: 1px solid var(--accent);
      padding: 0.45rem 1.1rem;
      border-radius: 40px;
      color: var(--accent);
      font-weight: 500;
      transition: 0.2s;
      text-decoration: none;
      display: inline-block;
      min-height: 36px;
      white-space: nowrap;
      font-size: 0.85rem;
    }

    .btn-cta:hover {
      background: var(--accent);
      border-color: transparent;
      color: white;
    }

    .btn-admin {
      background: var(--accent-light);
      border: 1px solid var(--accent);
      padding: 0.45rem 1.1rem;
      border-radius: 40px;
      color: var(--accent);
      font-weight: 500;
      transition: 0.2s;
      font-size: 0.85rem;
      text-decoration: none;
      display: inline-block;
      min-height: 36px;
      white-space: nowrap;
    }

    .btn-admin:hover {
      background: var(--accent);
      border-color: transparent;
      color: white;
    }

    .btn-primary {
      display: inline-block;
      background: var(--accent);
      color: white;
      padding: 0.75rem 1.8rem;
      border-radius: 40px;
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      border: none;
      cursor: pointer;
      min-height: 44px;
      line-height: 1.4;
      text-align: center;
      white-space: nowrap;
    }

    .btn-outline {
      display: inline-block;
      background: transparent;
      border: 1px solid var(--accent);
      color: var(--accent);
      padding: 0.75rem 1.8rem;
      border-radius: 40px;
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      min-height: 44px;
      line-height: 1.4;
      text-align: center;
      white-space: nowrap;
    }

    .btn-primary:hover, .btn-outline:hover {
      transform: translateY(-2px);
    }

    /* ============================================================
       HAMBURGER BUTTON
       ============================================================ */
    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
      background: transparent;
      border: none;
      padding: 0.5rem;
      /* exactly 44x44 touch target */
      width: 44px;
      height: 44px;
      justify-content: center;
      align-items: center;
      flex-shrink: 0;
      border-radius: 10px;
      transition: background 0.2s;
    }

    .hamburger:active {
      background: var(--accent-light);
    }

    .hamburger span {
      width: 22px;
      height: 2px;
      background-color: #1a1a1a;
      border-radius: 4px;
      display: block;
      transition: transform 0.3s ease, opacity 0.3s ease;
      transform-origin: center;
    }

    /* Animate to X when open */
    .hamburger.open span:nth-child(1) {
      transform: translateY(7px) rotate(45deg);
    }
    .hamburger.open span:nth-child(2) {
      opacity: 0;
      transform: scaleX(0);
    }
    .hamburger.open span:nth-child(3) {
      transform: translateY(-7px) rotate(-45deg);
    }

    /* ============================================================
       MOBILE MENU DRAWER
       ============================================================ */
    .mobile-menu {
      display: none;
      position: fixed;
      /* starts right below navbar (accounts for safe area too) */
      top: calc(var(--navbar-height) + env(safe-area-inset-top, 0px));
      left: 0;
      right: 0;
      background: rgba(255, 245, 235, 0.99);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      z-index: 9998;
      border-bottom: 1px solid var(--border-subtle);
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      /* Smooth slide-down */
      transform: translateY(-8px);
      opacity: 0;
      transition: transform 0.25s ease, opacity 0.25s ease;
      flex-direction: column;
      padding: 0;
      overflow: hidden;
    }

    .mobile-menu.active {
      display: flex;
      transform: translateY(0);
      opacity: 1;
    }

    /* inner wrapper for safe-area aware padding */
    .mobile-menu-inner {
      padding: 0.5rem max(1.5rem, calc(env(safe-area-inset-left) + 1rem));
      padding-right: max(1.5rem, calc(env(safe-area-inset-right) + 1rem));
      padding-bottom: max(1rem, calc(env(safe-area-inset-bottom) + 0.5rem));
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    .mobile-menu a {
      color: #4a4a4a;
      text-decoration: none;
      font-size: 1rem;
      font-weight: 500;
      /* generous tap target */
      padding: 0.95rem 0;
      transition: color 0.2s, padding-left 0.2s;
      border-bottom: 1px solid var(--border-subtle);
      min-height: 52px;
      display: flex;
      align-items: center;
    }

    .mobile-menu a:last-child { border-bottom: none; }
    .mobile-menu a:hover,
    .mobile-menu a:active { color: var(--accent); padding-left: 6px; }

    /* CTA buttons inside mobile menu */
    .mobile-menu .btn-admin,
    .mobile-menu .btn-cta {
      margin: 0.6rem 0;
      text-align: center;
      justify-content: center;
      font-size: 0.95rem;
      padding: 0.75rem 1.4rem;
      min-height: 48px;
      width: 100%;
      border-bottom: none;
    }

    /* ---------- WHATSAPP FLOAT ---------- */
    .whatsapp-float {
      position: fixed;
      bottom: max(24px, calc(env(safe-area-inset-bottom) + 16px));
      right: max(24px, calc(env(safe-area-inset-right) + 16px));
      z-index: 1000;
      transition: all 0.3s ease;
    }

    .whatsapp-float:hover { transform: scale(1.1); }

    .whatsapp-float a {
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      min-width: 44px;
      min-height: 44px;
    }

    .whatsapp-float svg {
      width: 52px;
      height: 52px;
      filter: drop-shadow(0 4px 12px rgba(37,211,102,0.3));
      transition: all 0.3s ease;
    }

    .whatsapp-float svg:hover {
      filter: drop-shadow(0 6px 16px rgba(37,211,102,0.5));
    }

    /* ---------- HERO ---------- */
    .hero { padding: 3rem 0 2rem; }

    .hero-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 3rem;
      align-items: center;
    }

    .hero-left { flex: 1 1 320px; }
    .hero-right { flex: 1 1 280px; }

    .hero-badge {
      font-size: 0.78rem;
      background: var(--accent-light);
      display: inline-block;
      padding: 0.3rem 1rem;
      border-radius: 30px;
      border-left: 2px solid var(--accent);
      margin-bottom: 1.2rem;
      color: var(--accent);
    }

    .hero-desc {
      font-size: clamp(0.9rem, 2vw, 1rem);
      color: #4a4a4a;
      margin-bottom: 1.5rem;
      line-height: 1.6;
      max-width: 520px;
    }

    .btn-group {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1.5rem;
    }

    .trust-badge {
      font-size: 0.78rem;
      border-top: 1px solid var(--border-subtle);
      padding-top: 1.2rem;
      display: flex;
      gap: 1.2rem;
      flex-wrap: wrap;
    }

    .trust-badge span {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      color: #4a4a4a;
    }

    /* ---------- PORTRAIT ---------- */
    .portrait-frame {
      background: linear-gradient(145deg, #fff0e6, #ffe6d9);
      border-radius: 32px;
      padding: 1rem;
      border: 1px solid var(--border-subtle);
      box-shadow: var(--shadow-lg);
    }

    .image-placeholder {
      background: #fff5ee;
      border-radius: 24px;
      min-height: 320px;
      height: auto;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 16px;
      overflow: hidden;
    }

    .profile-image {
      width: 100%;
      height: auto;
      min-height: 260px;
      object-fit: cover;
      border-radius: 20px;
      display: block;
    }

    .avatar-icon {
      font-size: 3rem;
      font-weight: 500;
      background: var(--accent);
      width: 100px;
      height: 100px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #fb923c;
      color: white;
      margin: 2rem auto;
    }

    .caption-overlay {
      margin-top: 1rem;
      text-align: center;
      font-size: 0.82rem;
      letter-spacing: 0.4px;
      color: #4a4a4a;
    }

    /* ---------- TRUST STRIP ---------- */
    .trust-strip {
      background: rgba(255,245,235,0.8);
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      border-radius: 60px;
      padding: 1rem 2rem;
      margin: 0 0 2rem;
    }

    .metrics-grid {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      gap: 1.5rem;
      text-align: center;
    }

    .metric { flex: 1 1 80px; }

    .metric h4 {
      font-size: clamp(1.2rem, 3vw, 1.6rem);
      font-weight: 600;
      color: #1a1a1a;
    }

    .metric span {
      font-size: 0.78rem;
      color: #6b6b6b;
    }

    /* ---------- SERVICES ---------- */
    .services-grid,
    .process-grid,
    .testimonial-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(min(280px, 100%), 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }

    .service-card {
      background: var(--bg-card);
      border-radius: var(--radius-card);
      padding: 1.8rem;
      border: 1px solid var(--border-subtle);
      transition: var(--transition);
    }

    .service-card:hover {
      transform: translateY(-4px);
      border-color: var(--accent);
    }

    .service-icon svg {
      width: 32px;
      height: 32px;
      stroke: var(--accent);
      stroke-width: 1.5;
      fill: none;
      margin-bottom: 1rem;
    }

    .service-title {
      font-size: clamp(1.1rem, 2.5vw, 1.3rem);
      margin-bottom: 0.6rem;
      color: #1a1a1a;
    }

    .outcome {
      font-size: 0.83rem;
      color: var(--accent);
      margin-top: 1rem;
      font-weight: 500;
    }

    /* ---------- PRICING ---------- */
    .pricing-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr));
      gap: 1.5rem;
    }

    .pricing-card {
      background: var(--bg-surface);
      border-radius: var(--radius-md);
      padding: 2rem;
      border: 1px solid var(--border-subtle);
    }

    .pricing-card.premium {
      border-top: 2px solid var(--accent);
      background: rgba(255,245,235,0.95);
    }

    .price-value {
      font-size: clamp(1.4rem, 3vw, 1.8rem);
      font-weight: 600;
      margin: 1rem 0;
      color: #1a1a1a;
    }

    /* ============================================================
       PROJECTS — mobile-optimised images
       ============================================================ */
    .project { margin-bottom: 4rem; }

    .project-inner {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      align-items: center;
    }

    .project-media {
      flex: 1 1 280px;
      border-radius: 24px;
      overflow: hidden;
      border: 1px solid var(--border-subtle);
      background: #fff5ee;
      /* fixed aspect ratio so image area is consistent */
      aspect-ratio: 16 / 10;
      position: relative;
      cursor: pointer;
    }

    .project-media::after {
      /* subtle zoom-hint overlay on hover */
      content: '🔍';
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      background: rgba(249,115,22,0.08);
      opacity: 0;
      transition: opacity 0.25s ease;
      border-radius: 24px;
    }

    .project-media:hover::after { opacity: 1; }

    .project-media img {
      /* fill the aspect-ratio container perfectly */
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center top; /* show top of screenshot first */
      display: block;
      border-radius: 0;
      /* crisp rendering on high-DPI screens */
      image-rendering: -webkit-optimize-contrast;
      image-rendering: crisp-edges;
      transition: transform 0.35s ease;
    }

    .project-media:hover img {
      transform: scale(1.04);
    }

    .project-details { flex: 1 1 260px; }

    .project-category {
      font-size: 0.68rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--accent);
    }

    .project-title {
      font-size: clamp(1.2rem, 3vw, 1.6rem);
      margin: 0.5rem 0;
      color: #1a1a1a;
    }

    .project-description {
      color: #4a4a4a;
      line-height: 1.6;
      margin: 0.5rem 0;
      font-size: clamp(0.88rem, 2vw, 1rem);
    }

    .tech-stack {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin: 1rem 0;
    }

    .tech-tag {
      background: var(--accent-light);
      padding: 0.25rem 0.7rem;
      border-radius: 20px;
      font-size: 0.68rem;
      color: var(--accent);
    }

    /* ---------- SKILLS ---------- */
    .skills-section {
      background: rgba(255,245,235,0.6);
      border-radius: 24px;
      padding: 2rem;
      margin-top: 1rem;
    }

    .pills-set {
      display: flex;
      flex-wrap: wrap;
      gap: 0.7rem;
      margin-top: 1rem;
    }

    .pill {
      background: var(--accent-light);
      border: 0.5px solid var(--border-subtle);
      padding: 0.5rem 1.1rem;
      border-radius: 40px;
      font-size: 0.83rem;
      color: var(--accent);
    }

    /* ---------- PROCESS ---------- */
    .process-step {
      background: var(--bg-card);
      border-radius: 24px;
      padding: 1.8rem;
    }

    .step-number {
      font-size: 2rem;
      font-weight: 600;
      color: var(--accent);
      opacity: 0.6;
    }

    /* ---------- TESTIMONIALS ---------- */
    .testimonial-card {
      background: white;
      border-radius: 24px;
      padding: 1.8rem;
      border: 1px solid #efefef;
      transition: all 0.3s ease;
      position: relative;
      box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }

    .testimonial-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 30px rgba(0,0,0,0.08);
    }

    .testimonial-card::before {
      content: '"';
      position: absolute;
      top: 20px;
      left: 24px;
      font-size: 5rem;
      color: var(--accent);
      opacity: 0.15;
      font-family: Georgia, serif;
      line-height: 1;
    }

    .testimonial-text {
      font-style: italic;
      line-height: 1.6;
      margin: 16px 0 20px;
      color: #4a5568;
      position: relative;
      z-index: 1;
      font-size: clamp(0.88rem, 2vw, 1rem);
    }

    .client-avatar {
      width: 50px;
      height: 50px;
      flex-shrink: 0;
      border-radius: 50%;
      background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
      font-size: 1.1rem;
    }

    .client-info { flex: 1; }

    .client-name {
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 4px;
    }

    .client-role {
      font-size: 0.73rem;
      color: #8b8b8b;
    }

    .rating-stars {
      color: #fbbf24;
      font-size: 0.83rem;
      letter-spacing: 2px;
      margin-top: 8px;
    }

    .verified-badge {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      background: #e8f9ef;
      padding: 4px 10px;
      border-radius: 30px;
      font-size: 0.62rem;
      color: #10b981;
      margin-top: 12px;
    }

    /* ---------- CONTACT ---------- */
    .contact-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 3rem;
    }

    .contact-info  { flex: 1 1 260px; }
    .contact-form  { flex: 1.3 1 280px; }

    .social-links {
      display: flex;
      gap: 1rem;
      margin: 2rem 0;
      flex-wrap: wrap;
      align-items: center;
    }

    .social-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #4a4a4a;
      text-decoration: none;
      transition: 0.2s;
      background: var(--accent-light);
      padding: 8px 14px;
      border-radius: 40px;
      font-size: 0.85rem;
      min-height: 40px;
    }

    .social-link:hover {
      background: rgba(249,115,22,0.2);
      color: var(--accent);
      transform: translateY(-2px);
    }

    .social-link svg {
      width: 16px;
      height: 16px;
      stroke: var(--accent);
      stroke-width: 1.5;
      fill: none;
      flex-shrink: 0;
    }

    .form-group { margin-bottom: 1.5rem; }

    input, textarea {
      width: 100%;
      background: rgba(255,245,235,0.9);
      border: 1px solid var(--border-subtle);
      padding: 0.9rem;
      border-radius: 12px;
      color: #1a1a1a;
      font-family: inherit;
      font-size: 1rem;
      -webkit-appearance: none;
      appearance: none;
      min-height: 48px;
    }

    textarea { min-height: 110px; resize: vertical; }

    input:focus, textarea:focus {
      outline: 2px solid var(--accent);
      outline-offset: 2px;
    }

    /* ---------- FOOTER ---------- */
    .footer {
      padding: 2rem 0 max(2.5rem, calc(env(safe-area-inset-bottom) + 2rem));
      text-align: center;
      border-top: 1px solid var(--border-subtle);
    }

    /* ============================================================
       IMAGE MODAL — fullscreen project preview (all devices)
       ============================================================ */
    .image-modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.96);
      z-index: 10000;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding: max(20px, env(safe-area-inset-top)) max(20px, env(safe-area-inset-right))
               max(20px, env(safe-area-inset-bottom)) max(20px, env(safe-area-inset-left));
    }

    .image-modal.active {
      display: flex;
    }

    /* tap anywhere to close */
    .modal-backdrop {
      position: absolute;
      inset: 0;
      cursor: pointer;
    }

    .modal-image {
      max-width: min(95vw, 1200px);
      max-height: 85vh;
      width: auto;
      height: auto;
      object-fit: contain;
      border-radius: 12px;
      box-shadow: 0 25px 80px rgba(0,0,0,0.7);
      position: relative;
      z-index: 1;
      /* crisp on all screens */
      image-rendering: -webkit-optimize-contrast;
    }

    .modal-close {
      position: absolute;
      top: max(16px, env(safe-area-inset-top));
      right: max(20px, env(safe-area-inset-right));
      color: white;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      z-index: 10001;
      background: rgba(255,255,255,0.15);
      border: none;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
    }

    .modal-close:hover,
    .modal-close:active {
      background: rgba(249,115,22,0.6);
    }

    .modal-caption {
      color: rgba(255,255,255,0.6);
      font-size: 0.82rem;
      margin-top: 0.8rem;
      text-align: center;
      position: relative;
      z-index: 1;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */

    /* Tablets */
    @media (max-width: 800px) {
      .nav-links { display: none; }
      .hamburger { display: flex; }

      .hero-left, .hero-right {
        flex: 1 1 100%;
        width: 100%;
      }

      .hero-desc { max-width: 100%; }

      .project-inner { flex-direction: column; }
      .project-media, .project-details {
        width: 100%;
        flex: 1 1 100%;
      }

      /* On mobile, give image a taller aspect for better readability */
      .project-media {
        aspect-ratio: 4 / 3;
        border-radius: 18px;
      }

      .image-placeholder { min-height: 280px; }

      .metrics-grid {
        gap: 1rem;
        justify-content: center;
      }

      section { padding: 3rem 0; }
      .project { margin-bottom: 3rem; }
      .skills-section { padding: 1.5rem; }

      .contact-grid { flex-direction: column; gap: 2rem; }

      .whatsapp-float svg { width: 46px; height: 46px; }
      .hero { padding: 2rem 0 1.5rem; }
    }

    /* Large phones */
    @media (max-width: 640px) {
      .container {
        padding-left: max(1rem, env(safe-area-inset-left));
        padding-right: max(1rem, env(safe-area-inset-right));
      }

      .hero-badge { font-size: 0.7rem; }
      .hero-desc  { font-size: 0.9rem; }

      .trust-badge { gap: 0.7rem; font-size: 0.7rem; }

      .btn-group {
        flex-direction: column;
        width: 100%;
        gap: 0.75rem;
      }

      .btn-group .btn-primary,
      .btn-group .btn-outline {
        width: 100%;
        text-align: center;
        justify-content: center;
      }

      .service-card, .pricing-card, .process-step, .testimonial-card {
        padding: 1.3rem;
      }

      .trust-strip { padding: 0.9rem 1.2rem; }
      .portrait-frame { padding: 0.7rem; }
      .image-placeholder { min-height: 240px; }

      .avatar-icon {
        width: 80px;
        height: 80px;
        font-size: 2.5rem;
      }

      .whatsapp-float {
        bottom: max(14px, env(safe-area-inset-bottom));
        right: 14px;
      }
      .whatsapp-float svg { width: 40px; height: 40px; }

      .social-links { gap: 0.7rem; }
      .social-link { font-size: 0.78rem; padding: 6px 12px; }

      /* mobile: slightly taller image for portrait screenshots */
      .project-media {
        aspect-ratio: 3 / 2;
      }
    }

    /* Small phones */
    @media (max-width: 480px) {
      section { padding: 2rem 0; }

      .services-grid,
      .process-grid,
      .testimonial-grid { grid-template-columns: 1fr; gap: 1.1rem; }

      .pricing-grid { grid-template-columns: 1fr; }

      .tech-tag { font-size: 0.62rem; }

      .footer p { font-size: 0.75rem; }

      .whatsapp-float svg { width: 36px; height: 36px; }

      .trust-badge { flex-direction: row; flex-wrap: wrap; gap: 0.5rem; }

      /* Modal image fills more of small screen */
      .modal-image {
        max-width: 98vw;
        max-height: 80vh;
        border-radius: 8px;
      }
    }

    /* Very small phones (320px) */
    @media (max-width: 360px) {
      .logo { font-size: 0.92rem; }
      .hero-desc { font-size: 0.85rem; }
      .service-card, .pricing-card { padding: 1rem; }
      .btn-primary, .btn-outline { padding: 0.65rem 1.2rem; font-size: 0.88rem; }
    }

    /* Landscape phones */
    @media (max-height: 500px) and (orientation: landscape) {
      .hero { padding: 1.5rem 0; }
      .image-placeholder { min-height: 200px; }
      section { padding: 1.8rem 0; }
      .modal-image { max-height: 80vh; }
      .whatsapp-float svg { width: 32px; height: 32px; }
    }

    /* High-DPI / Retina — extra sharpness */
    @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
      .portrait-frame,
      .service-card,
      .testimonial-card {
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
      }

      .project-media img {
        /* Let browser pick highest quality decoding */
        image-rendering: auto;
      }
    }

    /* Prefers reduced motion */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
      }

      .project-media {
  /* Box ko size ke mutabiq expand hone do */
  width: fit-content; 
  display: block;
  border-radius: 24px;
  overflow: hidden;
  border: 1px solid var(--border-subtle);
  background: #fff5ee;
  
  /* Aspect-ratio hata diya taake image apni asli shape mein rahe */
  aspect-ratio: auto; 
  
  position: relative;
  cursor: pointer;
  margin: 0 auto;
}

.project-media img {
  /* Image apni original width/height le gi */
  display: block;
  max-width: 100%;
  height: auto;
  
  /* Stretch aur zoom band */
  object-fit: contain; 
  transition: transform 0.35s ease;
}
    }
  </style>
</head>
<body>

<!-- ===== NAVBAR (fixed — always visible) ===== -->
<nav class="navbar" id="mainNav">
  <div class="nav-container">
    <div class="logo">Muhammad Ali Khan</div>
    <div class="nav-links">
      <a href="#services">Services</a>
      <a href="#projects">Projects</a>
      <a href="#process">Process</a>
      <a href="#contact">Contact</a>
      @auth
        <a href="{{ url('/dashboard') }}" class="btn-admin">Dashboard</a>
      @else
        <a href="{{ route('login') }}" class="btn-admin">🔐 Admin Login</a>
      @endauth
      <a href="https://calendly.com/softwaredevelopthink8765789/30min" target="_blank" rel="noopener noreferrer" class="btn-cta">Book a Call</a>
    </div>
    <button class="hamburger" id="hamburgerBtn" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</nav>

<!-- ===== MOBILE MENU DRAWER ===== -->
<div class="mobile-menu" id="mobileMenu" role="navigation" aria-label="Mobile navigation">
  <div class="mobile-menu-inner">
    <a href="#services">Services</a>
    <a href="#projects">Projects</a>
    <a href="#process">Process</a>
    <a href="#contact">Contact</a>
    @auth
      <a href="{{ url('/dashboard') }}" class="btn-admin">Dashboard</a>
    @else
      <a href="{{ route('login') }}" class="btn-admin">🔐 Admin Login</a>
    @endauth
    <a href="https://calendly.com/softwaredevelopthink8765789/30min" target="_blank" rel="noopener noreferrer" class="btn-cta">Book a Call</a>
  </div>
</div>

<!-- ===== WHATSAPP FLOAT ===== -->
<div class="whatsapp-float">
  <a href="https://wa.me/923298892952?text=Hello%20Muhammad%20Ali%20Khan,%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 24 24" fill="#25D366" aria-hidden="true">
      <path d="M12.032 2.001c-5.514 0-10 4.486-10 10 0 1.826.496 3.537 1.353 5.006L2.11 21.89l4.944-1.266a9.973 9.973 0 0 0 4.978 1.377c5.514 0 10-4.486 10-10s-4.486-10-10-10zm0 18c-1.617 0-3.14-.459-4.441-1.265l-3.223.826.841-3.129a7.962 7.962 0 0 1-1.176-4.233c0-4.417 3.593-8.01 8-8.01 4.418 0 8.01 3.593 8.01 8.01 0 4.417-3.592 8.01-8.01 8.01z"/>
      <path d="M16.073 12.496c-.26-.13-1.537-.758-1.775-.845-.238-.087-.411-.13-.584.13-.173.26-.67.845-.821 1.019-.151.173-.302.195-.562.065-.26-.13-1.099-.405-2.092-1.292-.773-.69-1.295-1.543-1.447-1.804-.151-.26-.016-.401.114-.53.117-.117.26-.302.39-.453.13-.151.173-.26.26-.433.087-.173.043-.325-.022-.455-.065-.13-.584-1.407-.8-1.926-.211-.506-.426-.437-.584-.445-.156-.008-.347-.008-.52-.008-.173 0-.45.065-.686.325-.236.26-.9.878-.9 2.142 0 1.264.92 2.484 1.048 2.656.13.173 1.81 2.764 4.386 3.875.613.264 1.093.422 1.467.54.616.202 1.177.173 1.621.105.495-.078 1.537-.628 1.754-1.235.217-.607.217-1.127.152-1.235-.065-.108-.238-.173-.498-.303z"/>
    </svg>
  </a>
</div>

<main>
  <div class="container">

    <!-- ===== HERO ===== -->
    <section class="hero">
      <div class="hero-grid">
        <div class="hero-left">
          <div class="hero-badge">✦ Web Solutions Developer</div>
          <h1>Turning your business ideas into functional web solutions.</h1>
          <p class="hero-desc">You need a website or web app that actually works for your business — not just code that looks fancy. I build practical, reliable systems using Laravel and React that help you manage leads, serve customers, or automate daily tasks.</p>
          <div class="btn-group">
            <a href="#contact" class="btn-primary">Discuss your project</a>
            <a href="#projects" class="btn-outline">See real work →</a>
          </div>
          <div class="trust-badge">
            <span>✓ 1+ year building solutions</span>
            <span>✓ 5+ client projects</span>
            <span>✓ Laravel • React • MySQL</span>
          </div>
        </div>
        <div class="hero-right">
          <div class="portrait-frame">
            <div class="image-placeholder">
              <img
                src="{{ asset('images/myimage.png') }}"
                alt="Muhammad Ali Khan - Web Solutions Developer"
                class="profile-image"
                loading="eager"
                onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'avatar-icon\'>MAK</div><div style=\'font-size:0.75rem; color:#9ca3af; margin-bottom:1rem;\'>Muhammad Ali Khan</div>';"
              >
            </div>
            <div class="caption-overlay">Muhammad Ali Khan — Web Solutions Developer</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== TRUST STRIP ===== -->
    <div class="trust-strip">
      <div class="metrics-grid">
        <div class="metric"><h4>1+</h4><span>Year active</span></div>
        <div class="metric"><h4>5+</h4><span>Projects delivered</span></div>
        <div class="metric"><h4>Laravel</h4><span>Backend</span></div>
        <div class="metric"><h4>React</h4><span>Frontend</span></div>
      </div>
    </div>

    <!-- ===== SERVICES ===== -->
    <section id="services">
      <span class="section-label">— what you get</span>.project-media img {
    object-fit: contain;
    background: #fff;
}
      <h2>Solutions that solve actual business problems</h2>
      <div class="services-grid">
        <div class="service-card">
          <div class="service-icon"><svg viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg></div>
          <div class="service-title">MVP to Test Your Idea</div>
          <p class="text-secondary">Get a working version of your product fast. Validate your concept without overbuilding.</p>
          <div class="outcome">Pricing: $1,200 – $2,500</div>
        </div>
        <div class="service-card">
          <div class="service-icon"><svg viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
          <div class="service-title">CRM & Internal Tools</div>
          <p class="text-secondary">Manage clients, track tasks, organize leads. Custom dashboards that fit your workflow.</p>
          <div class="outcome">From $1,800 – $4,500</div>
        </div>
        <div class="service-card">
          <div class="service-icon"><svg viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path d="M4 4v16h16V4H4zm2 2h12v12H6V6zm2 2v8h8V8H8z"/></svg></div>
          <div class="service-title">API & Data Integration</div>
          <p class="text-secondary">Connect your systems, sync data, automate reports. Make your tools talk to each other.</p>
          <div class="outcome">From $800</div>
        </div>
        <div class="service-card">
          <div class="service-icon"><svg viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path d="M9 22V12h6v10"/></svg></div>
          <div class="service-title">Business Websites</div>
          <p class="text-secondary">Booking systems, order management, client portals. Websites that actually do something.</p>
          <div class="outcome">From $1,200 – $3,500</div>
        </div>
      </div>
    </section>

    <!-- ===== PRICING ===== -->
    <section>
      <span class="section-label">— investment</span>
      <h2>Clear pricing. No surprises.</h2>
      <div class="pricing-grid">
        <div class="pricing-card">
          <h3>MVP Package</h3>
          <p class="text-muted">For testing your idea</p>
          <div class="price-value">$1,200 – $2,500</div>
          <p class="text-secondary">Core features, working prototype, 2-4 weeks. You get a functional web app to show investors or early users.</p>
          <a href="#contact" class="btn-outline" style="margin-top:1.5rem; display:inline-block;">Get estimate</a>
        </div>
        <div class="pricing-card premium">
          <h3>Full Web Application</h3>
          <p class="text-muted">For operational business needs</p>
          <div class="price-value">$3,000 – $7,000</div>
          <p class="text-secondary">Custom CRM, admin panel, client portals, reporting. Built to handle your daily operations.</p>
          <a href="https://calendly.com/softwaredevelopthink8765789/30min" target="_blank" rel="noopener noreferrer" class="btn-primary" style="margin-top:1.5rem; display:inline-block;">Book a call</a>
        </div>
        <div class="pricing-card">
          <h3>Hourly Support</h3>
          <p class="text-muted">Maintenance & new features</p>
          <div class="price-value">$35 / hour</div>
          <p class="text-secondary">Fixes, additions, optimizations. Pay only for what you need, when you need it.</p>
          <a href="#contact" class="btn-outline" style="margin-top:1.5rem; display:inline-block;">Contact</a>
        </div>
      </div>
    </section>

    <!-- ===== PROJECTS ===== -->
    <section id="projects">
      <span class="section-label">— recent work</span>
      <h2>Real projects that helped real businesses</h2>

      @if(isset($projects[0]))
      <div class="project">
        <div class="project-inner">
          <div class="project-media" onclick="openFullscreen('{{ asset($projects[0]->image) }}', '{{ $projects[0]->title }}')" role="button" aria-label="View {{ $projects[0]->title }} fullscreen" tabindex="0">
            <img src="{{ asset($projects[0]->image) }}" alt="{{ $projects[0]->title }}" loading="lazy" decoding="async">
          </div>
          <div class="project-details">
            <div class="project-category">{{ strtoupper($projects[0]->tech_stack) }}</div>
            <h3 class="project-title">{{ $projects[0]->title }}</h3>
            <div class="project-description">{{ $projects[0]->description }}</div>
            <div class="tech-stack">
              @foreach(explode(',', $projects[0]->tech_stack) as $tag)
                <span class="tech-tag">{{ trim($tag) }}</span>
              @endforeach
            </div>
            <div class="outcome">→ {{ $projects[0]->outcome }}</div>
          </div>
        </div>
      </div>
      @endif

      @if(isset($projects[1]))
      <div class="project">
        <div class="project-inner" style="flex-direction: row-reverse; flex-wrap: wrap;">
          <div class="project-media" onclick="openFullscreen('{{ asset($projects[1]->image) }}', '{{ $projects[1]->title }}')" role="button" aria-label="View {{ $projects[1]->title }} fullscreen" tabindex="0">
            <img src="{{ asset($projects[1]->image) }}" alt="{{ $projects[1]->title }}" loading="lazy" decoding="async">
          </div>
          <div class="project-details">
            <div class="project-category">{{ strtoupper($projects[1]->tech_stack) }}</div>
            <h3 class="project-title">{{ $projects[1]->title }}</h3>
            <div class="project-description">{{ $projects[1]->description }}</div>
            <div class="tech-stack">
              @foreach(explode(',', $projects[1]->tech_stack) as $tag)
                <span class="tech-tag">{{ trim($tag) }}</span>
              @endforeach
            </div>
            <div class="outcome">→ {{ $projects[1]->outcome }}</div>
          </div>
        </div>
      </div>
      @endif

      @if(isset($projects[2]))
      <div class="project">
        <div class="project-inner">
          <div class="project-media" onclick="openFullscreen('{{ asset($projects[2]->image) }}', '{{ $projects[2]->title }}')" role="button" aria-label="View {{ $projects[2]->title }} fullscreen" tabindex="0">
            <img src="{{ asset($projects[2]->image) }}" alt="{{ $projects[2]->title }}" loading="lazy" decoding="async">
          </div>
          <div class="project-details">
            <div class="project-category">{{ strtoupper($projects[2]->tech_stack) }}</div>
            <h3 class="project-title">{{ $projects[2]->title }}</h3>
            <div class="project-description">{{ $projects[2]->description }}</div>
            <div class="tech-stack">
              @foreach(explode(',', $projects[2]->tech_stack) as $tag)
                <span class="tech-tag">{{ trim($tag) }}</span>
              @endforeach
            </div>
            <div class="outcome">→ {{ $projects[2]->outcome }}</div>
          </div>
        </div>
      </div>
      @endif
    </section>

    <!-- ===== TECH STACK ===== -->
    <section>
      <span class="section-label">— tech stack</span>
      <h2>Tools I use to build your solution</h2>
      <div class="skills-section">
        <div class="pills-set">
          <span class="pill">Laravel</span>
          <span class="pill">PHP</span>
          <span class="pill">React</span>
          <span class="pill">JavaScript</span>
          <span class="pill">MySQL</span>
          <span class="pill">REST APIs</span>
          <span class="pill">Git</span>
          <span class="pill">Tailwind</span>
          <span class="pill">Bootstrap</span>
          <span class="pill">Livewire</span>
          <span class="pill">Blade</span>
          <span class="pill">HTML/CSS</span>
        </div>
        <p class="text-muted" style="margin-top:1.5rem;">I focus on what works — reliable frameworks and clean code that you can actually maintain later.</p>
      </div>
    </section>

    <!-- ===== HOW I WORK ===== -->
    <section>
      <span class="section-label">— how I work</span>
      <div style="max-width: 800px;">
        <h2>Your business goals first. Code second.</h2>
        <p class="text-secondary" style="font-size: clamp(0.95rem, 2vw, 1.1rem); margin: 1rem 0;">I don't just write code and disappear. I listen to what you need, then build something that actually helps — whether that's automating a manual process, getting customer orders online, or giving you a dashboard to see what's happening in your business.</p>
        <p class="text-muted">One year in, I've learned that the best projects come from understanding the problem first. Tell me what frustrates you about your current process, and I'll tell you if technology can fix it.</p>
      </div>
    </section>

    <!-- ===== PROCESS ===== -->
    <section id="process">
      <span class="section-label">— simple process</span>
      <h2>How we work together</h2>
      <div class="process-grid">
        <div class="process-step"><div class="step-number">01</div><h3>Tell me your problem</h3><p class="text-muted">We hop on a quick call. You explain what you need, I ask questions to understand.</p></div>
        <div class="process-step"><div class="step-number">02</div><h3>I propose a solution</h3><p class="text-muted">Clear scope, timeline, and price. No vague promises.</p></div>
        <div class="process-step"><div class="step-number">03</div><h3>We build together</h3><p class="text-muted">Weekly updates. You see progress. Feedback is easy.</p></div>
        <div class="process-step"><div class="step-number">04</div><h3>Launch & support</h3><p class="text-muted">We put it live. I stick around to fix anything that comes up.</p></div>
      </div>
    </section>

    <!-- ===== TESTIMONIALS ===== -->
    <section>
      <span class="section-label">— client feedback</span>
      <h2>What my clients say</h2>
      <div class="testimonial-grid">
        @if ($testimonials->isNotEmpty())
          @foreach ($testimonials as $testimonial)
          <div class="testimonial-card">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:8px;">
              <div class="client-avatar">
                {{ strtoupper(substr($testimonial->name, 0, 2)) }}
              </div>
              <div class="client-info">
                <div class="client-name">{{ $testimonial->name }}</div>
                <div class="client-role">{{ $testimonial->role }}</div>
              </div>
            </div>
            <div class="rating-stars">★★★★★</div>
            <div class="testimonial-text">{{ $testimonial->message }}</div>
            <div class="verified-badge">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
              Verified Client
            </div>
          </div>
          @endforeach
        @else
          <p>No testimonials found.</p>
        @endif
      </div>
    </section>

    <!-- ===== CONTACT ===== -->
    <section id="contact">
      <div class="contact-grid">
        <div class="contact-info">
          <span class="section-label">— start here</span>
          <h2>Let's talk about your project.</h2>
          <p class="text-secondary" style="margin:1rem 0;">Tell me what you need. No pressure, just a conversation to see if I can help.</p>
          <div class="social-links">
            <a href="mailto:hello@makhan.dev" class="social-link">
              <svg viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
              hello@makhan.dev
            </a>
            <a href="#" class="social-link">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
              LinkedIn
            </a>
            <a href="#" class="social-link">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 00-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0020 4.77 5.07 5.07 0 0019.91 1S18.73.65 16 2.48a13.38 13.38 0 00-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 005 4.77a5.44 5.44 0 00-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 009 18.13V22"/></svg>
              GitHub
            </a>
            <a href="https://wa.me/923298892952" target="_blank" rel="noopener noreferrer" class="social-link">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
              WhatsApp
            </a>
          </div>
        </div>
        <div class="contact-form">
          @if(session('success'))
            <div style="background:#d4edda; color:#155724; padding:15px; border-radius:12px; margin-bottom:15px;">
              {{ session('success') }}
            </div>
          @endif
          <form action="{{ route('contact.store') }}" method="POST" novalidate>
            @csrf
            <div class="form-group">
              <input type="text" name="name" placeholder="Your name" required autocomplete="name">
            </div>
            <div class="form-group">
              <input type="email" name="email" placeholder="Email address" required autocomplete="email">
            </div>
            <div class="form-group">
              <textarea name="message" placeholder="What would you like to build? Or what problem needs solving?" required></textarea>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;">Send message →</button>
          </form>
        </div>
      </div>
    </section>

  </div><!-- /container -->

  <footer class="footer">
    <div class="container">
      <p>© 2025 Muhammad Ali Khan — Building web solutions for businesses</p>
      <div style="margin-top:1rem; gap:1.5rem; display:flex; justify-content:center; font-size:0.78rem; flex-wrap:wrap;">
        <span style="color:#6b6b6b;">Hand-coded HTML/CSS</span>
      </div>
    </div>
  </footer>
</main>

<!-- ===== IMAGE MODAL (fullscreen preview — all devices) ===== -->
<div id="imageModal" class="image-modal" role="dialog" aria-modal="true" aria-label="Fullscreen image view">
  <!-- backdrop click closes modal -->
  <div class="modal-backdrop" onclick="closeFullscreen()" aria-hidden="true"></div>
  <button class="modal-close" onclick="closeFullscreen()" aria-label="Close fullscreen">✕</button>
  <img id="modalImage" class="modal-image" alt="Project screenshot fullscreen" loading="lazy">
  <div id="modalCaption" class="modal-caption"></div>
</div>

<script>
  /* ================================================================
     NAVBAR — scrolled shadow
  ================================================================ */
  (function() {
    var nav = document.getElementById('mainNav');
    function onScroll() {
      if (window.scrollY > 10) {
        nav.classList.add('scrolled');
      } else {
        nav.classList.remove('scrolled');
      }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  })();

  /* ================================================================
     MOBILE HAMBURGER MENU
  ================================================================ */
  (function() {
    var btn  = document.getElementById('hamburgerBtn');
    var menu = document.getElementById('mobileMenu');

    function openMenu() {
      menu.classList.add('active');
      btn.classList.add('open');
      btn.setAttribute('aria-expanded', 'true');
      btn.setAttribute('aria-label', 'Close menu');
    }

    function closeMenu() {
      menu.classList.remove('active');
      btn.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
      btn.setAttribute('aria-label', 'Open menu');
    }

    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      if (menu.classList.contains('active')) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    /* Close on any nav link tap */
    menu.querySelectorAll('a').forEach(function(link) {
      link.addEventListener('click', closeMenu);
    });

    /* Close on outside tap */
    document.addEventListener('click', function(e) {
      if (menu.classList.contains('active') &&
          !btn.contains(e.target) &&
          !menu.contains(e.target)) {
        closeMenu();
      }
    });

    /* Close on Escape */
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && menu.classList.contains('active')) {
        closeMenu();
        btn.focus();
      }
    });
  })();

  /* ================================================================
     PROJECT IMAGE FULLSCREEN MODAL
  ================================================================ */
  function openFullscreen(src, caption) {
    var modal   = document.getElementById('imageModal');
    var img     = document.getElementById('modalImage');
    var cap     = document.getElementById('modalCaption');

    img.src            = src;
    cap.textContent    = caption || '';
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';

    /* Scroll-lock for iOS Safari */
    document.documentElement.style.overflow = 'hidden';
  }

  function closeFullscreen() {
    var modal = document.getElementById('imageModal');
    var img   = document.getElementById('modalImage');

    modal.classList.remove('active');
    document.body.style.overflow = '';
    document.documentElement.style.overflow = '';

    /* Clear src after fade so no flash */
    setTimeout(function() {
      if (!modal.classList.contains('active')) img.src = '';
    }, 300);
  }

  /* Keyboard: Escape closes modal */
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      if (document.getElementById('imageModal').classList.contains('active')) {
        closeFullscreen();
      }
    }
  });

  /* Keyboard: Enter/Space activates project-media cards */
  document.querySelectorAll('.project-media[tabindex]').forEach(function(el) {
    el.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        el.click();
      }
    });
  });
</script>

</body>
</html>