<?php
include 'action/connect.php';

$game_id = isset($_GET["id"]) ? $_GET["id"] : '';
$sql = "SELECT * FROM games WHERE game_id = '$game_id'";
$result = mysqli_query($con, $sql);
$game = mysqli_fetch_assoc($result);

$type_sql = "SELECT * FROM game_types";
$type_result = mysqli_query($con, $type_sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game - Game Store</title>
    <style>
        * { 
            margin: 0;
            padding: 0;
            box-sizing: border-box; 
        }

        body { 
            background: linear-gradient(180deg, #FCDEE2 0%, #fff5f7 100%); 
            color: #5c3843; 
            font-family: 'Poppins', Arial, sans-serif; 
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
            z-index: 100;
            box-shadow: 0 4px 15px rgba(249, 172, 192, 0.15);
        }

        .navbar .logo {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(90deg, #F9ACC0, #e0728c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .navbar nav a { 
            position: relative;
            color: #7a4f5b; 
            text-decoration: none; 
            margin-left: 32px; 
            font-size: 14px;
            font-weight: 600;
            transition: color 0.25s ease;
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

        /* ── FORM CARD ── */
        .form-wrap { 
            max-width: 600px; 
            margin: 48px auto 70px; 
            padding: 0 24px; 
        }

        .form-card { 
            background: #ffffff; 
            border: 2px solid #FFC6CF;
            border-radius: 18px; 
            padding: 32px; 
            box-shadow: 0 8px 25px rgba(249, 172, 192, 0.25);
        }

        h1 { 
            font-size: 28px;
            font-weight: 800;
            color: #5c3843;
            margin-bottom: 20px;
        }

        /* ── FORM ELEMENTS ── */
        label { 
            display: block; 
            font-size: 13px;
            font-weight: 700;
            color: #7a3a49; 
            margin: 18px 0 6px; 
            letter-spacing: 0.3px;
        }

        input, select { 
            width: 100%; 
            padding: 12px 14px; 
            border-radius: 10px; 
            border: 2px solid #FFC6CF; 
            background: #fff9fa; 
            color: #4a2c35; 
            font-family: 'Poppins', Arial, sans-serif;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        input:focus, select:focus { 
            outline: none; 
            border-color: #F9ACC0; 
            background: #ffffff; 
            box-shadow: 0 0 10px rgba(249, 172, 192, 0.4);
        }

        select option {
            background: #ffffff;
            color: #4a2c35;
        }

        button { 
            width: 100%; 
            margin-top: 28px; 
            padding: 14px; 
            border: none; 
            border-radius: 10px; 
            background: linear-gradient(90deg, #F9ACC0, #e0728c); 
            color: #fff; 
            font-family: 'Poppins', Arial, sans-serif;
            font-size: 15px; 
            font-weight: 700;
            cursor: pointer; 
            box-shadow: 0 4px 15px rgba(224, 114, 140, 0.35);
            transition: all 0.2s ease;
        }

        button:hover { 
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
            <a href="add_game.php">Game add</a>
            <a href="manage_game.php">Manage game</a>
        </nav>
    </div>

    <div class="form-wrap">
        <div class="form-card">
            <h1>แก้ไขเกม</h1>
            <?php if ($game) { ?>
                <form action="action/update_game.php" method="post">
                    <input type="hidden" name="game_id" value="<?= htmlspecialchars($game["game_id"]) ?>">

                    <label>ชื่อเกม</label>
                    <input type="text" name="game_name" value="<?= htmlspecialchars($game["game_name"]) ?>" required>

                    <label>ราคา</label>
                    <input type="number" step="0.01" name="game_price" value="<?= htmlspecialchars($game["game_price"]) ?>" required>

                    <label>ลิงก์ภาพปก</label>
                    <input type="text" name="game_cover" value="<?= htmlspecialchars($game["game_cover"]) ?>">

                    <label>ประเภท</label>
                    <select name="type_id" required>
                        <?php while ($type = mysqli_fetch_assoc($type_result)) { ?>
                            <option value="<?= $type["type_id"] ?>" <?= $type["type_id"] == $game["type_id"] ? "selected" : "" ?>>
                                <?= htmlspecialchars($type["type_name"]) ?>
                            </option>
                        <?php } ?>
                    </select>

                    <button type="submit">บันทึกการแก้ไข</button>
                </form>
            <?php } else { ?>
                <p style="color: #d85c77; text-align: center;">ไม่พบข้อมูลเกมที่ต้องการแก้ไข</p>
            <?php } ?>
        </div>
    </div>
</body>
</html>