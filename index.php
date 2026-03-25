<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/css.css">
    <title>CRUD customer Information</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12"> <br>
                <h3>รายชื่อคนไข้ <a href="addcustomer.php" class="btn btn-info float-end">+เพิ่มข้อมูลคนไข้</a> </h3>
                <table class="table table-striped  table-hover table-responsive table-bordered">
                    <thead align="center">
                        <tr>
                            <th width="20%">วันที่เข้ารับการจอง</th>
                            <th width="10%">รหัสคิว</th>
                            <th width="30%">ชื่อ-นามสกุล</th>
                            <th width="10%">เพศ</th>
                            <th width="10%">สถานะ</th>
                            <th width="10%">รูปภาพ</th>
                            <th width="5%">แก้ไข</th>
                            <th width="5%">ลบ</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        require  'connect.php';
                        $sql = "SELECT * FROM customer, reversation WHERE customer.reversationID = reversation.reversationID ORDER BY CustomerID";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->fetchAll();

                        foreach ($result as $r) { ?>



                            <tr>
                                <td><?= $r['Date'] ?></td>
                                <td><?= $r['customerID'] ?></td>
                                <td><?= $r['Name']  ?></td>
                                <td><?= $r['gender'] ?></td>
                                <td><?= $r['reversationtype']  ?></td>
                                <td><img src="../image/<?= $r[4]; ?>" width="50px" height="50" alt="image" onclick="enlargeImg()" id="img1"></td>
                                <td><a href="updatelistfrom.php?reversationID=<?= $r['reversationID'] ?>" class="btn btn-warning btn-sm">แก้ไข</a></td>
                                <td><a href="deletelist.php?reversationID=<?= $r['reversationID'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบข้อมูล !!');">ลบ</a></td>
                            </tr>
                        <?php
                        }

                        ?>



                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <?php

    ?>
</body>

</html>