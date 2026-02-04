<?php
session_start();

$menu_aktif = 'akun-saya';
$header_menu_aktif = '';
include 'config.php';
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $con->prepare("SELECT * FROM customer WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Set session dengan data user yang valid
            $_SESSION['customer_id']  = $user['id_customer'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['kode']  = $user['kode'];

            header("Location: akun-saya");
            exit;
        } else {
            $error_message = "Password salah!";
        }
    } else {
        $error_message = "Username tidak ditemukan!";
    }

    $stmt->close();
}

if (isset($_POST['daftar'])) {
    $email = trim($_POST['email_r']);
    $password = $_POST['password_r'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $kode = 'CUS'.date('ymdhis');
    $stmt = $con->prepare("SELECT * FROM customer WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {

        $query = "INSERT INTO customer (
            email, password,kode
        ) VALUES (?, ?, ?)";

        $stmt = $con->prepare($query);
        $stmt->bind_param(
            "sss",
            $email,$hashed_password, $kode
        );

        if ($stmt->execute()) {
            $success_message_r = "Berhasil melakukan pendaftaran!";
        } else {
            $error_message_r = "Gagal melakukan pendaftaran!";
        }
    } else {
        $error_message_r = "Email sudah terdaftar!";
    }

    $stmt->close();
}
include 'layout/header-web.php';



?>

					
<img src="<?= $asset_url?>assets/bg-store.jpeg" class="bg-produk img-responsive">

<!-- PRODUK -->
<div class="container my-5">
  
    <div class="row">
        <div class="col-md-6">
            <h3 class="mb-4 garis-bawah">Masuk</h3>
            <div class="card card-body" style="border-radius: 15px;">
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger text-center"><?= htmlspecialchars($error_message) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-12">
                            <label>Nama pengguna atau alamat email *</label>
                        </div>
                        <div class="col-md-12">
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="col-md-12 mt-4">
                            <label>Password *</label>
                        </div>
                        <div class="col-md-12">
                            <input type="password" class="form-control" name="password">
                        </div>
                        <div class="col-md-12 mt-4">
                            <button type="submit" name="login" class="btn bg-pink w-100"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
                        </div>
                        
                    </div>
                </form>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <a href="dashboard" class="btn border-warning w-100"><img style="width:20px;" src="<?= $domain.$base_url?>assets/store.png" alt=""> Laman Toko</a>
                </div>
            </div>
            
        </div>
        <div class="col-md-6">
            
            <div class="row">
                <div class="col-md-12">
                    <h3 class="mb-4 garis-bawah-kanan">Daftar</h3>
                </div>
                
            </div>
            <div class="card card-body" style="border-radius: 15px;">
                <?php if (isset($error_message_r)): ?>
                    <div class="alert alert-danger text-center"><?= htmlspecialchars($error_message_r) ?></div>
                <?php endif; ?>
                <?php if (isset($success_message_r)): ?>
                    <div class="alert alert-success text-center"><?= htmlspecialchars($success_message_r) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="row">
                        <div class="col-md-12">
                            <label>Alamat email *</label>
                        </div>
                        <div class="col-md-12">
                            <input type="email" class="form-control" name="email_r">
                        </div>
                        <div class="col-md-12 mt-4">
                            <label>Password *</label>
                        </div>
                        <div class="col-md-12">
                            <input type="password" class="form-control" name="password_r">
                        </div>
                        <div class="col-md-12">
                            <p class="fs-12 mt-4">Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our kebijakan privasi.</p>
                        </div>
                        <div class="col-md-12 mt-4">
                            <button type="submit" name="daftar" class="btn bg-pink w-100"><i class="fa-solid fa-right-to-bracket"></i> Daftar</button>
                        </div>
                        
                    </div>
                </form>
            </div>
            
        </div>
        
        
    </div>
    

</div>

<?php
include 'layout/footer-web.php';
?>