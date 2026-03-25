<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>Addfood now</title>
    <style type="text/css">
        img {
            transition: transform 0.25s ease;
        }

        img:hover {
            -webkit-transform: scale(1.5);
            /* or some other value */
            transform: scale(1.5);
        }
    </style>
</head>

<body>


    <?php
    require 'connect.php';

    $sql_select = "SELECT * from reversation order by reversationID";
    $stmt_s = $conn->prepare($sql_select);
    $stmt_s->execute();

    if (isset($_POST['submit'])) {

        if (!empty($_POST['reversationID']) && !empty($_POST['reversationtype'])) {
            echo '<br>' . $_POST['reversationID'];
            //require 'connect.php'

            $uploadFile = $_FILES['image']['name'];
            $tmpFile = $_FILES['image']['tmp_name'];
            echo " upload file = " . $uploadFile;
            echo " tmp file = " . $tmpFile;

            $sql = "INSERT into customer values (:customerID, :Name, :gender, :reversationID,:Image ,:Date)";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':customerID', $_POST['customerID']);
            $stmt->bindParam(':Name', $_POST['Name']);
            $stmt->bindParam(':gender', $_POST['gender']);
            $stmt->bindParam(':reversationID', $_POST['reversationID']);
            $stmt->bindparam(':Image', $uploadFile);
            $stmt->bindParam(':Date', $_POST['Date']);

            echo "image =" . $uploadFile;

            $fullpath = "../image/" . $uploadFile;
            echo " fullpath = " . $fullpath;
            move_uploaded_file($tmpFile, $fullpath);

            try {
                if ($stmt->execute()):
                    $message = 'Successfully add new ข้อมูลคนไข้';
                // echo $stmt;
                else:
                    $message = 'Fail to add new ข้อมูลคนไข้';
                endif;
                echo $message;
            } catch (PDOException $e) {
                echo 'Fail! ' . $e;
            }

            $conn = null;
        }

        header('location:index.php');
    }
    ?>



    <div class="container">
        <div class="row">
            <div class="col-md-4"> <br>
                <h3>ฟอร์มเพิ่มข้อมูลคนไข้</h3>
                <form action="addcustomer.php" method="POST" enctype="multipart/form-data">

                    <input type="text" placeholder="Date Reversation" name="Date" require>
                    <br> <br>
                    <input type="text" placeholder="Enter reversation ID" name="reversationID" require>
                    <br> <br>
                    <input type="number" placeholder="Enter CustomerID" name="customerID">
                    <br> <br>

                    <label>Selcet cure incremental </label>
                    <select name="reversationID">
                        <?php while ($cc = $stmt_s->fetch(PDO::FETCH_ASSOC)) { ?>
                            <option value="<?php echo $cc['reversationID']; ?>">
                                <?php echo $cc['reversationtype']; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <br> <br>

                    แนบรูป:
                    <input type="file" name=image required>
                    <br><br>

                    <input type="submit" value="Submit" name="submit" />
                </form>
            </div>
        </div>
    </div>
</body>

</html>