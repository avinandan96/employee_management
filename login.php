<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Page</title>
  <!-- Font Awesome for Social Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    :root {
      --primary: #2c9c91;
      --background: #edf5f3;
      --card-bg: #fff;
      --text-color: #333;
      --muted-text: #777;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: var(--background);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .login-card {
      background: var(--card-bg);
      padding: 40px 30px;
      width: 100%;
      max-width: 400px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .login-card h2 {
      text-align: center;
      color: var(--text-color);
      font-weight: 600;
    }

    .login-card p {
      text-align: center;
      color: var(--muted-text);
      margin-top: 5px;
      margin-bottom: 25px;
      font-size: 14px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-size: 14px;
      color: var(--text-color);
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    .password-wrapper {
      position: relative;
    }

    .password-wrapper .toggle-password {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 13px;
      color: var(--primary);
      cursor: pointer;
      user-select: none;
    }

    .options {
      display: flex;
      justify-content: space-between;
      font-size: 14px;
      margin-bottom: 20px;
    }

    .options label {
      display: flex;
      align-items: center;
    }

    .options input[type="checkbox"] {
      margin-right: 6px;
    }

    .options a {
      color: var(--primary);
      text-decoration: none;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      background: var(--primary);
      border: none;
      color: white;
      font-size: 16px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
    }

    .divider {
      text-align: center;
      margin: 25px 0;
      color: #999;
      font-size: 14px;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 20px;
    }

    .social-icons a {
      width: 40px;
      height: 40px;
      border: 1px solid #ccc;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #333;
      text-decoration: none;
      font-size: 16px;
      transition: all 0.2s ease;
    }

    .social-icons a:hover {
      background: var(--primary);
      color: white;
    }

    .create-account {
      text-align: center;
      font-size: 14px;
      color: #666;
    }

    .create-account a {
      color: var(--primary);
      text-decoration: none;
    }

    @media (max-width: 500px) {
      .login-card {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h2>Sign in to account</h2>
    <p>Enter your email & password to login</p>

    <form>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="e" placeholder="Admin@gmail.com" required />
      </div>

      <div class="form-group password-wrapper">
        <label for="password">Password</label>
        <input type="password" id="password" name="p" placeholder="********" required />
      </div>

      <div class="options">
        <label><input type="checkbox" /> Remember password</label>
        <a href="#">Forgot password?</a>
      </div>

      <button type="submit" class="login-btn">Sign in</button>

      <div class="divider">Or Sign in with</div>

      <div class="social-icons">
        <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
      </div>

      <div class="create-account">
        Don't have account? <a href="#">Create Account</a>
      </div>
    </form>
  </div>


</body>
</html>
