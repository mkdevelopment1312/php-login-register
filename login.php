<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel logowania</title>
</head>
<body>
    <form action="login.php" method="post">
        <label for="login">Wprowadź login</label>
        <input type="text" name="login">
        <label for="password">Wprowadź hasło</label>
        <input type="password" name="password">
        <button>Zaloguj się</button>
    </form>
    <a href="register.php">Nie posiadasz konta? Załóż tutaj</a>

<?php 
$login = $_POST["login"] ?? "";
$password = $_POST["password"] ?? "";


if($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST["login"]) && isset($_POST["password"])) {
        // jesli warunek jest prawda,
        // sprawdzamy dalej, tera trzeba zapytanie do db czy istnieje cos takiego
        require("baza.php");
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user["password"])) {
                $_SESSION["zalogowany"] = 1;
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $login;

                echo "Zalogowano poprawnie jako " . htmlspecialchars($login);
                // require("todo.php");
            }
        } else {
            echo "Błędny login lub hasło";
        }
    } else {
        echo "Błędny login lub hasło";
    }
}


?>
</body>
</html>