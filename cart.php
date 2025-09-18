<?php

include("functions/userfunctions.php");
include("includes/header.php");
include("authenticate.php")

?>

<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a href="index.php" class="text-white">
                Home /
            </a>
            <a href="cart.php" class="text-white">
                Cart /
            </a>
        </h6>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="card card-body shadow">

            <div class="row">
                <div class="col-md-12">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <h6>Items</h6>
                        </div>
                        <div class="col-md-3">
                            <h6>Price</h6>
                        </div>
                        <div class="col-md-2">
                            <h6>Quantity</h6>
                        </div>
                        <div class="col-md-2">
                            <h6>Remove</h6>
                        </div>
                    </div>
                    <div id="mycart">


                        <?php
                        $items = getCartItems();

                        foreach ($items as $citem) {
                        ?>
                            <div class="card item_data shadow-sm mb-2">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="uploads/<?= $citem['image'] ?>" alt="Image" width="80px" height="80px">
                                    </div>
                                    <div class="col-md-3">
                                        <h6><?= $citem['name'] ?></h6>
                                    </div>
                                    <div class="col-md-3">
                                        <h6>Rs.<?= $citem['price'] ?></h6>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="hidden" class="itemId" value="<?= $citem['item_id'] ?>">
                                        <div class="input-group mb-3" style="width:120px">
                                            <button class="input-group-text decrement-btn updateQty">-</button>
                                            <input type="text" class="form-control text-center input-qty bg-white" value="<?= $citem['item_qty'] ?>" disabled>
                                            <button class="input-group-text increment-btn updateQty">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-danger btn-sm deleteItem" value="<?= $citem['cid'] ?>">
                                            <i class="fa fa-trash me-2"></i>Remove</button>
                                    </div>
                                </div>
                            </div>
                        <?php

                        }
                        ?>

                    </div>
                    <center>
                    <button type="submit" name="order_btn" class="btn btn-success">Proceed to Order</button>
                    </center>
                </div>
            </div>
        </div>
    </div>
    <?php include("includes/footer.php"); ?>