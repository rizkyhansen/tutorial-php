<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do List App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-xl bg-white shadow-md rounded-lg p-6 space-y-6">
    <img src="https://picsum.photos/800/400" class="w-full h-48 object-cover rounded"/>
    <h1 class="text-2xl font-bold text-center">📝 To-Do List</h1>

        <!-- Form tambah tugas -->
        <form action="index.php?action=store" method="POST" class="flex gap-4">
            <input type="text" name="title" placeholder="Tambah tugas..." class="flex-1 border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200" required>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Tambah</button>
        </form>

        <!-- Daftar tugas -->
        <ul class="space-y-2">
            <?php if (empty($tasks)): ?>
                <li class="text-gray-500 italic">Belum ada tugas.</li>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <li class="flex justify-between items-center bg-gray-50 border rounded px-4 py-2">
                        <span class="<?= $task['is_done'] ? 'line-through text-gray-400' : '' ?>">
                            <?= htmlspecialchars($task['title']) ?>
                        </span>
                        <div class="flex gap-2">
                            <a href="index.php?action=toggle&toggle=<?= $task['id'] ?>" class="text-green-500 hover:underline text-sm">
                                <?= $task['is_done'] ? 'Belum' : 'Selesai' ?>
                            </a>
                            <a href="index.php?action=delete&delete=<?= $task['id'] ?>" class="text-red-500 hover:underline text-sm" onclick="return confirm('Yakin ingin hapus?')">
                                Hapus
                            </a>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>
