<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Types - Game Store</title>

    <link rel="stylesheet" href="assets/css/steam.css">
</head><style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(180deg, #FCDEE2 0%, #fff5f7 100%);
            color: #5c3843;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            padding: 18px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #FFC6CF;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 4px 15px rgba(249, 172, 192, 0.15);
        }

        .navbar .logo {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(90deg, #F9ACC0, #e0728c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 0.5px;
        }

        .navbar nav a {
            position: relative;
            color: #7a4f5b;
            text-decoration: none;
            margin-left: 32px;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.25s;
        }

        .navbar nav a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0%;
            height: 2px;
            background: #F9ACC0;
            transition: width 0.25s;
        }

        .navbar nav a:hover { color: #d85c77; }
        .navbar nav a:hover::after { width: 100%; }

        /* ── HEADER ── */
        .page-header {
            max-width: 1200px;
            margin: 48px auto 8px;
            padding: 0 48px;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #5c3843;
        }

        .page-header p {
            margin-top: 6px;
            color: #9e6372;
            font-size: 14px;
        }

        /* ── TABLE CARD WRAPPER ── */
        .table-wrap {
            max-width: 1200px;
            margin: 32px auto 70px;
            padding: 0 48px;
        }

        .table-card {
            background: #ffffff;
            border: 2px solid #FFC6CF;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(249, 172, 192, 0.25);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #6e3c49;
            background: #FCDEE2;
            padding: 16px 20px;
            border-bottom: 2px solid #FFC6CF;
        }

        tbody td {
            padding: 14px 20px;
            font-size: 14px;
            color: #4a2c35;
            border-bottom: 1px solid #FCDEE2;
            vertical-align: middle;
        }

        tbody tr { transition: background 0.2s; }
        tbody tr:hover { background: #fff0f3; }
        tbody tr:last-child td { border-bottom: none; }

        .cell-id {
            color: #a36877;
            font-size: 12px;
            font-weight: 600;
        }

        .cell-name {
            font-weight: 600;
            color: #3b2027;
        }

        .type-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #F9ACC0, #e0728c);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(249, 172, 192, 0.4);
        }

        /* ── ERROR / EMPTY ── */
        .message {
            text-align: center;
            padding: 50px 20px;
            color: #a36877;
            font-size: 15px;
        }

        .message.error { color: #e54848; }
    </style>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">⚡ Stole</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="game_type.php">Game Types</a>
            <a href="add_game.php">Game add</a>
            <a href="manage_game.php">Manage game</a>
        </nav>
    </div>

    <div class="page-header">
        <h1>Game Types</h1>
        <p>ประเภทเกมทั้งหมดในร้าน</p>
    </div>

    <!-- TYPE TABLE -->
    <?php
    //แสดง error
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);

    include 'action/connect.php';
    ?>

    <div class="table-wrap">
        <div class="table-card">
        <?php
        if(!$con){
            echo '<div class="message error">Cannot connect to database.</div>';
        } else {

            $sql = "SELECT * FROM game_types";
            $result = mysqli_query($con, $sql);

            if(!$result){
                echo '<div class="message error">เกิดข้อผิดพลาดในการดึงข้อมูล</div>';
            } elseif(mysqli_num_rows($result) === 0){
                echo '<div class="message">ยังไม่มีประเภทเกมในระบบ</div>';
            } else {
            ?>
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>รหัสประเภท</th>
                        <th>ชื่อประเภท</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($result as $type){
                        $initial = mb_substr($type["type_name"], 0, 1, 'UTF-8');
                        ?>
                        <tr>
                            <td style="width:50px"><div class="type-icon"><?= $initial ?></div></td>
                            <td class="cell-id">#<?= $type["type_id"] ?></td>
                            <td class="cell-name"><?= $type["type_name"] ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
            <?php
            }
        }
        ?>
        </div>
    </div>

</body>
</html>