<?php
session_start();
require '../configs/connect.php';
// Konfigurasi Pagination
$limit = 5; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Fitur Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = "";

if (!empty($search)) {
    // Filter data berdasarkan nama, judul, atau isi
    $safeSearch = $conn->real_escape_string($search);
    $where = "WHERE nama LIKE '%$safeSearch%' 
              OR email LIKE '%$safeSearch%' 
              ";
}

// Hitung total data untuk pagination
$total_result = $conn->query("SELECT COUNT(*) AS total FROM users $where");
$total_row = $total_result->fetch_assoc();
$total_reports = $total_row['total'];
$total_pages = ceil($total_reports / $limit);

// Ambil data sesuai halaman dan pencarian
$result = $conn->query("SELECT * FROM users $where ORDER BY id DESC LIMIT $start, $limit");
$users = $result->fetch_all(MYSQLI_ASSOC);

?>

<?php include('../includes/head-dashboard.php'); ?>
<?php include('../includes/sidebar.php'); ?>

 
</div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            
<div class="page-heading">
    <h3>User</h3>
</div> 
<div class="page-content"> 
    <section class="row">
        <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            <!-- Form Search -->
                                <form method="GET" class="mb-3 d-flex" style="max-width:400px;">
                                    <input type="text" name="search" class="form-control me-2" 
                                           placeholder="Cari nama/email,..." 
                                           value="<?= htmlspecialchars($search); ?>">
                                    <button type="submit" class="btn btn-primary">Cari</button>
                                </form>
                            <!-- Table with outer spacing -->
                            <div class="table-responsive">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th>NAME</th>
                                            <th>EMAIL</th>
                                            <th>ROLE</th>
                                            <th>AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($users)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">Data Tidak Ditemukan</td>
                                            </tr>
                                        <?php else : ?>
                            
                                         <?php foreach ($users as $u) : ?>
                                        <tr>
                                            <td class="text-bold-500"><?= $u['nama']; ?></td>
                                            <td><?= $u['email']; ?></td>
                                            <td class="text-bold-500"><?= $u['role']; ?></td>
                                            <td>
                                            <a href="users-delete.php?id=<?= $u['id']; ?>" class="btn btn-danger">DELETE</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
</div>

<?php include('../includes/footer.php'); ?>