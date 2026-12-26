<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === "Admin" && $password === "Admin123") {
      $_SESSION['admin_name'] = $username; 
        header("Location: admin_homepage.php");
        exit();
    } else {
        $error = "Invalid credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f4f6f8;
      --card-bg: #ffffff;
      --primary: #4f46e5;
      --text: #1f2937;
      --input-bg: #f9fafb;
      --input-border: #d1d5db;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Roboto', sans-serif;
      background-color: var(--bg);
      background-image:url('pf.jpg');
      background-repeat :no-repeat;
      background-size: 100% 120% ;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-container {
      background-color: #F5E1C0;
      padding: 2.5rem;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      width: 100%;
      max-width: 360px;
      text-align: center;
      margin-top:7%;
    }

    .login-container h2 {
      margin-bottom: 1.5rem;
      color: var(--text);
      font-size: 1.75rem;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid var(--input-border);
      border-radius: 8px;
      background-color: var(--input-bg);
      font-size: 1rem;
      color: var(--text);
    }

    .login-container input:focus {
      outline: none;
      border-color: var(--primary);
    }

    .login-container input[type="submit"] {
      width: 100%;
      padding: 0.75rem;
      background-color: #4B2E1F;
      color: white;
      font-size: 1rem;
      font-weight: 500;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .login-container input[type="submit"]:hover {
      background-color: #4B2E1F;
    }

    .login-footer {
      margin-top: 1.5rem;
      font-size: 0.85rem;
      color: #6b7280;
    }

    .error {
      color: red;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h2>Admin Login</h2>
    
    <?php if (isset($error)): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="password" placeholder="Password" required />
      <input type="submit" value="Login" />
    </form>
  </div>

</body>
</html>
