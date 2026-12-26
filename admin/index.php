<?php
include_once('../conf.php');

if (!isset($_SESSION['login']) || !isset($_SESSION['user_role'])) {
    $_SESSION['notice'] = 'Авторизуйтесь для доступа в админку';
    header("Location:" . URL_ROOT . "login.php");
    exit;
}

if ($_SESSION['user_role'] > 1) {
    $_SESSION['notice'] = 'У вас нет доступа к админке';
    header("Location:" . URL_ROOT . "index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления</title>
    <script src="app.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="products/style.css">
    <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
</head>

<body>
    <?php
    // $mod_name = $_GET['mod'] ?? 'dashboard';
    
    // // $select_category_id = DBQuery("SELECT * FROM `products` WHERE `category_id`='1'");
    
    // include( 'blocks/sidebar.php' );
    // echo '<section id="main_section">';
    // include( 'blocks/header.php' );
    


    $mod_name = 'dashboard';

    if (isset($_GET['mod'])) {
        if (is_string($_GET['mod'])) {
            $mod_name = $_GET['mod'];
        } else {
            $mod_name = '';
        }
    }

    include('blocks/sidebar.php');
    echo '<section id="main_section">';
    include('blocks/header.php');

    if ($mod_name == 'dashboard') {
        include('dashboard/front.php');
    } elseif ($mod_name == 'main') {
        include('main/front.php');
    } elseif ($mod_name == 'orders') {
        include('orders/front.php');
    } elseif ($mod_name == 'products') {
        include('products/front.php');
    } elseif ($mod_name == 'cats') {
        include('cats/front.php');
    } else {
        echo '<h2>Такого раздела не существует</h2>';
    }

    echo '</section>';

    $select_products = DBQuery("SELECT * FROM `products`");
    $all_select_products = mysqli_fetch_assoc($select_products);
    $category = DBQuery("SELECT * FROM `cats` WHERE `id`='$all_select_products[category_id]'");
    $all_category = mysqli_fetch_assoc($category);
    
    if (isset($_GET['cat'])) {
        echo $_GET['cat'];
    }
    ?>
</body>

</html>