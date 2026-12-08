<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$error = "";

// Get Category ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: categories.php");
    exit();
}

// Fetch Existing Category
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM categories WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);

if (!$category) {
    $_SESSION['error'] = "Category not found.";
    header("Location: categories.php");
    exit();
}

// Update Category
if (isset($_POST['update'])) {

    $category_name = trim($_POST['category_name']);

    if (empty($category_name)) {

        $error = "Category name is required.";

    } else {

        // Check Duplicate
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM categories
             WHERE category_name = ? AND id != ?"
        );

        mysqli_stmt_bind_param($check, "si", $category_name, $id);
        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "This category already exists.";

        } else {

            // Update Query
            $update = mysqli_prepare(
                $conn,
                "UPDATE categories
                 SET category_name = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param($update, "si", $category_name, $id);

            if (mysqli_stmt_execute($update)) {

                $_SESSION['success'] = "Category updated successfully.";

                header("Location: categories.php");
                exit();

            } else {

                $error = "Failed to update category.";

            }

        }

    }

}

include("../includes/header.php");

?>

<div class="container-fluid">

    <div class="row">

        <div class="col-md-2 p-0">
            <?php include("../includes/admin-sidebar.php"); ?>
        </div>

        <div class="col-md-10 p-4">

            <h3 class="mb-4">Edit Category</h3>

            <?php if (!empty($error)) { ?>

                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php } ?>

            <div class="card shadow-sm">

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Category Name
                            </label>

                            <input
                                type="text"
                                name="category_name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($_POST['category_name'] ?? $category['category_name']); ?>"
                                required>

                        </div>

                        <button
                            type="submit"
                            name="update"
                            class="btn btn-primary">
                            Update Category
                        </button>

                        <a href="categories.php" class="btn btn-secondary">
                            Back
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>