<?php 
if (!isset($_SESSION['user_name'])) {
    header('location:index1.php');
    exit();
}  
?>
  <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: rgb(0, 0, 80);">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <div class="dropdown">
 <li class="nav-item dropdown">
            <a href="#" class="logo" style="display: flex;">
              <img src="logo2.jpg" alt="" style=" width: 60px; &&  height: 50px; && border-radius: 45%;">
              <label style="font-size: 20px; color: cadetblue;text-align: center;">
               Task Management System <br> 
              </label>
            </a>
          </li>  

    </div>
    <div class="sidebar pb-4 mb-4">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item dropdown">
            <a href="./" class="nav-link nav-home">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>  
         
          
          <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project snav-view_project">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>
                Tasks
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            <?php// if($_SESSION['login_type'] != 3): ?>
              <li class="nav-item">
                <a href="./index.php?page=new_project" class="nav-link nav-new_project tree-item">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Add New</p>
                </a>
              </li>
            <?php// endif; ?>
              <li class="nav-item">
                <a href="./index.php?page=project_list" class="nav-link nav-project_list tree-item">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>List</p>
                </a>
              </li>
            </ul>
          </li> 

          <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project snav-view_project">
              <i class="nav-icon fa-solid fa-list-check"></i>
              <p>
                Task Status
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
          <ul class="nav nav-treeview">
            <li class="nav-item ">
            <a href="./index.php?page=pending_list" class="nav-link nav-home tree-item">
            <i class=" fa-solid fa-ellipsis nav-icon"></i>
              <p>
                Pending List
              </p>
            </a>
          </li> 

          <li class="nav-item ">
            <a href="./index.php?page=on_hold" class="nav-link nav-home tree-item">
            <i class="nav-icon fa-regular fa-circle-pause"></i>
              <p>
                On-Hold List
              </p>
            </a>
          </li> 

          <li class="nav-item ">
            <a href="./index.php?page=done_list" class="nav-link nav-home tree-item">
            <i class="nav-icon fa-solid fa-check"></i>
              <p>
                Done List
              </p>
            </a>
            </ul>
          </li> 


            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project snav-view_project">
              <i class="fa fa-power-off nav-icon"></i>
              <p>
                Logout
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
               <li class="nav-item">
                <a href="index1.php?action=logout" class="nav-link nav-project_list tree-item">
                  <i class="fa fa-power-off nav-icon"></i>
                  <p>logout</p>
                </a>
              </li>
            </ul>
          </li> 
          <!-- fa fa-power-off
          <li class="nav-item">
                <a href="./index.php?page=task_list" class="nav-link nav-task_list">
                  <i class="fas fa-tasks nav-icon"></i>
                  <p>Task</p>
                </a>
          </li>
          <?php if($_SESSION['login_type'] != 3): ?>
           <li class="nav-item">
                <a href="./index.php?page=reports" class="nav-link nav-reports">
                  <i class="fas fa-th-list nav-icon"></i>
                  <p>Report</p>
                </a>
          </li> -->  
          <?php endif; ?>
         <!-- <?php if($_SESSION['login_type'] == 1): ?>
          <li class="nav-item">
            <a href="#" class="nav-link nav-edit_user">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Users
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./index.php?page=new_user" class="nav-link nav-new_user tree-item">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Add New</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./index.php?page=user_list" class="nav-link nav-user_list tree-item">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>List</p>
                </a>
              </li>
            </ul>
          </li>
        <?php endif; ?> -->
        </ul>
      </nav>
    </div>
  </aside>
  <script>
  	$(document).ready(function(){
      var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
  		var s = '<?php echo isset($_GET['s']) ? $_GET['s'] : '' ?>';
      if(s!='')
        page = page+'_'+s;
  		if($('.nav-link.nav-'+page).length > 0){
             $('.nav-link.nav-'+page).addClass('active')
  			if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
            $('.nav-link.nav-'+page).closest('.nav-treeview').siblings('a').addClass('active')
  				$('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open')
  			}
        if($('.nav-link.nav-'+page).hasClass('nav-is-tree') == true){
          $('.nav-link.nav-'+page).parent().addClass('menu-open')
        }

  		}
     
  	})
  </script>