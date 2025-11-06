<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LEGO Search</title>   
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <img class="logo" src="images/the-lego-brand-title.jpg" alt="LEGO Logo">

    <div class="searchh">
        <form method="POST">
            <?php
            $search = isset($_POST['search']) ? $_POST['search'] : '';
             if (isset($_POST['reset'])) {
                $search = '';
            }
            ?>
            <input type="text" name="search" placeholder="Type product name..."value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" value="Search">Search</button>
            <button type="submit" name="reset">Reset</button>

        </form>
    </div>

    <?php
    $products = json_decode(file_get_contents('products.json'), true);
    $found = false;
    $count = 0;

    // احسب عدد النتائج أولاً
    foreach ($products as $p) {
        if ($search == '' || strpos(strtolower($p['name']), strtolower($search)) !== false) {
            $count++;
            $found = true;
        }
    }

    if ($search != '') {
        echo "<div class='result'>
                <p>Search results for '{$search}'</p>
                <p>Showing {$count} products</p>
              </div>";
    }
    ?>

    <hr>

    <div class="container">
    <?php
    foreach ($products as $p) {
        if ($search == '' || strpos(strtolower($p['name']), strtolower($search)) !== false) {

            // تمييز النص المطابق
            $displayName = $p['name'];
            if ($search != '') {
                $displayName = str_ireplace($search, "<span class='highlight'>{$search}</span>", $p['name']);
            }

            echo "<div class='card'>
                    <img src='{$p['image']}' alt='{$p['name']}'>
                    <h4>{$displayName}</h4>
                    <strong>SAR {$p['price']}</strong>
                    <button> Add to Cart </button>
                  </div>";
        }
    }

    if (!$found) {
        echo "<div class='result'><p>No LEGO products found.</p></div>";
    }
    ?>
    </div>

</body>
</html>
