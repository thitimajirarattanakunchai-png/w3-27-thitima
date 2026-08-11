<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Game - Game Store</title>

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
        }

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

        .page-header {
            max-width: 600px;
            margin: 48px auto 8px;
            padding: 0 24px;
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

        .form-wrap {
            max-width: 600px;
            margin: 32px auto 70px;
            padding: 0 24px;
        }

        .form-card {
            background: #ffffff;
            border: 2px solid #FFC6CF;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 8px 25px rgba(249, 172, 192, 0.25);
        }

        /* ── FORM ELEMENTS ── */
        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #7a3a49;
            margin-bottom: 6px;
            letter-spacing: 0.3px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 2px solid #FFC6CF;
            background: #fff9fa;
            color: #4a2c35;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .field input:focus,
        .field select:focus {
            outline: none;
            border-color: #F9ACC0;
            background: #ffffff;
            box-shadow: 0 0 10px rgba(249, 172, 192, 0.4);
        }

        .field select option {
            background: #ffffff;
            color: #4a2c35;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(90deg, #F9ACC0, #e0728c);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 4px 15px rgba(224, 114, 140, 0.35);
            transition: all 0.2s ease;
        }

        .btn-submit:hover {
            opacity: 0.95;
            box-shadow: 0 6px 20px rgba(224, 114, 140, 0.5);
            transform: translateY(-1px);
        }
    </style>
    <link rel="stylesheet" href="assets/css/steam.css">
</head>
<body>
    <div class="navbar">
        <div class="logo">⚡ Stole</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="game_type.php">Game Types</a>
            <a href="game_add.php">Game add</a>
            <a href="manage_game.php">Manage_game</a>
        </nav>
    </div>

    <div class="page-header">
        <h1>Add New Game</h1>
        <p>เพิ่มเกมใหม่เข้าระบบ</p>
    </div>

    <div class="form-wrap">
        <div class="form-card">

            <form action="action/insert_game.php" method="post">

                <div class="field">
                    <label for="game_id">รหัสเกม</label>
                    <input type="text" name="game_id" id="game_id">
                </div>

                <div class="field">
                    <label for="game_name">ชื่อเกม</label>
                    <input type="text" name="game_name" id="game_name">
                </div>

                <div class="field">
                    <label for="game_price">ราคา</label>
                    <input type="number" name="game_price" id="game_price">
                </div>

                <div class="field">
                    <label for="game_cover">ลิงก์ภาพปก</label>
                    <input type="text" name="game_cover" id="game_cover">
                </div>

                <?php
                error_reporting(E_ALL);
                ini_set('display_errors', 1);
                ini_set('display_startup_errors', 1);

                include 'action/connect.php';

                $sql = "SELECT * FROM game_types";

                $result = mysqli_query($con, $sql);
                ?>

                <div class="field">
                    <label for="type_id">ประเภท</label>
                    <select name="type_id" id="type_id">
                        <?php
                        foreach($result as $type){
                            ?>
                                <option value="<?= $type["type_id"] ?>"> <?= $type["type_name"] ?> </option>
                            <?php
                        }
                        ?>
                    </select>
                </div>

                <button class="btn-submit">บันทึก</button>

            </form>

        </div>
    </div>
</body>
</html>