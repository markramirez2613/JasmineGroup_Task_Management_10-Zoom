<!DOCTYPE html>
<html>
<head>
	<title>LOGIN</title>
	<link rel="stylesheet" type="text/css" href="style1.css">
</head>
<body>
	<form action="login1.php" method="post">
		<h2>LOGIN</h2>
		<?php if(isset($_GET['error'])){ ?>
			<p class="error"><?php echo $_GET['error']; ?></p>
		<?php } ?>
		<label>Email</label>
		<input type="email" name="email" placeholder="Email">

		<label>Password</label>
		<input type="password" name="password" placeholder="Password">
        
        <button type="submit">LOGIN</button>
        <a href="signup1.php" class="ca">Create an account</a>
	</form>
</body>
</html>
