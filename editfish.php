<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลปลา</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style/editfish.css">

</head>

<body class="my-bg">

    <div class="container">
        <header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom"> <a href="index.php"
                class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none"> <svg
                    class="bi me-2" width="40" height="32" aria-hidden="true">
                    <use xlink:href=""></use>
                </svg> <span style="text-shadow:2px 3px 6px rgba(0, 0, 0, 0.3) ;"
                    class="fs-4">ร้านปลากัดทองอินทร์</span> </a>
            <ul class="nav nav-pills">
                <li class="nav-item"><a id="home_btn" href="index.php" class="nav-link rounded-5"
                        aria-current="page">หน้าหลัก</a></li>
                <li class="nav-item"><a id="home_btn" href="allfish.php" class="nav-link rounded-5">ดูปลาทั้งหมด</a>
                </li>
                <li class="nav-item"><a id="home_btn" href="addfish.php" class="nav-link rounded-5">
                        เพิ่มรายชื่อปลา</a>
                </li>
            </ul>
        </header>
    </div>

    <div class="container text-center mb-5 mt-5">
        <h3 style="text-shadow:2px 3px 6px rgba(0, 0, 0, 0.3) ;">แก้ไขข้อมูลปลา</h3>
    </div>

    <div class="add-container">

        <div class="add-box">
            <form action="editfish.php" method="POST">
                <div class="row">
                    <div class="col-md-6">

                        <!-- เรียกข้อมูลเดิมกลับมาดู -->
                        <?php
                        require 'connect.php';


                        if (isset($_GET['fish_id'])) {
                            $fish_id = $_GET['fish_id'];

                            $sql = "SELECT * FROM fish WHERE fish_id = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute([$fish_id]);

                            $fish = $stmt->fetch(PDO::FETCH_ASSOC);
                        }
                        ?>

                        <input type="hidden" name="fish_id" value="<?= $fish['fish_id'] ?>">

                        <label>ชื่อปลา</label>
                        <input value="<?= $fish['name']?>"type="text" name="name" class="form-control mb-3"
                            placeholder="กรอกชื่อปลา">

                        <label>เพศ</label>
                        <select name="gender" class="form-control mb-3">
                            <option value="male">male</option>
                            <option value="female">female</option>
                        </select>
                        <label>ราคา</label>
                        <input value="<?= $fish['price'] ?>" type="number" name="price" class="form-control mb-3"
                            placeholder="กรอกราคา">

                        <label>รูปใหม่</label>
                        <input value="<?= $fish['image'] ?>" type="file" name="image" class="form-control mb-3">

                    </div>
                    <div class="col-md-6 text-center">
                        <label>รูปเดิม</label>
                        <div class="img-preview">
                            <img src="img/<?= $fish['image'] ?>">
                        </div>
                    </div>
                    <button type="submit" name="add" class="btn btn-success mt-5">บันทึก</button>

                    <?php
                    if (isset($_POST['add'])) {
                        $sql_update = 'UPDATE fish SET name = :name, gender = :gender, price = :price, image = :image WHERE fish_id = :fish_id';
                        $stmt_update = $conn->prepare($sql_update);
                        $stmt_update->bindParam(':name', $_POST['name']);
                        $stmt_update->bindParam(':price', $_POST['price']);
                        $stmt_update->bindParam(':gender', $_POST['gender']);
                        $stmt_update->bindParam(':image', $_POST['image']);
                        $stmt_update->bindParam(':fish_id', $_POST['fish_id']);
                        $stmt_update->execute();
                        echo "<script>alert('แก้ไขข้อมูลสำเร็จ'); window.location='allfish.php';</script>";
                    }
                    ?>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>