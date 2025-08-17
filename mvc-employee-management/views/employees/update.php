<?php 
    include 'views/includes/header.php';
?>

<h1 class="text-2xl mb-4">Update Karyawan</h1>
<form action="index.php?action=update&id=<?php echo $id?>" method="post">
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


<?php include 'views/includes/footer.php'?>