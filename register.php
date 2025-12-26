<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarejestruj się</title>
</head>
<body>
    <form method="post" action="register.php">
        <label for="login">Wprowadź nazwe użytkownika</label>
        <input type="text" name="login" required>
        <label for="email">Wprowadź adres e-mail użytkownika</label>
        <input type="email" name="email" required>
        <label for="confirmEmail">Powtórz adres e-mail użytkownika</label>
        <input type="email" name="confirmEmail" required>
        <label for="password">Wprowadź hasło użytkownika</label>
        <input type="password" name="password" required>
        <label for="password">Powtórz hasło użytkownika</label>
        <input type="password" name="confirmPassword" required>
    <button type="submit">Zarejestruj się</button>
    </form>
    <?php 
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_POST["login"]) && isset($_POST["email"]) && isset($_POST["confirmEmail"]) && isset($_POST["password"]) && isset($_POST["confirmPassword"])) {
            if($_POST["email"] == $_POST["confirmEmail"]) {
                if($_POST["password"] == $_POST["confirmPassword"]) {
                    $login = $_POST["login"];
                    $username = $login;
                    $email = $_POST["email"];
                    $password = $_POST["password"];
                    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
                    echo "Email sie zgadza";
                    echo "<br>";
                    echo "Haslo sie zgadza";
                    require("baza.php");
                    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                    $result= $stmt->get_result();

                    if ($result->num_rows > 0) {
                        echo "Taki e-mail już istnieje";
                        exit;
                    } else {
                        echo "<br> Tworze użytkownika";
                        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                        $stmt->bind_param("sss", $username, $email, $hashed_pass);
                        $stmt->execute();
                        $stmt->close();
                        header("Location: login.php");
                    }
                } else {
                    echo "Podane hasła nie są takie same";
                }
            } else {
                echo "Podane adresy e-mail nie są takie same";
            }
        }
    }
    ?>
</body>
</html>