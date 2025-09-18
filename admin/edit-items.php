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
                $items = getByID("items",$id);

                if(mysqli_num_rows($items) > 0)
                {
                    $data = mysqli_fetch_array($items);
                    ?>
                    <div class="card">
                        <div class="card-header">
                            <h3>Edit Items
                                <a href="items.php" class="btn btn-primary float-end">Back</a>
                            </h3>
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
                                                        <option value="<?php echo $item["id"]; ?>" <?= $data['category_id'] == $item['id']?'selected':'' ?> ><?php echo $item["name"]; ?></option>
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
                                    <input type="hidden" name="item_id" value="<?= $data['id']; ?>">
                                    <div class="col-md-10">
                                        <label for="">Name</label>
                                        <input type="text" required value="<?= $data['name']; ?>" class="form-control" name="name" placeholder="Enter Item Name">
                                    </div>
                                    <!--
                                    <div class="col-md-10">
                                        <label for="">Batch Number</label>
                                        <input type="number" value="<?= $data['batch_no']; ?>" class="form-control" name="batch_no" placeholder="Enter batch number">
                                    </div>
                                    -->
                                    <div class="col-md-10">
                                        <label for="">Company</label>
                                        <input type="text" value="<?= $data['company']; ?>" required class="form-control" name="company" placeholder="Enter Company  Name">
                                    </div>
                                    <div class="col-md-10">
                                        <label for="">Price</label>
                                        <input type="number" value="<?= $data['price']; ?>" required class="form-control" name="price" placeholder="Enter Price">
                                    </div>
                                    <div class="col-md-10">
                                        <label for="">Quantity</label>
                                        <input type="number" value="<?= $data['quantity']; ?>" required class="form-control" name="quantity" placeholder="Enter Quantity">
                                    </div>
                                    <div class="col-md-10 my-2">
                                        <label>Description</label>
                                        <textarea rows="3" required class="form-control" name="description" placeholder="Enter item description"><?= $data['description']; ?>"</textarea>
                                    </div>
                                    <div class="col-md-10 my-2">
                                        <label>Expiry Date</label>
                                        <input type="date" value="<?= $data['exp_date']; ?>"  class="form-control" name="exp_date" placeholder="Enter expiry date">
                                    </div>
                                    <div class="col-md-10 my-2">
                                        <label for="">Upload Image</label>
                                        <input type="hidden" name="old_image" value="<?= $data['image']; ?>">
                                        <input type="file" class="form-control" name="image">
                                        <label class="mb-0">Current Image</label>
                                        <img src="../uploads/<?= $data['image']; ?>" alt="Product Image" height="50px" width="50px">
                                    </div>
                                    <div class="col-md-5 my-2">
                                        <label for="">Status</label>
                                        <input type="checkbox" name="status" <?= $data['status'] == '0'?'':'checked' ?>>
                                    </div>
                                    <!--
                                    <div class="col-md-5 my-2">
                                        <label for="">Popular</label>
                                        <input type="checkbox" name="popular" <?= $data['popular'] == '0'?'':'checked' ?>>
                                    </div>
                                            -->
                                    <div class="col-md-10 my-2">
                                        <button type="submit" class="btn btn-primary" name="update_items_btn">Update</button>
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
                echo "Item no found.";
            }
        }
            else
            {
                echo "ID missing from url";
            } 
        ?>
    </div>

</div>


<?php include('includes/footer.php'); ?>