<?php
require_once 'includes/helpers.php';
require_once 'includes/components.php';
require_once 'includes/auth.php';

requireLogin();

$pageTitle  = 'Data mata kuliah';
$activeMenu = 'data-mata-kuliah';

include 'partials/header.php';
?>

<?= pageHeader('Data Mata Kuliah', 'Manage data mata kuliah') ?>

<a href="tambah-data-mata-kuliah.php" class="btn btn-primary">
+ Tambah Mata Kuliah
</a>

<?php include 'partials/footer.php'; ?>