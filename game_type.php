<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Game Type</title>

<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Tahoma, sans-serif;
}

body{
    background: #ffffff;
    padding: 40px;
}

.container{
    width: 85%;
    margin: auto;
    background: #ffffff;
    border-radius: 30px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

h2{
    text-align: center;
    color: deeppink;
    margin-bottom: 25px;
    font-size: 32px;
}

/* ปุ่มกลับหน้า index */
.back-btn{
    display: inline-block;
    background: hotpink;
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 20px;
    transition: 0.3s;
}

.back-btn:hover{
    background: deeppink;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(255,105,180,0.4);
}

table{
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    text-align: center;
}

thead th{
    background: hotpink;
    color: white;
    padding: 15px;
    font-size: 18px;
}

thead th:first-child{
    border-top-left-radius: 15px;
}

thead th:last-child{
    border-top-right-radius: 15px;
}

tbody td{
    padding: 15px;
    border: 1px solid pink;
    font-size: 17px;
}

tbody tr:nth-child(even){
    background: #fff5f8;
}

tbody tr:hover{
    background: #d690ac;
    color: white;
    transition: 0.3s;
}

tbody tr:last-child td:first-child{
    border-bottom-left-radius: 15px;
}

tbody tr:last-child td:last-child{
    border-bottom-right-radius: 15px;
}

</style>

</head>
<body>

<?php
include 'action/connect.php';

$sql = "SELECT * FROM game_types";
$result = mysqli_query($con, $sql);
?>

<div class="container">

    <a href="index.php" class="back-btn"> Index</a>

    <table>
        <thead>
            <tr>
                <th>รหัสประเภท</th>
                <th>ชื่อประเภท</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($result as $type){ ?>
            <tr>
                <td><?= $type["type_id"] ?></td>
                <td><?= $type["type_name"] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>