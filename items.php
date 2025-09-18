<?php 

include("includes/header.php");
include("functions/userfunctions.php");

if(isset($_GET['category']))
{

$category_name = $_GET['category'];
$category_data = getNameActive("categories",$category_name);
$category = mysqli_fetch_array($category_data);

if($category)
{
$cid = $category['id'];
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
            <?= $category['name']; ?></h6>
    </div>
</div>
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
               

                <h2><?= $category['name']; ?></h2>
                <hr>
                <div class="row">

                <?php

                    $items = getProdByCategory($cid);

                    if(mysqli_num_rows($items) > 0) 
                    {
                        foreach($items as $item)
                        {
                            ?>
                            <div class="col-md-3 mb-2">
                                <a href="item-view.php?item=<?= $item['name']; ?>">
                                    <div class="card shadow">
                                        <div class="card-body">
                                            <img src="uploads/<?= $item['image']; ?>" alt="Item Name" height="240px" class="w-100">
                                            <h5 class="text-center"><?= $item['name']; ?></h5> 
                                        </div>
                                    </div>
                        </a>
                            </div>
                            <?php
                        }
                    }
                    else
                    {
                        echo "No Items available";
                    }

                ?>

               

            </div>
        </div>
    </div>
</div>

<?php 
}
else
{
    echo "Something went wrong";
}
}
else
{
    echo "Something went wrong";
}
include("includes/footer.php"); ?>