<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kalkulator PHP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">Kalkulator Sederhana PHP</h4>
        </div>
        <div class="card-body">

          <form method="POST">
            <div class="mb-3">
              <label for="angka1" class="form-label">Angka Pertama</label>
              <input type="number" step="any" class="form-control" name="angka1" id="angka1" required>
            </div>
            <div class="mb-3">
              <label for="angka2" class="form-label">Angka Kedua</label>
              <input type="number" step="any" class="form-control" name="angka2" id="angka2" required>
            </div>
            <div class="mb-3">
              <label for="operasi" class="form-label">Operasi</label>
              <select class="form-select" name="operasi" id="operasi" required>
                <option value="tambah">Tambah (+)</option>
                <option value="kurang">Kurang (-)</option>
                <option value="kali">Kali (×)</option>
                <option value="bagi">Bagi (/)</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Hitung</button>
          </form>

          <?php
          if ($_SERVER["REQUEST_METHOD"] == "POST") {
              $a = $_POST["angka1"];
              $b = $_POST["angka2"];
              $op = $_POST["operasi"];
              $hasil = 0;
              $error = "";

              if ($op == "tambah") {
                  $hasil = $a + $b;
              } elseif ($op == "kurang") {
                  $hasil = $a - $b;
              } elseif ($op == "kali") {
                  $hasil = $a * $b;
              } elseif ($op == "bagi") {
                  if ($b != 0) {
                      $hasil = $a / $b;
                  } else {
                      $error = "Pembagian dengan nol tidak diperbolehkan.";
                  }
              }

              echo "<hr>";
              if ($error) {
                  echo "<div class='alert alert-danger'>$error</div>";
              } else {
                  echo "<div class='alert alert-success'>Hasil: <strong>$hasil</strong></div>";
              }
          }
          ?>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
