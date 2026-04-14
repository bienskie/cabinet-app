<?php
$cabinets = (new Cabinet())->all();
$user = Auth::user();
$orders = (new Order())->getAll();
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
    <h1>Manufacturer Dashboard</h1>
    <p>Cutomized high-quality cabinets</p>
    <a href="index.php?page=add_cabinet">Create Cabinet</a>
</div>

<h2>Orders</h2>
<table border="1" width="100%" cellpadding="10">
    <thead>
        <tr>
            <th>Image</th>
            <th>Customer</th>
            <th>Cabinet</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>
                    <img src="/uploads/<?php echo $o['image']; ?>" width="70">
                </td>
                <td><?php echo $o['customer_name']; ?></td>
                <td><?php echo $o['cabinet_name']; ?></td>
                <td>₱<?php echo $o['price']; ?></td>
                <td><?php echo $o['quantity']; ?></td>
                <td>₱<?php echo $o['price'] * $o['quantity']; ?></td>
                <td>
                    <span class="status <?php echo $o['status']; ?>">
                        <?php echo strtoupper($o['status']); ?>
                    </span>
                </td>
                <td>
                    <?php if ($o['status'] == 'pending'): ?>
                        <a href="index.php?page=update_order&id=<?php echo $o['id']; ?>&status=approved"
                            class="btn-approve">Approve</a>
                    <?php elseif ($o['status'] == 'approved'): ?>
                        <a href="index.php?page=update_order&id=<?php echo $o['id']; ?>&status=completed"
                            class="btn-complete">Complete</a>
                    <?php else: ?>
                        ✔ Done
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Cabinets</h2>
<table border="1" width="100%" cellpadding="10">
    <thead>
        <tr>
            <th>Image</th>
            <th>Cabinet</th>
            <th>Price</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($cabinets as $c): ?>
            <tr>
                <td>
                    <img src="/uploads/<?php echo $c['image']; ?>" width="80">
                </td>
                <td><?php echo $c['name']; ?></td>
                <td>₱<?php echo $c['price']; ?></td>
                <td><?php echo date("l, F j, Y g:i A", strtotime($c['created_at'])); ?></td>
                <td>
                    <a href="index.php?page=edit_cabinet&id=<?php echo $c['id']; ?>">edit</a> | <a
                        href="index.php?page=delete_cabinet&id=<?php echo $c['id']; ?>"
                        onclick="return confirm('Are you sure you want to delete this cabinet?')">delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>