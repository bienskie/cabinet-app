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
                <b><u><?php echo $user['name'] ?></u></b>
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
    <h1>Register</h1>
</div>

<div class="register-container">
    <form method="POST" action="index.php?page=do_register">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="name" id="name" name="name" required placeholder="Name">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="Email" required placeholder="Email">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required placeholder="Password">
        </div>
        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" name="role">
                <option value="manufacturer">Manufacturer</option>
                <option value="customer">Customer</option>
            </select>
        </div>
        <button type="submit" class="login-btn">Register</button>
    </form>
</div>