<?
    session_start();
    require('../connection.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_status = (int)$_POST['status'] ?? '';
        $id_order = (int)$_POST['id_order'] ?? '';

        $changeErrors = [];

        if($id_order <= 0 || $id_status <= 0) $changeErrors[] = 'Недостаточно данных';
        
        $reject = null;
        if($id_status == 4) {
            $reject = trim($_POST['reject']);
            if(empty($reject)) $changeErrors[] = 'Укажите причину отмены';
        }

        if(empty($changeErrors)) {
            $stmt = $conn -> prepare('UPDATE orders SET id_status = ?, reject = ? WHERE id_order = ?');
            $stmt -> execute([$id_status, $reject, $id_order]);
            header("Location: ../admin-panel.php?success=$id_order");
            exit;
        }

        $_SESSION['changeErrors'] = $changeErrors;
        header('Location: ../admin-panel.php');
        exit;
    }

?>