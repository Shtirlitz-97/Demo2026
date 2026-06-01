<?
    session_start();
    require('../connection.php');

    if(!isset($_SESSION['id_user']) || !isset($_SESSION['id_role']) || $_SESSION['id_role'] != 1) {
        header('Location: ../authorization.php');
        exit;
    }
    
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_order = (int)$_POST['order'];
        $id_status = (int)$_POST['status'];
        $reject = null;

        $errorsStatus = [];

        if($id_order <= 0 || $id_status <= 0) $errorsStatus[] = 'Недостаточно данных';

        if($id_status == 4) {
            $reject = $_POST['reject'] ?? '';
            if(empty($reject)) $errorsStatus[] = 'Укажите причину отмены';
        }

        if(empty($errorsStatus)) {
           $stmt = $conn -> prepare('
                UPDATE orders SET id_status = ?, reject = ? WHERE id_order = ?
            ');
            $stmt -> execute([$id_status, $reject, $id_order]);
            header("Location: ../admin-panel.php?success=$id_order");
            exit; 
        }

        $_SESSION['errorsStatus'] = ['id' => $id_order, 'msg' => $errorsStatus];
        header('Location: ../admin-panel.php');
        exit; 
    }
?>