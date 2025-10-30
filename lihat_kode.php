<?php

$allowed_files = [
    'form_alamat.php',
    'get_wilayah.php',
    'koneksi_wilayah.php',
    'koneksi_aplikasi.php',
    'assets/js/wilayah.js',
    'riwayat_alamat.php',
    'proses_form.php',
    'lihat_kode.php' 
];

$file_path = isset($_GET['file']) ? $_GET['file'] : '';

if (empty($file_path) || !in_array($file_path, $allowed_files)) {
    http_response_code(403);
    die("<h1>Akses Ditolak</h1>");
}

if (!file_exists($file_path)) {
    http_response_code(404);
    die("<h1>File Tidak Ditemukan</h1>");
}

$file_content = file_get_contents($file_path);
$extension = pathinfo($file_path, PATHINFO_EXTENSION);
$language_class = 'language-markup';
switch ($extension) {
    case 'php': $language_class = 'language-php'; break;
    case 'js': $language_class = 'language-javascript'; break;
    case 'css': $language_class = 'language-css'; break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode: <?= htmlspecialchars($file_path) ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-okaidia.min.css" rel="stylesheet" />
    <style>
        body { font-family: sans-serif; background-color: #282c34; margin: 0; }
        .container { margin: 1rem; }
        .filename { color: #fff; background-color: #444b58; padding: 0.75rem 1rem; border-radius: 5px 5px 0 0; font-family: monospace; }
        pre { margin-top: 0 !important; }
    </style>
</head>
<body>
    <div class="container">
        <div class="filename">Menampilkan kode untuk: <strong><?= htmlspecialchars($file_path) ?></strong></div>
        <pre><code class="<?= $language_class ?>"><?= htmlspecialchars($file_content) ?></code></pre>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-core.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/autoloader/prism-autoloader.min.js"></script>
</body>
</html>