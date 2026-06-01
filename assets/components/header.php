<?
    session_start();
?>

<header class="text-bg-dark">
    <div class="container">
        <nav class="navbar navbar-dark bg-dark">
            <a href="index.php" class="navbar-brand">Вжух</a>
            <a href="index.php" class="nav-link">Главная</a>
            <?if(isset($_SESSION['id_role']) && isset($_SESSION['id_user']) && $_SESSION['id_role'] == 1):?>
                <a href="admin-panel.php" class="btn btn-warning">Панель администратора</a>
            <?elseif(isset($_SESSION['id_role']) && isset($_SESSION['id_user']) && $_SESSION['id_role'] == 2):?>
                <a href="account.php" class="btn btn-warning">Личный кабинет</a>
            <?else:?>
                <a href="authorization.php" class="btn btn-warning">Войти</a>
            <?endif;?>
        </nav>
    </div>
</header>