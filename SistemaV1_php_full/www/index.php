<?php require_once __DIR__ . '/../db_connect.php'; ?>
<!doctype html>
<html lang="es">  
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Sistema Aulas — Login</title>
  <link href="styles.css" rel="stylesheet">
  <style>
    /* ===== Login Page Enhancements ===== */
    body.app-bg {
      background: linear-gradient(135deg, #2a2d3e 0%, #1e2030 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      font-family: "Inter", "Segoe UI", sans-serif;
    }

    .login-card {
      max-width: 420px;
      width: 100%;
      padding: 2.5rem;
      border-radius: 1.5rem;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      text-align: center;
      animation: fadeIn 0.8s ease;
      color: #fff;
    }

    .login-logo {
      width: 90px;
      margin-bottom: 1rem;
      border-radius: 12px;
    }

    .brand-title {
      font-size: 1.4rem;
      font-weight: 600;
      margin-bottom: 0.3rem;
    }

    .muted {
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.9rem;
    }

    .input-label {
      display: block;
      text-align: left;
      margin: 1rem 0 0.3rem 0;
      font-size: 0.9rem;
      color: rgba(255, 255, 255, 0.8);
    }

    input, select {
      width: 100%;
      padding: 0.7rem;
      border-radius: 10px;
      border: none;
      outline: none;
      background: rgba(255, 255, 255, 0.15);
      color: #fff;
      font-size: 0.95rem;
      transition: background 0.3s;
    }

    input:focus, select:focus {
      background: rgba(255, 255, 255, 0.25);
    }

    .actions-row {
      margin-top: 1.8rem;
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
    }

    .btn {
      padding: 0.8rem;
      border-radius: 10px;
      border: none;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s ease, opacity 0.3s;
    }

    .btn:hover {
      transform: translateY(-1px);
      opacity: 0.9;
    }

    .btn-primary {
      background: linear-gradient(135deg, #4e9eff, #007bff);
      color: #fff;
    }

    .btn-outline {
      background: transparent;
      border: 2px solid rgba(255,255,255,0.3);
      color: #fff;
    }

    .btn-ghost {
      background: transparent;
      color: rgba(255,255,255,0.8);
    }

    .small {
      font-size: 0.8rem;
      margin-top: 1rem;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 480px) {
      .login-card { padding: 1.8rem; border-radius: 1rem; }
    }
  </style>
</head>

<body class="app-bg">
  <div class="login-card glass">
    <img src="assets/logo.png" alt="Logo Intecap" class="login-logo">
    <h1 class="brand-title">Sistema de Gestión de Aulas</h1>
    <p class="muted">Inicia sesión o regístrate<br>(demo: admin / tecnico / profesor)</p>

    <label class="input-label">Usuario</label>
    <input id="loginUser" placeholder="usuario" />

    <label class="input-label">Contraseña</label>
    <input id="loginPass" type="password" placeholder="contraseña" />

    <label class="input-label">Rol</label>
    <select id="loginRole">
      <option value="profesor">Profesor</option>
      <option value="tecnico">Técnico</option>
      <option value="admin">Admin</option>
    </select>

    <div class="actions-row">
      <button id="loginBtn" class="btn btn-primary">Iniciar sesión</button>
      <button id="registerBtn" class="btn btn-outline">Registrarme</button>
      <button id="demoBtn" class="btn btn-ghost">Demo rápida</button>
    </div>

    <p class="muted small">Credenciales demo: <strong>admin/admin</strong>, <strong>tecnico/tecnico</strong>, <strong>profesor/profesor</strong></p>
  </div>

  <div id="toastWrap" class="toast-wrap"></div>
  <script src="script.js"></script>
</body>
</html>
