<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Portal — Western Collection | Luxury eCommerce</title>
  <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
  <link rel="icon" type="image/png" href="/favicon.png" />
  <link rel="apple-touch-icon" href="/favicon.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --bg-dark: #08090b;
      --card-bg: rgba(18, 20, 24, 0.85);
      --gold: #d4af37;
      --gold-light: #f3e5ab;
      --gold-gradient: linear-gradient(135deg, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
      --text-main: #f5f5f7;
      --text-muted: #8b92a2;
      --border-color: rgba(212, 175, 55, 0.2);
    }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
    body {
      background-color: var(--bg-dark);
      background-image: radial-gradient(circle at 50% 10%, rgba(212, 175, 55, 0.08) 0%, transparent 60%),
                        radial-gradient(circle at 90% 80%, rgba(191, 149, 63, 0.05) 0%, transparent 40%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      color: var(--text-main);
    }
    .login-container {
      width: 100%;
      max-width: 440px;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 20px;
      padding: 2.75rem 2.25rem;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6), 0 0 30px rgba(212, 175, 55, 0.08);
      backdrop-filter: blur(16px);
      position: relative;
      overflow: hidden;
    }
    .login-container::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; height: 3px;
      background: var(--gold-gradient);
    }
    .brand-header {
      text-align: center;
      margin-bottom: 2.25rem;
    }
    .brand-icon {
      font-size: 2.2rem;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 0.5rem;
      display: inline-block;
    }
    .brand-title {
      font-family: 'Cinzel', serif;
      font-size: 1.55rem;
      font-weight: 700;
      letter-spacing: 2px;
      color: #fff;
      text-transform: uppercase;
    }
    .brand-subtitle {
      font-size: 0.82rem;
      color: var(--text-muted);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-top: 0.25rem;
    }
    .form-group {
      margin-bottom: 1.35rem;
    }
    .form-label {
      display: block;
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--text-muted);
      margin-bottom: 0.5rem;
      letter-spacing: 0.5px;
    }
    .input-wrapper {
      position: relative;
    }
    .input-wrapper i.left-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(212, 175, 55, 0.6);
      font-size: 1rem;
    }
    .form-input {
      width: 100%;
      padding: 0.85rem 1rem 0.85rem 2.75rem;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      color: #fff;
      font-size: 0.95rem;
      transition: all 0.25s ease;
      outline: none;
    }
    .form-input:focus {
      border-color: var(--gold);
      background: rgba(212, 175, 55, 0.05);
      box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
    }
    .btn-login {
      width: 100%;
      padding: 0.95rem;
      border: none;
      border-radius: 12px;
      background: var(--gold-gradient);
      color: #0b0c0e;
      font-weight: 700;
      font-size: 0.95rem;
      letter-spacing: 1px;
      text-transform: uppercase;
      cursor: pointer;
      box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
      transition: transform 0.2s, box-shadow 0.2s;
      margin-top: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(212, 175, 55, 0.45);
    }
    .btn-login:active {
      transform: translateY(0);
    }
    .error-box {
      background: rgba(239, 68, 68, 0.15);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: #fca5a5;
      padding: 0.75rem 1rem;
      border-radius: 10px;
      font-size: 0.85rem;
      margin-bottom: 1.25rem;
      display: none;
    }
    .hint-card {
      margin-top: 1.75rem;
      padding: 0.85rem;
      border-radius: 10px;
      background: rgba(212, 175, 55, 0.05);
      border: 1px dashed rgba(212, 175, 55, 0.25);
      text-align: center;
      font-size: 0.78rem;
      color: var(--text-muted);
    }
    .hint-card span { color: var(--gold-light); font-weight: 600; }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 1.25rem;
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.82rem;
      transition: color 0.2s;
    }
    .back-link:hover { color: var(--gold); }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="brand-header">
      <img src="/assets/logo-icon.jpg" alt="Western Collection Crown Logo" style="width:68px; height:68px; border-radius:50%; border:2px solid var(--gold); margin-bottom:0.75rem; box-shadow:0 0 20px rgba(212,175,55,0.4);" />
      <h1 class="brand-title">Western Collection</h1>
      <p class="brand-subtitle">Executive Admin Suite</p>
    </div>

    <div class="error-box" id="errorBox"></div>

    <form id="loginForm" method="POST" action="/admin/login">
      @csrf
      <div class="form-group">
        <label class="form-label">Admin Email</label>
        <div class="input-wrapper">
          <i class="fa-solid fa-envelope left-icon"></i>
          <input type="email" name="email" id="email" class="form-input" value="admin@westerncollection.in" required placeholder="admin@westerncollection.in">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Security Password</label>
        <div class="input-wrapper">
          <i class="fa-solid fa-lock left-icon"></i>
          <input type="password" name="password" id="password" class="form-input" value="Vakil@675" required placeholder="••••••••">
        </div>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        <span>Enter Dashboard</span>
        <i class="fa-solid fa-arrow-right"></i>
      </button>
    </form>

    <div class="hint-card">
      🔐 Default Master Credentials: <br>
      Email: <span>admin@westerncollection.in</span> | Password: <span>Vakil@675</span>
    </div>

    <a href="/" class="back-link"><i class="fa-solid fa-store me-1"></i> Return to Storefront</a>
  </div>

  <script>
    const form = document.getElementById('loginForm');
    const errBox = document.getElementById('errorBox');
    const btn = document.getElementById('loginBtn');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      errBox.style.display = 'none';
      btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Authenticating...';
      btn.disabled = true;

      try {
        const formData = new FormData(form);
        const res = await fetch('/admin/login', {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          },
          body: formData
        });

        const data = await res.json();
        if (data.success) {
          btn.innerHTML = '<i class="fa-solid fa-check"></i> Welcome Back!';
          setTimeout(() => {
            window.location.href = data.redirect || '/admin';
          }, 400);
        } else {
          errBox.textContent = data.message || 'Invalid credentials. Please verify and try again.';
          errBox.style.display = 'block';
          btn.innerHTML = '<span>Enter Dashboard</span> <i class="fa-solid fa-arrow-right"></i>';
          btn.disabled = false;
        }
      } catch (err) {
        errBox.textContent = 'Connection error. Please try again.';
        errBox.style.display = 'block';
        btn.innerHTML = '<span>Enter Dashboard</span> <i class="fa-solid fa-arrow-right"></i>';
        btn.disabled = false;
      }
    });
  </script>
</body>
</html>
