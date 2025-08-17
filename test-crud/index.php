<?php include 'db.php'; ?>
<h2>Data Users</h2>
<a href="create.php">+ Tambah Data</a>
<table border="1" cellpadding="10" cellspacing="0">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM users");
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>
                <a href='update.php?id={$row['id']}'>Edit</a> | 
                <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Yakin?\")'>Hapus</a>
            </td>
        </tr>";
    }
    ?>
</table>