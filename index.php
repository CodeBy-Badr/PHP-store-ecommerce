<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
    <?php include 'include/nav.php' ?>

    <?php 
    
    if(isset($_POST['submit'])) {
        $login = $_POST['login'];
        $password = $_POST['password'];

    }

    if(!empty($login) && !empty($password)) {
        echo"hello $login your password is $password";
    } else {
        echo "LOgin et Password sont Obligatoires";
    }
    
    ?>


    <div class="container">
        <form method="post">
       
  <div class="mb-3">
    <label for="login" class="form-label">Login</label>
    <input type="text" name="login" class="form-control" id="login" aria-describedby="emailHelp" placeholder="example@gmail.com" required>
    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password" placeholder="..........." required>
  </div>
  <div class="mb-3 form-check">
    <input name="check" type="checkbox" class="form-check-input" id="Check" required>
    <label class="form-check-label" for="Check">Check me out</label>
  </div>
  <input name="submit" type="submit" class="btn btn-primary">Submit</input>

    </form>
    </div>
    
</body>
</html>


<?php



?>