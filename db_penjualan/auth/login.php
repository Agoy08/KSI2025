<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: ../dashboard/index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Toko Elektronik Yotama</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
:root {
  --primary: #0d6efd;
  --secondary: #00b4d8;
  --bg-light: #f8f9fa;
  --text-dark: #212529;
  --card-light: #ffffff;
  --shadow-light: rgba(0,0,0,0.1);
}

body {
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: "Poppins", sans-serif;
  transition: background 0.5s ease, color 0.3s ease;
}

.login-card {
  background-color: var(--card-light);
  border-radius: 20px;
  box-shadow: 0 5px 20px var(--shadow-light);
  padding: 40px 35px;
  width: 100%;
  max-width: 380px;
  text-align: center;
  animation: fadeIn 0.8s ease;
  transition: background 0.3s ease, color 0.3s ease;
}

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(10px);}
  to {opacity: 1; transform: translateY(0);}
}

h3 {
  font-weight: 700;
  color: var(--primary);
  margin-bottom: 5px;
}

.tagline {
  color: #6c757d;
  font-size: 0.9rem;
  margin-bottom: 25px;
}

.form-control {
  border-radius: 10px;
  padding: 10px 40px;
}

.input-group-text {
  background: transparent;
  border: none;
  color: var(--primary);
}

.btn-login {
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  color: white;
  border: none;
  border-radius: 10px;
  padding: 10px;
  width: 100%;
  transition: all 0.3s ease;
  font-weight: 500;
}

.btn-login:hover {
  opacity: 0.9;
  transform: translateY(-2px);
}

.error-text {
  color: #dc3545;
  font-size: 0.9rem;
  margin-bottom: 10px;
}

/* 🌙 DARK MODE OTOMATIS */
@media (prefers-color-scheme: dark) {
  :root {
    --primary: #00b4d8;
    --secondary: #0077b6;
    --bg-light: #0b0f17;
    --text-dark: #f8f9fa;
    --card-light: #151a23;
    --shadow-light: rgba(255,255,255,0.05);
  }

  body {
    background: linear-gradient(135deg, #001d3d, #003566);
  }

  .login-card {
    background-color: var(--card-light);
    color: var(--text-dark);
  }

  h3 {
    color: var(--secondary);
  }

  .tagline {
    color: #adb5bd;
  }

  .form-control {
    background-color: #1f2630;
    color: #f8f9fa;
    border: 1px solid #2a2f3a;
  }

  .form-control::placeholder {
    color: #adb5bd;
  }

  .input-group-text {
    color: #00b4d8;
  }

  .btn-login {
    background: linear-gradient(90deg, #0096c7, #00b4d8);
  }

  .btn-login:hover {
    background: linear-gradient(90deg, #00b4d8, #0077b6);
  }

  .error-text {
    color: #ff6b6b;
  }
}
</style>
</head>
<body>

<div class="login-card">
  <div class="mb-4">
    <div class="d-flex justify-content-center align-items-center mb-3">
      <div class="rounded-circle bg-light shadow-sm d-flex justify-content-center align-items-center" 
           style="width: 55px; height: 55px;">
        <span style="font-size: 1.8rem; color: var(--primary);">⚡</span>
      </div>
    </div>
    <h3>Toko Elektronik Yotama</h3>
    <p class="tagline">Masuk ke sistem penjualan</p>
  </div>

  <?php if (!empty($error)) : ?>
    <div class="error-text"><?= $error ?></div>
  <?php endif; ?>

  <form method="post" action="">
    <div class="mb-3 input-group">
      <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
      <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>

    <div class="mb-4 input-group">
      <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <button type="submit" class="btn-login">Login</button>
  </form>
</div>

</body>
</html>
