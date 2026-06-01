<?
    session_start();
    require('../connection.php');

    if(!isset($_SESSION['id_role']) || !isset($_SESSION['id_user'])) {
        header('Location: ../authorization.php');
        exit;
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_user = $_SESSION['id_user'];
        $id_course = $_POST['course'] ?? null;
        $date = $_POST['date'] ?? null;
        $id_payment = $_POST['payment'] ?? null;

        $errorsOrder = [];

        if(empty($id_course)) $errorsOrder[] = 'Укажите курс';
        if(empty($date)) $errorsOrder[] = 'Укажите дату начала обучения';
        if(empty($id_payment)) $errorsOrder[] = 'Укажите тип оплаты';

        if(empty($errorsOrder)) {
            $stmt = $conn -> prepare('
                INSERT INTO orders(id_user, id_course, date, id_payment)
                VALUES(?,?,?,?)');
            $stmt -> execute([$id_user, $id_course, $date, $id_payment]);
            if($_SESSION['id_role'] == 1) {
                header('Location: ../admin-panel.php');
            } else {
                header('Location: ../account.php');
            }
            exit;
        }

        $_SESSION['errorsOrder'] = $errorsOrder;
        header('Location: ../order.php');
        exit;
    }
    
    header('Location: ../index.php');
    exit;
?>