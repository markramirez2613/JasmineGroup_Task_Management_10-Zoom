<!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-primary navbar-dark " style="background-color: rgb(0, 5, 100);">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
       <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li>
        <a class="nav-link text-white"  href="./" role="button"> <large><b><?php echo $_SESSION['system']['name'] ?></b></large></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
     
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
     <li class="nav-item dropdown">
            <a class="nav-link"  data-toggle="dropdown" aria-expanded="true" href="javascript:void(0)">
              <span>
                <div class="d-felx badge-pill">
                  <span class="fa fa-power-off"></span>
                <!--  <span><b><?php echo ucwords($_SESSION['login_firstname']) ?></b></span> -->
                  <span class="fa fa-angle-down ml-2"></span>
                </div>
              </span>
            </a>
             <div class="dropdown-menu"  aria-labelledby="account_settings" style="left: -2.5em;">
              <a class="dropdown-item" href="logout.php"><i class="fa fa-power-off"></i> Logout</a>
            </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->
  <script>
     $('#manage_account').click(function(){
        uni_modal('Manage Account','manage_user.php?id=<?php echo $_SESSION['login_id'] ?>')
      })
  </script>
