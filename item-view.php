<?php

include("includes/header.php");
include("functions/userfunctions.php");

if (isset($_GET['item'])) {
    $item_name = $_GET['item'];
    $item_data = getNameActive("items", $item_name);
    $item = mysqli_fetch_array($item_data);


    if ($item) {
?>
        <div class="py-3 bg-primary">
            <div class="container">
                <h6 class="text-white">
                    <a style="text-decoration:none " class="text-white" href="categories.php">
                        Home /
                    </a>
                    <a style="text-decoration:none" class="text-white" href="categories.php">
                        Categories /
                    </a>
                    <?= $item['name']; ?>
                </h6>
            </div>
        </div>
        <div class="bg-light py-4">
            <div class="container item_data mt-3">
                <div class="row">
                    <div class="col-md-4">
                        <div class="shadow">
                            <img src="uploads/<?= $item['image']; ?>" alt="Product Image" class="w-100">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4 class="fw-bold"><?= $item['name']; ?></h4>
                        <hr>
                        <h6>Item Description :</h6>
                        <p><?= $item['description']; ?></p>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-success fw-bold">Rs <?= $item['price']; ?></h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group mb-3" style="width:120px">
                                    <button class="input-group-text decrement-btn">-</button>
                                    <input type="text" class="form-control text-center input-qty bg-white" value="1" disabled>
                                    <button class="input-group-text increment-btn">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <button class="btn btn-primary px-4 addToCart-btn" value="<?= $item['id']; ?>"><i class="fa fa-shopping-cart me-2"></i>Add to cart</button>
                            </div>
                            
                        </div>
                    </div>

                </div>
            </div>
        </div>

<?php
    } else {
        echo "Item not found";
    }
} else {
    echo "Something went wrong";
}
include("includes/footer.php"); ?>