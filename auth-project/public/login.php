<?php
    session_start();
    require_once '../config/database.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "SELECT id, password from users where username =:username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        //verify password
        if($user && password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            header('location: dashboard.php');
            exit();
        } else{
            $error = "invalid username or password";
        }

    }

?>

<?php include '../includes/header.php';?>
<div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
    <h2 class="text-2xl font-bold text-center mb-6">Login User</h2>
    <?php if(isset($error)): ?>
        <p class="text-red-500 text-center mb-6">
            <?= $error ?>
        </p>
        <?php endif; ?>
    <form action="login.php" method="post" class="space-y-4">
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="w-full border border-gray-300 rounded px-3 py-2" required>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-800 text-white rounded-lg py-2 transition">Login</button>
    </form>
    <p class="mt-4 text-center text-sm">Dont Have an account  <a href="register.php" class="text-blue-500 hover:underline">Please Register Here</a></p>
</div>

<?php include '../includes/footer.php'; ?>