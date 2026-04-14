<?php
$user = Auth::user();

$orderModel = new Order();
$orders = $orderModel->getByCustomer($user['id']);
?>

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
    <h1>Customer Orders</h1>
</div>

<table border="1" width="100%" cellpadding="10">
    <thead>
        <tr>
            <th>Image</th>
            <th>Cabinet</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>
                    <img src="/uploads/<?php echo $order['image']; ?>" width="80">
                </td>
                <td><?php echo $order['name']; ?></td>
                <td>₱<?php echo $order['price']; ?></td>
                <td><?php echo $order['quantity']; ?></td>
                <td>₱<?php echo $order['price'] * $order['quantity']; ?></td>
                <td>
                    <span class="status <?php echo $order['status']; ?>">
                        <?php echo strtoupper($order['status']); ?>
                    </span>
                </td>
                <th><?php echo date("l, F j, Y g:i A", strtotime($order['created_at'])); ?></th>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>