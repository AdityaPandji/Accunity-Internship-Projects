<!DOCTYPE html>
<html>
<head>
    <title>First 100 Even Numbers in PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #ffecd2, #fcb69f);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            max-width: 500px;
            text-align: center;
        }
        h2 {
            margin-bottom: 15px;
            color: #333;
        }
        .numbers {
            font-size: 16px;
            line-height: 1.8;
            word-spacing: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>First 100 Even Numbers</h2>
        <div class="numbers">
            <?php
            $count = 0;
            $num = 2; // first even number

            while ($count < 100) {
                echo $num . " ";
                $num += 2; // next even number
                $count++;
            }
            ?>
        </div>
    </div>
</body>
</html>
