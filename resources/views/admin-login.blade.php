<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maria — Admin Sign In</title>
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
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(26,61,43,0.1);
            padding: 3rem;
            width: 100%;
            max-width: 420px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--forest), var(--gold), var(--forest-light));
        }
        .css-logo {
            display: inline-flex;
            align-items: center;
            position: relative;
            padding: 8px 18px;
            margin-bottom: 1.5rem;
        }
        .css-logo::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 22px; height: 22px;
            border-top: 2px solid var(--forest);
            border-left: 2px solid var(--forest);
        }
        .css-logo::after {
            content: '';
            position: absolute; bottom: 0; right: 0;
            width: 22px; height: 22px;
            border-bottom: 2px solid var(--forest);
            border-right: 2px solid var(--forest);
        }
        .logo-bold {
            font-family: 'Inter', sans-serif;
            font-weight: 800; font-size: 1.3rem;
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--forest);
        }
        .logo-script {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic; font-weight: 600;
            font-size: 1.5rem; color: var(--gold);
            margin-left: 8px;
        }
        .login-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700; font-size: 1.5rem;
            color: var(--forest); margin-bottom: 0.3rem;
        }
        .login-subtitle {
            color: #999; font-size: 0.9rem; margin-bottom: 2rem;
        }
        .form-control {
            border-radius: 12px;
            padding: 0.85rem 1.2rem;
            font-size: 1rem;
            border: 2px solid #e8e8e8;
            text-align: center;
            letter-spacing: 3px;
            transition: border-color 0.3s;
        }
        .form-control:focus {
            border-color: var(--forest);
            box-shadow: 0 0 0 3px rgba(26,61,43,0.08);
        }
        .btn-login {
            background: var(--forest);
            color: #fff;
            border: none;
            border-radius: 100px;
            padding: 0.85rem;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s;
            margin-top: 1rem;
        }
        .btn-login:hover {
            background: var(--forest-light);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26,61,43,0.25);
        }
        .error-msg {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 0.8rem;
        }
        .back-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: var(--gold);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--forest); }
        .shield-icon {
            font-size: 2.5rem;
            color: var(--forest);
            opacity: 0.15;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="css-logo">
            <span class="logo-bold">MARIA</span>
            <span class="logo-script">Maria</span>
        </div>
        <i class="bi bi-shield-lock shield-icon d-block"></i>
        <h1 class="login-title">Welcome back, Maria</h1>
        <p class="login-subtitle">Sign in to manage your site.</p>

        <form method="POST" action="/admin/login">
            @csrf
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                autofocus
                required
            >
            @if(session('error'))
                <div class="error-msg">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
                </div>
            @endif
            <button type="submit" class="btn-login">
                <i class="bi bi-arrow-right-circle me-2"></i>Sign In
            </button>
        </form>

        <a href="/" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>Back to site
        </a>
    </div>
</body>
</html>
