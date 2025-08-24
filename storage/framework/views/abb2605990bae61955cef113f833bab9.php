<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instagram Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #fafafa;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 40px;
      width: 100%;
      max-width: 1000px;
      padding: 20px;
    }

    /* Left: phone frame with slideshow */
    .left {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .phone-frame {
      position: relative;
      width: 380px;
      height: 580px;
      background: url('https://www.instagram.com/static/images/homepage/phones/home-phones.png/43cc71bb1b43.png') no-repeat center;
      background-size: contain;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .slideshow {
      position: absolute;
      top: 55px;
      left: 112px;
      width: 250px;
      height: 430px;
      overflow: hidden;
    }

    .slideshow img {
      position: absolute;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }

    .slideshow img.active {
      opacity: 1;
    }

    /* Right: login form */
    .right {
      flex: 1;
      max-width: 350px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .logo {
      font-family: 'Brush Script MT', cursive;
      font-size: 48px;
      margin-bottom: 20px;
    }

    form {
      background-color: #fff;
      padding: 40px 30px;
      border: 1px solid #dbdbdb;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 10px;
    }

    input {
      background-color: #fafafa;
      border: 1px solid #dbdbdb;
      padding: 10px;
      width: 100%;
      font-size: 14px;
      margin-bottom: 6px;
      border-radius: 3px;
    }

    button {
      background-color: #3897f0;
      border: none;
      color: #fff;
      padding: 8px;
      font-size: 14px;
      font-weight: bold;
      width: 100%;
      border-radius: 4px;
      cursor: pointer;
      margin-top: 8px;
    }

    .or {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 20px 0;
      color: #8e8e8e;
      font-size: 13px;
      width: 100%;
    }

    .or::before, .or::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid #dbdbdb;
    }

    .or:not(:empty)::before {
      margin-right: 10px;
    }

    .or:not(:empty)::after {
      margin-left: 10px;
    }

    .facebook-login {
      color: #385185;
      font-weight: bold;
      font-size: 14px;
      text-decoration: none;
      margin-bottom: 12px;
    }

    .forgot {
      font-size: 12px;
      color: #00376b;
      text-decoration: none;
    }

    .signup-box {
      background-color: #fff;
      border: 1px solid #dbdbdb;
      padding: 20px;
      width: 100%;
      text-align: center;
      font-size: 14px;
    }

    .signup-box a {
      color: #0095f6;
      font-weight: bold;
      text-decoration: none;
    }

    /* Responsive for phones */
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        gap: 20px;
      }

      .left {
        display: none;
      }

      .right {
        max-width: 300px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Left phone with slideshow -->
    <div class="left">
      <div class="phone-frame">
        <div class="slideshow">
          <img src="https://picsum.photos/id/1015/250/430" class="active" alt="slide1">
          <img src="https://picsum.photos/id/1025/250/430" alt="slide2">
          <img src="https://picsum.photos/id/1035/250/430" alt="slide3">
          <img src="https://picsum.photos/id/1045/250/430" alt="slide4">
        </div>
      </div>
    </div>

    <!-- Right login -->
    <div class="right">
      <div class="logo">Instagram</div>
      <form>
        <input type="text" placeholder="Phone number, username, or email" required>
        <input type="password" placeholder="Password" required>
        <button type="submit">Log in</button>
        <div class="or">OR</div>
        <a href="#" class="facebook-login">Log in with Facebook</a>
        <a href="#" class="forgot">Forgot password?</a>
      </form>
      <div class="signup-box">
        Don't have an account? <a href="#">Sign up</a>
      </div>
    </div>
  </div>

  <script>
    // Simple JS slideshow
    const slides = document.querySelectorAll('.slideshow img');
    let current = 0;

    setInterval(() => {
      slides[current].classList.remove('active');
      current = (current + 1) % slides.length;
      slides[current].classList.add('active');
    }, 3000);
  </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\myLoginApp\resources\views/instagram.blade.php ENDPATH**/ ?>