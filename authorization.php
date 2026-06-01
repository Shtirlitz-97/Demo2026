<?
    session_start();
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
        <section class="auth">
            <div class="container col-12 col-lg-3 col-md-6">
                <h1 class="text-center mb-4">Авторизация</h1>
                <?if(isset($_SESSION['errorsAuth']) && !empty($_SESSION['errorsAuth'])):?>
                    <?foreach($_SESSION['errorsAuth'] as $error):?>
                        <p class="alert alert-danger"><?=$error?></p>
                    <?endforeach;?>
                <?endif; unset($_SESSION['errorsAuth']);?>
                <form action="scripts/auth.php" method="post">
                    <input type="text" name="login" id="login" placeholder = "Логин" class="form-control mb-3" 
                        required pattern="[A-Za-z0-9]{5,}" title="Латиница и цифры, не менее 6 символов">
                    <input type="text" name="password" id="password" placeholder ="Пароль" class="form-control mb-3" 
                        required minlength="8" title="Минимум 8 символов">
                    <button type="submit" class="btn btn-danger w-100 mb-3">Авторизоваться</button>
                    <a href="registration.php" class="text-center">Еще не зарегистрированы? Регистрация</a>
                </form>
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>