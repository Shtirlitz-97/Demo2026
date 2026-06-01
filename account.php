<?
    session_start();
    require('connection.php');

    if(!isset($_SESSION['id_role']) || !isset($_SESSION['id_user']) || $_SESSION['id_role'] != 2) {
        header('Location: ../authorization.php');
        exit;
    }

    $id_user = $_SESSION['id_user'];

    $stmt = $conn -> prepare('SELECT 
        orders.*, 
        courses.title as course,
        payments.title as payment,
        statuses.title as status
        FROM orders
        JOIN courses USING(id_course)
        JOIN statuses USING(id_status)
        JOIN payments USING(id_payment)
        WHERE id_user = ?
    ');
    $stmt -> execute([$id_user]);
    $orders = $stmt -> fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Корочки.Есть</title>
</head>
<body class="d-flex flex-column" style="height: 100vh">
    <?require('assets/components/header.php')?>

    <main class="mb-auto">
        <section class="history my-5">
            <div class="container">
                <div class="title d-flex justify-content-between align-items-center mb-4">
                    <h1>История заявок</h1>
                    <a href="scripts/logout.php" class="btn btn-outline-danger">Выйти</a>
                </div>
                <div class="cards row">
                    <?foreach($orders as $order):?>
                    <div class="col-12 col-lg-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h4>№</><?=$order['id_order']?></h4>
                                <hr class="my-2">
                                <p><strong>Курс: </strong><?=$order['course']?></p>
                                <p><strong>Дата начала: </strong><?= date('d.m.Y', strtotime($order['date']))?></p>
                                <p><strong>Тип оплаты: </strong><?=$order['payment']?></p>
                                <p><strong>Статус: </strong><?=$order['status']?></p>
                                <?if($order['id_status'] == 4 && !empty($order['reject'])):?>
                                    <p><strong class="text-danger">Причина отмены: </strong><?=htmlspecialchars($order['reject'])?></p>
                                <?endif;?>
                                <?if($order['id_status'] == 3 && empty($order['review'])):?>
                                    <form action="scripts/add-review.php" method="post">
                                        <input type="hidden" name="id_status" value="<?=$order['id_status']?>">
                                        <input type="hidden" name="id_order" value="<?=$order['id_order']?>">
                                        <textarea name="review" required placeholder="Напишите отзыв!" class="form-control"></textarea>
                                        <button type="submit" class="btn btn-danger mt-1">Отправить</button>
                                    </form>
                                <?elseif($order['id_status'] == 3 && !empty($order['review'])):?>
                                    <p><strong class="text-success">Отзыв: </strong><?=htmlspecialchars($order['review'])?></p>
                                <?endif;?>
                            </div>
                        </div>
                    </div>
                    <?endforeach?>
                </div>
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>