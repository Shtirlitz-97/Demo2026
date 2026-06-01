<?
    session_start();
    require('../connection.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = $_POST['login'] ?? null;
        $password = $_POST['password'] ?? null;
        $fullname = $_POST['fullname'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $email = $_POST['email'] ?? null;

        $errorsReg = [];

        if(empty($login))  $errorsReg[] = 'Заполните поле Логин';
        if(empty($password))  $errorsReg[] = 'Заполните поле Пароль';
        if(empty($fullname))  $errorsReg[] = 'Заполните поле ФИО';
        if(empty($phone))  $errorsReg[] = 'Заполните поле Номер телефона';
        if(empty($email))  $errorsReg[] = 'Заполните поле Электронная почта';

        if(empty($errorsReg)) {
            if(!preg_match('/[A-Za-z0-9]{5,}/', $login)) $errorsReg[] = 'Логин не соответствует формату';
            if(strlen($password) < 8) $errorsReg[] = 'Пароль не соответствует формату';
            if(!preg_match('/[А-Яа-я\s]+/u', $fullname)) $errorsReg[] = 'ФИО не соответствует формату';
            if(!preg_match('/8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}/', $phone)) $errorsReg[] = 'Номер телефона не соответствует формату';
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errorsReg[] = 'Электронная почта не соответствует формату';

            if(empty($errorsReg)) {
                $stmt = $conn -> prepare('SELECT COUNT(*) FROM users WHERE login = ?');
                $stmt -> execute([$login]);
                $result = $stmt -> fetch(PDO::FETCH_COLUMN);

                if($result == 0) {
                    $password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn -> prepare('
                        INSERT INTO users(login, fullname, email, phone, password) 
                        VALUES(?,?,?,?,?)');
                    $stmt -> execute([$login, $fullname, $email, $phone, $password]);
                    
                    $_SESSION['id_user'] = $conn -> lastInsertId();
                    $_SESSION['id_role'] = 2;
                    $redirect = $_SESSION['redirect'] ?? '/index.php';
                    header("Location: ..$redirect");
                    exit;
                } else {
                    $errorsReg[] = 'Логин уже используется';
                }
            }
        }
    
        $_SESSION['errorsReg'] = $errorsReg;
        header('Location: ../registration.php');
        exit;
    }
?>