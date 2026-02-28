<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maria — Entrepreneur & Information Strategist</title>
    <meta name="description" content="Hi, I am Maria — an entrepreneur. I simplify information into meaningful context with purpose-driven tools. Creating clarity and excellence in every interaction.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;0,800;1,400;1,700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --forest: #1a3d2b;
            --forest-light: #2a5e42;
            --gold: #c9a84c;
            --gold-light: #e8d48b;
            --cream: #faf8f3;
            --cream-dark: #f0ece3;
            --charcoal: #2c2c2c;
            --warm-gray: #6b6459;
        }
        * { scroll-behavior: smooth; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--cream); color: var(--charcoal); margin: 0; }

        /* Gold accent bar */
        .accent-bar { height: 3px; background: linear-gradient(90deg, var(--forest), var(--gold), var(--forest-light), var(--gold-light), var(--forest)); background-size: 300%; animation: shimmer 6s linear infinite; }
        @keyframes shimmer { 0%{background-position:0%}100%{background-position:300%} }

        /* Navbar */
        .navbar { background: rgba(250,248,243,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--cream-dark); padding: 0.8rem 0; }
        .brand-logo { height: 48px; }
        .brand-text { font-family: 'Cormorant Garamond', serif; font-weight: 700; font-size: 1.6rem; color: var(--forest); letter-spacing: -0.5px; text-decoration: none; }
        .brand-text span { font-style: italic; color: var(--gold); }
        /* Olivia Kibaba style CSS logo */
        .css-logo { display: inline-flex; align-items: center; position: relative; padding: 6px 14px; text-decoration: none; cursor: pointer; }
        .css-logo::before { content:''; position: absolute; top:0; left:0; width: 22px; height: 22px; border-top: 2px solid var(--forest); border-left: 2px solid var(--forest); }
        .css-logo::after { content:''; position: absolute; bottom:0; right:0; width: 22px; height: 22px; border-bottom: 2px solid var(--forest); border-right: 2px solid var(--forest); }
        .css-logo .logo-bold { font-family: 'Inter', sans-serif; font-weight: 800; font-size: 1.15rem; letter-spacing: 3px; text-transform: uppercase; color: var(--forest); }
        .css-logo .logo-script { font-family: 'Cormorant Garamond', serif; font-style: italic; font-weight: 600; font-size: 1.3rem; color: var(--gold); margin-left: 6px; letter-spacing: 0.5px; }
        .nav-link-custom { font-size: 0.85rem; font-weight: 600; color: var(--warm-gray); padding: 0.5rem 1.1rem; border-radius: 100px; transition: all 0.25s; text-decoration: none; letter-spacing: 0.3px; }
        .nav-link-custom:hover { background: rgba(26,61,43,0.06); color: var(--forest); }
        .nav-link-custom.active { background: var(--forest); color: #fff !important; }

        /* Hero */
        .hero-section { background: linear-gradient(160deg, var(--cream) 0%, #eef5ea 40%, var(--cream-dark) 100%); padding: 100px 0 90px; position: relative; overflow: hidden; }
        .hero-section::before { content: ''; position: absolute; top: -100px; right: -100px; width: 500px; height: 500px; background: radial-gradient(circle, rgba(201,168,76,0.08) 0%, transparent 70%); }
        .hero-section::after { content: ''; position: absolute; bottom: -80px; left: -80px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(26,61,43,0.05) 0%, transparent 70%); }
        .hero-content { position: relative; z-index: 2; }
        .hero-label { font-size: 0.72rem; font-weight: 800; letter-spacing: 4px; text-transform: uppercase; color: var(--gold); }
        .hero-title { font-family: 'Playfair Display', serif; font-size: clamp(2.6rem, 5.5vw, 4.2rem); line-height: 1.08; letter-spacing: -2px; color: var(--forest); }
        .hero-title em { font-style: italic; color: var(--gold); }
        .hero-bio { font-size: 1.15rem; line-height: 1.8; color: var(--warm-gray); max-width: 520px; }
        .hero-logo-wrapper { position: relative; z-index: 2; }
        .hero-logo-img { width: 100%; max-width: 380px; border-radius: 24px; box-shadow: 0 30px 80px rgba(26,61,43,0.12); }
        .btn-forest { background: var(--forest); color: #fff; border: none; border-radius: 100px; padding: 0.7rem 2.2rem; font-weight: 600; font-size: 0.92rem; transition: all 0.3s; }
        .btn-forest:hover { background: var(--forest-light); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(26,61,43,0.25); }
        .btn-gold-outline { border: 2px solid var(--gold); color: var(--forest); border-radius: 100px; padding: 0.65rem 2.2rem; font-weight: 600; font-size: 0.92rem; transition: all 0.3s; background: transparent; }
        .btn-gold-outline:hover { background: var(--gold); color: #fff; transform: translateY(-2px); }

        /* Section headings */
        .section-label { font-size: 0.7rem; font-weight: 800; letter-spacing: 3.5px; text-transform: uppercase; color: var(--gold); }
        .section-title { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; color: var(--forest); }

        /* Services */
        .services-section { padding: 90px 0; background: #fff; }
        .service-card { background: var(--cream); border-radius: 18px; padding: 2.2rem; transition: all 0.3s; border: 1px solid transparent; height: 100%; }
        .service-card:hover { transform: translateY(-6px); box-shadow: 0 18px 50px rgba(26,61,43,0.08); border-color: var(--gold-light); }
        .service-icon { width: 56px; height: 56px; background: linear-gradient(135deg, var(--forest), var(--forest-light)); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: var(--gold-light); font-size: 1.4rem; margin-bottom: 1.3rem; }
        .service-card h4 { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.15rem; color: var(--forest); }
        .service-card p { font-size: 0.9rem; color: var(--warm-gray); line-height: 1.7; }

        /* Blog posts */
        .posts-section { padding: 90px 0; }
        .post-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 3px 18px rgba(0,0,0,0.04); transition: all 0.3s; cursor: pointer; border: 1px solid rgba(0,0,0,0.04); }
        .post-card:hover { transform: translateY(-6px); box-shadow: 0 14px 40px rgba(26,61,43,0.1); }
        .post-card img { width: 100%; height: 220px; object-fit: cover; transition: transform 0.5s; display: block; }
        .post-card:hover img { transform: scale(1.05); }
        .post-card-body { padding: 1.5rem; }
        .post-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; line-height: 1.35; color: var(--forest); margin-bottom: 0.5rem; }
        .post-excerpt { font-size: 0.87rem; color: var(--warm-gray); line-height: 1.65; }
        .tag { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 0.3em 0.85em; border-radius: 100px; }
        .tag-design    { background: rgba(26,61,43,0.08); color: var(--forest); }
        .tag-lifestyle { background: rgba(201,168,76,0.15); color: #7a6400; }
        .tag-travel    { background: rgba(56,189,248,0.1); color: #0369a1; }
        .tag-food      { background: rgba(251,146,60,0.12); color: #c2410c; }
        .tag-beauty    { background: rgba(167,139,250,0.12); color: #6d28d9; }
        .tag-culture   { background: rgba(52,211,153,0.1); color: #065f46; }

        /* About */
        .about-section { padding: 90px 0; background: var(--forest); color: #fff; position: relative; overflow: hidden; }
        .about-section::before { content:''; position: absolute; top: 0; right: 0; width: 50%; height: 100%; background: radial-gradient(circle at 80% 30%, rgba(201,168,76,0.1) 0%, transparent 60%); }
        .about-quote { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-style: italic; line-height: 1.5; color: var(--gold-light); }

        /* Newsletter */
        .newsletter-section { padding: 80px 0; background: linear-gradient(135deg, var(--forest), var(--forest-light)); }

        /* Footer */
        footer { background: var(--charcoal); color: rgba(255,255,255,0.55); padding: 50px 0 24px; font-size: 0.88rem; }
        footer a { color: rgba(255,255,255,0.45); text-decoration: none; transition: color 0.2s; }
        footer a:hover { color: var(--gold); }
        .footer-brand { font-family: 'Cormorant Garamond', serif; font-weight: 700; font-size: 1.5rem; color: #fff; }
        .footer-brand span { color: var(--gold); font-style: italic; }

        /* Modal */
        .modal-content { border: none; border-radius: 18px; overflow: hidden; }
        .modal-hero { width: 100%; height: 360px; object-fit: cover; display: block; }
        .article-body { font-family: Georgia, serif; font-size: 1.08rem; line-height: 1.85; color: #454545; }
        .article-body h2 { font-family: 'Inter', sans-serif; font-weight: 800; font-size: 1.3rem; color: var(--forest); margin-top: 2.5rem; margin-bottom: 1rem; }
        .article-body blockquote { border-left: 4px solid var(--gold); padding: 1rem 1.5rem; background: rgba(201,168,76,0.06); border-radius: 0 10px 10px 0; font-style: italic; color: #666; }

        /* Back to top */
        #btt { position: fixed; bottom: 28px; right: 28px; width: 44px; height: 44px; background: var(--forest); color: var(--gold-light); border: none; border-radius: 50%; display: none; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 6px 20px rgba(26,61,43,0.3); z-index: 9999; font-size: 1.1rem; transition: all 0.2s; }
        #btt:hover { background: var(--forest-light); transform: translateY(-3px); }

        /* Admin */
        .admin-badge { background: var(--forest); color: var(--gold-light); font-size: 0.72rem; font-weight: 700; padding: 0.3em 0.8em; border-radius: 100px; }
        .btn-write { background: var(--forest); color: #fff; border: none; border-radius: 100px; padding: 0.45rem 1.3rem; font-size: 0.88rem; font-weight: 600; transition: all 0.2s; }
        .btn-write:hover { background: var(--forest-light); color: #fff; transform: translateY(-1px); }
        .editor-toolbar { background: #f8f9fa; border-bottom: 1px solid #dee2e6; padding: 0.6rem 1rem; }
        #editor { min-height: 220px; padding: 1.2rem; outline: none; font-family: Georgia, serif; font-size: 1rem; line-height: 1.8; color: #444; }
        #editor:empty:before { content: attr(data-placeholder); color: #aaa; }
        .img-preview { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; display: none; }
        .img-preview.show { display: block; }

        /* SweetAlert2 must appear above admin panel */
        .swal2-container { z-index: 20000 !important; }

        /* Admin Dashboard Panel */
        .admin-panel { position: fixed; top: 0; right: -520px; width: 500px; max-width: 92vw; height: 100vh; background: #fff; z-index: 10000; box-shadow: -8px 0 40px rgba(0,0,0,0.15); transition: right 0.4s cubic-bezier(0.22,1,0.36,1); overflow-y: auto; }
        .admin-panel.open { right: 0; }
        .admin-overlay { position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); z-index: 9999; opacity:0; pointer-events:none; transition: opacity 0.3s; }
        .admin-overlay.open { opacity:1; pointer-events:all; }
        .admin-panel-header { background: var(--forest); color:#fff; padding: 1.5rem; position:sticky; top:0; z-index:2; }
        .admin-tab { border:none; background:none; color: rgba(255,255,255,0.6); font-weight:600; font-size:0.82rem; padding: 0.5rem 1rem; border-radius:100px; cursor:pointer; transition:all 0.2s; }
        .admin-tab.active { background:rgba(255,255,255,0.15); color:#fff; }
        .admin-tab:hover { color:#fff; }
        .admin-post-item { padding:1rem 1.5rem; border-bottom:1px solid #f0f0f0; display:flex; gap:1rem; align-items:center; transition: background 0.2s; }
        .admin-post-item:hover { background: var(--cream); }
        .admin-post-thumb { width:60px; height:60px; border-radius:10px; object-fit:cover; flex-shrink:0; }
        .admin-post-info { flex:1; min-width:0; }
        .admin-post-title { font-family:'Playfair Display',serif; font-weight:700; font-size:0.95rem; color:var(--forest); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .admin-post-meta { font-size:0.75rem; color:var(--warm-gray); }
        .admin-actions { display:flex; gap:4px; flex-shrink:0; }
        .admin-actions button { width:32px; height:32px; border-radius:8px; border:1px solid #e0e0e0; background:#fff; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s; font-size:0.82rem; }
        .admin-actions button:hover { background:var(--cream); border-color:var(--gold); }
        .status-dot { width:8px; height:8px; border-radius:50%; display:inline-block; margin-right:4px; }
        .status-published { background:#22c55e; }
        .status-draft { background:#f59e0b; }
        .status-scheduled { background:#3b82f6; }
        .status-archived { background:#9ca3af; }

        /* Preview banner */
        .preview-banner { position:fixed; top:0; left:0; right:0; background: linear-gradient(90deg, var(--gold), var(--forest)); color:#fff; padding:0.6rem 1.5rem; z-index:11000; display:none; align-items:center; justify-content:space-between; font-size:0.88rem; font-weight:600; }
        .preview-banner.show { display:flex; }

        /* Animations */
        .fade-up { opacity: 0; transform: translateY(30px); transition: all 0.7s cubic-bezier(0.22, 1, 0.36, 1); }
        .fade-up.visible { opacity: 1; transform: translateY(0); }

        @media (max-width: 767px) {
            .hero-section { padding: 70px 0 60px; }
            .hero-title { font-size: 2.2rem; letter-spacing: -1px; }
            .about-quote { font-size: 1.4rem; }
            .admin-panel { width: 100%; right: -100%; }
        }
    </style>
</head>
<body x-data="mariasBlog()">
<input type="hidden" id="server-admin" value="{{ $isAdmin ? '1' : '0' }}">

<!-- Accent bar -->
<div class="accent-bar"></div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top" style="top:3px;">
    <div class="container">
        <a class="css-logo" href="#top" @dblclick.prevent="handleLogoSecret($event)">
            <span class="logo-bold">MARIA</span>
            <span class="logo-script">Maria</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <div class="d-flex flex-wrap gap-1 ms-auto py-2 py-lg-0 align-items-center">
                <a class="nav-link-custom active" href="#top" onclick="return filter('all', this)">Home</a>
                <a class="nav-link-custom" href="#services">Services</a>
                <a class="nav-link-custom" href="#posts" onclick="return filter('all', this)">Blog</a>
                <a class="nav-link-custom" href="#about">About</a>
                <a class="nav-link-custom" href="#newsletter">Contact</a>

                <!-- Admin controls: ONLY visible when Maria is logged in -->
                <template x-if="isAdmin">
                    <div class="d-flex align-items-center gap-2 ms-3">
                        <span class="admin-badge"><i class="bi bi-shield-check me-1"></i>Admin</span>
                        <button class="btn-write d-flex align-items-center gap-2" @click="openAdminPanel()">
                            <i class="bi bi-grid"></i> Dashboard
                        </button>
                        <button class="btn-write d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#writeModal">
                            <i class="bi bi-pencil-square"></i> Write
                        </button>
                        <form method="POST" action="/admin/logout" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light border rounded-circle" title="Sign out">
                                <i class="bi bi-box-arrow-right text-muted"></i>
                            </button>
                        </form>
                    </div>
                </template>
            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero-section" id="top">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6 hero-content">
                <p class="hero-label mb-3">✨ Entrepreneur & Information Strategist</p>
                <h1 class="hero-title mb-4">Simplifying <em>information</em><br>into meaningful<br>context.</h1>
                <p class="hero-bio mb-5">✨ Hi, I am Maria — an entrepreneur. I simplify information into meaningful context with purpose-driven tools. Creating clarity and excellence in every interaction. ✨</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#services" class="btn-forest text-decoration-none">Explore Services</a>
                    <a href="#posts" class="btn-gold-outline text-decoration-none">Read My Blog</a>
                </div>
            </div>
            <div class="col-lg-6 text-center hero-logo-wrapper">
                <img src="/maria-logo.png" alt="Maria — Turning information into meaningful context" class="hero-logo-img">
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section class="services-section" id="services">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <span class="section-label d-block mb-2">What I Do</span>
            <h2 class="section-title">Purpose-Driven Solutions</h2>
            <p class="text-muted mx-auto mt-3" style="max-width:550px;">I help individuals and businesses transform raw information into clear, actionable context that drives results.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 fade-up">
                <div class="service-card">
                    <div class="service-icon"><i class="bi bi-lightbulb"></i></div>
                    <h4>Strategic Clarity</h4>
                    <p>Distilling complex information into clear strategies that align with your vision and goals.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-up">
                <div class="service-card">
                    <div class="service-icon"><i class="bi bi-tools"></i></div>
                    <h4>Purpose-Driven Tools</h4>
                    <p>Building and leveraging tools that create efficiency and meaningful outcomes at every step.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-up">
                <div class="service-card">
                    <div class="service-icon"><i class="bi bi-chat-square-text"></i></div>
                    <h4>Content Strategy</h4>
                    <p>Crafting compelling narratives that communicate your brand message with precision and authenticity.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 fade-up">
                <div class="service-card">
                    <div class="service-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <h4>Growth Advisory</h4>
                    <p>Guiding entrepreneurs through transformative growth with clarity, data, and actionable insights.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BLOG POSTS -->
<section class="posts-section" id="posts">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end border-bottom pb-4 mb-5" style="border-color:var(--cream-dark)!important;">
            <div>
                <span class="section-label d-block mb-1" id="filter-label">All Topics</span>
                <h2 class="section-title mb-0">Latest Articles</h2>
            </div>
            <div class="d-flex gap-1 flex-wrap d-none d-md-flex" id="topic-nav">
                <a class="nav-link-custom active" href="#posts" onclick="return filter('all', this)">All</a>
                <a class="nav-link-custom" href="#posts" onclick="return filter('Design', this)">Design</a>
                <a class="nav-link-custom" href="#posts" onclick="return filter('Lifestyle', this)">Lifestyle</a>
                <a class="nav-link-custom" href="#posts" onclick="return filter('Travel', this)">Travel</a>
                <a class="nav-link-custom" href="#posts" onclick="return filter('Food', this)">Food</a>
                <a class="nav-link-custom" href="#posts" onclick="return filter('Beauty', this)">Beauty</a>
                <a class="nav-link-custom" href="#posts" onclick="return filter('Culture', this)">Culture</a>
            </div>
        </div>
        <div class="row g-4" id="posts-grid"></div>
        <div class="text-center py-5 d-none" id="no-results">
            <i class="bi bi-search display-4 text-muted opacity-50 d-block mb-3"></i>
            <p class="text-muted">No posts found. Try a different topic.</p>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="about-section" id="about">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-5">
                <span class="section-label d-block mb-2" style="color:var(--gold-light);">About Maria</span>
                <h2 style="font-family:'Playfair Display',serif; font-size:2.4rem; font-weight:800; letter-spacing:-1px;">The Entrepreneur<br>Behind the Vision</h2>
                <p class="mt-4" style="color:rgba(255,255,255,0.7); line-height:1.8;">I'm Maria — an entrepreneur passionate about transforming how people engage with information. Every project I touch is infused with purpose, clarity, and a deep commitment to excellence.</p>
                <p style="color:rgba(255,255,255,0.7); line-height:1.8;">I bring purpose and ideas to life — like leaves on a growing tree, each one matters. Turning information into meaningful context is not just what I do, it's who I am.</p>
            </div>
            <div class="col-lg-6 offset-lg-1">
                <p class="about-quote">"I simplify information into meaningful context with purpose-driven tools — creating clarity and excellence in every interaction."</p>
                <div class="d-flex gap-3 mt-4">
                    <div class="text-center">
                        <div style="font-size:2rem; font-weight:800; color:var(--gold);">50+</div>
                        <div style="font-size:0.78rem; color:rgba(255,255,255,0.5); text-transform:uppercase; letter-spacing:1px;">Projects</div>
                    </div>
                    <div style="width:1px; background:rgba(255,255,255,0.1);"></div>
                    <div class="text-center">
                        <div style="font-size:2rem; font-weight:800; color:var(--gold);">5+</div>
                        <div style="font-size:0.78rem; color:rgba(255,255,255,0.5); text-transform:uppercase; letter-spacing:1px;">Years</div>
                    </div>
                    <div style="width:1px; background:rgba(255,255,255,0.1);"></div>
                    <div class="text-center">
                        <div style="font-size:2rem; font-weight:800; color:var(--gold);">100%</div>
                        <div style="font-size:0.78rem; color:rgba(255,255,255,0.5); text-transform:uppercase; letter-spacing:1px;">Purpose</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter-section" id="newsletter">
    <div class="container text-center text-white">
        <div class="col-lg-6 mx-auto">
            <p class="mb-2" style="letter-spacing:3px;font-size:0.72rem;text-transform:uppercase;color:var(--gold-light);font-weight:700;">Stay Connected</p>
            <h2 class="fw-bold mb-3" style="font-family:'Playfair Display',serif; font-size:2.2rem; letter-spacing:-1px;">Never miss an insight.</h2>
            <p class="mb-5" style="opacity:0.8; font-size:1.02rem;">Get my latest articles, tools, and insights straight to your inbox.</p>
            <div class="d-flex gap-2 justify-content-center flex-wrap">
                <input type="email" class="form-control rounded-pill px-4 border-0 shadow-sm" placeholder="Your email address…" style="max-width:320px;font-size:0.95rem;">
                <button class="btn rounded-pill px-5 fw-semibold" style="background:var(--gold);color:var(--forest);">Subscribe</button>
            </div>
            <p class="mt-3 small" style="opacity:0.5;">Unsubscribe anytime, one click.</p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="footer-brand mb-2">Maria</div>
                <p style="max-width:280px; line-height:1.7;">Simplifying information into meaningful context with purpose-driven tools.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#"><i class="bi bi-twitter-x fs-5"></i></a>
                    <a href="#"><i class="bi bi-linkedin fs-5"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2 offset-lg-2">
                <h6 class="text-white fw-bold small mb-3" style="letter-spacing:1.5px;text-transform:uppercase;">Topics</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" onclick="return filter('Design')">Design</a></li>
                    <li class="mb-2"><a href="#" onclick="return filter('Lifestyle')">Lifestyle</a></li>
                    <li class="mb-2"><a href="#" onclick="return filter('Travel')">Travel</a></li>
                    <li class="mb-2"><a href="#" onclick="return filter('Food')">Food</a></li>
                    <li class="mb-2"><a href="#" onclick="return filter('Beauty')">Beauty</a></li>
                    <li class="mb-2"><a href="#" onclick="return filter('Culture')">Culture</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white fw-bold small mb-3" style="letter-spacing:1.5px;text-transform:uppercase;">More</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#about">About Maria</a></li>
                    <li class="mb-2"><a href="#services">Services</a></li>
                    <li class="mb-2"><a href="#newsletter">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="border-top pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2" style="border-color:rgba(255,255,255,0.08)!important;">
            <p class="mb-0 small">&copy; 2026 Maria. All rights reserved.</p>
            <p class="mb-0 small" style="opacity:0.4;">Clarity and excellence in every interaction ✨</p>
        </div>
    </div>
</footer>

<button id="btt" title="Back to top" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="bi bi-arrow-up"></i></button>

<!-- ARTICLE MODAL -->
<div class="modal fade" id="articleModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div style="overflow:hidden;flex-shrink:0;"><img id="m-hero" src="" alt="" class="modal-hero"></div>
            <div class="modal-header border-0 px-4 px-md-5 pt-4 pb-0">
                <div class="me-3">
                    <span id="m-tag" class="tag mb-3 d-inline-block"></span>
                    <h2 id="m-title" class="fw-bold" style="font-family:'Playfair Display',serif; font-size:clamp(1.5rem,3.5vw,2.2rem); letter-spacing:-0.8px; line-height:1.2; color:var(--forest);"></h2>
                    <div class="d-flex align-items-center gap-3 mt-3 text-muted small">
                        <img src="https://ui-avatars.com/api/?name=Maria&background=2a5e42&color=c9a84c&rounded=true&bold=true" width="36" height="36" class="rounded-circle">
                        <div>
                            <span class="fw-semibold d-block" style="font-size:0.88rem;color:var(--forest);">Maria</span>
                            <span id="m-date"></span> &nbsp;·&nbsp; <span id="m-read">5 min read</span>
                        </div>
                    </div>
                </div>
                <button class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 px-md-5 pt-4"><div id="m-body" class="article-body"></div></div>
            <div class="modal-footer border-top px-4 px-md-5 pb-4 pt-3 justify-content-between">
                <small class="text-muted">Share:</small>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-light border rounded-pill px-3"><i class="bi bi-twitter-x me-1"></i>Tweet</button>
                    <button class="btn btn-sm btn-light border rounded-pill px-3" onclick="navigator.clipboard.writeText(location.href)"><i class="bi bi-link me-1"></i>Copy Link</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- LOGIN MODAL -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-body p-5 text-center">
                <img src="/maria-logo.png" width="80" class="mb-3 rounded-3">
                <h5 class="fw-bold mb-1" style="font-family:'Playfair Display',serif;color:var(--forest);">Welcome back, Maria</h5>
                <p class="text-muted small mb-4">Sign in to manage your site.</p>
                <input type="password" id="admin-pass" class="form-control rounded-3 mb-3 text-center" placeholder="Enter your password" style="letter-spacing:3px;">
                <div id="login-error" class="text-danger small mb-3 d-none"><i class="bi bi-exclamation-circle me-1"></i>Incorrect password.</div>
                <button class="btn w-100 rounded-pill text-white fw-semibold py-2" style="background:var(--forest);" onclick="adminLogin()">Sign In</button>
            </div>
        </div>
    </div>
</div>

<!-- WRITE MODAL -->
<div class="modal fade" id="writeModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 px-4 py-3" style="background:var(--cream);">
                <div>
                    <h5 class="modal-title fw-bold mb-0" style="font-family:'Playfair Display',serif; font-size:1.4rem; color:var(--forest);">New Post</h5>
                    <p class="text-muted small mb-0 mt-1">Fill in the details below and publish or schedule.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 px-md-5 py-4">
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:.8px;">Title <span class="text-danger">*</span></label>
                        <input type="text" id="n-title" class="form-control rounded-3 py-3 fw-bold" placeholder="Give your post a compelling headline…" style="font-family:'Playfair Display',serif; font-size:1.2rem;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:.8px;">Topic <span class="text-danger">*</span></label>
                        <select id="n-category" class="form-select rounded-3">
                            <option value="" disabled selected>Choose a topic…</option>
                            <option>Design</option><option>Lifestyle</option><option>Travel</option>
                            <option>Food</option><option>Beauty</option><option>Culture</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:.8px;">Tags</label>
                        <input type="text" id="n-tags" class="form-control rounded-3" placeholder="e.g. minimalism, decor, tips">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:.8px;">Excerpt <span class="text-danger">*</span></label>
                        <input type="text" id="n-excerpt" class="form-control rounded-3" placeholder="A short, engaging description…">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:.8px;">Cover Image</label>
                        <div class="border rounded-3 overflow-hidden">
                            <div class="p-3 bg-light border-bottom d-flex align-items-center gap-3 flex-wrap">
                                <label class="btn btn-sm btn-outline-secondary rounded-pill mb-0" style="cursor:pointer;">
                                    <i class="bi bi-upload me-1"></i>Upload
                                    <input type="file" id="n-img-file" accept="image/*" class="d-none" onchange="previewImage(this)">
                                </label>
                                <span class="text-muted small">or</span>
                                <input type="url" id="n-img-url" class="form-control form-control-sm rounded-3" placeholder="Paste image URL…" style="max-width:260px;" oninput="previewUrl(this.value)">
                            </div>
                            <div class="p-3 text-center">
                                <img id="n-img-preview" src="" alt="Cover preview" class="img-preview rounded-3">
                                <p class="text-muted small mb-0" id="no-preview-hint">Upload or paste URL above.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small text-uppercase" style="letter-spacing:.8px;">Content <span class="text-danger">*</span></label>
                        <div class="border rounded-3 overflow-hidden">
                            <div class="editor-toolbar d-flex gap-1 flex-wrap">
                                <button type="button" class="btn btn-sm btn-light border" onclick="fmt('bold')"><i class="bi bi-type-bold"></i></button>
                                <button type="button" class="btn btn-sm btn-light border" onclick="fmt('italic')"><i class="bi bi-type-italic"></i></button>
                                <button type="button" class="btn btn-sm btn-light border" onclick="fmt('underline')"><i class="bi bi-type-underline"></i></button>
                                <div class="vr my-1"></div>
                                <button type="button" class="btn btn-sm btn-light border" onclick="fmtBlock('h2')"><i class="bi bi-type-h2"></i></button>
                                <button type="button" class="btn btn-sm btn-light border" onclick="fmtBlock('blockquote')"><i class="bi bi-blockquote-left"></i></button>
                                <div class="vr my-1"></div>
                                <button type="button" class="btn btn-sm btn-light border" onclick="fmt('insertUnorderedList')"><i class="bi bi-list-ul"></i></button>
                                <button type="button" class="btn btn-sm btn-light border" onclick="insertLink()"><i class="bi bi-link-45deg"></i></button>
                            </div>
                            <div id="editor" contenteditable="true" data-placeholder="Start writing…"></div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="rounded-3 p-4" style="background:var(--cream);">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Status</label>
                                    <select id="n-status" class="form-select rounded-3" onchange="toggleSchedule(this.value)">
                                        <option value="published">🟢 Publish Now</option>
                                        <option value="scheduled">🕐 Schedule</option>
                                        <option value="draft">📝 Draft</option>
                                    </select>
                                </div>
                                <div class="col-md-6" id="schedule-block" style="display:none;">
                                    <label class="form-label small fw-semibold">Date & Time</label>
                                    <input type="datetime-local" id="n-schedule" class="form-control rounded-3">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 py-3 gap-2" style="background:var(--cream);">
                <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button class="btn rounded-pill px-5 text-white fw-semibold" style="background:var(--forest);" onclick="submitPost()">
                    <i class="bi bi-send me-2"></i><span id="submit-label">Publish Post</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ADMIN DASHBOARD PANEL -->
<div class="admin-overlay" id="adminOverlay" onclick="closeAdminPanel()"></div>
<div class="admin-panel" id="adminPanel">
    <div class="admin-panel-header">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold" style="font-family:'Playfair Display',serif;">Dashboard</h5>
            <button class="btn btn-sm btn-outline-light rounded-circle" onclick="closeAdminPanel()" style="width:32px;height:32px;padding:0;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="d-flex gap-1 flex-wrap">
            <button class="admin-tab active" onclick="filterAdmin('all',this)">All</button>
            <button class="admin-tab" onclick="filterAdmin('published',this)">Published</button>
            <button class="admin-tab" onclick="filterAdmin('draft',this)">Drafts</button>
            <button class="admin-tab" onclick="filterAdmin('scheduled',this)">Scheduled</button>
            <button class="admin-tab" onclick="filterAdmin('archived',this)">Archived</button>
        </div>
    </div>
    <div class="p-3">
        <button class="btn w-100 rounded-pill text-white fw-semibold py-2 mb-3" style="background:var(--forest);" onclick="closeAdminPanel();new bootstrap.Modal(document.getElementById('writeModal')).show();">
            <i class="bi bi-plus-lg me-2"></i>New Post
        </button>
        <button class="btn w-100 rounded-pill fw-semibold py-2 mb-2" style="background:var(--gold);color:var(--forest);" onclick="previewSite()">
            <i class="bi bi-eye me-2"></i>Preview Site
        </button>
    </div>
    <div id="adminPostsList"></div>
    <div class="text-center text-muted py-4 d-none" id="adminEmpty">
        <i class="bi bi-inbox display-5 d-block mb-2 opacity-50"></i>
        <p class="small">No posts in this category.</p>
    </div>
</div>

<!-- PREVIEW BANNER -->
<div class="preview-banner" id="previewBanner">
    <span><i class="bi bi-eye me-2"></i>Preview Mode — You are viewing the site as visitors see it</span>
    <button class="btn btn-sm btn-light rounded-pill px-3 fw-semibold" onclick="exitPreview()">Exit Preview</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
<script>
const allPosts = [
    { id:1, title:"Elevating Spaces with Vibrant Hues", category:"Design", date:"Oct 12, 2026",
      excerpt:"Balancing hot pinks, peaches, and yellows in a modern aesthetic without overwhelming the eye.",
      image:"https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=900&q=80", status:"published",
      content:`<p>When you combine colors like <strong>hot pink</strong> and <em>peach</em>, design magic happens.</p><blockquote>"Color is a power which directly influences the soul." — Kandinsky</blockquote><h2>The 60-30-10 Rule</h2><p>Use a neutral base for 60%, a secondary accent for 30%, and your boldest pop for 10%.</p>` },
    { id:2, title:"The Subtle Art of Typographic Texture", category:"Design", date:"Oct 18, 2026",
      excerpt:"Creative ways to add tactile warmth using 3D typography and beautiful textiles.",
      image:"https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=900&q=80", status:"published",
      content:`<p>Large 3D typography creates an immediate focal point.</p><h2>Mixing Mediums</h2><p>Painted canvases, printed posters, and textile typography coexist beautifully when connected by a cohesive colour palette.</p>` },
    { id:3, title:"5 Minimalist Morning Routines That Work", category:"Lifestyle", date:"Nov 2, 2026",
      excerpt:"Less clutter, more clarity — how to start your day with intention.",
      image:"https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=900&q=80", status:"published",
      content:`<p>The best morning routines aren't complicated — they're consistent.</p><h2>No Screens for 30 Minutes</h2><p>Give your mind quiet before the digital world pours in.</p>` },
    { id:4, title:"Hidden Gems: 10 Days in Coastal Greece", category:"Travel", date:"Nov 15, 2026",
      excerpt:"Beyond Santorini — discovering the quiet, less-traveled Aegean islands.",
      image:"https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80", status:"published",
      content:`<p>Everyone knows Santorini. Far fewer have experienced Folegandros, Milos, or Symi.</p><blockquote>"Not all those who wander are lost." — Tolkien</blockquote>` },
    { id:5, title:"The Art of the Perfect Brunch Spread", category:"Food", date:"Nov 28, 2026",
      excerpt:"From avocado toasts to shakshuka — building a brunch table that impresses every time.",
      image:"https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80", status:"published",
      content:`<p>Brunch tolerates sweet and savory, coffee and mimosas.</p><h2>The Non-Negotiables</h2><ul><li>Good bread</li><li>Eggs done two ways</li><li>Fresh seasonal fruit</li></ul>` },
    { id:6, title:"Clean Beauty in 2026: What Actually Works", category:"Beauty", date:"Dec 3, 2026",
      excerpt:"Separating hype from reality — tested products that earned a permanent spot in my routine.",
      image:"https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=900&q=80", status:"published",
      content:`<p>The clean beauty market has exploded. Not all products are equal.</p><blockquote>"Your skin is not a canvas for every trend."</blockquote>` }
];

let activeFilter = 'all', activeSearch = '', adminFilter = 'all';

document.addEventListener('alpine:init', () => {
    Alpine.data('mariasBlog', () => ({
        isAdmin: document.getElementById('server-admin')?.value === '1',
        allPosts,
        handleLogoSecret(event) {
            window.location.href = '/admin';
        },
        openAdminPanel() {
            document.getElementById('adminPanel').classList.add('open');
            document.getElementById('adminOverlay').classList.add('open');
            renderAdminPosts();
        },
        logout() {
            // Submit the logout form
            document.querySelector('form[action="/admin/logout"]')?.submit();
        }
    }));
});

const ADMIN_PASSWORD = 'maria2026';

function adminLogin() {
    const pass = document.getElementById('admin-pass').value;
    if (pass === ADMIN_PASSWORD) {
        Alpine.evaluate(document.querySelector('[x-data]'), '$data').isAdmin = true;
        bootstrap.Modal.getInstance(document.getElementById('loginModal')).hide();
        document.getElementById('admin-pass').value = '';
        document.getElementById('login-error').classList.add('d-none');
    } else { document.getElementById('login-error').classList.remove('d-none'); }
}

function closeAdminPanel() {
    document.getElementById('adminPanel').classList.remove('open');
    document.getElementById('adminOverlay').classList.remove('open');
}

// Keyboard shortcut: Ctrl+Shift+A for admin login
document.addEventListener('keydown', e => {
    if (e.ctrlKey && e.shiftKey && e.key === 'A') {
        e.preventDefault();
        const data = Alpine.evaluate(document.querySelector('[x-data]'), '$data');
        if (!data.isAdmin) new bootstrap.Modal(document.getElementById('loginModal')).show();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('admin-pass')?.addEventListener('keydown', e => { if (e.key === 'Enter') adminLogin(); });
    renderPosts();
    checkScheduledPosts();
    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.1 });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
});

function tagClass(c) { return ({Design:'tag-design',Lifestyle:'tag-lifestyle',Travel:'tag-travel',Food:'tag-food',Beauty:'tag-beauty',Culture:'tag-culture'})[c]||''; }

function renderPosts() {
    const grid = document.getElementById('posts-grid'), noRes = document.getElementById('no-results');
    const visible = allPosts.filter(p => {
        if (p.status && p.status !== 'published') return false;
        return (activeFilter === 'all' || p.category === activeFilter) && (!activeSearch || p.title.toLowerCase().includes(activeSearch) || p.excerpt.toLowerCase().includes(activeSearch));
    });
    if (!visible.length) { grid.innerHTML = ''; noRes.classList.remove('d-none'); return; }
    noRes.classList.add('d-none');
    grid.innerHTML = visible.map(p => `
        <div class="col-md-6 col-lg-4">
            <div class="post-card h-100" onclick="openPost(allPosts.find(x=>x.id===${p.id}))">
                <div style="overflow:hidden;"><img src="${p.image}" alt="${p.title}"></div>
                <div class="post-card-body d-flex flex-column">
                    <span class="tag ${tagClass(p.category)} mb-3">${p.category}</span>
                    <h3 class="post-title">${p.title}</h3>
                    <p class="post-excerpt flex-grow-1">${p.excerpt}</p>
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <small class="text-muted">${p.date}</small>
                        <small class="fw-semibold" style="color:var(--forest);">Read →</small>
                    </div>
                </div>
            </div>
        </div>`).join('');
}

function filter(cat, el) {
    activeFilter = cat;
    document.getElementById('filter-label').textContent = cat === 'all' ? 'All Topics' : cat;
    document.querySelectorAll('#topic-nav .nav-link-custom').forEach(l => l.classList.remove('active'));
    if (el) el.classList.add('active');
    renderPosts();
    return false;
}

function openPost(post) {
    if (!post) return;
    document.getElementById('m-hero').src = post.image;
    document.getElementById('m-title').textContent = post.title;
    document.getElementById('m-date').textContent = post.date;
    const tag = document.getElementById('m-tag');
    tag.textContent = post.category;
    tag.className = `tag mb-3 d-inline-block ${tagClass(post.category)}`;
    document.getElementById('m-body').innerHTML = post.content;
    new bootstrap.Modal(document.getElementById('articleModal')).show();
}

// --- Admin Dashboard ---
function filterAdmin(status, btn) {
    adminFilter = status;
    document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
    if (btn) btn.classList.add('active');
    renderAdminPosts();
}

function renderAdminPosts() {
    const list = document.getElementById('adminPostsList');
    const empty = document.getElementById('adminEmpty');
    const posts = allPosts.filter(p => adminFilter === 'all' || p.status === adminFilter);
    if (!posts.length) { list.innerHTML = ''; empty.classList.remove('d-none'); return; }
    empty.classList.add('d-none');
    list.innerHTML = posts.map(p => {
        const statusCls = 'status-' + (p.status || 'published');
        const statusLabel = p.status === 'scheduled' ? `Scheduled: ${p.scheduledDate || ''}` : (p.status || 'published');
        return `<div class="admin-post-item">
            <img src="${p.image}" class="admin-post-thumb" alt="">
            <div class="admin-post-info">
                <div class="admin-post-title">${p.title}</div>
                <div class="admin-post-meta"><span class="status-dot ${statusCls}"></span>${statusLabel} · ${p.category} · ${p.date}</div>
            </div>
            <div class="admin-actions">
                <button data-action="preview" data-id="${p.id}" title="Preview"><i class="bi bi-eye"></i></button>
                ${p.status === 'archived' ?
                    `<button data-action="unarchive" data-id="${p.id}" title="Restore"><i class="bi bi-arrow-counterclockwise"></i></button>` :
                    `<button data-action="archive" data-id="${p.id}" title="Archive"><i class="bi bi-archive"></i></button>`
                }
                ${p.status === 'draft' ? `<button data-action="publish" data-id="${p.id}" title="Publish"><i class="bi bi-send"></i></button>` : ''}
                <button data-action="delete" data-id="${p.id}" title="Delete"><i class="bi bi-trash"></i></button>
            </div>
        </div>`;
    }).join('');
}

// Event delegation for admin actions
document.addEventListener('click', function(e) {
    const btn = e.target.closest('[data-action]');
    if (!btn) return;
    const action = btn.dataset.action;
    const id = parseInt(btn.dataset.id);
    if (action === 'preview') previewPost(id);
    else if (action === 'archive') archivePost(id);
    else if (action === 'unarchive') unarchivePost(id);
    else if (action === 'publish') publishPostAction(id);
    else if (action === 'delete') deletePost(id);
});

function archivePost(id) {
    const post = allPosts.find(p => p.id === id);
    if (!post) return;
    Swal.fire({
        title: 'Archive this post?',
        text: `"${post.title}" will be hidden from visitors.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1a3d2b',
        cancelButtonColor: '#6b6459',
        confirmButtonText: 'Yes, archive it'
    }).then((result) => {
        if (result.isConfirmed) {
            post.status = 'archived';
            renderPosts();
            renderAdminPosts();
            Swal.fire({ icon:'success', title:'Archived!', text:`"${post.title}" has been archived.`, timer:2000, showConfirmButton:false });
        }
    });
}

function unarchivePost(id) {
    const post = allPosts.find(p => p.id === id);
    if (!post) return;
    post.status = 'published';
    renderPosts();
    renderAdminPosts();
    Swal.fire({ icon:'success', title:'Restored!', text:`"${post.title}" is now published.`, timer:2000, showConfirmButton:false });
}

function publishPostAction(id) {
    const post = allPosts.find(p => p.id === id);
    if (!post) return;
    Swal.fire({
        title: 'Publish this post?',
        text: `"${post.title}" will be visible to all visitors.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1a3d2b',
        cancelButtonColor: '#6b6459',
        confirmButtonText: 'Yes, publish it'
    }).then((result) => {
        if (result.isConfirmed) {
            post.status = 'published';
            post.date = new Date().toLocaleDateString('en-US', {month:'short',day:'numeric',year:'numeric'});
            renderPosts();
            renderAdminPosts();
            Swal.fire({ icon:'success', title:'Published!', text:`"${post.title}" is now live.`, timer:2000, showConfirmButton:false });
        }
    });
}

function deletePost(id) {
    const post = allPosts.find(p => p.id === id);
    if (!post) return;
    Swal.fire({
        title: 'Delete this post?',
        text: `"${post.title}" will be permanently removed.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6b6459',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (result.isConfirmed) {
            const idx = allPosts.findIndex(p => p.id === id);
            if (idx > -1) allPosts.splice(idx, 1);
            renderPosts();
            renderAdminPosts();
            Swal.fire({ icon:'success', title:'Deleted!', text:'The post has been removed.', timer:2000, showConfirmButton:false });
        }
    });
}

function previewPost(id) {
    const post = allPosts.find(p => p.id === id);
    if (post) { closeAdminPanel(); openPost(post); }
}

// --- Preview Mode ---
function previewSite() {
    closeAdminPanel();
    const data = Alpine.evaluate(document.querySelector('[x-data]'), '$data');
    data.isAdmin = false;
    document.getElementById('previewBanner').classList.add('show');
    document.body.style.paddingTop = '48px';
    window._previewMode = true;
}

function exitPreview() {
    document.getElementById('previewBanner').classList.remove('show');
    document.body.style.paddingTop = '0';
    if (window._previewMode) {
        Alpine.evaluate(document.querySelector('[x-data]'), '$data').isAdmin = true;
        window._previewMode = false;
    }
}

// --- Schedule checker ---
function checkScheduledPosts() {
    setInterval(() => {
        const now = new Date();
        allPosts.forEach(p => {
            if (p.status === 'scheduled' && p.scheduledDate) {
                const sched = new Date(p.scheduledDate);
                if (now >= sched) {
                    p.status = 'published';
                    p.date = now.toLocaleDateString('en-US', {month:'short',day:'numeric',year:'numeric'});
                    renderPosts();
                }
            }
        });
    }, 30000);
}

// --- Editor helpers ---
function previewImage(input) { const f=input.files[0]; if(!f)return; const r=new FileReader(); r.onload=e=>showPreview(e.target.result); r.readAsDataURL(f); }
function previewUrl(url) { if(url&&url.startsWith('http')) showPreview(url); }
function showPreview(src) { const img=document.getElementById('n-img-preview'); img.src=src; img.classList.add('show'); }
function fmt(cmd) { document.execCommand(cmd,false,null); }
function fmtBlock(tag) { document.execCommand('formatBlock',false,tag); }
function insertLink() { const url=prompt('Enter URL:'); if(url) document.execCommand('createLink',false,url); }
function toggleSchedule(val) { document.getElementById('schedule-block').style.display=val==='scheduled'?'block':'none'; document.getElementById('submit-label').textContent=val==='draft'?'Save Draft':val==='scheduled'?'Schedule Post':'Publish Post'; }

function submitPost() {
    const title=document.getElementById('n-title').value.trim(), excerpt=document.getElementById('n-excerpt').value.trim(),
          category=document.getElementById('n-category').value, content=document.getElementById('editor').innerHTML,
          status=document.getElementById('n-status').value, imgFile=document.getElementById('n-img-preview').src,
          imgUrl=document.getElementById('n-img-url').value.trim();
    if (!title||!excerpt||!category||!content||content==='<br>') {
        Swal.fire({ icon:'error', title:'Missing Fields', text:'Please fill in all required fields.', confirmButtonColor:'#1a3d2b' });
        return;
    }
    const image = (imgFile&&imgFile!==location.href)?imgFile:(imgUrl||'https://images.unsplash.com/photo-1494791368093-85217fbbf8de?auto=format&fit=crop&w=900&q=80');
    const scheduledDate = status==='scheduled' ? document.getElementById('n-schedule').value : null;
    if (status==='scheduled' && !scheduledDate) {
        Swal.fire({ icon:'error', title:'Missing Date', text:'Please pick a date and time for scheduling.', confirmButtonColor:'#1a3d2b' });
        return;
    }
    const dateDisplay = status==='published'?new Date().toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}): status==='scheduled'?'Scheduled':'Draft';
    allPosts.push({id:Date.now(),title,excerpt,category,content,image,status,date:dateDisplay,scheduledDate});
    renderPosts();
    bootstrap.Modal.getInstance(document.getElementById('writeModal')).hide();
    ['n-title','n-excerpt','n-tags','n-img-url'].forEach(id=>document.getElementById(id).value='');
    document.getElementById('n-category').value=''; document.getElementById('editor').innerHTML='';
    document.getElementById('n-img-preview').src=''; document.getElementById('n-img-preview').classList.remove('show');

    const swalConfig = status==='published'
        ? { icon:'success', title:'Published!', text:`"${title}" is now live on your blog.`, confirmButtonColor:'#1a3d2b' }
        : status==='scheduled'
        ? { icon:'success', title:'Scheduled!', text:`"${title}" will be published on ${scheduledDate}.`, confirmButtonColor:'#1a3d2b' }
        : { icon:'info', title:'Draft Saved!', text:`"${title}" saved as draft. Publish it anytime from the Dashboard.`, confirmButtonColor:'#1a3d2b' };
    Swal.fire(swalConfig);
}

window.addEventListener('scroll', () => { document.getElementById('btt').style.display = scrollY > 400 ? 'flex' : 'none'; });
</script>
</body>
</html>
