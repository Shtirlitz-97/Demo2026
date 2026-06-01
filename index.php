<?
    session_start();
    require('connection.php');

    $stmt = $conn -> prepare('SELECT * FROM courses');
    $stmt -> execute();
    $courses  = $stmt -> fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>Корочки.Есть</title>
</head>
<body>
    <?require('assets/components/header.php')?>

    <main>
        <section class="banner my-5">
            <div class="container">
                <div class="title text-center">
                    <h1>Корочки.Есть</h1>
                    <p>Информационная система для записи на онлайн курсы дополнительного профессионального образования. </p>
                </div>
                <div class="carousel slide" data-bs-ride="carousel" id="banner">
                    <div class="carousel-inner">
                        <div class="carousel-item active" data-bs-interval="3000">
                            <img src="assets/images/image.webp" alt="image" class="d-block w-100">
                        </div>
                        <div class="carousel-item" data-bs-interval="3000">
                            <img src="assets/images/image.webp" alt="image" class="d-block w-100">
                        </div>
                        <div class="carousel-item" data-bs-interval="3000">
                            <img src="assets/images/image.webp" alt="image" class="d-block w-100">
                        </div>
                        <div class="carousel-item" data-bs-interval="3000">
                            <img src="assets/images/image.webp" alt="image" class="d-block w-100">
                        </div>
                    </div>
                    <button class="carousel-control-prev" data-bs-target="#banner" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" data-bs-target="#banner" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </section>

        <section class="courses my-5">
            <div class="container">
                <h2 class="text-center mb-3">Курсы</h2>
                <div class="cards row">
                    <?foreach($courses as $course):?>
                        <div class="col-12 col-lg-4 mx-auto">
                            <div class="card h-100">
                                <div class="card-body d-flex flex-column">
                                    <h4 class="text-center"><?= $course['title']?></h4>
                                    <p><?= $course['description']?></p>
                                    <img src="<?= $course['image']?>" alt="<?= $course['title']?>" class="card-img mt-auto">
                                </div>
                            </div>
                        </div>
                    <?endforeach?>
                </div>
                <a href="order.php" class="btn btn-danger mt-3">Оформить заявку</a>
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>