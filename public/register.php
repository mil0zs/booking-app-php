<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/User.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);

    $result = $user->register(
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['password'],
        $_POST['phone']
    );

    $message = $result['message'];
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rejestracja w systemie</title>
</head>
<body>
    <h2>Załóż konto</h2>
    
    <?php if(!empty($message)): ?>
        <p><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <input type="text" name="first_name" placeholder="Imię" required><br><br>
        <input type="text" name="last_name" placeholder="Nazwisko" required><br><br>
        <input type="email" name="email" placeholder="E-mail" required><br><br>
        <input type="password" name="password" placeholder="Hasło" required><br><br>
        <input type="text" name="phone" placeholder="Telefon"><br><br>
        <button type="submit">Zarejestruj się</button>
    </form>
</body>
</html>