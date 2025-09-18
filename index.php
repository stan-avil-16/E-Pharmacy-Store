<?php
session_start();

include("includes/header.php");
include("includes/slider.php");

?>

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <?php
                if (isset($_SESSION['message'])) { ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Hey!</strong> <?= $_SESSION['message'] ?>.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php
                    unset($_SESSION['message']);
                } ?>

                
                    
                    <div class="col-md-6">
                    <form action="prescription.php" method="post" enctype="multipart/form-data">
                    <h1><b>Order Medicine Through Prescription</b></h1>
                        <div class="card shadow">
                        <input type="file" name="prescription" id="prescription">
                        <input type="submit" class="btn btn-success" value="Upload Prescription" name="submit">
                        </div>
                    </form>
                    </div>
            </div>
            </div>
            </div>
                </div>
            </div>
        </div>

        <?php include("includes/footer.php"); ?>
</html>