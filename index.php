<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Donation Roles</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-image:url('Do.jpg');  
      background-size: 100% 100%;   
      display: flex;
      
      background-repeat:no-repeat;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding: 20px;
      animation: fadeInBody 1.2s ease-in-out;
    }

    @keyframes fadeInBody {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      justify-content: center;
    }

    .profile-card {
     
      border-radius: 20px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.08);
      padding: 40px 20px;
      width: 170px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      animation: floatIn 1s ease;
    }

    .profile-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .icon-button {
      border: none;
      border-radius: 50%;
      padding: 20px;
      font-size: 28px;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background-color: #ffffff;
      position: relative;
    }

    .icon-button:hover {
      transform: scale(1.15);
    }

    .icon-button::before {
      content: "";
      position: absolute;
      top: -8px;
      left: -8px;
      right: -8px;
      bottom: -8px;
      border-radius: 50%;
      z-index: -1;
      background: radial-gradient(circle, rgba(0,0,0,0.1), transparent);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .icon-button:hover::before {
      opacity: 1;
    }

    .icon-button.donor { color: #e67e22; }
    .icon-button.admin { color: #2c3e50; }
    .icon-button.receiver { color: #27ae60; }

    .title {
      margin-top: 15px;
      font-size: 1.2rem;
      font-weight: 600;
      color: #333;
    }

    a {
      text-decoration: none;
    }

    @media (max-width: 600px) {
      .profile-card {
        width: 100%;
        max-width: 300px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Donor -->
    <div class="profile-card">
      <a href="login.html">
        <button class="icon-button donor" title="Go to Donor Page">
          <i class="fas fa-hand-holding-heart"></i>
        </button>
      </a>
      <div class="title">Donor</div>
    </div>

    <!-- Admin (center) -->
    <div class="profile-card">
      <a href="adlogin.php">
        <button class="icon-button admin" title="Go to Admin Page">
          <i class="fas fa-user-shield"></i>
        </button>
      </a>
      <div class="title">Admin</div>
    </div>

    <!-- Receiver -->
    <div class="profile-card">
      <a href="New Folder/receiverlogin.html">
        <button class="icon-button receiver" title="Go to Receiver Page">
          <i class="fas fa-box-open"></i>
        </button>
      </a>
      <div class="title">Receiver</div>
    </div>
  </div>
</body>
</html>