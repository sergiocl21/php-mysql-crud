<?php
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || $email === '') {
        $errors[] = "Nombre y email son obligatorios.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO contacts (name, email, phone) VALUES (:name, :email, :phone)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Crear contacto</title>
</head>
<body>
    <h1>Crear contacto</h1>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <p style="color:red;"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="post">
        <label>
            Nombre<br>
            <input type="text" name="name" required>
        </label>
        <br><br>

        <label>
            Email<br>
            <input type="email" name="email" required>
        </label>
        <br><br>

        <label>
            Teléfono<br>
            <input type="text" name="phone">
        </label>
        <br><br>

        <button type="submit">Guardar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>