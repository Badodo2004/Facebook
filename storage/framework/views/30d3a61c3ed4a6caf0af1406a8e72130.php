<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Facebook Login</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Helvetica, Arial, sans-serif;
    }

    body {
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      display: flex;
      justify-content: space-between;
      width: 980px;
      margin: auto;
    }

    .left {
      flex: 1;
      padding-right: 50px;
    }

    .left h1 {
      color: #1877f2;
      font-size: 56px;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .left p {
      font-size: 24px;
      color: #1c1e21;
    }

    .right {
      width: 396px;
    }

    .login-box {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: center;
    }

    .login-box input {
      width: 100%;
      padding: 14px;
      margin: 6px 0;
      border: 1px solid #dddfe2;
      border-radius: 6px;
      font-size: 16px;
    }

    .login-btn {
      width: 100%;
      padding: 14px;
      background: #1877f2;
      border: none;
      border-radius: 6px;
      color: #fff;
      font-size: 20px;
      font-weight: bold;
      cursor: pointer;
      margin: 10px 0;
    }

    .login-btn:hover {
      background: #166fe5;
    }

    .forgot {
      display: block;
      margin: 12px 0;
      color: #1877f2;
      font-size: 14px;
      text-decoration: none;
    }

    .forgot:hover {
      text-decoration: underline;
    }

    hr {
      margin: 20px 0;
      border: none;
      border-top: 1px solid #dddfe2;
    }

    .create-btn {
      background: #42b72a;
      border: none;
      color: #fff;
      font-size: 17px;
      font-weight: bold;
      padding: 14px 20px;
      border-radius: 6px;
      cursor: pointer;
    }

    .create-btn:hover {
      background: #36a420;
    }

    .page {
      margin-top: 28px;
      font-size: 14px;
      text-align: center;
    }

    .page a {
      color: #1c1e21;
      font-weight: bold;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Left side text -->
    <div class="left">
      <h1>facebook</h1>
      <p>Connect with friends and the world around you on Facebook.</p>
    </div>

    <!-- Login form -->
    <div class="right">
      <form class="login-box" method="POST" action="<?php echo e(route('login.submit')); ?>">
        <?php echo csrf_field(); ?>
        <input type="text" name="username" placeholder="Email or Phone Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="login-btn">Log In</button>

        <!-- Error message -->
        <?php if(session('error')): ?>
          <p style="color: red; margin-top: 10px; font-weight: bold;">
            <?php echo e(session('error')); ?>

          </p>
        <?php endif; ?>

        <!-- Success message -->
        <?php if(session('success')): ?>
          <p style="color: green; margin-top: 10px; font-weight: bold;">
            <?php echo e(session('success')); ?>

          </p>
        <?php endif; ?>

        <a href="#" class="forgot">Forgot Password?</a>
        <hr>
        <button type="button" class="create-btn">Create New Account</button>
      </form>

      <p class="page"><a href="#">Create a Page</a> for a celebrity, brand or business.</p>
    </div>
  </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\myLoginApp\resources\views/login.blade.php ENDPATH**/ ?>