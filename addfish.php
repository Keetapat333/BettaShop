<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มรายชื่อปลา</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style/addfish.css">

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
                <li class="nav-item"><a id="home_btn" href="addfish.php" class="nav-link active rounded-5">
                        เพิ่มรายชื่อปลา</a>
                </li>
            </ul>
        </header>
    </div>

    <div class="container text-center mb-5 mt-5">
        <h3 style="text-shadow:2px 3px 6px rgba(0, 0, 0, 0.3) ;">เพิ่มข้อมูลปลา</h3>
    </div>

    <div class="add-container">

        <div class="add-box">
            <form action="addfish.php" method="POST">

                <div class="row">
                    <div class="col-md-12">

                        <label>ชื่อปลา</label>
                        <input type="text" name="name" class="form-control mb-3" placeholder="กรอกชื่อปลา">

                        <label>เพศ</label>
                        <select name="gender" class="form-control mb-3">
                            <option value="male">male</option>
                            <option value="female">female</option>
                        </select>
                        <label>ราคา</label>
                        <input type="number" name="price" class="form-control mb-3" placeholder="กรอกราคา">

                        <label>รูปปลา</label>
                        <input type="file" name="image" class="form-control mb-3">
                    </div>
                </div>
                <button name="add" class="btn btn-success mt-5">บันทึก</button>

                <?php
                require 'connect.php';

                if (isset($_POST['add'])) {
                    if (empty($_POST['name']) || empty($_POST['price']) || empty($_POST['image'])) {
                        echo "<script>alert('กรุณากรอกข้อมูลทุกช่อง')</script>";
                        exit;
                    }

                    $name = $_POST['name'];
                    $gender = $_POST['gender'];
                    $price = $_POST['price'];
                    $image = $_POST['image'];

                    $sql = 'INSERT INTO fish (name,gender,price,image)
            VALUES (?,?,?,?)';
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$name, $gender, $price, $image]);
                    echo "<script>alert('เพิ่มข้อมูลสำเร็จ'); window.location='allfish.php';</script>";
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