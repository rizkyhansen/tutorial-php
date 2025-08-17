<?php
    require_once '../config/database.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $hashpassword = password_hash($password,PASSWORD_BCRYPT);

        $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username, 'password' => $hashpassword ]);

        //perlu resubmission

        echo "Registrasi Sukses";
        header('location: login.php');
    }

?>

<?php include '../includes/header.php';?>
<div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
    <h2 class="text-2xl font-bold text-center mb-6">Register New User</h2>
    <form action="register.php" method="post" class="space-y-4">
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="w-full border border-gray-300 rounded px-3 py-2" required>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-800 text-white rounded-lg py-2 transition">Register</button>
    </form>
    <p class="mt-4 text-center text-sm">Already have an account <a href="login.php" class="text-blue-500 hover:underline">Login Here</a></p>
</div>

<?php include '../includes/footer.php'; ?>