<?php
  require('view/template/header.php');
  require('view/template/navbar.php');
  require('view/template/sidebar.php');
  $host = "localhost";
$username = "root";
$password = "";
$dbname = "saw_cleaner"; // Ganti dengan nama database Anda
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 1. Ambil data kriteria dan bobot
$kriteria = [];
$sql_kriteria = "SELECT * FROM kriteria";
$result_kriteria = $conn->query($sql_kriteria);
while ($row = $result_kriteria->fetch_assoc()) {
    $kriteria[$row['kriteria_id']] = [
        'nama' => $row['kriteria_nama'],
        'bobot' => $row['bobot']
    ];
}

// 2. Ambil data penilaian
$penilaian = [];
$sql_penilaian = "SELECT * FROM penilaian";
$result_penilaian = $conn->query($sql_penilaian);
while ($row = $result_penilaian->fetch_assoc()) {
    $penilaian[$row['petugas_id']][$row['kriteria_id']] = $row['nilai'];
}

// 3. Normalisasi matriks berdasarkan kriteria
$normalisasi = [];
foreach ($kriteria as $kriteria_id => $kriteria_data) {
    // Ambil semua nilai untuk kriteria ini
    $nilai_kriteria = array_column(array_map(function ($item) use ($kriteria_id) {
        return isset($item[$kriteria_id]) ? $item[$kriteria_id] : 0;
    }, $penilaian), $kriteria_id);

    // Periksa jika array kosong
    if (empty($nilai_kriteria)) {
        $max = 1; // Hindari pembagian dengan 0
    } else {
        $max = max($nilai_kriteria);
    }

    foreach ($penilaian as $petugas_id => $nilai_petugas) {
        $normalisasi[$petugas_id][$kriteria_id] = ($max > 0) ? $nilai_petugas[$kriteria_id] / $max : 0;
    }
}

// 4. Hitung nilai akhir berdasarkan bobot
$hasil = [];
foreach ($normalisasi as $petugas_id => $nilai_petugas) {
    $nilai_akhir = 0;
    foreach ($nilai_petugas as $kriteria_id => $nilai) {
        $nilai_akhir += $nilai * $kriteria[$kriteria_id]['bobot'];
    }
    $hasil[$petugas_id] = $nilai_akhir;
}

// 5. Ambil nama petugas dan tampilkan hasil
$sql_petugas = "SELECT * FROM petugas";
$result_petugas = $conn->query($sql_petugas);
$petugas_data = [];
while ($row = $result_petugas->fetch_assoc()) {
    $petugas_data[$row['petugas_id']] = $row['petugas_nama'];
}

// Urutkan hasil dari nilai tertinggi ke terendah
arsort($hasil);
?>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Penilaian Kinerja Karyawan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Penilaian Kinerja Karyawan</li>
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
                Penilaian Kinerja Karyawan
              </h3>
            <div class="card-tools">
              <ul class="nav nav-pills ml-auto">
                <li class="nav-item">
                </li>
              </ul>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
          <?php if(isset($_SESSION['message'])){if($_SESSION['message']!=''){echo $_SESSION['message'];$_SESSION['message']='';}}
      ?>
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Ranking</th>
                <th>Nama Karyawan</th>
                <th>Nilai Akhir</th>
              </tr>
            </thead>
            
            <tbody>
                <?php 
                $rank = 1;
                foreach ($hasil as $petugas_id => $nilai_akhir) {
                    echo "<tr>";
                    echo "<td>" . $rank++ . "</td>";
                    echo "<td>" . $petugas_data[$petugas_id] . "</td>";
                    echo "<td>" . number_format($nilai_akhir, 2) . "</td>";
                    echo "</tr>";
                } ?>
            </tbody>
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