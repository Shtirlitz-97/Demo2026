<?
    session_start();
    require('../connection.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';

        $errorsAuth = [];

        $stmt = $conn -> prepare('SELECT id_user, login, password, id_role FROM users WHERE login = ?');
        $stmt -> execute([$login]);
        $user = $stmt -> fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['id_role'] = $user['id_role'];
            if($user['id_role'] == 1) {
                header('Location: ../admin-panel.php');
            } else {
                header('Location: ../account.php');
            }
            exit;
        } else {
            $errorsAuth[] = 'Неверный логин или пароль';
        }
        
        $_SESSION['errorsAuth'] = $errorsAuth;
        header('Location: ../authorization.php');
        exit;
    }
?>