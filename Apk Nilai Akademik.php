<?php
// Memulai session untuk menyimpan data
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Nilai Akademik</title>
    <!-- Tambahkan link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(#380036 , #0CBABA);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            padding: 20px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.9); /* Supaya card tidak transparan penuh */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card shadow-lg">
            <h2 class="text-center">Aplikasi Nilai Akademik</h2>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" required>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="mb-3">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input type="text" class="form-control" id="jurusan" name="jurusan" required>
                </div>
                <div class="mb-3">
                    <label for="nilai" class="form-label">Nilai</label>
                    <input type="number" class="form-control" id="nilai" name="nilai" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>

            <?php
            // Array untuk menyimpan input data
            if (!isset($_SESSION["data"])) {
                $_SESSION["data"] = array();
            }

            // Jika form di-submit
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nim = $_POST["nim"];
                $nama = $_POST["nama"];
                $jurusan = $_POST["jurusan"];
                $nilai = $_POST["nilai"];
                $status = "";

                // Validasi nilai dan penentuan status
                if ($nilai >= 80 && $nilai <= 100) {
                    $status = "A";
                } elseif ($nilai >= 70 && $nilai <= 79) {
                    $status = "B";
                } elseif ($nilai >= 60 && $nilai <= 69) {
                    $status = "C";
                } elseif ($nilai >= 50 && $nilai <= 59) {
                    $status = "D";
                } elseif ($nilai >= 0 && $nilai <= 50) {
                    $status = "E";
                } else {
                    $status = "Angka Tidak Valid";
                }

                // Menyimpan data inputan ke dalam array session
                $data_input = array(
                    "nim" => $nim,
                    "nama" => $nama,
                    "jurusan" => $jurusan,
                    "nilai" => $nilai,
                    "status" => $status
                );
                array_push($_SESSION["data"], $data_input);
            }
            ?>

            <hr>

            <?php if (count($_SESSION["data"]) > 0): ?>
                <h3>Nilai Akademik Mahasiswa</h3>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Nilai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION["data"] as $data): ?>
                            <tr>
                                <td><?php echo $data["nim"]; ?></td>
                                <td><?php echo $data["nama"]; ?></td>
                                <td><?php echo $data["jurusan"]; ?></td>
                                <td><?php echo $data["nilai"]; ?></td>
                                <td><?php echo $data["status"]; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tambahkan Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
