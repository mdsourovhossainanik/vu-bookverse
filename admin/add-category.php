<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$error = "";

if (isset($_POST['save'])) {

    $category_name = trim($_POST['category_name']);

    if (empty($category_name)) {

        $error = "Category name is required.";

    } else {

        // Check Duplicate Category
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM categories WHERE category_name = ?"
        );

        mysqli_stmt_bind_param($check, "s", $category_name);
        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "This category already exists.";

        } else {

            // Insert Category
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO categories (category_name) VALUES (?)"
            );

            mysqli_stmt_bind_param($stmt, "s", $category_name);

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION['success'] = "Category added successfully.";

                header("Location: categories.php");
                exit();

            } else {

                $error = "Failed to add category.";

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

            <h3 class="mb-4">Add New Category</h3>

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
                                placeholder="Enter category name"
                                value="<?php echo htmlspecialchars($_POST['category_name'] ?? ''); ?>"
                                required>

                        </div>

                        <button
                            type="submit"
                            name="save"
                            class="btn btn-primary">
                            Save Category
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