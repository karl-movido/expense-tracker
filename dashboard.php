<?php
require_once __DIR__ . "/includes/init.php";
$pageTitle = "Kaching | Dashboard";

if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

require __DIR__ . '/includes/partials/header.php';
?>

<main>
    <h1>Hello, Welcome to the Dashboard</h1>
</main>

<?php
require __DIR__ . '/includes/partials/footer.php';