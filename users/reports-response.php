<?php
session_start();
require('../configs/connect.php');

$id = $_GET['reports_id'];
$query = "SELECT r.id, r.title, r.description, r.image, r.status, res.response FROM reports r LEFT JOIN response res ON r.id = res.reports_id WHERE r.id = $id AND r.users_id = {$_SESSION['user_id']}";
$result = $conn->query($query);
$reports = $result->fetch_assoc();

?>

<?php include('../includes/head-dashboard.php'); ?>
<?php include('../includes/sidebar.php'); ?>
</div>
</div>
<div class="" id="main">
    <header class="mb-3"></header>
    <div class="page-heading">
        <h3>Rensponse Pengaduan</h3>
    </div>
    <div class="page-content">
        <section class="row">
            <div class="card">
                <div class="card-header">
                    <h4><?php htmlspecialchars($reports['title']); ?></h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                    <h4>Foto</h4>
                    <img src="../uploads/<?= htmlspecialchars($reports['image']); ?>" alt="" width="200px">
                    </div>
                    <div class="mb-3">
                        <h4>Isi Pengaduan</h4>
                        <p><?= htmlspecialchars($reports['description']); ?></p>
                    </div>
                    <hr>
                    <h3>Respone Admin</h3>
                    <div class="alert alert-success">
                        <p><?= htmlspecialchars($reports['response']); ?></p>
                    </div>
                    <a href="reports.php" class="btn btn-secondary mt-3">Kembali Ke Pengaduan</a>
                </div>
            </div>
        </section>
    </div>
</div>









<?php include('../includes/sidebar.php'); ?>