<?php 

include_once "controllers/MahasiswaController.php"; 

$controller = new MahasiswaController(); 

// Proses hapus data
if(isset($_GET['hapus'])) {     
    $controller->model->delete($_GET['hapus']); 
    header("Location: index.php"); 
    exit; // wajib
} 

// Ambil semua data
$data = $controller->model->getAll(); 

// Tampilkan ke view
include_once "views/list.php"; 

?>