<?php
session_start();
include __DIR__ . '/config.php';


if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $con->prepare("SELECT user.*, toko.kode_toko FROM user 
        LEFT JOIN toko ON user.id_user = toko.user_id
        WHERE username = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Set session dengan data user yang valid
            $_SESSION['user_id']  = $user['id_user'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['jabatan']  = $user['jabatan'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['toko_kode']     = $user['toko_kode'];

            if($user['role'] == 'STR'){
                $_SESSION['kode'] = $user['kode_toko'];
            }else{
                $_SESSION['kode'] = '00';
            }

            header("Location: dashboard/");
            exit;
        } else {
            $error_message = "Password salah!";
        }
    } else {
        $error_message = "Username tidak ditemukan!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login <?= $app['nama']?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="shortcut icon" href="<?= $app['logo'];?>" />
    <style>
        body {
            background: linear-gradient(to right, #fdfbfb, #f2f5e3);
            min-height: 100vh;
        }
        .login-card {
            max-width: 450px;
            margin: auto;
            margin-top: 6%;
            box-shadow: 0 0 25px rgba(44, 41, 41, 0.08);
            border-radius: 12px;
            overflow: hidden;
        }
        .login-header {
            background-color:#b89a30;
            padding: 30px;
            text-align: center;
            color: white;
        }
        .login-header img {
            max-height: 100px;
        }
        .login-body {
            padding: 30px;
        }
        .pantau-body {
            padding-left: 30px;
            padding-right: 30px;
            padding-top: 10px;
            padding-bottom: 20px;
        }
        .form-control:focus {
            box-shadow: none;
            border-color:rgb(14, 186, 192);
        }
        .btn-primary {
            background-color: rgb(14, 186, 192);
            border: none;
        }
        .btn-primary:hover {
            background-color: rgb(14, 186, 192);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <img src="<?= $app['logo']; ?>" alt="Logo">
        <h5 class="mt-2 mb-0 text-white"><?= $app['nama']?></h5>
        <small class="text-white"></small>
    </div>
    <div class="login-body">
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fa fa-user"></i></span>
                    <input type="text" id="email" name="email" class="form-control" required placeholder="Masukkan username">
                </div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fa fa-lock"></i></span>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password">
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" name="login" class="btn text-white" style="background-color:#b89a30"><i class="fa fa-sign-in-alt me-1"></i> Masuk</button>
            </div>
           
           
        </form>
    </div>
   
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
