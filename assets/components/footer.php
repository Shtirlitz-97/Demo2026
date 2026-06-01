<footer class="text-bg-dark py-3">
    <div class="container">
        <nav class="navbar navbar-dark">
            <a href="index.php" class="navbar-brand">Корочки.Есть</a>
            <a href="index.php" class="nav-link">Главная</a>
            <?if (isset($_SESSION['id_role']) && isset($_SESSION['id_user']) && $_SESSION['id_role'] == 1) : ?>
                <a href="admin-panel.php" class="btn btn-danger">Панель администратора</a>
            <? elseif (isset($_SESSION['id_role']) && isset($_SESSION['id_user']) && $_SESSION['id_role'] == 2) : ?>
                <a href="account.php" class="btn btn-danger">Личный кабинет</a>
            <?else: ?>
                <a href="authorization.php" class="btn btn-danger">Войти</a>
            <?endif;?>
        </nav>
    </div>
</footer>