<?php
session_start();
if(isset($_SESSION['logged_in']))
{
    header("Location:./src/dashboard.php");
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Login - CEB Labour Distribution System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <style>

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;

      background: linear-gradient(135deg, #071a33, #0b2a4a, #111827);
      overflow: hidden;
      position: relative;
      color: white;
    }

    body::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        url("https://www.transparenttextures.com/patterns/cubes.png");
      opacity: 0.06;
      pointer-events: none;
    }

    body::after {
      content: "";
      position: absolute;
      width: 400px;
      height: 400px;
      background: radial-gradient(circle, rgba(0,194,255,0.25), transparent 70%);
      top: 10%;
      left: 15%;
      filter: blur(80px);
      animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(30px); }
      100% { transform: translateY(0px); }
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      border-radius: 18px;

      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);

      border: 1px solid rgba(255, 255, 255, 0.15);
      box-shadow: 0 10px 40px rgba(0,0,0,0.4);
      z-index: 2;
    }

    .logo-placeholder {
      width: 110px;
      height: 110px;
      margin: 0 auto;
    }

    .logo-img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

   .btn-primary {
  position: relative;
  overflow: hidden;
  background: linear-gradient(90deg, #0d6efd, #00c2ff);
  border: none;
  transition: all 0.3s ease;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(0, 194, 255, 0.4);
}

.btn-primary::before {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    120deg,
    transparent,
    rgba(255,255,255,0.4),
    transparent
  );
  transition: all 0.5s;
}

.btn-primary:hover::before {
  left: 100%;
}

    h4, label {
      color: #e6f1ff;
    }

    .form-control {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.15);
      color: white;
    }

    .form-control:focus {
      background: rgba(255,255,255,0.12);
      color: white;
      border-color: #00c2ff;
      box-shadow: none;
    }
  </style>
</head>

<body>

  <div class="card login-card shadow-lg p-4">


    <div class="logo-placeholder mb-3 text-center">
      <img src="./assets/ceblogo.png" alt="CEB Logo" class="logo-img"/>
    </div>

    <h4 class="text-center mb-4">Admin Login</h4>

    <form action="./src/login.php" method="POST">

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required />
      </div>

      <button type="submit" class="btn btn-primary w-100">
        Login
      </button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');

    if (error === 'invalid_password') {
      Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: 'Incorrect password. Please try again.',
        confirmButtonColor: '#0d6efd'
      }).then(() => {
        window.history.replaceState(null, null, window.location.pathname);
      });
    }

    if (error === 'user_not_found') {
      Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: 'User not found. Please try again.',
        confirmButtonColor: '#0d6efd'
      }).then(() => {
        window.history.replaceState(null, null, window.location.pathname);
      });
    }
  </script>

</body>
</html>