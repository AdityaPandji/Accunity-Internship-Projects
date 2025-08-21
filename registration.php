<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background: white;
            padding: 25px;
            width: 350px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        form h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        label {
            font-weight: bold;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }
        .gender-container {
            display: flex;
            gap: 10px;
            margin: 6px 0;
        }
        button {
            width: 100%;
            background: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        #popup {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.3);
            animation: fadeOut 3s forwards;
        }
        @keyframes fadeOut {
            0% { opacity: 1; }
            70% { opacity: 1; }
            100% { opacity: 0; display: none; }
        }
    </style>
</head>
<body>

<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div id="popup">Registered Successfully!</div>
<?php endif; ?>

<form method="POST" action="register_action.php">
    <h2>Registeration Form</h2>

    <label>Full Name</label>
    <input type="text" name="fullname" placeholder="Enter your full name" required>

    <label>Username</label>
    <input type="text" name="username" placeholder="Choose a username" required>

    <label>Email</label>
    <input type="email" name="email" placeholder="Enter your email" required>

    <label>Phone Number</label>
    <input type="tel" name="phone" placeholder="Enter phone number" required>

    <label>Gender</label>
    <div class="gender-container">
        <label><input type="radio" name="gender" value="Male" required> Male</label>
        <label><input type="radio" name="gender" value="Female" required> Female</label>
        <label><input type="radio" name="gender" value="Other" required> Other</label>
    </div>

    <label>Date of Birth</label>
    <input type="date" name="dob" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter password" required>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password" placeholder="Confirm password" required>

    <button type="submit">Register</button>
</form>

</body>
</html>
