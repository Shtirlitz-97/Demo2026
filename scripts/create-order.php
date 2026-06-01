<?
    session_start();
    require('../connection.php');

    if(!isset($_SESSION['id_user']) || !isset($_SESSION['id_role'])) {
        header('Location: ../authorization.php');
        exit;
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_user = $_SESSION['id_user'];
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $duration = $_POST['duration'] ?? '';
        $type = $_POST['type'] ?? '';
        $address_from = $_POST['address_from'] ?? '';
        $address_to = $_POST['address_to'] ?? '';

        $errorsOrder = [];

        if(empty($date)) $errorsOrder[] = 'Заполните поле Дата';
        if(empty($time)) $errorsOrder[] = 'Заполните поле Время';
        if(empty($duration)) $errorsOrder[] = 'Заполните поле Продолжительность';
        if(empty($type)) $errorsOrder[] = 'Заполните поле Тип';
        if(empty($address_from)) $errorsOrder[] = 'Заполните поле Адрес стартовой точки';
        if(empty($address_to)) $errorsOrder[] = 'Заполните поле Адрес конечной точки';

        if(empty($errorsOrder)) {
            $min_date = date('Y-m-d');
            $max_date = date('Y-m-d', strtotime('+7 days'));

            if($date < $min_date || $date > $max_date) $errorsOrder[] = 'Некорректная дата';
            if($duration < 15 || $duration > 180) $errorsOrder[] = 'Некорректная продолжительность аренды';
            
            $address_from_low = mb_strtolower($address_from);
            $address_to_low = mb_strtolower($address_to);

            if($address_from_low == $address_to_low) $errorsOrder[] = 'Адреса не должны совпадать';

            if(empty($errorsOrder)) {
                $stmt = $conn -> prepare('
                    INSERT INTO orders(id_user, id_type, date, time, duration, address_from, address_to)
                    VALUES(?,?,?,?,?,?,?)
                ');
                $stmt -> execute([$id_user, $type, $date, $time, $duration, $address_from, $address_to]);
                if($_SESSION['id_role'] == 1) {
                    header('Location: ../admin-panel.php');
                } else {
                    header('Location: ../account.php');
                }
                exit;
            }
        }


        $_SESSION['errorsOrder'] = $errorsOrder;
        header('Location: ../order.php');
        exit;
    }
?>