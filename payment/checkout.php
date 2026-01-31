<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment - MyShop</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 0;
    }

    /* ===== NAVBAR ===== */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #007bff;
        color: white;
        padding: 15px 30px;
    }
    .navbar a {
        color: white;
        margin-left: 15px;
        text-decoration: none;
        font-weight: bold;
    }

    /* ===== PAYMENT FORM ===== */
    .payment-container {
        max-width: 500px;
        margin: 80px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .payment-container h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        font-weight: bold;
        margin-bottom: 10px;
        color: #555;
    }

    select {
        padding: 12px 15px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 25px;
        outline: none;
        transition: 0.3s;
        background-image: url('data:image/svg+xml;utf8,<svg fill="gray" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>');
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 20px;
    }
    select:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }

    /* Payment option icons */
    option[value="COD"]::before { content: "💵 "; }
    option[value="UPI"]::before { content: "📲 "; }
    option[value="CARD"]::before { content: "💳 "; }

    button {
        padding: 12px 20px;
        background: #007bff;
        color: white;
        border: none;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
        font-weight: bold;
    }
    button:hover {
        background: #0056b3;
    }

    /* Responsive */
    @media(max-width: 600px){
        .payment-container { margin: 50px 20px; }
    }
</style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<div class="navbar">
    <h2>MyShop</h2>
    <div>
        <a href="../index.php">Home</a>
        <a href="../product.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<!-- ===== PAYMENT FORM ===== -->
<div class="payment-container">
    <h2>Payment</h2>
    <form action="bill.php" method="POST">
        <label for="method">Select Payment Method:</label>
        <select name="method" id="method" required>
            <option value="">--Choose Payment Method--</option>
            <option value="COD">Cash On Delivery</option>
            <option value="UPI">UPI</option>
            <option value="CARD">Card</option>
        </select>
        <button type="submit">Order Now</button>
    </form>
</div>

</body>
</html>
