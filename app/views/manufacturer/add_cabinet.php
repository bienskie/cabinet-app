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
    <h1>Create Cabniet</h1>
    <p>Add high-quality cabinets</p>
</div>

<div class="login-container">
    <form method="POST" action="index.php?page=create_cabinet" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Cabinet Name</label>
            <input type="name" id="name" name="name" required placeholder="Cabinet Name">
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="price" id="price" name="price" required placeholder="Price">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <input type="description" id="description" name="description" required placeholder="Description">
        </div>
        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" required placeholder="Image">
        </div>
        <button type="submit" class="login-btn">Add Cabinet</button>
    </form>
</div>