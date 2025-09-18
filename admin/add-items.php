<?php
include('../middleware/adminMiddleware.php');
include('includes/header.php');

?>

<div class="container">
    <div class="row">
        
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h3>Add Items</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="code.php" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-10">
                                <label for="">Select Catgory</label>
                                <select name="category_id" class="form-select">
                                <option selected>Select Category</option>
                                    <?php
                                        $categories = getAll("categories");

                                        if(mysqli_num_rows($categories) > 0)
                                        {
                                            foreach($categories as $item)
                                            {
                                            ?>
                                                <option value="<?php echo $item["id"]; ?>"><?php echo $item["name"]; ?></option>
                                            <?php
                                            }
                                        }
                                        else
                                        {
                                            echo "No category available";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-10">
                                <label for="">Name</label>
                                <input type="text" required class="form-control" name="name" placeholder="Enter Item Name">
                            </div>
                            <!--
                            <div class="col-md-10">
                                <label for="">Batch Number</label>
                                <input type="number" class="form-control" name="batch_no" placeholder="Enter batch number">
                            </div>
                            -->
                            <div class="col-md-10">
                                <label for="">Company</label>
                                <input type="text" required class="form-control" name="company" placeholder="Enter Company  Name">
                            </div>
                            <div class="col-md-10">
                                <label for="">Price</label>
                                <input type="number" required class="form-control" name="price" placeholder="Enter Price">
                            </div>
                            <div class="col-md-10">
                                <label for="">Quantity</label>
                                <input type="number" required class="form-control" name="quantity" placeholder="Enter Quantity">
                            </div>
                            <div class="col-md-10 my-2">
                                <label>Description</label>
                                <textarea rows="3" required class="form-control" name="description" placeholder="Enter item description"></textarea>
                            </div>
                            <div class="col-md-10 my-2">
                                <label>Expiry Date</label>
                                <input type="date"  class="form-control" name="exp_date" placeholder="Enter expiry date">
                            </div>
                            <div class="col-md-10 my-2">
                                <label for="">Upload Image</label>
                                <input type="file" required class="form-control" name="image">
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
                                    -->
                            <div class="col-md-10 my-2">
                                <button type="submit" class="btn btn-primary" name="add_item_btn">Save</button>
                            </div>
                            
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>


<?php include('includes/footer.php'); ?>