<?php
include 'includes/config.php';

// Wajib login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Ambil data user
$stmt = $pdo->prepare("SELECT username, kelas, jurusan, foto FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Simpan perubahan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas   = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $fotoName = $user['foto'];

    // Proses foto hasil crop
    if (!empty($_POST['foto_cropped'])) {
        $data = explode(',', $_POST['foto_cropped']);
        $img = base64_decode($data[1]);

        if (!is_dir('assets/img/profile')) {
            mkdir('assets/img/profile', 0777, true);
        }

        $fotoName = uniqid() . '.png';
        file_put_contents("assets/img/profile/" . $fotoName, $img);
    }

    $update = $pdo->prepare("
        UPDATE users 
        SET kelas = ?, jurusan = ?, foto = ?
        WHERE id = ?
    ");
    $update->execute([$kelas, $jurusan, $fotoName, $user_id]);

    // Update session biar navbar langsung berubah
    $_SESSION['kelas'] = $kelas;
    $_SESSION['jurusan'] = $jurusan;
    $_SESSION['foto'] = $fotoName;

    $success = "Profil berhasil diperbarui!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">

    <style>
        body {
            padding-top: 90px;
            background: #f8fafc;
        }
        .profile-card {
            max-width: 520px;
            margin: auto;
        }
        .img-preview {
            max-width: 100%;
            display: none;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card shadow profile-card">
        <div class="card-body">
            <h4 class="mb-3 text-center">
                <i class="fas fa-user-edit me-2"></i>Edit Profil
            </h4>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Profil</label>
                    <input type="file" id="fotoInput" class="form-control" accept="image/*">
                    <input type="hidden" name="foto_cropped" id="fotoCropped">
                </div>

                <div class="text-center mb-3">
                    <img id="preview" class="img-preview">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php
                        foreach (['X','XI','XII'] as $k) {
                            $sel = ($user['kelas'] === $k) ? 'selected' : '';
                            echo "<option value='$k' $sel>$k</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Jurusan</label>
                    <select name="jurusan" class="form-select" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php
                        $jurusanList = [
                            'TKR' => 'Teknik Kendaraan Ringan',
                            'TITL' => 'Teknik Instalasi Tenaga Listrik',
                            'TME' => 'Teknik Mekatronika',
                            'TEK' => 'Teknik Elektronika',
                            'TFLM' => 'Teknik Fabrikasi Logam',
                            'KGSP' => 'Konstruksi Gedung dan Sanitasi',
                            'KJIJ' => 'Konstruksi Jalan dan Jembatan',
                            'SIJA' => 'Sistem Informasi Jaringan dan Aplikasi',
                        ];
                        foreach ($jurusanList as $key => $val) {
                            $sel = ($user['jurusan'] === $key) ? 'selected' : '';
                            echo "<option value='$key' $sel>$val</option>";
                        }
                        ?>
                    </select>
                </div>

                <button class="btn btn-primary w-100">
                    <i class="fas fa-save me-1"></i>Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-light w-100 mt-2">
                    Kembali ke Page
                </a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<script>
let cropper;
const input = document.getElementById('fotoInput');
const preview = document.getElementById('preview');
const croppedInput = document.getElementById('fotoCropped');

input.addEventListener('change', (e) => {
    const file = e.target.files[0];
    const reader = new FileReader();

    reader.onload = () => {
        preview.src = reader.result;
        preview.style.display = 'block';

        if (cropper) cropper.destroy();

        cropper = new Cropper(preview, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 1
        });
    };
    reader.readAsDataURL(file);
});

document.querySelector('form').addEventListener('submit', () => {
    if (cropper) {
        croppedInput.value = cropper
            .getCroppedCanvas({ width: 300, height: 300 })
            .toDataURL('image/png');
    }
});
</script>

</body>
</html>
