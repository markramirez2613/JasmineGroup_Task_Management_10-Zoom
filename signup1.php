<!DOCTYPE html>
<html>
<head>
	<title>SIGN UP</title>
	<link rel="stylesheet" type="text/css" href="style1.css">
</head>
<body>
	<form action="signup-check.php" method="post">
		<h2>SIGN UP</h2>
		<?php if(isset($_GET['error'])){ ?>
			<p class="error"><?php echo $_GET['error']; ?></p>
		<?php } ?>

		<?php if(isset($_GET['success'])){ ?>
			<p class="success"><?php echo $_GET['success']; ?></p>
		<?php } ?>

		<label>Email</label>
    	<?php if(isset($_GET['email'])){ ?>
			<p class="error"></p>
			<input type="email"
			       name="email"
			       placeholder="Email" 
			       value="<?php echo $_GET['email']; ?>">
		<?php }else{ ?>
			<input type="email"
			       name="email"
			       placeholder="Email">
		<?php } ?>

       <label>Name</label>
    	<?php if(isset($_GET['name'])){ ?>
			<p class="error"></p>
			<input type="text"
			       name="name"
			       placeholder="Name" 
			       value="<?php echo $_GET['name']; ?>">
		<?php }else{ ?>
			<input type="text"
			       name="name"
			       placeholder="Name">
		<?php } ?>

       <label>User Name</label>
		<?php if(isset($_GET['uname'])){ ?>
			<p class="error"></p>
			<input type="text"
			       name="uname"
			       placeholder="User Name" 
			       value="<?php echo $_GET['uname']; ?>">
		<?php }else{ ?>
			<input type="text"
			       name="uname"
			       placeholder="User Name">
		<?php } ?>

	
		
		<label>Password</label>
		<input type="password" 
		       name="password"
		       placeholder="Password">
        
        <label>Re Password</label>
		<input type="password" 
		       name="re_password"
		       placeholder="Re_Password">
        
        <button type="submit">Sign Up</button>
        <a href="index1.php" class="ca">Already have an account?</a>
	</form>
</body>
</html>
