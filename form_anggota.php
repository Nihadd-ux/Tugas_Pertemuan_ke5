<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <?php
                // Variabel error & success
                $errors = [];
                $success = '';

                // Variabel keep value
                $nama = '';
                $email = '';
                $telepon = '';
                $alamat = '';
                $kelamin = '';
                $tgl_lahir = '';
                $pekerjaan = '';

                // Proses form jika di-submit
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                    // Sanitasi sesuai pola yang diminta
                    $nama = trim(htmlspecialchars($_POST['nama'] ?? ''));
                    $email = trim(htmlspecialchars($_POST['email'] ?? ''));
                    $telepon = trim($_POST['telepon'] ?? '');
                    $alamat = trim(htmlspecialchars($_POST['alamat'] ?? ''));
                    $kelamin = trim($_POST['kelamin'] ?? '');
                    $tgl_lahir = trim($_POST['tgl_lahir'] ?? '');
                    $pekerjaan = trim($_POST['pekerjaan'] ?? '');

                    // Nama
                    if (empty($nama)) {
                        $errors['nama'] = "Nama wajib diisi";
                    } elseif (strlen($nama) < 3) {
                        $errors['nama'] = "Nama minimal 3 karakter";
                    }

                    // Email
                    if (empty($email)) {
                        $errors['email'] = "Email wajib diisi";
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors['email'] = "Format email tidak valid";
                    }

                    // Telepon
                    if (empty($telepon)) {
                        $errors['telepon'] = "Nomor Telepon wajib diisi";
                    } elseif (!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
                        $errors['telepon'] = "Format 08xxxxxxxxxx (10-13 digit)";
                    }

                    // Alamat
                    if (empty($alamat)) {
                        $errors['alamat'] = "Alamat wajib diisi";
                    } elseif (strlen($alamat) < 10) {
                        $errors['alamat'] = "Alamat minimal 10 karakter";
                    }

                    // Jenis Kelamin
                    if (empty($kelamin)) {
                        $errors['kelamin'] = "Jenis kelamin wajib dipilih";
                    }

                    // Tanggal Lahir
                    if (empty($tgl_lahir)) {
                        $errors['tgl_lahir'] = "Tanggal lahir wajib diisi";
                    } else {
                        $umur = date_diff(date_create($tgl_lahir), date_create('today'))->y;
                        if ($umur < 10) {
                            $errors['tgl_lahir'] = "Umur minimal 10 tahun";
                        }
                    }

                    // Pekerjaan
                    if (empty($pekerjaan)) {
                        $errors['pekerjaan'] = "Pekerjaan wajib dipilih";
                    } else {
                        $valid_pekerjaan = ['Pelajar', 'Mahasiswa', 'Pegawai', 'Lainnya'];
                        if (!in_array($pekerjaan, $valid_pekerjaan)) {
                            $errors['pekerjaan'] = "Pekerjaan tidak valid";
                        }
                    }

                    // Jika tidak ada error
                    if (count($errors) == 0) {
                        $success = "Data anggota berhasil disimpan!";

                        // Reset form
                        $nama = '';
                        $email = '';
                        $telepon = '';
                        $alamat = '';
                        $kelamin = '';
                        $tgl_lahir = '';
                        $pekerjaan = '';
                    }
                }
                ?>

                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Form Registrasi Anggota</h4>
                    </div>

                    <div class="card-body">

                        <!-- Success Message-->
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo $success; ?>
                            </div>

                            <div class="card mt-3">
                                <div class="card-body">
                                    <p><strong>Nama:</strong> <?php echo $_POST['nama']; ?></p>
                                    <p><strong>Email:</strong> <?php echo $_POST['email']; ?></p>
                                    <p><strong>Telepon:</strong> <?php echo $_POST['telepon']; ?></p>
                                    <p><strong>Alamat:</strong> <?php echo $_POST['alamat']; ?></p>
                                    <p><strong>Jenis Kelamin:</strong> <?php echo $_POST['kelamin']; ?></p>
                                    <p><strong>Tanggal Lahir:</strong> <?php echo $_POST['tgl_lahir']; ?></p>
                                    <p><strong>Pekerjaan:</strong> <?php echo $_POST['pekerjaan']; ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Global Error Summary -->
                        <?php if (count($errors) > 0): ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" novalidate>
                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="nama"
                                    class="form-control <?php echo isset($errors['nama']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo htmlspecialchars($nama); ?>">
                                <div class="invalid-feedback"><?php echo $errors['nama'] ?? ''; ?></div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email"
                                    class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo htmlspecialchars($email); ?>">
                                <div class="invalid-feedback"><?php echo $errors['email'] ?? ''; ?></div>
                            </div>

                            <!-- Telepon -->
                            <div class="mb-3">
                                <label>Telepon</label>
                                <input type="text" name="telepon"
                                    class="form-control <?php echo isset($errors['telepon']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo htmlspecialchars($telepon); ?>">
                                <div class="invalid-feedback"><?php echo $errors['telepon'] ?? ''; ?></div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea name="alamat"
                                    class="form-control <?php echo isset($errors['alamat']) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($alamat); ?></textarea>
                                <div class="invalid-feedback"><?php echo $errors['alamat'] ?? ''; ?></div>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="mb-3">
                                <label>Jenis Kelamin</label><br>
                                <input type="radio" name="kelamin" value="Laki-laki" <?php echo ($kelamin == 'Laki-laki') ? 'checked' : ''; ?>> Laki-laki
                                <input type="radio" name="kelamin" value="Perempuan" <?php echo ($kelamin == 'Perempuan') ? 'checked' : ''; ?>> Perempuan
                                <div class="text-danger"><?php echo $errors['kelamin'] ?? ''; ?></div>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="mb-3">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir"
                                    class="form-control <?php echo isset($errors['tgl_lahir']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo htmlspecialchars($tgl_lahir); ?>">
                                <div class="invalid-feedback"><?php echo $errors['tgl_lahir'] ?? ''; ?></div>
                            </div>

                            <!-- Pekerjaan -->
                            <div class="mb-3">
                                <label>Pekerjaan</label>
                                <select name="pekerjaan"
                                    class="form-select <?php echo isset($errors['pekerjaan']) ? 'is-invalid' : ''; ?>">
                                    <option value="">-- Pilih --</option>
                                    <option value="Pelajar" <?php echo ($pekerjaan == 'Pelajar') ? 'selected' : ''; ?>>Pelajar</option>
                                    <option value="Mahasiswa" <?php echo ($pekerjaan == 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                                    <option value="Pegawai" <?php echo ($pekerjaan == 'Pegawai') ? 'selected' : ''; ?>>Pegawai</option>
                                    <option value="Lainnya" <?php echo ($pekerjaan == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                                <div class="invalid-feedback"><?php echo $errors['pekerjaan'] ?? ''; ?></div>
                            </div>

                            <!-- button daftar & reset -->
                            <button type="submit" class="btn btn-primary">Daftar</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>