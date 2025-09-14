<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <div class="row" style="padding-top:10px">
      <div class="col-12"><h4 align="center" style="color:lightgrey;padding-top:5px">PLASTIC CONVERTER</h4></div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
          <li class="nav-item">
            <a href="index.php" class="nav-link  <?php if($title=='DASHBOARD'){echo 'active';}?>"">
              <i class="fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>



		<?php if($_SESSION['role']=='admin'){?>
      <li class="nav-item">
  <a href="index.php?kriteria" class="nav-link <?php if($title=='KRITERIA'){echo 'active';}?>">
    <i class="fas fa-list-alt"></i> <!-- Ikon untuk "Kriteria" -->
    <p>Kriteria</p>
  </a>
</li>
<li class="nav-item">
  <a href="index.php?petugas" class="nav-link <?php if($title=='Karyawan'){echo 'active';}?>">
    <i class="fas fa-chalkboard-teacher"></i> <!-- Ikon untuk "Karyawan" -->
    <p>Karyawan</p>
  </a>
</li>
<li class="nav-item">
  <a href="index.php?penilaian" class="nav-link <?php if($title=='PENILAIAN'){echo 'active';}?>">
    <i class="fas fa-star"></i> <!-- Ikon untuk "Penilaian" -->
    <p>Penilaian</p>
  </a>
</li>
<li class="nav-item">
  <a href="index.php?saw" class="nav-link <?php if($title=='SAW'){echo 'active';}?>">
    <i class="fas fa-balance-scale"></i> <!-- Ikon untuk "SAW" -->
    <p>SAW</p>
  </a>
</li>

         
		<?php } ?> 
        
          <li class="nav-item">
            <a href="index.php?logout" class="nav-link <?php if($title=='logout'){echo 'active';}?>">
              <i class="fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
         
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>