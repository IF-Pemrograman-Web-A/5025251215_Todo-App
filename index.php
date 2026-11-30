<?php
$type = isset($_GET['type']) ? $_GET['type'] : 'Personal';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Todo List - E06</title>
    <link rel="stylesheet" href="style.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#26364a">
</head>
<body>

<header>
    <p class="small-title">ARAH HIDUP</p>
    <h1>My Todo List</h1>
    <p>Daftar kegiatanmu biar gak malas.</p>
    <button id="modeButton" type="button" aria-label="Ganti Tema Tampilan">🌞 Light Mode</button>
    <button id="installBtn" style="display:none; margin-top: 10px; background-color: #f5df9b; color: #333;" aria-label="Install Aplikasi">📲 Install App</button>
</header>

<main>
    <aside>
        <h2>Menu</h2>
        <ul class="menu-list">
            <li><a href="index.php?type=Personal">Personal</a></li>
            <li><a href="index.php?type=Shared">Shared</a></li>
        </ul>
    </aside>

    <section class="detail">
        <div class="detail-header">
            <h2>Daftar Tugas (<?= htmlspecialchars($type) ?>)</h2>
        </div>

        <div id="taskList" data-type="<?= htmlspecialchars($type) ?>">
            <p>Memuat data...</p>
        </div>

        <div class="add-box">
            <h2>Tambah Tugas Baru</h2>
            <form id="addForm">
                <input type="hidden" id="taskType" value="<?= htmlspecialchars($type) ?>">
                
                <label for="taskName">Task Name</label>
                <input id="taskName" type="text" required>
                
                <label for="taskDescription">Short Description</label>
                <input id="taskDescription" type="text" required>
                
                <label for="taskStatus">Status</label>
                <select id="taskStatus">
                    <option value="Pending">Pending</option>
                    <option value="Completed">Completed</option>
                </select>

                <button type="submit">Add Task</button>
            </form>
        </div>
    </section>
</main>

<footer>
    <p>Todo List E06</p>
</footer>

<script src="script.js"></script>
</body>
</html>