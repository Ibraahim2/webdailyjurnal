<?php
session_start();
require_once "koneksi.php";

if (isset($_SESSION['username'])) {
    header("Location: admin.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["user"] ?? "");
    $password = $_POST["pass"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Username dan password wajib diisi.";
    } else {
        $passwordHash = md5($password); // Menyesuaikan format database tugas yang sudah digunakan.
        $stmt = $conn->prepare("SELECT username FROM user WHERE username = ? AND password = ?");
        if ($stmt) {
            $stmt->bind_param("ss", $username, $passwordHash);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            if ($row) {
                session_regenerate_id(true);
                $_SESSION["username"] = $row["username"];
                header("Location: admin.php");
                exit;
            }
            $error = "Username atau password salah.";
            $stmt->close();
        } else {
            $error = "Terjadi kesalahan saat menyiapkan proses login.";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | My Daily Journal</title>
  <link rel="icon" href="img/logo.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Chakra+Petch:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
      :root {
        --bg: #060812;
        --cyan: #22e4ff;
        --magenta: #ff2bd6;
        --violet: #7a5cff;
        --text: #e8f4ff;
        --text-soft: #8fa3c4;
      }

      body {
        position: relative;
        min-height: 100vh;
        overflow-x: hidden;
        font-family: "Chakra Petch", system-ui, sans-serif;
        color: var(--text);
        background-color: var(--bg);
       
      }

      /* bola cahaya blur */
      body::before,
      body::after {
        content: "";
        position: fixed;
        z-index: 0;
        border-radius: 50%;
        filter: blur(90px);
        pointer-events: none;
        animation: drift 14s ease-in-out infinite alternate;
      }

      body::before {
        width: 46vmax;
        height: 46vmax;
        top: -16vmax;
        left: -12vmax;
        background: radial-gradient(circle, var(--cyan) 0%, transparent 68%);
        opacity: 0.5;
      }

      body::after {
        width: 42vmax;
        height: 42vmax;
        right: -14vmax;
        bottom: -14vmax;
        background: radial-gradient(circle, var(--magenta) 0%, transparent 68%);
        opacity: 0.45;
        animation-delay: -6s;
      }

      @keyframes drift {
        from { transform: translate(0, 0) scale(1); }
        to   { transform: translate(4vmax, 3vmax) scale(1.12); }
      }

      .container {
        position: relative;
        z-index: 1;
      }

      /* kartu kaca */
      .glass-card {
        position: relative;
        background: rgba(14, 20, 42, 0.55);
        backdrop-filter: blur(22px) saturate(160%);
        -webkit-backdrop-filter: blur(22px) saturate(160%);
        border: 1px solid rgba(34, 228, 255, 0.28) !important;
        border-radius: 22px !important;
        box-shadow:
          0 0 0 1px rgba(255, 255, 255, 0.04) inset,
          0 0 40px rgba(34, 228, 255, 0.18),
          0 0 90px rgba(122, 92, 255, 0.18),
          0 30px 60px -20px rgba(0, 0, 0, 0.7) !important;
        color: var(--text);
      }

      /* garis cahaya di tepi atas kartu */
      .glass-card::before {
        content: "";
        position: absolute;
        top: -1px;
        left: 12%;
        right: 12%;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--cyan), var(--magenta), transparent);
        filter: drop-shadow(0 0 6px var(--cyan));
      }

      .glass-card .card-body {
        padding: 2.5rem 2.25rem;
      }

      .cyber-head .bi-person-circle {
        display: inline-block;
        line-height: 1;
        color: var(--cyan);
        text-shadow: 0 0 14px rgba(34, 228, 255, 0.9), 0 0 38px rgba(34, 228, 255, 0.5);
      }

      .cyber-head p {
        font-family: "Orbitron", sans-serif;
        font-weight: 800;
        font-size: 1.25rem;
        letter-spacing: 0.08em;
        margin: 0.75rem 0 0;
        color: #fff;
        text-shadow: 0 0 18px rgba(122, 92, 255, 0.9);
      }

      .cyber-head hr {
        border: 0;
        height: 1px;
        opacity: 1;
        margin: 1.25rem 0 0;
        background: linear-gradient(90deg, transparent, rgba(34, 228, 255, 0.6), transparent);
      }

      /* input kaca */
      #loginform .form-control {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(143, 163, 196, 0.28);
        color: var(--text);
        padding: 0.8rem 1.1rem;
        border-radius: 14px !important;
        box-shadow: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
      }

      #loginform .form-control::placeholder {
        color: var(--text-soft);
      }

      #loginform .form-control:focus {
        background: rgba(34, 228, 255, 0.07);
        border-color: var(--cyan);
        color: #fff;
        box-shadow: 0 0 0 3px rgba(34, 228, 255, 0.16), 0 0 22px rgba(34, 228, 255, 0.35);
      }

      /* autofill browser tidak merusak tema */
      #loginform .form-control:-webkit-autofill {
        -webkit-text-fill-color: var(--text);
        -webkit-box-shadow: 0 0 0 1000px #101a38 inset;
        caret-color: var(--text);
      }

      /* tombol neon */
      #loginform .btn-danger {
        --bs-btn-focus-shadow-rgb: 34, 228, 255;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 0.8rem 1rem;
        color: #05101c;
        border: 0;
        border-radius: 14px !important;
        background: linear-gradient(100deg, var(--cyan), var(--violet) 55%, var(--magenta));
        background-size: 140% 100%;
        background-position: 0% 0;
        box-shadow: 0 0 22px rgba(34, 228, 255, 0.45), 0 8px 26px rgba(255, 43, 214, 0.28);
        transition: background-position 0.4s ease, box-shadow 0.25s ease, transform 0.15s ease;
      }

      #loginform .btn-danger:hover,
      #loginform .btn-danger:focus-visible {
        color: #05101c;
        background-position: 100% 0;
        box-shadow: 0 0 34px rgba(34, 228, 255, 0.7), 0 10px 34px rgba(255, 43, 214, 0.45);
      }

      #loginform .btn-danger:active {
        transform: translateY(1px);
        color: #05101c;
      }

      /* output PHP (pesan validasi / hasil login) tetap terbaca */
      body > :not(.container):not(script):not(link):not(style) {
        position: relative;
        z-index: 1;
        color: var(--text);
      }

      @media (max-width: 575.98px) {
        .glass-card .card-body {
          padding: 2rem 1.4rem;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        body::before,
        body::after {
          animation: none;
        }
      }
    </style>
</head>
<body>
  <div class="container mt-5 pt-5">
    <div class="row">
      <div class="col-12 col-sm-8 col-md-6 m-auto">
        <div class="card border-0 shadow glass-card">
          <div class="card-body">
            <div class="text-center mb-3 cyber-head">
              <i class="bi bi-person-circle h1 display-4"></i>
              <p>My Daily Journal</p><hr>
            </div>
            <?php if ($error !== ""): ?>
              <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form action="" method="post" id="loginform">
              <input type="text" name="user" id="user" class="form-control my-4 py-2 rounded-4" placeholder="Username" autocomplete="username" required>
              <input type="password" name="pass" id="pass" class="form-control my-4 py-2 rounded-4" placeholder="Password" autocomplete="current-password" required>
              <div class="text-center my-3 d-grid">
                <button class="btn btn-danger rounded-4" type="submit">Login</button>
              </div>
              <div class="text-center"><a class="link-info" href="index.php">Kembali ke beranda</a></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    document.getElementById("loginform").addEventListener("submit", function(event) {
      const user = document.getElementById("user").value.trim();
      const pass = document.getElementById("pass").value.trim();
      if (!user || !pass) {
        alert("Username dan password wajib diisi.");
        event.preventDefault();
      }
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
