<?
    session_start();
    require('connection.php');

    if(!isset($_SESSION['id_role']) || !isset($_SESSION['id_user'])) {
        $_SESSION['redirect'] = '/order.php';
        header('Location: authorization.php');
        exit;
    }

    $stmt = $conn -> prepare('SELECT * FROM courses');
    $stmt -> execute();
    $courses  = $stmt -> fetchAll(PDO::FETCH_ASSOC);

    $stmt = $conn -> prepare('SELECT * FROM payments');
    $stmt -> execute();
    $payments  = $stmt -> fetchAll(PDO::FETCH_ASSOC);

    $date = date('Y-m-d', strtotime("+ 1 days"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Оформление заявки | Корочки.Есть</title>
</head>
<body class="d-flex flex-column" style="height: 100vh">
    <?require('assets/components/header.php')?>

    <main class="my-auto">
        <section class="auth">
            <div class="container col-12 col-lg-3 col-md-6">
                <h1 class="text-center mb-4">Оформление заявки</h1>
                <?if(isset($_SESSION['errorsOrder']) && !empty($_SESSION['errorsOrder'])):?>
                    <?foreach($_SESSION['errorsOrder'] as $error):?>
                        <p class="alert alert-danger"><?=$error?></p>
                    <?endforeach;?>
                <?endif; unset($_SESSION['errorsOrder']);?>
                <p class="alert alert-danger d-none" id="error-date">Адреса не должны совпадать.</p>
                <form action="scripts/create-order.php" method="post" id="form">
                    <div class="mb-3">
                        <label for="course" class="form-label">Курс:</label>
                        <select name="course" id="course" class="form-select" required>
                            <?foreach($courses as $course):?>
                                <option value="<?=$course['id_course']?>"><?=$course['title']?></option>
                            <?endforeach;?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Адрес начала:</label>
                        <input type="text" name="date" id="date_start" min="<?=$date?>" class="form-control" required onchange="checkDates()">
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Адрес конца:</label>
                        <input type="text" name="date_end" id="date_end" min="<?=$date?>" class="form-control" required onchange="checkDates()">
                    </div>
                    <div class="mb-3">
                        <label for="payment" class="form-label">Тип оплаты:</label>
                        <select name="payment" id="payment" class="form-select" required>
                            <?foreach($payments as $payment):?>
                                <option value="<?=$payment['id_payment']?>"><?=$payment['title']?></option>
                            <?endforeach;?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 mb-3">Оформить заявку</button>
                </form>
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('form').addEventListener('submit', function(e) {
            const date_start = document.getElementById('date_start').value;
            const date_end = document.getElementById('date_end').value;

            if (date_start && date_end && date_start === date_end) {
                e.preventDefault();
                document.getElementById('error-date').classList.remove('d-none');
            } else {
                document.getElementById('error-date').classList.add('d-none');
            }
        });
    </script>
</body>
</html>