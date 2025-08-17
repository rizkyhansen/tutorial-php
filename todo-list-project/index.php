<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="todo-container">
        <h1>To-Do List</h1>
        <form class="todo-form" action="<?= htmlspecialchars( $_SERVER['PHP_SELF']); ?>" method="post">
            <input type="text" name="task" id="task" placeholder="tambahkan tugas baru">
            <button name="add" type="submit">Tambah</button>
        </form>
        <?php 
            //mulai session
            session_start();

            //inisialisasi array untuk daftar to do jika belum ada
            if(!isset($_SESSION['task'])){
                $_SESSION['task'] = []; //empty array []
            }

            //jika ada form yang di submit menambahkan todo ke daftar task
            if(isset($_POST['add'])){
                $task = trim($_POST['task']);
                if(!empty($task)){
                //menambahkan task ke session array todos
                $_SESSION['task'][] = $task;
            }

                //redirect untuk menghindari resubmission saat refresh
                header("location: " . htmlspecialchars($_SERVER['PHP_SELF']));
                exit();
            }
            // jika ada request untuk menghapus task/todo
            if(isset($_POST['delete'])){
                $index_to_delete = $_POST['delete'];
            if(isset($_SESSION['task'])){
                unset($_SESSION['task'][$index_to_delete]);
                //reset indeks array setelah penghapusan
                $_SESSION['tasks'] = array_values($_SESSION['task']);
                
            }
            header("location: " . htmlspecialchars($_SERVER['PHP_SELF']));

                exit();
        }
            
        ?>
        <ul class="todo-list">
            <?php foreach ($_SESSION['task'] as $index => $task): ?>
                <li>
                    <?= htmlspecialchars($task)?>
                    <form action="<?= $_SERVER['PHP_SELF']?>" style="display: inline;" method="post">
                        <input type="hidden" name="delete" value="<?= $index; ?>">
                        <button type="submit" class="delete-btn"> Hapus</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>