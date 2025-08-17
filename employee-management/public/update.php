<?php 
    require_once '../config/database.php';
    include '../includes/header.php';
    // if (!isset($_GET['id'])) {
    //     die("ID karyawan tidak ditemukan.");
    // }
    $id = $_GET['id'];
    $sql = "SELECT * FROM employees WHERE id =:id";
    $statmnt = $pdo->prepare($sql);
    $statmnt->execute(['id' => $id]);

    $employee = $statmnt->fetch(PDO::FETCH_ASSOC);

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $name = $_POST['name'];
        $address = $_POST['address'];
        $salary = $_POST['salary'];

        //Update data to database
        $sql = "UPDATE employees 
        SET name= :name, address = :address, salary = :salary  WHERE id = :id";

        $statmnt = $pdo->prepare($sql);
        $statmnt->execute(['name' => $name,'address' => $address, 'salary' => $salary, 'id' => $id]);

        header('location: index.php');
    }
?>

<h1 class="text-2xl mb-4">Update Karyawan</h1>
<form action="update.php?id=<?php echo $id?>" method="post">
    <div class="mb-4">
        <label for="name" class="block text-gray-700">Nama :</label>
        <input type="text" value="<?php echo $employee['name'] ?>" name="name" id="name" class="boder rounded w-full py-2 px-3 text-gray-700">
    </div>
    <div class="mb-4">
        <label for="address" class="block text-gray-700">Alamat :</label>
        <input type="text" value="<?php echo $employee['address'] ?>" name="address" id="address" class="boder rounded w-full py-2 px-3 text-gray-700">
    </div>
    <div class="mb-4">
        <label for="salary" class="block text-gray-700">Gaji :</label>
        <input type="text" value="<?php echo $employee['salary'] ?>" name="salary" id="salary" class="boder rounded w-full py-2 px-3 text-gray-700">
    </div>
    <button type="submit" class="bg-blue-500 hover:bg-blue-900 text-white font-bold py-2 px-4 rounded">Simpan</button>
</form>


<?php include '../includes/footer.php'?>