<?php

$uploadDir = 'uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir);
}

$message = '';

if (isset($_POST['uploadBtn'])) {
    if (isset($_FILES['userFile']) && $_FILES['userFile']['error'] === UPLOAD_ERR_OK) {
        
        $fileName = basename($_FILES['userFile']['name']);
        $targetPath = $uploadDir . $fileName;

        $fileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));
        $allowedTypes = ['txt', 'pdf', 'doc', 'docx', 'jpg', 'png'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['userFile']['tmp_name'], $targetPath)) {
                $message = "<div class='success'>Файл <b>$fileName</b> успішно завантажено!</div>";
            } else {
                $message = "<div class='error'>Помилка при збереженні файлу.</div>";
            }
        } else {
            $message = "<div class='error'>Цей формат файлів ($fileType) заборонено!</div>";
        }
    } else {
        $message = "<div class='error'>Будь ласка, оберіть файл.</div>";
    }
}

$files = scandir($uploadDir);
$files = array_diff($files, array('.', '..'));
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>PHP Бібліотека</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 30px auto; padding: 20px; }
        h1 { text-align: center; color: #333; }
        
        .upload-form { background: #f4f4f4; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .file-list { list-style: none; padding: 0; }
        .file-list li { background: #fff; border: 1px solid #ddd; margin-bottom: 5px; padding: 10px; display: flex; justify-content: space-between; align-items: center; }
        .file-list li a { text-decoration: none; color: #007bff; font-weight: bold; }
        .file-list li a:hover { text-decoration: underline; }
        
        button { background: #007bff; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; }
        
        .success { color: green; margin-bottom: 10px; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>

<h1>Бібліотека</h1>

<?= $message ?>

<div class="upload-form">
    <h3>Додати новий файл</h3>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="file" name="userFile" required>
        <button type="submit" name="uploadBtn">Завантажити</button>
    </form>
    <p><small>Дозволені формати: txt, pdf, doc, docx, jpg, png</small></p>
</div>

<hr>

<h3>Список файлів у бібліотеці:</h3>
<ul class="file-list">
    <?php if (count($files) > 0): ?>
        <?php foreach ($files as $file): ?>
            <li>
                <span><?= $file ?></span>
                <a href="<?= $uploadDir . $file ?>" target="_blank">Відкрити</a>
            </li>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Бібліотека поки що порожня</p>
    <?php endif; ?>
</ul>

</body>
</html>