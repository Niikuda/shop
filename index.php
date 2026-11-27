<?php
include_once('conf.php');
echo PAGE_HEAD;


?>
<title>Home</title>
</head>

<body>
    <?php
    include_once(DIR_BLOCKS . 'nav.php');
    ?>

    <main>
        <section id="products">
            <div class="container">
                <?php
                $search = '';
                if (isset($_GET['search'])) {
                    $search = trim($_GET['search']);
                }

                $max_price = '';
                if (isset($_GET['max_price'])) {
                    $max_price = trim($_GET['max_price']);
                }

                $min_price = '';
                if (isset($_GET['min_price'])) {
                    $min_price = trim($_GET['min_price']);
                }

                $sort = 'default';
                if (isset($_GET['sort'])) {
                    $sort = $_GET['sort'];
                }
                ?>


                <form id="search-form" action="" method="GET">

                    <input type="text" name="search" placeholder="Название телефона"
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="number" name="min_price" placeholder="Мин. цена ($)" min="0" step="any"
                        value="<?= htmlspecialchars($min_price, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="number" name="max_price" placeholder="Макс. цена ($)" min="0" step="any"
                        value="<?= htmlspecialchars($max_price, ENT_QUOTES, 'UTF-8') ?>">

                    <select name="sort">
                        <option value="default" <?php if ($sort == 'default')
                            echo 'selected'; ?>>
                            По умолчанию
                        </option>
                        <option value="cheap" <?php if ($sort == 'cheap')
                            echo 'selected'; ?>>
                            Сначала дешёвые
                        </option>
                        <option value="expensive" <?php if ($sort == 'expensive')
                            echo 'selected'; ?>>
                            Сначала дорогие
                        </option>
                        <option value="name_a_to_z" <?php if ($sort == 'name_a_to_z')
                            echo 'selected'; ?>>
                            По названию А–Я
                        </option>
                        <option value="name_z_to_a" <?php if ($sort == 'name_z_to_a')
                            echo 'selected'; ?>>
                            По названию Я–А
                        </option>
                    </select>

                    <button type="submit">Найти</button>
                    <a href="index.php" class="reset-button">Сбросить</a>

                </form>

                <h1>Товары</h1>

                <div id="search-param">
                    <?php
                    $order = '';

                    if ($sort == 'cheap') {
                        $order = 'ORDER BY price ASC';
                    } elseif ($sort == 'expensive') {
                        $order = 'ORDER BY price DESC';
                    } elseif ($sort == 'name_a_to_z') {
                        $order = 'ORDER BY brand ASC';
                    } elseif ($sort == 'name_z_to_a') {
                        $order = 'ORDER BY brand DESC';
                    }


                    $search_like = '%' . $search . '%';

                    $has_min = $min_price !== '' && is_numeric($min_price) && $min_price >= 0;
                    $has_max = $max_price !== '' && is_numeric($max_price) && $max_price >= 0;

                    $min_price_num = (float)$min_price;
                    $max_price_num = (float)$max_price;

                    // Проверка диапазона цен
                    if ($has_min && $has_max && $min_price_num > $max_price_num) {
                        echo "Минимальная цена не может быть выше максимальной.<br>";
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE price >= ? AND price <= ? $order");
                        mysqli_stmt_bind_param($stmt, "dd", $min_price_num, $max_price_num);

                    // Поиск + минимальная и максимальная цены
                    } elseif ($search != '' && $has_min && $has_max) {
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE (model LIKE ? OR brand LIKE ?) AND price >= ? AND price <= ? $order");
                        mysqli_stmt_bind_param($stmt, "ssdd", $search_like, $search_like, $min_price_num, $max_price_num);
                        
                    // Только минимальная и максимальная цены
                    } elseif ($has_min && $has_max) {
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE price >= ? AND price <= ? $order");
                        mysqli_stmt_bind_param($stmt, "dd", $min_price_num, $max_price_num);

                    // Поиск + минимальная цена
                    } elseif ($search != '' && $has_min) {
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE (model LIKE ? OR brand LIKE ?) AND price >= ? $order");
                        mysqli_stmt_bind_param($stmt, "ssd", $search_like, $search_like, $min_price_num);

                    // Только минимальная цена
                    } elseif ($has_min) {
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE price >= ? $order");
                        mysqli_stmt_bind_param($stmt, "d", $min_price_num);

                    // Поиск + максимальная цена
                    } elseif ($search != '' && $has_max) {
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE (model LIKE ? OR brand LIKE ?) AND price <= ? $order");
                        mysqli_stmt_bind_param($stmt, "ssd", $search_like, $search_like, $max_price_num);

                    // Только максимальная цена
                    } elseif ($has_max) {
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE price <= ? $order");
                        mysqli_stmt_bind_param($stmt, "d", $max_price_num);

                    // Только поиск
                    } elseif ($search != '') {
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE (model LIKE ? OR brand LIKE ?) $order");
                        mysqli_stmt_bind_param($stmt, "ss", $search_like, $search_like);

                    // Без фильтров
                    } else {
                        $stmt = mysqli_prepare($db, "SELECT * FROM products $order");
                    }

                    mysqli_stmt_execute($stmt);
                    $q_prods = mysqli_stmt_get_result($stmt);


                    $search_param_name_search = "";
                    $search_param_has_min = "";
                    $search_param_has_max = "";
                    $search_param_a_to_z = "";
                    $search_param_z_to_a = "";
                    if ($search != '') {
                        $search_param_name_search = "Поиск по названию '" . htmlspecialchars($search, ENT_QUOTES, 'UTF-8') . "'";
                    }
                    if ($has_min) {
                        $search_param_has_min = " от " . $min_price_num;
                    }
                    if ($has_max) {
                        $search_param_has_max = " до " . $max_price_num;
                    }
                    if ($sort == 'name_a_to_z') {
                        $search_param_a_to_z = "Сортировка от А до Я";
                    }
                    if ($sort == 'name_z_to_a') {
                        $search_param_z_to_a = "Сортировка от Я до А";
                    }
                    $search_param_price = "";
                    $search_param_price = " Ценовой диапазон" . $search_param_has_min . $search_param_has_max;
                    $search_param_az_or_za = "";
                    $search_param_az_or_za = $search_param_a_to_z . $search_param_z_to_a;

                    echo "<div>";
                        $search_param = "Параметры поиска: ";
                        // Проверка диапазона цен
                        if ($has_min && $has_max && $min_price_num > $max_price_num) {
                            $search_param = "";
                        // Поиск + минимальная и/или максимальная цены + от А до Я или от Я до А
                        } elseif ($search != '' && $has_min && $has_max && ($sort == 'name_a_to_z' || $sort == 'name_z_to_a') || $search != '' && ($has_min || $has_max) && ($sort == 'name_a_to_z' || $sort == 'name_z_to_a')) {
                            $search_param .= $search_param_name_search . "; " . $search_param_price . "; " . $search_param_az_or_za;
                        // Поиск + от А до Я или от Я до А
                        } elseif ($search != '' && ($sort == 'name_a_to_z' || $sort == 'name_z_to_a')) {
                            $search_param .= $search_param_name_search . "; " . $search_param_az_or_za;
                        // Минимальная и/или максимальная цены + от А до Я или от Я до А
                        } elseif ($has_min && $has_max && ($sort == 'name_a_to_z' || $sort == 'name_z_to_a') || ($has_min || $has_max) && ($sort == 'name_a_to_z' || $sort == 'name_z_to_a')) {
                            $search_param .= $search_param_price . "; " . $search_param_az_or_za;
                        // Только от А до Я или от Я до А
                        } elseif ($sort == 'name_a_to_z' || $sort == 'name_z_to_a') {
                            $search_param .= $search_param_az_or_za;

                        // Поиск + минимальная и максимальная цены
                        } elseif ($search != '' && $has_min && $has_max) {
                            $search_param .= $search_param_name_search . "; " . $search_param_price;
                        // Только минимальная и максимальная цены
                        } elseif ($has_min && $has_max) {
                            $search_param .= $search_param_price;
                        // Поиск + минимальная цена
                        } elseif ($search != '' && $has_min) {
                            $search_param .= $search_param_name_search . "; " . $search_param_price;
                        // Только минимальная цена
                        } elseif ($has_min) {
                            $search_param .= $search_param_price;
                        // Поиск + максимальная цена
                        } elseif ($search != '' && $has_max) {
                            $search_param .= $search_param_name_search . "; " . $search_param_price;
                        // Только максимальная цена
                        } elseif ($has_max) {
                            $search_param .= $search_param_price;
                        // Только поиск
                        } elseif ($search != '') {
                            $search_param .= $search_param_name_search;
                        // Без фильтров
                        } else {
                            $search_param = "";
                        }

                        echo $search_param;
                    echo "</div>";


                    $count = mysqli_num_rows($q_prods);

                    if ($count == 0) {
                        echo "<div>Товары не найдены</div>";
                    } else {
                        echo "<div>Найдено товаров: " . $count . "</div>";
                    }
                    ?>
                </div>
                <div id="product-list">
                    <?php


                    while ($prod = mysqli_fetch_assoc($q_prods)) {

                        echo '<div class="product">
                        <a href="product.php?id=' . $prod['id'] . '">
                            <h2>' . $prod['brand'] . '</h2>
                            <h2>' . $prod['model'] . '</h2>
                        </a>';

                        echo '<div class="product_img_label">
                        <img src="' . URL_UPLOADS . $prod['img'] . '" alt="' . $prod['model'] . '" class="img1">
                        </div>';

                        echo '<div class="price_buy" data-id="' . $prod['id'] . '">
                        <h5><b>Цена:</b> ' . $prod['price'] . '$</h5>
                        <button class="buy_product" type="submit" name="buy_product">Купить</button>
                        </div>';

                        echo '</div>';
                    }
                    $foundedCount = "Найдено товаров: " . $count . "<br>";

                    if ($count == 0) {
                        $foundedCount = "Товары не найдены";
                    }

                    ?>
                </div>
            </div>

        </section>
    </main>
    <?php include DIR_ROOT . 'blocks/footer.php' ?>

</body>

</html>