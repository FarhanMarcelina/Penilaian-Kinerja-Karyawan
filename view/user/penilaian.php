<?php
  require('view/template/header.php');
  require('view/template/navbar.php');
  require('view/template/sidebar.php');
?>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?=$title?></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active"><?=$title?></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="fas fa-users mr-1"></i>
                  Penilaian
              </h3>
            <div class="card-tools">
              <ul class="nav nav-pills ml-auto">
              </ul>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body table-responsive">
          <?php if(isset($_SESSION['message'])){if($_SESSION['message']!=''){echo $_SESSION['message'];$_SESSION['message']='';}}
      ?>
          <table id="example1" class="table table-bordered table-striped">
              <tr>
                <th></th>
                <?php foreach($data1 as $d1){?>
                <th><?=$d1['petugas_nama']?></th>
                <?php }?>
              </tr>
              <?php
                $i=1;
                foreach($data2 as $d){?>
                  <tr>
                    <th><?= $d['kriteria_nama']?></th>
                    <?php foreach($data1 as $d1){ $str = "penilaian_".$d1['petugas_id']."_".$d['kriteria_id'];?>
                    <td><?=$data[$str]?></td>
                    <?php }?>
                    </tr>
                  <?php

                   $i++;}
                  ?>
                </table>
          </div>
              <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php
  require('view/template/footer.php');