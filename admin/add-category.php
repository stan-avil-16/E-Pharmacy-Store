<?php
include('../middleware/adminMiddleware.php');
include('includes/header.php');

?>


<div class="container">
    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h3>Add Category</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="code.php" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-10">
                                <label for="">Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Category Name">
                            </div>
                            <div class="col-md-10 my-2">
                                <label>Description</label>
                                <textarea rows="3" class="form-control" name="description" placeholder="Category Description"></textarea>
                            </div>
                            <div class="col-md-10 my-2">
                                <label for="">Upload Image</label>
                                <input type="file" class="form-control" name="image">
                            </div>
                            <div class="col-md-5 my-2">
                                <label for="">Status</label>
                                <input type="checkbox" name="status">
                            </div>
                            <!--
                            <div class="col-md-5 my-2">
                                <label for="">Popular</label>
                                <input type="checkbox" name="popular">
                            </div>
                            --->
                            <div class="col-md-10 my-2">
                                <button type="submit" class="btn btn-primary" name="add_category_btn">Save</button>
                            </div>
                            
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>


<?php include('includes/footer.php'); ?>