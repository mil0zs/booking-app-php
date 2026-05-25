<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/User.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);

    $result = $user->login($_POST['email'], $_POST['password']);

    if ($result['success']) {
        header("Location: dashboard.php");
        exit();
    } else {
        $message = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
</head>
<body>
    <h2>Zaloguj się do systemu</h2>
    
    <?php if(!empty($message)): ?>
        <p style="color: red;"><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="E-mail" required><br><br>
        <input type="password" name="password" placeholder="Hasło" required><br><br>
        <button type="submit">Zaloguj się</button>
    </form>
    <p>Nie masz konta? <a href="register.php">Zarejestruj się tutaj</a></p>
</body>
</html>