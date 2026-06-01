<?
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Авторизация | «Вжух»</title>
</head>
<body class="d-flex flex-column" style="height:100vh">
    <?require('assets/components/header.php')?>

    <main class="my-auto">
        <section class="first-screen my-5">
            <div class="container">
               <form action="scripts/auth.php" method="post" class="col-12 col-lg-4 mx-auto">
                <div class="title text-center mb-4">
                    <h1>Авторизация</h1>
                </div>
                <?if(isset($_SESSION['errorsAuth']) && !empty($_SESSION['errorsAuth'])) :
                    foreach($_SESSION['errorsAuth'] as $error):?>
                        <p class="alert alert-danger mb-4"><?=$error?></p>
                    <?endforeach;
                endif; unset($_SESSION['errorsAuth'])?>
                <input type="text" name="login" placeholder="Логин" required class="form-control mb-3" title="Латиница, не менее 6 символов">
                <input type="password" name="password" placeholder="Пароль" required class="form-control mb-3" title="Не менее 6 символов">
                <button type="submit" class="btn btn-warning w-100 mb-3">Авторизоваться</button>
                <a href="registration.php">Еще нет аккаунта? Зарегистрироваться</a>
               </form> 
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>