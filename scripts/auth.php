<?

    session_start();
    require('../connection.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';

        $errorsAuth = [];

        if(empty($login))  $errorsAuth[] = 'Заполните поле Логин';
        if(empty($password))  $errorsAuth[] = 'Заполните поле Пароль';

        if(empty($errorsAuth)) {
            if(!preg_match('/[A-Za-z0-9]{5,}/', $login)) $errorsAuth[] = 'Логин не соответствует формату';
            if(strlen($password) < 8) $errorsAuth[] = 'Пароль не соответствует формату';

            if(empty($errorsAuth)) {
                $stmt = $conn -> prepare('SELECT id_user, login, password, id_role FROM users WHERE login = ?');
                $stmt -> execute([$login]);
                $user = $stmt -> fetch(PDO::FETCH_ASSOC);

                if($user && password_verify($password, $user['password'])){
                    $_SESSION['id_user'] = $user['id_user'];
                    $_SESSION['id_role'] = $user['id_role'];
                    $redirect = $_SESSION['redirect'] ?? '/index.php';
                    header("Location: ..$redirect");
                    exit;
                } else {
                    $errorsAuth[] = 'Неверный логин или пароль';
                }
            }
        }
    
        $_SESSION['errorsAuth'] = $errorsAuth;
        header('Location: ../authorization.php');
        exit;
    }
?>