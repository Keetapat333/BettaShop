<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านปลากัดทองอินทร์</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style/index_style.css">

</head>

<body class="d-flex flex-column min-vh-100" class="my-bg">

    <div class="container">
        <header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom"> <a href="index.php"
                class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none"> <svg
                    class="bi me-2" width="40" height="32" aria-hidden="true">
                    <use xlink:href=""></use>
                </svg> <span style="text-shadow:2px 3px 6px rgba(0, 0, 0, 0.3) ;"
                    class="fs-4">ร้านปลากัดทองอินทร์</span></a>
            <ul class="nav nav-pills">
                <li class="nav-item"><a id="home_btn" href="index.php" class="nav-link active rounded-5"
                        aria-current="page">หน้าหลัก</a></li>
                <li class="nav-item"><a id="home_btn" href="allfish.php" class="nav-link rounded-5">ดูปลาทั้งหมด</a>
                </li>
                <li class="nav-item"><a id="home_btn" href="addfish.php" class="nav-link rounded-5"> เพิ่มรายชื่อปลา</a>
                </li>
            </ul>
        </header>
    </div>

    <!-- Hero -->
    <div class="container text-center mb-5 mt-5">
        <h1 style="text-shadow:2px 3px 6px rgba(0, 0, 0, 0.3) ;" class="fw-bold ">ร้านปลากัดทองอินทร์</h1>
        <p class="text-muted mt-5">ปลากัด สวยงาน คุณภาพพิเศษ</p>
        <a href="allfish.php" class="btn btn-outline-primary mt-3 rounded-5">ดูปลากัดท้้งหมด</a>
    </div>

    <!-- card -->
    <div  class="container">
        <h3 class="mb-4 text-center">แนะนำปลา</h3>

        <div class="container mt-4 row g-4">
            <?php
            require 'connect.php';
            $sql = "SELECT * FROM fish LIMIT 4;";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($result as $r) {
                ?>
                <div class="col-md-3">
                    <div class="card shadow-sm ">
                        <img style="height: 200px; object-fit: cover; width: 100%;" class="card-img-top "
                            src=img/<?= $r['image'] ?> alt="รูปปลา">
                        <div class="card-body">
                            <h5 class="card-title"><?= $r['name'] ?></h5>
                            <h6 class="card-title"><?= $r['gender'] ?></h6>
                            <div class="d-flex justify-content-between">
                                <p class="text-danger fs-5 mb-0"><?= $r['price'] ?> บาท</p>
                                <button type="button" class="btn btn-warning"><a
                                        style="color: black; text-decoration: none;"
                                        href="editfish.php?fish_id=<?= $r['fish_id'] ?>">แก้ไข</a></button>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <button type="button" class="btn btn-info"><a style="color: black; text-decoration: none;"
                                        href="">สั่งซื้อ</a></button>
                                <button type="button" class="btn btn-danger" style="padding: 0 20px;"><a
                                        style="color: black; text-decoration: none;"
                                        href="delete.php?fish_id=<?= $r['fish_id'] ?>">ลบ</a></button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <footer class="bg-dark text-white mt-auto py-3">
        <div class="container text-center">
            <p class="mb-1">© 2026 ร้านปลากัดทองอินทร์</p>
            <small>ปลากัดสวยงาม คุณภาพพิเศษ</small>
        </div>
    </footer>

</body>

</html>