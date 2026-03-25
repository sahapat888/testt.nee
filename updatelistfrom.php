<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>Update ข้อมูลคนไข้ </title>
</head>

<body>

    <?php
    require 'connect.php';
    $customerID = $_POST['customerID'];
    $sql_select_list = "SELECT * from customer where customerID = :customerID";
    $stmt_c = $conn->prepare($sql_select_list);
    $stmt_c->execute([':customerID' => $_GET['customerID']]);
    echo "customerID = " . $_GET['customerID'];
    if (isset($_GET['customerID'])) {

        $result = $stmt_c->fetch(PDO::FETCH_ASSOC);
    }
    ?>


    <div class="container">
        <div class="row">
            <div class="col-md-4"> <br
                    <h3>ฟอร์มแก้ไข ลิสต์อาหารหรือเครื่องดื่ม</h3>
                <form action="update.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="customerID" value="<?= $result['customerID'] ?>">


                    <label for="name" class="col-sm-2 col-form-label"> ชื่อคนไข้ที่จะแก้ไข: </label>

                    <input type="text" name="์Name" class="form-control" required value="<?= $result['์Name'] ?>">


                    <label for="name" class="col-sm-2 col-form-label"> คิว: </label>

                    <input type="number" name="reversationID" class="form-control" required value="<?= $result['reversationID'] ?>">

                    <label for="name" class="col-sm-2 col-form-label"> รหัสประจำตัวหลังบัตร : </label>

                    <input type="number" name="customerID" class="form-control" required value="<?= $result['customerID'] ?>">



                    <br> <button type="submit" class="btn btn-primary">แก้ไขข้อมูล</button>
                </form>
            </div>
        </div>
    </div>

</body>