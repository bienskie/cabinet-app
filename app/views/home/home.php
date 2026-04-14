<?php $cabinets = (new Cabinet())->all(); ?>
<?php $user = Auth::user(); ?>

<!-- NAVBAR -->
<div class="navbar">
    <h2><a href="/">Cabinet System</a></h2>

    <div>
        <?php if (!$user): ?>
            <a href="index.php?page=login">Login</a>
            <a href="index.php?page=register">Register</a>
        <?php else: ?>
            <a class="user-name">
                <b><u>
                        <?php echo $user['name'] ?>
                    </u></b>
            </a>
            <?php if ($user['role'] == 'manufacturer'): ?>
                <a href="index.php?page=manufacturer">Dashboard</a>
            <?php else: ?>
                <a href="index.php?page=customer">Dashboard</a>
                <a href="index.php?page=customer_orders">Orders</a>
            <?php endif; ?>

            <a href="index.php?page=logout">Logout</a>
        <?php endif; ?>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Available Cabinets</h1>
    <p>Browse and order high-quality cabinets</p>
</div>

<!-- CABINET LIST -->
<div class="container">

    <?php foreach ($cabinets as $cab): ?>
        <div class="card">
            <img src="/uploads/<?php echo $cab['image']; ?>" width="200">
            <h3>
                <?php echo $cab['name']; ?>
            </h3>
            <p>
                <?php echo $cab['description']; ?>
            </p>
            <strong>₱
                <?php echo $cab['price']; ?>
            </strong>

            <?php if ($user && $user['role'] == 'customer'): ?>
                <form method="POST" action="index.php?page=order">
                    <input type="hidden" name="cabinet_id" value="<?php echo $cab['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1">
                    <button class="btn">Order</button>
                </form>
            <?php else: ?>
                <p class="note">Login as customer to order</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

</div>