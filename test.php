<?
    session_start();
    // $ad1 = 'севск д.2';
    // $ad2 = 'Севск д.2';
    // echo "<pre>";
    // echo $ad1;
    // echo $ad2;
    // $ad1l = mb_strtolower($ad1);
    // $ad2l = mb_strtolower($ad2);
    // echo "</pre>";
    // if($ad1l == $ad2l) {
    //     echo 'равны';
    //     $erros = 'Строки не равны';
    // } else {
    //     echo 'неравны';
    // }

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $add_from = $_POST['add_from'];
        $add_to = $_POST['add_to'];

        $add_from_low = mb_strtolower($add_from);
        $add_to_low = mb_strtolower($add_to);

        if($add_from_low == $add_to_low) {
            $_SESSION['err'] = 'Даты не должны совпадать';
        } elseif($add_from > $add_to) {
            $_SESSION['err'] = 'Дата конца не может быть до начала';
        } else {
            echo '<p class="alert alert-success">Клево</p>';

        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Авторизация | Корочки.Есть</title>
</head>
<body class="d-flex flex-column" style="height: 100vh">
    <?require('assets/components/header.php')?>

    <main class="my-auto">
        <div class="container col-4 mx-auto">
            <form action="" method="post" id="form">
                <?if(isset($_SESSION['err']) && !empty($_SESSION['err'])):?>
                        <p class="alert alert-danger"><?=$_SESSION['err']?></p>
                <?endif; unset($_SESSION['err']);?>
                <p class="alert alert-warning d-none" id="error-date">Адреса не должны совпадать.</p>

                <input type="date" name="add_from" id="add_from" placeholder="Адрес отправления" required class="form-control mb-4">
                <input type="date" name="add_to" id="add_to" placeholder="Адрес прибытия" required class="form-control">
                <button type="submit" class="btn btn-danger">Отправить</button>
            </form>
        </div>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('form').addEventListener('submit', function(e) {
            const add_from = document.getElementById('add_from').value;
            const add_to = document.getElementById('add_to').value;

            if (add_from && add_to && add_from === add_to) {
                e.preventDefault();
                document.getElementById('error-date').classList.remove('d-none');
            } else {
                document.getElementById('error-date').classList.add('d-none');
            }
        });
    </script>
</body>
</html>