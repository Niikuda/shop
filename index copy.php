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

                $sort = 'default';
                if (isset($_GET['sort'])) {
                    $sort = $_GET['sort'];
                }
                ?>

                <!-- <select name="brand"> -->
                <?php
                // foreach ($phones as $k1 => $brand1) {
                //     $k1_sel = $_POST['brand'] == $k1 ? 'selected' : '';
                //     echo '<option value="' . $k1 . '" ' . $k1_sel . '>' . $k1 . '</option>';
                // }
                ?>
                <!-- </select> -->

                <form id="search-form" action="" method="GET">

                    <input type="text" name="search" placeholder="Название телефона"
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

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
                    </select>

                    <button type="submit">Найти</button>

                    <a href="index.php" class="reset-button">Сбросить</a>

                </form>

                <h1>Товары</h1>

                <div id="product-list">
                    <?php
                    
                    if ($sort == 'cheap') {
                        $order = "ORDER BY price ASC";
                    } elseif ($sort == 'expensive') {
                        $order = "ORDER BY price DESC";
                    } else {
                        $order = "";
                    }


                    if ($search == '') {
                        $q_prods = DBQuery("SELECT * FROM products $order");
                    } else {
                        $search_like = '%' . $search . '%';
                        $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE model LIKE ? OR brand LIKE ? $order");
                        mysqli_stmt_bind_param($stmt, "ss", $search_like, $search_like);
                        mysqli_stmt_execute($stmt);
                        $q_prods = mysqli_stmt_get_result($stmt);
                    }


if ($search == '' && $max_price == '') {
    $q_prods = DBQuery("SELECT * FROM products $order");
} elseif ($search == '') {
    $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE price <= ? $order");

    mysqli_stmt_bind_param($stmt, "d", $max_price);

    mysqli_stmt_execute($stmt);
    $q_prods = mysqli_stmt_get_result($stmt);

} elseif ($max_price == '') {
    $search_like = '%' . $search . '%';
    $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE model LIKE ? OR brand LIKE ? $order");
    mysqli_stmt_bind_param($stmt, "ss", $search_like, $search_like);
    mysqli_stmt_execute($stmt);
    $q_prods = mysqli_stmt_get_result($stmt);
} else {

    $search_like = '%' . $search . '%';
    $stmt = mysqli_prepare($db, "SELECT * FROM products WHERE (model LIKE ? OR brand LIKE ?) AND price <= ? $order");

    mysqli_stmt_bind_param($stmt, "ssd", $search_like, $search_like, $max_price);
    mysqli_stmt_execute($stmt);
    $q_prods = mysqli_stmt_get_result($stmt);

}




                    // if ($max_price != '' && is_numeric($max_price)) {
                    //     $q_prods = DBQuery("SELECT * FROM products WHERE price <= $max_price");
                    // }
                    
                    $found = false;
                    $count = 0;
                    while ($prod = mysqli_fetch_assoc($q_prods)) {

                        if ($max_price == '' || $prod['price'] <= $max_price) {

                            $found = true;
                            $count++;
                            echo '<div class="product">
                        <a href="product.php?id=' . $prod['id'] . ' "> <h2> ' . $prod['model'] . ' </h2> </a>';
                            echo '<div class="product_img_label">
                        <img src="' . URL_UPLOADS . $prod['img'] . '"alt="' . $prod['model'] . '"class="img1">
                        </div>';



                            echo '<div class="price_buy" data-id="' . $prod['id'] . '">
                        <h5><b>Цена</b>:' . $prod['price'] . '$</h5>
                        <button class="buy_product" type="submit" name="buy_product">Купить</button>
                        </div>';
                            echo '</div>';
                        }
                    }
                    echo "Найдено товаров: " . $count;
                    if ($found == false) {
                        echo "Товары не найдены";
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>
    <?php include DIR_ROOT . 'blocks/footer.php' ?>

</body>

</html>