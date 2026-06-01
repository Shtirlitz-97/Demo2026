<?php
    session_start();
    require('connection.php');
    
    $stmt = $conn -> prepare('SELECT * FROM samo_type');
    $stmt -> execute();
    $samo_types = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <title>«Вжух» - аренда электросамокатов</title>
</head>
<body>
    <?php require('assets/components/header.php')?>

    <main>
        <section class="first-screen my-5">
            <div class="container">
                <div class="title text-center mb-4">
                    <h1>Вжух</h1>
                    <p>Портал «Вжух» представляет собой информационную систему для аренды электросамокатов</p>
                </div>
                <div class="carousel slide overflow-hidden" data-bs-ride="carousel" id="banner">
                    <div class="carousel-inner">
                        <div class="carousel-item active" data-bs-interval="3000">
                            <img src="assets/images/img2.jpg" alt="samokat" class="d-block w-100 object-fit-cover" style="height:70vh;">
                        </div>
                        <div class="carousel-item" data-bs-interval="3000">
                            <img src="assets/images/img3.jpg" alt="samokat" class="d-block w-100 object-fit-cover" style="height:70vh;">
                        </div>
                        <div class="carousel-item" data-bs-interval="3000">
                            <img src="assets/images/img4.webp" alt="samokat" class="d-block w-100 object-fit-cover" style="height:70vh;">
                        </div>
                        <div class="carousel-item" data-bs-interval="3000">
                            <img src="assets/images/img5.jpg" alt="samokat" class="d-block w-100 object-fit-cover" style="height:70vh;">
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
        <section class="products my-5">
            <div class="container text-center">
                <div class="title mb-4">
                    <h1>Типы самокатов</h1>
                </div>
                <div class="cards row">
                    <?php foreach($samo_types as $type):?>
                        <div class="col-12 col-lg-4">
                            <div class="card h-100">
                                <div class="card-body d-flex flex-column">
                                    <h4><?= $type['title']?></h4>
                                    <img src="<?= $type['image']?>" alt="<?= $type['title']?>" class="card-img mt-auto">
                                </div>
                            </div>
                        </div>
                    <?php endforeach;?>
                </div>
                <a href="order.php" class="btn btn-warning my-3">Оформить заявку</a>
            </div>
        </section>
    </main>

    <?require('assets/components/footer.php')?>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>