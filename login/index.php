<!DOCTYPE html>
<html >

<head>
 
  
  
     <link rel="stylesheet" href="css/style.css">

  
</head>

<body >
 

<center>
 
  </center>

  <div class="form">
    <form class="register-form" action="act_register.php">
      <input type="text" name="nama" placeholder="Nama Lengkap"/>
      <input type="text" name="umur" placeholder="Umur"/>
      <input type="text" name="alamat" placeholder="Alamat"/>
      <input type="text" name="username" placeholder="Username"/>
      <input type="password" name="password" placeholder="Password"/>
      <button>create</button>
      <p class="message">Already registered? <a href="#">Sign In</a></p>
    </form>
    <form class="login-form" action="act_login.php">
      <input type="text"	 name="username" placeholder="username"/>
      <input type="password" name="password" placeholder="password"/>
      <button>login</button>
    </form>

  </div>
  <script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>

    <script  src="js/index.js"></script>

</body>
</html>
