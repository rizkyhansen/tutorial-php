<?php include 'db.php'; ?>
<h2>Tambah Data User</h2>
<form method="post">
    Nama: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    <button type="submit" name="submit">Simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    mysqli_query($conn, "INSERT INTO users (name, email) VALUES ('$name', '$email')");
    header("Location: index.php");
}
?>
