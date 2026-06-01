<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Регистрация | «Вжух»</title>
</head>
<body class="d-flex flex-column" style="height:100vh">
    <?require('assets/components/header.php')?>

    <main class="my-auto">
        <section class="my-5">
            <div class="container">
               <form action="scripts/reg.php" method="post" class="col-12 col-lg-4 mx-auto">
                <div class="title text-center mb-4">
                    <h1>Регистрация</h1>
                </div>
                <?if(isset($_SESSION['errorsReg']) && !empty($_SESSION['errorsReg'])) :
                    foreach($_SESSION['errorsReg'] as $error):?>
                        <p class="alert alert-danger mb-4"><?=$error?></p>
                    <?endforeach;
                endif; unset($_SESSION['errorsReg'])?>
                <input type="text" name="login" placeholder="Логин" class="form-control mb-3" 
                    required pattern="[A-Za-z]{5,}" title="Латиница, не менее 6 символов">
                <input type="password" name="password" placeholder="Пароль" class="form-control mb-3" 
                    required minlength="6" title="Не менее 6 символов">
                <input type="text" name="fullname" placeholder="ФИО" class="form-control mb-3" 
                    required pattern="[А-Яа-я\s]+" title="Кириллица и пробелы">
                <input type="text" name="phone" placeholder="Номер телефона" class="form-control mb-3" 
                    required pattern="\+7\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}" title="В формате +7(XXX)-XXX-XX-XX">
                <input type="email" name="email" placeholder="Электронная почта" class="form-control mb-3" 
                    required>
                <button type="submit" class="btn btn-warning w-100 mb-3">Зарегистрироваться</button>
                <a href="authorization.php">Уже есть аккаунт? Авторизоваться</a>
               </form> 
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>