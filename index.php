<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Tahoma", sans-serif;
}

body{
    background: transparent
    padding:40px;
}

.container{
    width:90%;
    margin:auto;
    background:#fff;
    border:4px solid hotpink;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 20px rgba(255,105,180,0.3);
}

h2{
    text-align:center;
    color:#ff1493;
    margin-bottom:20px;
}

a{
    display:inline-block;
    text-decoration:none;
    background:#ff69b4;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    margin-bottom:20px;
    transition:.3s;
}

a:hover{
    background:#ff1493;
}

table{
    width:100%;
    border-collapse:collapse;
    text-align:center;
}

table thead{
    background:#ff69b4;
    color:white;
}

table th,
table td{
    border:1px solid #ffb6c1;
    padding:12px;
}

table tr:nth-child(even){
    background:#fff0f5;
}

table tr:hover{
    background:#ffe4ec;
}

img{
    width:180px;
    border-radius:10px;
    border:3px solid pink;
    padding:3px;
}
</style>
</style>
</head>
<body>
    
    <?php
        // Report all PHP errors
    error_reporting(E_ALL);

    // Force errors to be displayed on the screen
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);

        include 'action/connect.php';

        // $con = false
        // !$con = true

        //if(!$con){
        //echo 'Can Not Connect DB.';
        //}else{
            //echo 'Connect Success.';
            //}

            //      เลือก ทั้งหมด จาก ตราราง game
            $sql = "SELECT * FROM games";
            //                  ทำงานที่ไหน, ทำอะไร
            $result = mysqli_query($con, $sql);
            //ทดสอบ
            //var_dump($result);
    ?>

<a href="game_type.php">game_type </a>

    <table border=1>
        <thead>
            <th>รหัสเกม</th>
            <th>ชื่อเกม</th>
            <th>ราคา</th>
            <th>ภาพปก</th>
            <th>ประเภท</th>
        </thead>
   
    <?php
        foreach($result as $game){
            // var_dump($game);
            // $game["game_name"]
                    ?>
                    <tr>
                        <td> <?= $game["game_id"]?> </td>
                        <td> <?= $game["game_name"]?> </td>
                        <td> <?= $game["game_price"]?> </td>
                        <td>
                        <img
                          src="<?= $game["game_cover"] ?>"
                          style="width:200px"
                        >
                    </td>
                    <td> <?= $game["type_id"] ?> </td>
                    </tr>
                    <?php
            }   
            ?>
  </table>

</body>
</html>