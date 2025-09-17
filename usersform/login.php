<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Login - Farm to Market</title>
        <link rel="stylesheet" href="style.css">
    </head>
  <body>
        <div>
        <div id="form"> 
          <h1>Login</h1>  
          <?php if (isset($_GET['error'])): ?>
            <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
          <?php endif; ?>
          <?php if (isset($_GET['success'])): ?>
            <div class="success"><?php echo htmlspecialchars($_GET['success']); ?></div>
          <?php endif; ?>
          <form action="login_process.php" method="POST">
            <img src="images/ps.jpg" alt="password icon">
            <label>Password:</label><br>
            <input type="password" id="pass" name="pass" required><br><br>
            <img src="images/em.jpg" alt="email icon">
            <label>Email:</label><br>
            <input type="email" id="mail" name="mail" required placeholder="Enter your email"><br><br>
            <label for="role">role:</label><br>
            <select name="role" id="role" required>
              <option value="">-- Select role --</option>
              <option value="admin">admin</option>
              <option value="vendor">vendor</option>
            </select>
            <button type="submit">Login</button>
            <p>Don't have an account? <a href="signup.php">Sign up</a></p>     
          </form>
        </div>
        </div>
    </body>
</html>