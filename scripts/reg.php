<?
    session_start();
    require('../connection.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';
        $fullname = $_POST['fullname'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';

        $errorsReg = [];

        if(empty($login)) $errorsReg[] = 'Заполните поле Логин';
        if(empty($password)) $errorsReg[] = 'Заполните поле Пароль';
        if(empty($fullname)) $errorsReg[] = 'Заполните поле ФИО';
        if(empty($phone)) $errorsReg[] = 'Заполните поле Номер телефона';
        if(empty($email)) $errorsReg[] = 'Заполните поле Электронная почта';

        if(empty($errorsReg)) {
            if(!preg_match('/[A-Za-z]{5}/', $login)) $errorsReg[] = 'Логин не соотвествует формату';
            if(strlen($password) < 6) $errorsReg[] = 'Пароль не соотвествует формату';
            if(!preg_match('/[А-Яа-я\s]+/u', $fullname)) $errorsReg[] = 'ФИО не соотвествует формату';
            if(!preg_match('/\+7\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}/', $phone)) $errorsReg[] = 'Номер телефона не соотвествует формату';
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errorsReg[] = 'Электронная почта не соотвествует формату';

            if(empty($errorsReg)) {
                $stmt = $conn -> prepare('SELECT COUNT(*) FROM users WHERE login = ?');
                $stmt -> execute([$login]);
                $result = $stmt -> fetch(PDO::FETCH_COLUMN);

                if($result == 0) {
                    $password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn -> prepare('
                        INSERT INTO users(login,fullname,phone,email,password)
                        VALUES(?,?,?,?,?)
                    ');
                    $stmt -> execute([$login, $fullname, $phone, $email, $password]);
                    header('Location: ../authorization.php');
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