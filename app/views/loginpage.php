<?php
$title = "Login Page";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="/styles/logstyle.css">
</head>
<body>

  <header class="header">
    <div class="header-inner">
      <p>
        <img src="/pictures/text.png" alt="Logo" class="header-logo">
        <a href="#AskWomen.com">AskWomen.com</a> |
        <a href="#RottenTomatoes">Rotten Tomatoes</a> |
        <a href="#Game Spy">Game Spy</a> |
        <a href="#FilePlanet">FilePlanet</a> |
        <a href="#TeamXbox">TeamXbox</a>
      </p>
    </div>
  </header>

  <main class="main">
    
    <!-- Left Side -->
    <div class="animation-side">
      <img src="/pictures/log in pic.png" alt="Logo" class="animation-logo">
      <div id="login-animation">
        <img src="pictures/img1.jpg" alt="Slide 1">
        <img src="pictures/img2.jpg" alt="Slide 2">
        <img src="pictures/img3.jpg" alt="Slide 3">
      </div>
    </div>

    <!-- Right Side -->
    <div class="auth-container">
      <div class="auth-tabs">
        <button class="tab-button active" data-target="login-box">Login</button>
        <button class="tab-button" data-target="signup-box">Sign Up</button>
      </div>

      <div class="auth-content">

        <!-- Login Box -->
        <div class="logbox" id="login-box">
          <div class="login_data">
            <h1 class="login_title">Welcome Back!</h1>
            <p class="login_description">Enter your info.</p>
            <form method="POST" action="/login" class="login_form" id="login-form" novalidate>
              <input type="hidden" name="form_type" value="login"> <!--otlichaika-->
              <div class="login_content_grid">
                <div class="login_box">
                  <input name="login" id="login-email" type="email" placeholder="Email" required class="login_input">
                  <p id="log-email-errorMsg" style="color:red; display:none;">Invalid email address.</p>
                </div>
                <div class="password_box">
                  <input name="password" id="pass" type="password" placeholder="Password" required class="login_input">
                  <p id="errorMsg" style="color:red; display:none;">Invalid password.</p>
                </div>
                <button class="login_button-border" type="submit">Login</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Sign Up Box -->
        <div class="logbox" id="signup-box" style="display:none;">
          <div class="login_data">
            <h1 class="login_title">Create Account</h1>
            <p class="login_description">Fill in your details to sign up.</p>
            <form method="POST" action="/register" class="signup_form" id="signup-form" novalidate>
              <input type="hidden" name="form_type" value="signup"> <!--otlichaika-->
              <div class="login_content_grid">
                <div class="login_box">
                    <input name="signup_username" id="username" type="text" placeholder="Username" required class="login_input">
                    <p id="username-error" style="color:red; display:none;">Invalid username.</p>
                </div>                
                <div class="login_box">
                  <input name="signup_email" id="signup-email" type="email" placeholder="Email" required class="login_input">
                  <p id="sign-log-errorMsg" style="color:red; display:none;">Invalid username.</p>
                </div>
                <div class="password_box">
                  <input name="signup_password" id="signup-pass" type="password" placeholder="Password" required class="login_input">
                  <p id="signup-pass-errorMsg" style="color:red; display:none;">Invalid password.</p>
                  <!--Quick-check-->
                  <p id="quick-check1" style="color:yellow; display: none;">Never gonna make you cry</p>
                  <p id="quick-check2" style="color:yellow;display: none;">Never gonna say 'Goodbye'</p>
                  <input id="quick-check3" style="display: none;">
                  <!--Quick-check ends-->
                  <p id="quick-check-caption" style="display: none;">Quick-check! What words these two have in common?</p>
                </div>
                <button onclick="validatesignup(event)" class="login_button-border" type="submit">Sign Up</button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>

  </main>

  <footer class="footer">
    <div class="footer-inner">
      <p>© 2005–2025 StartGame. All Rights Reserved.</p>
      <p>
        <a href="#privacy">Privacy Policy</a> |
        <a href="#terms">Terms of Service</a> |
        <a href="#contact">Contact</a>
      </p>
    </div>
  </footer>

  <script src="/scripts/validation.js"></script>
  <script src="/scripts/toggle.js"></script>
  <script src="/scripts/appearscript.js"></script>

  <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <pre style="
        background: #111;
        color: #0f0;
        padding: 10px;
        margin: 20px;
        font-size: 14px;
        white-space: pre-wrap;
        ">
    <?php
            $formType = $_POST['form_type'] ?? '';

            if ($formType === 'login') {
                var_dump("LOGIN DATA:", $_POST);
            }

            if ($formType === 'signup') {
                var_dump("SIGNUP DATA:", $_POST);
            }
    ?>
        </pre>
    <?php endif; ?>


</body>
</html>
