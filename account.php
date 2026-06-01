<?
    session_start();
    require('connection.php');
    
    if(!isset($_SESSION['id_user']) || !isset($_SESSION['id_role']) || $_SESSION['id_role'] != 2) {
        header('Location: ../authorization.php');
        exit;
    }

    $id_user = $_SESSION['id_user'];

    $stmt = $conn -> prepare('
        SELECT orders.*, 
        samo_type.title as type,
        statuses.title as status 
        FROM orders 
        JOIN samo_type USING(id_type) 
        JOIN statuses USING(id_status) 
        WHERE id_user = ?');
    $stmt -> execute([$id_user]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>История заявок | «Вжух»</title>
</head>
<body class="d-flex flex-column" style="height:100vh">
    <?require('assets/components/header.php')?>

    <main class="mb-auto">
        <section class="my-5">
            <div class="container">
                <div class="title d-flex align-items-center justify-content-between mb-4">
                    <h1>История заявок</h1>
                    <div class="btns">
                        <a href="order.php" class="btn btn-warning">Оформить заявку</a>
                        <a href="scripts/logout.php" class="btn btn-outline-danger">Выйти</a>
                    </div>
                </div>
                <div class="cards row">
                    <?foreach($orders as $order):?>
                    <div class="col-12 col-lg-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h3>№<?=$order['id_order']?></h3>
                                <hr class="my-3">
                                <p><strong>Тип самоката: </strong><?=htmlspecialchars($order['type'])?></p>
                                <p><strong>Дата: </strong><?= date('d.m.Y', strtotime($order['date']))?></p>
                                <p><strong>Время: </strong><?= htmlspecialchars(date('H:m', strtotime($order['time'])))?></p>
                                <p><strong>Продолжительность аренды: </strong><?=htmlspecialchars($order['duration'])?> мин.</p>
                                <p><strong>Адрес стартовой точки: </strong><?=htmlspecialchars($order['address_from'])?></p>
                                <p><strong>Адрес конечной точки: </strong><?=htmlspecialchars($order['address_to'])?></p>
                                <p><strong>Статус: </strong><?=$order['status']?></p>
                                <?if($order['id_status'] == 3 && empty($order['review'])):?>
                                    <div class="review">
                                        <form action="scripts/review.php" method="post">
                                            <input type="hidden" name="order" value="<?=$order['id_order']?>">
                                            <textarea name="review" class="form-control" required placeholder="Оставьте отзыв (максимум 50 символов)...."></textarea>
                                            <button type="submit" class="btn btn-warning mt-1">Отправить</button>
                                        </form>
                                    </div>
                                <?elseif($order['id_status'] == 3 && !empty($order['review'])):?>
                                    <p><strong>Отзыв: </strong><?=htmlspecialchars($order['review'])?></p>
                                <?elseif($order['id_status'] == 4 && !empty($order['reject'])):?>
                                    <p><strong>Причина отмены: </strong>«<?=htmlspecialchars($order['reject'])?>»</p>
                                <?endif;?>
                            </div>
                        </div>
                    </div>
                    <?endforeach;?>
                </div>
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>