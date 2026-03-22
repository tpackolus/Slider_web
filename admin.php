<?php
session_start();
require 'db.php';

// --- LOGIKA PRIHLASOVANIA ---
if (isset($_POST['password'])) {
    if ($_POST['password'] === 'jahodapohoda') {
        $_SESSION['logged_in'] = true;
    } else {
        $error = "Nesprávne heslo!";
    }
}

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
?>
    <!DOCTYPE html>
    <html lang="sk" data-bs-theme="light">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>body { display: flex; align-items: center; justify-content: center; height: 100vh; }</style>
    </head>
    <body>
        <div class="card shadow p-4" style="width: 350px;">
            <h3 class="text-center mb-3">Admin Vstup</h3>
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Zadajte heslo" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary w-100">Prihlásiť</button>
            </form>
        </div>
    </body>
    </html>
<?php
    exit;
}

// --- POKRAČUJEME DO ADMINU ---
$slides = $pdo->query("SELECT * FROM slides ORDER BY position ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="sk" data-bs-theme="light" id="htmlPage">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
    
    <style>
        .drag-handle { cursor: grab; font-size: 1.5rem; margin-right: 10px; opacity: 0.5; }
        .preview-img { height: 60px; width: 100px; object-fit: cover; border-radius: 4px; }
        /* Oprava pre Summernote v Dark Mode */
        [data-bs-theme="dark"] .note-editor { background: white; color: black; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Slider Admin</a>
        <div class="d-flex gap-2 align-items-center">
            <button class="btn btn-sm btn-outline-secondary" id="darkModeBtn" onclick="toggleTheme()">🌙 Téma</button>
            <a href="index.php" target="_blank" class="btn btn-outline-primary btn-sm">Otvoriť Prehrávač</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Odhlásiť</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white fw-bold">Pridať nový slide</div>
        <div class="card-body">
            <form action="upload.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Názov (pre tvoju informáciu)</label>
                        <input type="text" name="title" class="form-control" placeholder="Napr. Reklama Jarné prázdniny" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Typ obsahu</label>
                        <select name="type" class="form-select" id="typeSelect" onchange="toggleInputs()">
                            <option value="image">Obrázok</option>
                            <option value="video">Video</option>
                            <option value="website">Web stránka</option>
                            <option value="text">Vlastný Text (Editor)</option>
                        </select>
                    </div>
                    
                    <div class="col-md-7 mb-3">
                        <label class="form-label">Obsah</label>
                        
                        <div id="fileInputGroup">
                            <input type="file" name="file" class="form-control">
                        </div>

                        <div id="urlInputGroup" class="d-none">
                            <input type="text" name="url_only" class="form-control" placeholder="https://www.tuke.sk">
                        </div>

                        <div id="textInputGroup" class="d-none">
                            <textarea name="html_content" id="summernote"></textarea>
                        </div>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Trvanie (s)</label>
                        <input type="number" name="duration" value="10" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Pridať do slidera</button>
            </form>
        </div>
    </div>

    <h4 class="mb-3 border-bottom pb-2">Zoznam aktívnych slidov</h4>
    <ul class="list-group shadow-sm" id="sortableList">
        <?php foreach ($slides as $s): ?>
            <li class="list-group-item d-flex align-items-center justify-content-between p-3" data-id="<?= $s['id'] ?>">
                <div class="d-flex align-items-center">
                    <span class="drag-handle">☰</span>
                    
                    <?php if($s['type'] == 'image'): ?>
                        <img src="<?= $s['content'] ?>" class="preview-img me-3 border">
                    <?php elseif($s['type'] == 'video'): ?>
                        <video src="<?= $s['content'] ?>" class="preview-img me-3 border bg-black"></video>
                    <?php elseif($s['type'] == 'text'): ?>
                         <div class="preview-img me-3 bg-warning d-flex align-items-center justify-content-center text-dark fw-bold border">TXT</div>
                    <?php else: ?>
                        <div class="preview-img me-3 bg-info d-flex align-items-center justify-content-center text-white fw-bold border">WEB</div>
                    <?php endif; ?>

                    <div>
                        <h5 class="mb-0"><?= htmlspecialchars($s['title']) ?></h5> <small class="text-muted">
                            Typ: <strong><?= ucfirst($s['type']) ?></strong> | 
                            <?= ($s['type'] == 'video') ? 'Auto dĺžka' : $s['duration'].' sekúnd' ?>
                        </small>
                    </div>
                </div>
                
                <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Naozaj zmazať?')">Zmazať</a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<script>
    // 1. Inicializácia Summernote (Zadarmo editor)
    $('#summernote').summernote({
        placeholder: 'Sem napíšte text, zmeňte farby, veľkosť...',
        tabsize: 2,
        height: 200,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['view', ['codeview']]
        ]
    });

    // 2. Prepínanie polí
    function toggleInputs() {
        const type = document.getElementById('typeSelect').value;
        
        document.getElementById('fileInputGroup').classList.add('d-none');
        document.getElementById('urlInputGroup').classList.add('d-none');
        document.getElementById('textInputGroup').classList.add('d-none');

        if (type === 'image' || type === 'video') {
            document.getElementById('fileInputGroup').classList.remove('d-none');
        } else if (type === 'website') {
            document.getElementById('urlInputGroup').classList.remove('d-none');
        } else if (type === 'text') {
            document.getElementById('textInputGroup').classList.remove('d-none');
        }
    }
    toggleInputs();

    // 3. Drag & Drop
    new Sortable(document.getElementById('sortableList'), {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function () {
            let order = [];
            document.querySelectorAll('#sortableList li').forEach((row, index) => {
                order.push({ id: row.getAttribute('data-id'), position: index });
            });
            fetch('update_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(order)
            });
        }
    });

    // 4. Dark Mode Logic
    function toggleTheme() {
        const html = document.getElementById('htmlPage');
        const current = html.getAttribute('data-bs-theme');
        const newTheme = current === 'light' ? 'dark' : 'light';
        
        html.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    }

    // Načítanie témy pri štarte
    if(localStorage.getItem('theme') === 'dark') {
        document.getElementById('htmlPage').setAttribute('data-bs-theme', 'dark');
    }
</script>
</body>
</html>