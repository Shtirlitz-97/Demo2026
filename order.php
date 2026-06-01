<?
    session_start();
    require('connection.php');

    if(!isset($_SESSION['id_user']) || !isset($_SESSION['id_role'])) {
        $_SESSION['redirect'] = 'order.php';
        header('Location: authorization.php');
        exit;
    }

    $stmt = $conn -> prepare('SELECT * FROM samo_type');
    $stmt -> execute();
    $samo_types = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $date = date('Y-m-d');
    $max_date = date('Y-m-d', strtotime('+1 month'))
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Оформление заявки | «Вжух»</title>
</head>
<body class="d-flex flex-column" style="height:100vh">
    <?require('assets/components/header.php')?>

    <main class="my-auto">
        <section class="first-screen my-5">
            <div class="container">
               <form action="scripts/create-order.php" method="post" class="col-12 col-lg-4 mx-auto" id="form">
                <div class="title text-center mb-4">
                    <h1>Оформление заявки</h1>
                </div>
                <?if(isset($_SESSION['errorsOrder']) && !empty($_SESSION['errorsOrder'])) :
                    foreach($_SESSION['errorsOrder'] as $error):?>
                        <p class="alert alert-danger mb-2"><?=$error?></p>
                    <?endforeach;
                endif; unset($_SESSION['errorsOrder'])?>
                <p class="alert alert-warning mb-2 d-none" id="addressErr">Адреса не могут совпадать</p>
                <div class="mb-3">
                    <label for="date" class="form-label">Дата:</label>
                    <input type="date" name="date" id="date" class="form-control" required min="<?=$date?>" max="<?=$max_date?>">
                </div>
                <div class="mb-3">
                    <label for="time" class="form-label">Время:</label>
                    <input type="time" name="time" id="time" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="duration" class="form-label">Продолжительность аренды (минуты):</label>
                    <input type="number" name="duration" id="duration" class="form-control" min="15" max="180" required>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">Тип самоката:</label>
                    <select name="type" id="type" class="form-select" required>
                        <option disabled selected value="">Выберите тип самоката</option>
                        <?foreach($samo_types as $type):?>
                        <option value="<?=$type['id_type']?>"><?=$type['title']?></option>
                        <?endforeach?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="address_from" class="form-label">Адрес стартовой точки:</label>
                    <input type="text" name="address_from" id="address_from" class="form-control" min="15" max="180" required>
                </div>
                <div class="mb-3">
                    <label for="address_to" class="form-label">Адрес конечной точки:</label>
                    <input type="text" name="address_to" id="address_to" class="form-control" min="15" max="180" required>
                </div>
                <button type="submit" class="btn btn-warning w-100">Оформить заявку</button>
               </form> 
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/checkAddress.js"></script>
</body>
</html>