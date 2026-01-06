<?php include 'partials/header.php'; ?>

<?php
$page = $_GET['page'] ?? 'home';

if (in_array($page, ['home', 'about', 'menu'])) {
    // halaman full width
    include "pages/$page.php";
} else {
    // halaman normal pakai container
    echo '<div class="container">';
    include "pages/$page.php";
    echo '</div>';
}
?>

<?php include 'partials/footer.php'; ?>
