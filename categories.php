<?php 

include("functions/userfunctions.php");
include("includes/header.php");

 ?>

 <div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">Home / Categories /</h6>
    </div>
</div>
<div class="py-2">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
               

                <h1>Shop By Categories</h1>
                <hr>
                <div class="row">

                <?php

                    $categories = getAllActive("categories");

                    if(mysqli_num_rows($categories) > 0) 
                    {
                        foreach($categories as $item)
                        {
                            ?>
                            <div class="col-md-3 mb-2">
                                <a href="items.php?category=<?= $item['name']; ?>">
                                    <div class="card shadow">
                                        <div class="card-body">
                                            <img src="uploads/<?= $item['image']; ?>" height="250px" alt="Category image" class="w-100">
                                            <h4 class="text-center"><?= $item['name']; ?></h4> 
                                        </div>
                                    </div>
                        </a>
                            </div>
                            <?php
                        }
                    }
                    else
                    {
                        echo "No Category available";
                    }

                ?>

               

            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>