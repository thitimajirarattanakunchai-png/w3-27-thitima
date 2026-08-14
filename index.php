<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store</title>

    <style>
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
            display: flex;
            flex-direction: column;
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
            width: 100%;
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
            width: 100%;
            flex: 1; /* เพื่อดัน footer ให้ลงไปข้างล่างสุดเสมอ */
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
            font-size: 13px;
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

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #fff0f3;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .cover-thumb {
            width: 200px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            border: 2px solid #FFC6CF;
            box-shadow: 0 4px 10px rgba(249, 172, 192, 0.3);
        }

        .cell-id {
            color: #a36877;
            font-size: 12px;
            font-weight: 600;
        }

        .cell-name {
            font-weight: 600;
            color: #3b2027;
        }

        .cell-price {
            font-weight: 700;
            color: #d85c77;
        }

        .badge-type {
            display: inline-block;
            background: #FCDEE2;
            color: #7a3a49;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid #FFC6CF;
        }

        /* ── ERROR / EMPTY ── */
        .message {
            text-align: center;
            padding: 50px 20px;
            color: #a36877;
            font-size: 15px;
        }

        .message.error { color: #e54848; }

        /* ── FOOTER ── */
        .site-footer {
            background: #ffffff;
            border-top: 2px solid #FFC6CF;
            padding: 40px 48px 20px;
            box-shadow: 0 -4px 15px rgba(249, 172, 192, 0.1);
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center; /* จัดคอลัมน์ให้อยู่ตรงกลาง */
            align-items: flex-start;
            gap: 80px; /* ระยะห่างระหว่างคอลัมน์ */
            flex-wrap: wrap;
        }

        .footer-col {
            text-align: center; /* จัดข้อความภายในให้อยู่ตรงกลาง */
        }

        .footer-col h4 {
            color: #5c3843;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .footer-col p {
            font-size: 13px;
            color: #7a4f5b;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 8px;
        }

        .footer-col ul li a {
            color: #7a4f5b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .footer-col ul li a:hover {
            color: #d85c77;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 30px auto 0;
            padding-top: 20px;
            border-top: 1px solid #FCDEE2;
            text-align: center;
            font-size: 12px;
            color: #9e6372;
        }
    </style>
</head>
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
        <h1>All Games</h1>
        <p>รายการเกมทั้งหมดในร้าน</p>
    </div>

    <!-- GAME TABLE -->
    <?php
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

            $sql = "SELECT * FROM games";
            $result = mysqli_query($con, $sql);

            if(!$result){
                echo '<div class="message error">เกิดข้อผิดพลาดในการดึงข้อมูล</div>';
            } elseif(mysqli_num_rows($result) === 0){
                echo '<div class="message">ยังไม่มีเกมในระบบ</div>';
            } else {
            ?>
            <table>
                <thead>
                    <tr>
                        <th>รหัสเกม</th>
                        <th>ภาพปก</th>
                        <th>ชื่อเกม</th>
                        <th>ราคา</th>
                        <th>ประเภท</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($game = mysqli_fetch_assoc($result)){
                        ?>
                        <tr>
                            <td class="cell-id">#<?= htmlspecialchars($game["game_id"]) ?></td>
                            <td><img class="cover-thumb" src="<?= htmlspecialchars($game["game_cover"]) ?>" alt="Cover"></td>
                            <td class="cell-name"><?= htmlspecialchars($game["game_name"]) ?></td>
                            <td class="cell-price">฿<?= number_format($game["game_price"], 2) ?></td>
                            <td><span class="badge-type">Type <?= htmlspecialchars($game["type_id"]) ?></span></td>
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

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-col">
                <h4>เมนูลัด</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="game_type.php">Game Types</a></li>
                    <li><a href="add_game.php">Game add</a></li>
                    <li><a href="manage_game.php">Manage game</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>ติดต่อเรา</h4>
                <p>Facebook: Skyeiei shop</p>
                <p>Email: Thitima.jirarattanakunchai@e-tech.ac.th</p>
                <p>น.ส. ธิติมา จิรารัตนกุลชัย เลขที่ 27 BIT 2/5</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Stole. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>