<?php
include('../middleware/adminMiddleware.php');
include('includes/header.php');


?>


<div class="container">
    <div class="row">
        <div class="col-md-10">
            <?php
            if(isset($_GET['id']))
            {
                $id = $_GET['id'];
                $category = getByID("categories", $id);
                
                if(mysqli_num_rows($category) > 0)
                {
                    $data = mysqli_fetch_array($category);
                    ?>
                    <div class="card">
                <div class="card-header">
                    <h3>Edit Category</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="code.php" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-10">
                                <input type="hidden" name="category_id" value="<?= $data['id'] ?>">
                                <label for="">Name</label>
                                <input type="text" class="form-control" name="name" value="<?= $data['name'] ?>" placeholder="Category Name">
                            </div>
                            <div class="col-md-10 my-2">
                                <label>Description</label>
                                <textarea rows="3" class="form-control" name="description" placeholder="Category Description"><?= $data['description'] ?></textarea>
                            </div>
                            <div class="col-md-10 my-2">
                                <label for="">Upload Image</label>
                                <input type="file" class="form-control" name="image">
                                <label for="">Current Image</label>
                                <input type="hidden" name="old_image" value="<?= $data['image'] ?>">
                                <img src="../uploads/<?= $data['image'] ?>" height="50px" width="50px" alt="">
                            </div>
                            <div class="col-md-5 my-2">
                                <label for="">Status</label>
                                <input type="checkbox" <?= $data['status'] ? "checked":"" ?> name="status">
                            </div>
                            <!--
                            <div class="col-md-5 my-2">
                                <label for="">Popular</label>
                                <input type="checkbox" <?= $data['popular'] ? "checked":"" ?> name="popular">
                            </div>
                            -->
                            <div class="col-md-10 my-2">
                                <button type="submit" class="btn btn-primary" name="update_category_btn">Update</button>
                            </div>
                            
                        </div>
                    </form>
                </div>

            </div>
            </div>
            <?php
                }
                else
                {
                    echo "Category not found";
                }
            }  
            else
            {
                echo "C_ID is missing from url.";
            }
            ?>
            

<?php include('includes/footer.php'); ?>