<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=<device-width>, initial-scale=3.0">
    <link rel="stylesheet" href="style.css">
    <title>belajar web</title>
</head>
<body div style ="text-align:center">
        
    <?php 
        if(isset($_GET["login_error"])){
            echo "<h2 style='color:red';>SELAMAT DATANG KAPTEN</h2>";
          }
    ?>
      <div id="login-container";>
      <div style="text-align:center">
      <h1>Login_bwang</h1>

      <form method="post" action="cek_login.php">
        <p><input type="text" name="username" value="" placeholder="Username or Email"></p>
        <p><input type="password" name="password" value="" placeholder="Password"></p>
        <p class="submit"><input type="submit" name="commit" value="Login"></p>

      </form>
    </div>
  
</body>
</html> 