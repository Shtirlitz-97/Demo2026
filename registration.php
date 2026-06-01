<?
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Регистрация | Корочки.Есть</title>
</head>
<body class="d-flex flex-column" style="height: 100vh">

    <?require('assets/components/header.php')?>

    <main class="my-auto">
        <section class="auth">
            <div class="container col-12 col-lg-3 col-md-6">
                <h1 class="text-center mb-4">Регистрация</h1>
                <?if(isset($_SESSION['errorsReg']) && !empty($_SESSION['errorsReg'])):?>
                    <?foreach($_SESSION['errorsReg'] as $error):?>
                        <p class="alert alert-danger"><?=$error?></p>
                    <?endforeach;?>
                <?endif; unset($_SESSION['errorsReg']);?>
                <form action="scripts/reg.php" method="post">
                    <input type="text" name="login" id="login" placeholder = "Логин" class="form-control mb-3" 
                        required pattern="[A-Za-z0-9]{5,}" title="Латиница и цифры, не менее 6 символов">
                    <input type="text" name="password" id="password" placeholder ="Пароль" class="form-control mb-3" 
                        required minlength="8" title="Минимум 8 символов">
                    <input type="text" name="fullname" id="fullname" placeholder ="ФИО" class="form-control mb-3" 
                        required pattern="[А-Яа-я\s]+" title="Символы кириллицы и пробелы">
                    <input type="text" name="phone" id="phone" placeholder ="Номер телефона" class="form-control mb-3" 
                        required title="формат: 8(XXX)XXX-XX-XX" pattern="8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}">
                    <input type="email" name="email" id="email" placeholder ="Электронная почта" class="form-control mb-3" required>
                    <button type="submit" class="btn btn-danger w-100 mb-3">Зарегистрироваться</button>
                    <a href="authorization.php" class="text-center">Уже зарегистрированы? Авторизация</a>
                </form>
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>