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
    <form method="POST" action="index.php?page=update_cabinet" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $cabinet['id']; ?>">

        <div class="form-group">
            <label for="name">Cabinet Name</label>
            <input type="name" id="name" name="name" required placeholder="Cabinet Name"
                value="<?php echo $cabinet['name']; ?>">
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="price" id="price" name="price" required placeholder="Price"
                value="<?php echo $cabinet['price']; ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description"
                placeholder="Description"><?php echo $cabinet['description']; ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Image</label>
            <p>Current Image:</p>
            <img src="/uploads/<?php echo $cabinet['image']; ?>" width="200">
            <p>Change Image (optional):</p>
            <input type="file" id="image" name="image" placeholder="Image">
        </div>
        <button type="submit" class="login-btn">Update Cabinet</button>
    </form>
</div>