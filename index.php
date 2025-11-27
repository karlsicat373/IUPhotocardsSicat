<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IU Photocard Uaena</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="content">
    <h2>Shop IU Uaena</h2>
    <p>Choose your favorite IU photocards below and add them to your cart!</p>

    <!-- Conditional Statement 1: Check if I have enough MONEY for multiple photocards -->
    <?php
    $balance = 120;  // MY balance (I'm broke, sir)
    $photocard_price = 50;  // Price of a photocard, very cheap
    $number_of_photocards = 2;  // I want to buy 2 photocards

    if ($balance >= ($photocard_price * $number_of_photocards)) {
        echo "<p style='color: green;'>You can buy $number_of_photocards photocards!</p>";
        echo "<img src='IU7.jpg' alt='IU Photocard A' class='photocard-img'>";
    } else {
        echo "<p style='color: red;'>Sorry, you don't have enough funds for $number_of_photocards photocards.</p>";
        echo "<img src='IU8.jpg' alt='Empty Wallet' class='photocard-img'>";
    }
    ?>

    <!-- Conditional Statement 2: Switch based on photocard selection -->
    <?php
    $photocard_type = "B";  // MY selected photocard type

    switch ($photocard_type) {
        case "A":
            echo "<p>You selected IU Photocard A.</p>";
            echo "<img src='IU5.jpg' alt='IU Photocard A' class='photocard-img'>";
            break;
        case "B":
            echo "<p>You selected IU Photocard B.</p>";
            echo "<img src='IU1.webp' alt='IU Photocard B' class='photocard-img'>";
            break;
        case "C":
            echo "<p>You selected IU Photocard C.</p>";
            echo "<img src='IU6.jpg' alt='IU Photocard C' class='photocard-img'>";
            break;
        default:
            echo "<p>Invalid selection.</p>";
    }
    ?>

    <!-- Loop 1: For Loop to display available photocards -->
    <h3>Available Photocards</h3>
    <ul>
        <?php
        $photocard_options = ["IU Photocard A", "IU Photocard B", "IU Photocard C"];

        for ($i = 0; $i < count($photocard_options); $i++) {
            echo "<li>" . $photocard_options[$i] . " - $" . $photocard_price . "</li>";
            $image_name = strtolower(str_replace(' ', '_', $photocard_options[$i])) . '.jpg';  // Convert name to lowercase with underscores
            echo "<img src='IU9.jpg' alt='$photocard_options[$i]' class='photocard-img'>";
        }
        ?>
    </ul>

    <!-- Loop 2: While Loop to check stocks for each photocard -->
    <h3>Stock Availability</h3>
    <p>Checking stock...</p>
    <?php
    $stock = 3;  // Initial stock for the photocard i only have 3 mehe

    while ($stock > 0) {
        echo "<p>Stock left: $stock photocards.</p>";
        $stock--;  // Decrease stock by 1 each time
    }
    ?>

    <!--Conditional Statement: Check if the user is logged in -->
    <?php
    $is_logged_in = true;  // Change this to false if the user is not logged in

    if ($is_logged_in) {
        echo "<p>Welcome back, dear Uaena! Enjoy shopping for your favorite photocards.</p>";
    } else {
        echo "<p>Please log in to enjoy exclusive discounts and offers!</p>";
    }
    ?>

    <!-- PHP Loop: Displaying Discounts -->
    <?php
    $discount_codes = ["SAVE10", "UAENA20", "DISCOUNT25"];
    echo "<h3>Current Discount Codes</h3>";
    echo "<ul>";

    foreach ($discount_codes as $code) {
        echo "<li>Use code: <strong>$code</strong> for a discount!</li>";
    }

    echo "</ul>";
    ?>

    <!-- Section for IU Pictures -->
    <h3>Photocard Gallery</h3>
    <div class="photo-gallery">
        <div class="photo-item">
            <img src="IU2.webp" alt="IU Photocard A">
            <p>IU Photocard A</p>
        </div>
        <div class="photo-item">
            <img src="IU1.webp" alt="IU Photocard B">
            <p>IU Photocard B</p>
        </div>
        <div class="photo-item">
            <img src="IU4.jpg" alt="IU Photocard C">
            <p>IU Photocard C</p>
        </div>
        <div class="photo-item">
            <img src="IU3.webp" alt="IU Photocard D">
            <p>IU Photocard D</p>
        </div>
        <div class="photo-item">
            <img src="IU5.jpg" alt="IU Photocard E">
            <p>IU Photocard E</p>
        </div>
        <div class="photo-item">
            <img src="IU6.jpg" alt="IU Photocard F">
            <p>IU Photocard F</p>
        </div>
        <div class="photo-item">
            <img src="IU7.jpg" alt="IU Photocard G">
            <p>IU Photocard G</p>
        </div>
        <div class="photo-item">
            <img src="IU8.jpg" alt="IU Photocard H">
            <p>IU Photocard H</p>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
