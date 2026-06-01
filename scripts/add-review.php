<?
    session_start();
    require('../connection.php');

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $review = $_POST['review'] ?? '';
        $id_order = (int)$_POST['id_order'] ?? '';
        $id_status = (int)$_POST['id_status'] ?? '';

        $changeErrors = [];
        if(empty($review)) $changeErrors[] = 'Укажите отзыв перед отправкой.';

        if(empty($changeErrors) && $id_status == 3) {
            $stmt = $conn -> prepare('UPDATE orders SET review = ? WHERE id_order = ?');
            $stmt -> execute([$review, $id_order]);
            header('Location: ../account.php');
            exit;
        }

        $_SESSION['changeErrors'] = $changeErrors;
        header('Location: ../account.php');
        exit;
    }

?>