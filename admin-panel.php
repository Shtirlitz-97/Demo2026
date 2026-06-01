<?
    session_start();
    require('connection.php');

    if(!isset($_SESSION['id_role']) || !isset($_SESSION['id_user']) || $_SESSION['id_role'] != 1) {
        header('Location: ../authorization.php');
        exit;
    }

    // фильтрация
    $filter_status = isset($_GET['filter_status']) ? (int)$_GET['filter_status'] : 0;
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    $where = '';
    $params = [];

    if($filter_status > 0) {
        $where .= ' WHERE id_status = :status';
        $params[':status'] = $filter_status;
    }

    if(!empty($search)) {
        if(empty($where)) {
            $where .= ' WHERE users.fullname LIKE :search OR courses.title LIKE :search';
        } else {
            $where .= ' AND (users.fullname LIKE :search OR courses.title LIKE :search)';
        }
        $params[':search'] = "%$search%";
    }

    // пагинация
    $limit = 6;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;
    
    $pagination = " LIMIT $limit OFFSET $offset";

    $stmt = $conn -> prepare('
        SELECT COUNT(*) 
        FROM orders
        JOIN users USING(id_user)
        JOIN courses USING(id_course)
    ' . $where);
    $stmt -> execute($params);
    $totalOrders = $stmt -> fetch(PDO::FETCH_COLUMN);
    $totalPages = ceil($totalOrders / $limit);

    $stmt = $conn -> prepare('SELECT 
        orders.*, 
        courses.title as course,
        payments.title as payment,
        users.fullname as fullname,
        users.phone as phone,
        users.email as email
        FROM orders
        JOIN courses USING(id_course)
        JOIN users USING(id_user)
        JOIN payments USING(id_payment)
    ' . $where . $pagination);
    $stmt -> execute($params);
    $orders = $stmt -> fetchAll(PDO::FETCH_ASSOC);

    $stmt = $conn -> prepare('SELECT * FROM statuses');
    $stmt -> execute();
    $statuses = $stmt -> fetchAll(PDO::FETCH_ASSOC);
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

    <main class="my-auto">
        <section class="history my-5">
            <div class="container">
                <div class="title d-flex justify-content-between align-items-center mb-4">
                    <h1>История заявок</h1>
                    <a href="scripts/logout.php" class="btn btn-outline-danger">Выйти</a>
                </div>
                <div class="filter my-3">
                    <form action="" method="get" class="d-flex gap-3 align-items-center">
                        <div class="filter_status">
                            <select name="filter_status" class="form-select" onchange="this.form.submit()">
                                <option value="0">Все</option>
                                <?foreach($statuses as $status) :?>
                                    <option <?=$status['id_status'] == $filter_status ? 'selected' : ''?> value="<?=$status['id_status']?>">
                                        <?=$status['title']?>
                                    </option>
                                <?endforeach?>
                            </select>
                        </div>
                        <div class="search d-flex gap-1 align-items-center">
                            <input type="search" name="search" class="form-control" placeholder="Поиск по ФИО, названию курса..." maxlength="50" value="<?=$search?>">
                            <button type="submit" class="btn btn-danger">Поиск</button>
                            <?if(!empty($search)):?>
                                <a href="admin-panel.php" class="btn btn-secondary">Сбросить</a>
                            <?endif;?>
                        </div>
                    </form>
                </div>
                <div class="cards row">
                    <?foreach($orders as $order):?>
                    <div class="col-12  col-lg-6 col-xl-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5>№<?=$order['id_order']?></h5>
                                <hr class="my-3">
                                <p><strong>ФИО клиента: </strong><?=$order['fullname']?></p>
                                <p><strong>Номер телефона клиента: </strong><?=$order['phone']?></p>
                                <p><strong>Электронная почта клиента: </strong><?=$order['email']?></p>
                                <p><strong>Курс: </strong><?=$order['course']?></p>
                                <p><strong>Дата начала: </strong><?= date('d.m.Y', strtotime($order['date']))?></p>
                                <p><strong>Тип оплаты: </strong><?=$order['payment']?></p>
                                <?if($order['id_status'] == 3 && !empty($order['review'])):?>
                                    <p><strong>Отзыв: </strong><?=$order['review']?></p>
                                <?endif;?>
                                <?if($order['id_status'] == 4 && !empty($order['reject'])):?>
                                    <p><strong class="text-danger">Причина отмены: </strong><?=htmlspecialchars($order['reject'])?></p>
                                <?endif;?>
                                <?if(empty($order['reject'])):?>
                                <p><strong>Статус: </strong></p>
                                <form action="scripts/change-status.php" method="post">
                                    <input type="hidden" id="order-<?=$order['id_order']?>" name="id_order" value="<?=$order['id_order']?>">
                                    <div class="d-flex gap-1">
                                        <select name="status" id="select-<?=$order['id_order']?>" class="form-select" onchange="changeStatus(<?=$order['id_order']?>)">
                                            <?foreach($statuses as $status) :?>
                                                <option <?=$status['id_status'] == $order['id_status'] ? 'selected' : ''?> value="<?=$status['id_status']?>">
                                                    <?=$status['title']?>
                                                </option>
                                            <?endforeach?>
                                        </select>
                                        <button type="submit" class="btn btn-danger <?=($order['id_status'] == 4 && !empty($order['reject'])) ? 'disabled' : ''?>">Сохранить</button>
                                    </div>
                                    <div class="reject mt-2 d-none" id="reject-<?=$order['id_order']?>">
                                        <textarea name="reject" id="reject-text-<?=$order['id_order']?>" placeholder="Укажите причину отмены..." class="form-control mb-1"></textarea>
                                    </div>
        
                                    <?if(isset($_SESSION['changeErrors']) && !empty($_SESSION['changeErrors'])):?>
                                        <?foreach($_SESSION['changeErrors'] as $error):?>
                                            <p class="alert alert-danger mt-1"><?=$error?></p>
                                        <?endforeach;?>
                                    <?endif; unset($_SESSION['changeErrors']);?>
                                </form>
                                <?endif;?>

                            </div>
                        </div>
                    </div>
                    <?endforeach?>
                </div>

                <?if($totalPages > 1) :?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $page <= 1 ? 'disabled'  : ''?>">
                            <a href="admin-panel.php?page=<?=$page - 1?>" class="page-link">Назад</a>
                        </li>
                        <?for($i = 1; $i <= $totalPages; $i++):?>
                            <li class="page-item">
                                <a href="admin-panel.php?page=<?=$i?>" class="page-link <?= $page == $i ? 'active'  : ''?>"><?=$i?></a>
                            </li>
                        <?endfor;?>
                        <li class="page-item <?= $page == $totalPages ? 'disabled'  : ''?>">
                            <a href="admin-panel.php?page=<?=$page + 1?>" class="page-link">Вперед</a>
                        </li>
                    </ul>
                </nav>
                <?endif;?>
            </div>
        </section>

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11;">
            <div class="toast" id="toastStatus" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header text-bg-success">
                    <strong class="me-auto">Статус изменен</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    Статус заявки №<?=$_GET['success']?> успешно изменен!
                </div>
            </div>
        </div>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        function changeStatus(idOrder) {
            const select = document.getElementById('select-'+idOrder);
            const reject = document.getElementById('reject-'+idOrder);
            const textarea = document.getElementById('reject-text-'+idOrder);

            if(select.value === '4') {
                reject.classList.remove('d-none');
                textarea.required = true;
            } else {
                reject.classList.add('d-none');
                textarea.required = false;
            }
        }
    </script>
    <script>
        if(window.location.search.includes('success')){
            new bootstrap.Toast(document.getElementById('toastStatus')).show();
        }
    </script>
</body>
</html>