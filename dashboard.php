<?php
session_start();
include 'db.php';

// Proteksi halaman
if (!isset($_SESSION['admin_id'])) {
    header('Location: signin.php');
    exit();
}

$admin_name = $_SESSION['admin_name']; // ambil nama admin dari session

// Ambil kategori dan menu
$kategori = ['Makanan', 'Minuman', 'Dessert'];
$menus = [];

foreach ($kategori as $k) {
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE kategori = :kategori");
    $stmt->execute(['kategori' => $k]);
    $menus[$k] = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Dash-toran - Menu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="img/favicon.ico" rel="icon">

    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <link href="css/style.css" rel="stylesheet">
</head>

<body>
<div class="container-xxl position-relative bg-white d-flex p-0">

    <!-- Sidebar Start -->
    <div class="sidebar bg-light pe-4 pb-3" style="width: 250px; padding-left: 15px;">
        <nav class="navbar navbar-light flex-column">
            <a href="index.php" class="navbar-brand mb-3">
                <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>Dash-toran</h3>
            </a>

            <div class="d-flex align-items-center mb-4">
                <div class="nav-item dropdown w-100">
                    <a href="#" class="d-flex align-items-center nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <img class="rounded-circle me-2" src="img/user.jpg" alt="Profile" style="width: 40px; height: 40px;">
                        <div class="d-none d-lg-block">
                            <h6 class="mb-0"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'User') ?></h6>
                            <small class="text-muted">Administrator</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end w-100">
                        <li><a class="dropdown-item" href="logout.php">Log Out</a></li>
                    </ul>
                </div>
            </div>

            <div class="navbar-nav w-100 ps-2">
                <a href="dashboard.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                <a href="form.php" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Forms</a>
            </div>
        </nav>
    </div>
    <!-- Sidebar End -->

    <!-- Content Start -->
    <div class="content">

        <!-- Navbar Start -->
        <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0"></nav>
        <!-- Navbar End -->

        <!-- Success Alert -->
        <div class="container-fluid px-4 pt-3">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Main Start -->
        <div class="container-fluid pt-2 px-4">
            <?php foreach ($kategori as $k): ?>
            <div class="col-12 mb-4">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Menu <?= htmlspecialchars($k) ?></h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($menus[$k] as $index => $menu): ?>
                                <tr>
                                    <th scope="row"><?= $index+1 ?></th>
                                    <td><?= htmlspecialchars($menu['nama']) ?></td>
                                    <td><?= htmlspecialchars($menu['kategori']) ?></td>
                                    <td>Rp <?= number_format($menu['harga'],0,',','.') ?></td>
                                    <td><?= htmlspecialchars($menu['keterangan']) ?></td>
                                    <td>
                                        <a href="delete_menu.php?id=<?= $menu['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus menu ini?');">
                                           Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($menus[$k])): ?>
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data menu</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Main End -->

        <!-- Footer Start -->
        <div class="container-fluid pt-4 px-4">
            <div class="bg-light rounded-top p-4">
                <div class="row">
                    <div class="col-12 col-sm-6 text-center text-sm-start">
                        &copy; <a href="#">Dash-toran</a>, All Right Reserved.
                    </div>
                    <div class="col-12 col-sm-6 text-center text-sm-end">
                        Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

    </div>
    <!-- Content End -->

</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/tempusdominus/js/moment.min.js"></script>
<script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
