<?
    session_start();
    require('../connection.php');

    if(!isset($_SESSION['id_user']) || !isset($_SESSION['id_role']) || $_SESSION['id_role'] != 2) {
        header('Location: ../authorization.php');
        exit;
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_order = $_POST['order'];
        $review = $_POST['review'];

        $stmt = $conn -> prepare('
            UPDATE orders SET review = ? WHERE id_order = ?
        ');
        $stmt -> execute([$review, $id_order]);
        header('Location: ../account.php');
        exit;
    }
?>