<?php
session_start(); // Needed for cart

// ----------------------------
// PRODUCT DATA
// ----------------------------
$products = [
    1 => [
        "name" => "SkyHawk Mini Jet",
        "price" => 250000,
        "currency" => "Tedy(currency)",
        "image" => "images/skzhawk.png",
        "description" => "A compact private jet designed for short-distance luxury travel."
    ],
    2 => [
        "name" => "ThunderWing Cargo Plane",
        "price" => 480000,
        "currency" => "Tedy(currency)",
        "image" => "images/thunder.jpg",
        "description" => "A heavy-duty cargo aircraft made for massive hauling."
    ],
    3 => [
        "name" => "Aurora Stealth Glider",
        "price" => 120000,
        "currency" => "Tedy(currency)",
        "image" => "images/Aurora.jpg",
        "description" => "A silent, ultra-light glider for stealth sky exploration."
    ],
    // EXTRA MODELS
    4 => [
        "name" => "Falcon XR Racer",
        "price" => 310000,
        "currency" => "Tedy(currency)",
        "image" => "images/Falcon .jpg",
        "description" => "A high-speed racing aircraft built for extreme performance."
    ],
    5 => [
        "name" => "Titan SkyBus 900",
        "price" => 950000,
        "currency" => "Tedy(currency)",
        "image" => "images/Titan SkyBus .webp",
        "description" => "A large-capacity passenger aircraft with unmatched comfort."
    ],
    6 => [
        "name" => "Galaxy Explorer Jet",
        "price" => 780000,
        "currency" => "Tedy(currency)",
        "image" => "images/Galaxy Explorer Jet.webp",
        "description" => "A futuristic jet designed for long-distance global travel."
    ],
];

// ----------------------------
// ROUTING
// ----------------------------
$page = $_GET["page"] ?? "home";

// Cart array
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Add to cart
if ($page === "add" && isset($_GET["id"])) {
    $id = $_GET["id"];

    if (!isset($_SESSION["cart"][$id])) {
        $_SESSION["cart"][$id] = 1;
    } else {
        $_SESSION["cart"][$id]++;
    }

    header("Location: ?page=cart");
    exit;
}

// Remove item
if ($page === "remove" && isset($_GET["id"])) {
    unset($_SESSION["cart"][$_GET["id"]]);
    header("Location: ?page=cart");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Plane Market</title>

    <style>
        body { 
            font-family: Arial; 
            background:#e0edff; 
            margin:0; 
            padding:0;
        }

        header {
            background:#0038a8;
            padding:15px;
            color:white;
            text-align:center;
            font-size:32px;
            font-weight:bold;
            margin-bottom:20px;
        }

        .nav {
            text-align:center;
            margin-bottom:20px;
        }

        .nav a {
            margin:0 15px;
            text-decoration:none;
            font-weight:bold;
            color:#0038a8;
            font-size:18px;
        }

        /* Animations */
        * {
            animation: fadein .6s ease-in;
        }
        @keyframes fadein {
            from { opacity:0; transform: translateY(10px); }
            to { opacity:1; transform: translateY(0); }
        }

        .product-grid { 
            display:flex; 
            gap:20px; 
            justify-content:center; 
            flex-wrap:wrap; 
            padding:20px;
        }

        .product-card { 
            width:260px; 
            background:white; 
            padding:15px; 
            border-radius:12px; 
            text-align:center; 
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .product-card:hover {
            transform:scale(1.06);
            box-shadow:0 12px 25px rgba(0,0,0,0.25);
        }

        .product-card img { 
            width:100%; 
            border-radius:10px; 
        }

        .btn { 
            background: linear-gradient(45deg, #0038a8, #0066ff);
            color:white; 
            padding:10px 14px; 
            border-radius:8px; 
            text-decoration:none; 
            display:inline-block; 
            margin-top:10px; 
            box-shadow:0 4px 10px rgba(0,0,0,0.2);
            transition:0.3s;
        }

        .btn:hover {
            background: linear-gradient(45deg, #001f5c, #0044cc);
            transform: translateY(-2px);
        }

        .cart-item {
            background:white;
            margin:10px auto;
            padding:15px;
            width:70%;
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
        }

        .register-box { 
            max-width:350px; 
            margin:auto; 
            background:white; 
            padding:20px; 
            border-radius:10px;
            box-shadow:0 4px 12px rgba(0,0,0,0.15);
        }

        .product-details {
            width:60%;
            margin:auto;
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 6px 15px rgba(0,0,0,0.15);
            text-align:center;
        }

        .product-details img {
            width:80%;
            border-radius:12px;
            margin-bottom:20px;
        }

    </style>
</head>
<body>

<header>✈ Plane Market — Luxury Aircraft</header>

<div class="nav">
    <a href="?page=home">Home</a>
    <a href="?page=cart">Cart (<?php echo array_sum($_SESSION["cart"]); ?>)</a>
    <a href="?page=checkout">Checkout</a>
    <a href="?page=register">Register</a>
</div>

<?php
//-------------------------------------------------
// HOME PAGE
//-------------------------------------------------
if ($page === "home") {
    echo "<div class='product-grid'>";

    foreach ($products as $id => $p) {
        echo "
        <div class='product-card'>
            <img src='{$p['image']}'>
            <h2>{$p['name']}</h2>
            <p>{$p['description']}</p>
            <p><strong>{$p['price']} {$p['currency']}</strong></p>

            <a class='btn' href='?page=product&id=$id'>View</a>
            <a class='btn' href='?page=add&id=$id'>Add to Cart</a>
        </div>";
    }

    echo "</div>";
}



//-------------------------------------------------
// PRODUCT PAGE
//-------------------------------------------------
if ($page === "product" && isset($_GET["id"])) {

    $id = $_GET["id"];
    if (!isset($products[$id])) {
        echo "<h2>Product Not Found.</h2>";
        exit;
    }

    $p = $products[$id];

    echo "
    <div class='product-details'>
        <img src='{$p['image']}'>
        <h1>{$p['name']}</h1>
        <p>{$p['description']}</p>
        <h2>{$p['price']} {$p['currency']}</h2>

        <a class='btn' href='?page=add&id=$id'>Add to Cart</a>
        <br><br>
        <a class='btn' href='?page=home'>Back</a>
    </div>";
}



//-------------------------------------------------
// CART PAGE
//-------------------------------------------------
if ($page === "cart") {

    echo "<h1 style='text-align:center;'>Your Cart</h1>";

    if (empty($_SESSION["cart"])) {
        echo "<p style='text-align:center;'>Your cart is empty.</p>";
    } else {
        $grandTotal = 0;

        foreach ($_SESSION["cart"] as $id => $qty) {
            $p = $products[$id];
            $lineTotal = $qty * $p["price"];
            $grandTotal += $lineTotal;

            echo "
            <div class='cart-item'>
                <div>
                    <strong>{$p['name']}</strong><br>
                    Quantity: $qty<br>
                    Price: {$lineTotal} {$p['currency']}
                </div>

                <a class='btn' href='?page=remove&id=$id'>Remove</a>
            </div>";
        }

        echo "<h2 style='text-align:center;'>Grand Total: $grandTotal Tedy(currency)</h2>";
    }

    echo "<center><a class='btn' href='?page=home'>Back to Shopping</a></center>";
}



//-------------------------------------------------
// CHECKOUT PAGE
//-------------------------------------------------
if ($page === "checkout") {

    if (empty($_SESSION["cart"])) {
        echo "<h2 style='text-align:center;'>Your cart is empty.</h2>";
    } else {

        echo "
        <div class='register-box'>
            <h1>Checkout</h1>

            <form method='post' action='?page=process_checkout'>
                <label>Full Name:</label><br>
                <input type='text' name='fullname' required><br><br>

                <label>Card Number:</label><br>
                <input type='text' name='cardnum' maxlength='16' required><br><br>

                <label>Expiration (MM/YY):</label><br>
                <input type='text' name='exp' maxlength='5' required><br><br>

                <label>CVV:</label><br>
                <input type='password' name='cvv' maxlength='3' required><br><br>

                <button class='btn'>Pay Now</button>
            </form>
        </div>";
    }
}



//-------------------------------------------------
// PROCESS CHECKOUT
//-------------------------------------------------
if ($page === "process_checkout") {

    echo "
    <div class='register-box' style='text-align:center;'>
        <h1>Payment Successful ✔</h1>
        <p>Your luxury aircraft purchase is confirmed!</p>
        <p>Thank you, <strong>{$_POST['fullname']}</strong></p>
        <a class='btn' href='?page=home'>Return to Home</a>
    </div>";

    $_SESSION["cart"] = []; // Clear cart
}



//-------------------------------------------------
// REGISTER PAGE
//-------------------------------------------------
if ($page === "register") {
    echo "
    <div class='register-box'>
        <h1>Register</h1>
        <form method='post'>
            <label>Username:</label><br>
            <input type='text' name='u' required><br><br>

            <label>Email:</label><br>
            <input type='email' name='e' required><br><br>

            <label>Password:</label><br>
            <input type='password' name='p' required><br><br>

            <button class='btn'>Register</button>
        </form>
    </div>";
}
?>

</body>
</html>



