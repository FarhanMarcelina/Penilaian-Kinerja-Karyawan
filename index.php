<?php
  session_start();
  $con = new mysqli("localhost","root","","saw_cleaner");
  if(isset($_GET['logout'])){
    session_unset();
    header("Location:index.php"); 
  }
  else if(isset($_SESSION['username'])){
	
	if($_SESSION['role']=="admin"){
		
		if((isset($_SESSION['username']) && isset($_GET['kriteria'])) || isset($_GET['add_kriteria']) || isset($_GET['edit_kriteria']) || isset($_GET['delete_kriteria'])){
			require('conttroler/user/kriteria.php');
		}
		else if((isset($_SESSION['username']) && isset($_GET['petugas'])) || isset($_GET['add_petugas']) || isset($_GET['input_kinerja']) || isset($_GET['edit_petugas']) || isset($_GET['delete_petugas'])){
			require('conttroler/user/petugas.php');
		}
		else if((isset($_SESSION['username']) && isset($_GET['penilaian'])) || isset($_GET['add_penilaian']) || isset($_GET['edit_penilaian']) || isset($_GET['delete_penilaian'])){
			require('conttroler/user/penilaian.php');
		}
		else if((isset($_SESSION['username']) && isset($_GET['saw'])) ){
			require('view/user/saw.php');
		}
		else{
			require('conttroler/user/dashboard.php');
		}
	}
	
	
	
	
	}
		else if(isset($_GET['about'])){
			require('conttroler/user/about.php');
		}
		else if(isset($_GET['team'])){
			require('conttroler/user/team.php');
		}
		else if(isset($_GET['add_contact'])){
			require('conttroler/user/contact_us.php');
		}
		else if(isset($_GET['artikel'])){
			require('conttroler/user/artikel_user.php');
		}
    else if(isset($_GET['services'])){
      require('view/service.php');
    }
    else if(isset($_GET['register'])){
      require('conttroler/auth/register.php');
    }
    else if(isset($_GET['lupa_password'])){
		require('conttroler/auth/lupa_password.php');
    }
    else if(isset($_GET['login'])){
		require('conttroler/auth/login.php');
    }
  else{
	require('conttroler/auth/login.php');
  }