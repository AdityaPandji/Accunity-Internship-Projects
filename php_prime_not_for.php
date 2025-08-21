<!DOCTYPE html>
<html>
<head>
    <title>Prime Number Check in PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 350px;
            width: 100%;
        }

        h2 {
            color: #333;
            margin-bottom: 15px;
        }

        input {
            padding: 10px;
            font-size: 16px;
            width: 80%;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            margin-bottom: 15px;
        }

        button {
            background-color: #66a6ff;
            border: none;
            padding: 10px 20px;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #4f8ae6;
            transform: scale(1.05);
        }

        .result {
            font-size: 18px;
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔍 Prime Number Checker (PHP)</h2>
        <form method="post">
            <input type="number" name="num" placeholder="Enter a number" required>
            <br>
            <button type="submit" name="check">Check</button>
        </form>

        <?php
        if (isset($_POST['check'])) {
            $n = intval($_POST['num']);
            $isPrime = true;

            if ($n <= 1) {
                $isPrime = false;
            } else {
                for ($i = 2; $i <= sqrt($n); $i++) {
                    if ($n % $i == 0) {
                        $isPrime = false;
                        break;
                    }
                }
            }

            if ($isPrime) {
                echo "<p class='result' style='color:green;'>$n is a PRIME number ✅</p>";
            } else {
                echo "<p class='result' style='color:red;'>$n is NOT a prime number ❌</p>";
            }
        }
        ?>
    </div>
</body>
</html>
