
<?php

// Admin Authentication
include("../includes/admin-auth.php");

// Database Connection
include("../config/db.php");

// Fetch Categories
$result = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY id DESC"
);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

// Header
include("../includes/header.php");

?>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 p-0">
            <?php include("../includes/admin-sidebar.php"); ?>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Category Management</h2>

                <a href="add-category.php" class="btn btn-success">
                    Add Category
                </a>

            </div>

            <!-- Success Message -->
            <?php if (isset($_SESSION['success'])): ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                </div>

                <?php unset($_SESSION['success']); ?>

            <?php endif; ?>

            <!-- Error Message -->
            <?php if (isset($_SESSION['error'])): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                </div>

                <?php unset($_SESSION['error']); ?>

            <?php endif; ?>

            <!-- Category Table -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (mysqli_num_rows($result) > 0): ?>

                            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($row['id']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['category_name']) ?>
                                    </td>

                                    <td>

                                        <!-- Edit -->
                                        <a href="edit-category.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">
                                            Edit
                                        </a>

                                        <!-- Delete -->
                                        <form action="delete-category.php"
                                              method="POST"
                                              style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this category?');">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= $row['id'] ?>">

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="3" class="text-center">
                                    No Categories Found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
