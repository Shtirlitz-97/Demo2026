<?
    session_start();
    require('connection.php');
    
    if(!isset($_SESSION['id_user']) || !isset($_SESSION['id_role']) || $_SESSION['id_role'] != 1) {
        header('Location: ../authorization.php');
        exit;
    }

    $filter_status = isset($_GET['filter_status']) ? (int)$_GET['filter_status'] : 0;
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    $where = '';
    $params = [];

    if($filter_status > 0) {
        $where .= ' WHERE orders.id_status = :status';
        $params[':status'] = $filter_status;
    }

    if(!empty($search)) {
        if(empty($where)) {
            $where .= ' 
                WHERE users.fullname LIKE :search OR orders.address_to LIKE :search OR orders.address_from LIKE :search';
        } else {
            $where .= ' 
                AND (users.fullname LIKE :search OR orders.address_to LIKE :search OR orders.address_from LIKE :search)';
        }
        $params[':search'] = "%$search%";
    }

    $limit = 6;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    $pagination = " LIMIT $limit OFFSET $offset";

    $stmt = $conn -> prepare('
        SELECT COUNT(*)
        FROM orders
        JOIN users USING(id_user)
    '.$where);
    $stmt -> execute($params);
    $totalOrders = $stmt -> fetch(PDO::FETCH_COLUMN);

    $totalPages = ceil($totalOrders/$limit);

    $stmt = $conn -> prepare('
        SELECT orders.*, 
        samo_type.title as type,
        users.fullname as fullname,
        users.phone as phone,
        users.email as email,
        statuses.title as status 
        FROM orders 
        JOIN samo_type USING(id_type) 
        JOIN users USING(id_user) 
        JOIN statuses USING(id_status)' .$where .$pagination);
    $stmt -> execute($params);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $conn -> prepare('SELECT * FROM statuses');
    $stmt -> execute();
    $statuses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // echo "<pre>";
    // print_r($_SESSION);
    // echo "</pre>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Панель администратора | «Вжух»</title>
</head>
<body class="d-flex flex-column" style="height:100vh">
    <?require('assets/components/header.php')?>

    <main class="mb-auto">
        <section class="my-5">
            <div class="container">
                <div class="title d-flex align-items-center justify-content-between mb-4">
                    <h1>Панель администратора</h1>
                    <div class="btns">
                        <a href="order.php" class="btn btn-warning">Оформить заявку</a>
                        <a href="scripts/logout.php" class="btn btn-outline-danger">Выйти</a>
                    </div>
                </div>
                <div class="filter my-3">
                    <form action="" method="get" class="d-flex align-items-center gap-3">
                        <div class="filter_status">
                            <select name="filter_status" class="form-select" onchange="this.form.submit()">
                                <option value="0">Все</option>
                                <?php foreach($statuses as $status):?>
                                    <option <?= $status['id_status'] == $filter_status ? 'selected' : ''?> value="<?=$status['id_status']?>"><?=$status['title']?></option>
                                <?php endforeach;?>
                            </select>
                        </div>
                        <div class="search">
                            <input type="search" name="search" class="form-control" placeholder="Поиск по ФИО..." value="<?=$search?>">
                        </div>
                        <div class="btns">
                            <button type="submit" class="btn btn-warning">Поиск</button>
                            <?php if(!empty($search)):?>
                                <a href="admin-panel.php" class="btn btn-secondary">Сбросить</a>
                            <?php endif;?>
                        </div>
                    </form>
                </div>
                <?php if($orders):?>
                    <div class="cards row">
                        <?php foreach($orders as $order):?>
                        <div class="col-12 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h3>№<?=$order['id_order']?></h3>
                                    <hr class="my-3">
                                    <p><strong>ФИО клиента: </strong><?= htmlspecialchars($order['fullname'])?></p>
                                    <p><strong>Номер телефона: </strong><?= htmlspecialchars($order['phone'])?></p>
                                    <p><strong>Электронная почта: </strong><?=htmlspecialchars($order['email'])?></p>
                                    <p><strong>Тип самоката: </strong><?=htmlspecialchars($order['type'])?></p>
                                    <p><strong>Дата: </strong><?= htmlspecialchars(date('d.m.Y', strtotime($order['date'])))?></p>
                                    <p><strong>Время: </strong><?= htmlspecialchars($order['time'])?></p>
                                    <p><strong>Продолжительность аренды: </strong><?=$order['duration']?> мин.</p>
                                    <p><strong>Адрес стартовой точки: </strong><?=$order['address_from']?></p>
                                    <p><strong>Адрес конечной точки: </strong><?=$order['address_to']?></p>
                                    <?php if($order['id_status'] == 3 && !empty($order['review'])):?>
                                        <p><strong>Отзыв: </strong><?=htmlspecialchars($order['review'])?></p>
                                    <?php endif;?>
                                    <?php if($order['id_status'] != 4 && empty($order['reject'])):?>
                                        <hr class="my-3">
                                        <p><strong>Статус: </strong></p>
                                        <form action="scripts/change-status.php" method="post">
                                            <input type="hidden" name="order" value="<?=$order['id_order']?>">
                                            <div class="d-flex gap-1">
                                                <select name="status" class="form-select" id="select-<?=$order['id_order']?>" onchange="changeStatus(<?=$order['id_order']?>)">
                                                    <?foreach($statuses as $status):?>
                                                        <option <?=$status['id_status'] == $order['id_status'] ? 'selected' : ''?> value="<?=$status['id_status']?>"><?=$status['title']?></option>
                                                    <?endforeach?>
                                                </select>
                                                <button type="submit" class="btn btn-warning">Сохранить</button>
                                            </div>

                                            <textarea name="reject" id="reject-<?=$order['id_order']?>" class="form-control mt-2 d-none" rows="1" placeholder="Укажите причину отмены..."></textarea>
                                        </form>
                                        <?php  if (isset($_SESSION['errorsStatus']['id']) && $_SESSION['errorsStatus']['id'] == $order['id_order']): ?>
                                            <?php  foreach ($_SESSION['errorsStatus']['msg'] as $err): ?>
                                                <p class="alert alert-danger mt-1 mb-0"><?= htmlspecialchars($err) ?></p>
                                            <?php  endforeach; ?>
                                            <?php  unset($_SESSION['errorsStatus']); ?>
                                        <?php  endif; ?>
                                    <?php elseif($order['id_status'] == 4 && !empty($order['reject'])):?>
                                        <p class="text-danger"><strong>Статус: </strong><?=htmlspecialchars($order['status'])?></p>
                                        <p><strong>Причина отмены: </strong><?=htmlspecialchars($order['reject'])?></p>
                                    <?php endif;?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach;?>
                    </div>
                <?php else:?>
                    <p class="alert alert-dark">Заявок не найдено.</p>
                <?php endif;?>

                <nav>
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $page == 1 ? 'disabled' : ''?>">
                            <a href="admin-panel.php?page=<?=$page - 1?>&filter_status=<?=$filter_status?>&search=<?=$search?>" class="page-link">Назад</a>
                        </li>
                        <?for($i = 1; $i <= $totalPages; $i++):?>
                            <li class="page-item <?=$i == $page ? 'active' : ''?>">
                                <a href="admin-panel.php?page=<?=$i?>&filter_status=<?=$filter_status?>&search=<?=$search?>" class="page-link"><?=$i?></a>
                            </li>
                        <?endfor;?>
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : ''?>">
                            <a href="admin-panel.php?page=<?=$page + 1?>&filter_status=<?=$filter_status?>&search=<?=$search?>" class="page-link">Вперед</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </section>
    </main>

    <div class="position-fixed end-0 bottom-0 p-3" style="z-index: 100">
        <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" id="toast">
            <div class="toast-header text-bg-warning">
                <strong class="me-auto">Успешно!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                Статус заявки №<?=htmlspecialchars($_GET['success'])?> успешно изменен!
            </div>
        </div>
    </div>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/changeStatus.js"></script>
    <script src="assets/js/toast.js"></script>
</body>
</html>