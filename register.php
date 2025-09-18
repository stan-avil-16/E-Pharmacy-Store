<?php 

session_start();

if(isset($_SESSION['auth']))
{
    $_SESSION['message'] = "You are already logged in.";
    header('Location: index.php');
    exit();
}

include("includes/header.php"); ?>
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <?php
                if (isset($_SESSION['message'])) { ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Hey!</strong> <?= $_SESSION['message'] ?>.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php
                unset($_SESSION['message']);
                }
                ?>
                <div class="card">
                    <div class="card-header">
                        <h5>Registration Form</h5>
                    </div>
                    <div class="card-body shadow">
                        <form action="functions/authcode.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter your name" id="name" autocomplete="off" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" placeholder="Enter your Phone number" id="phone" autocomplete="off" pattern="[789][0-9]{9}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email address</label>
                                <input type="email" class="form-control" name="email" placeholder="Enter your email" id="email" autocomplete="off" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Enter password" id="pass" autocomplete="off" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="cpassword" placeholder="Cofirm Password" id="conpass" autocomplete="off" required>
                            </div>                          
                        
                            <button type="submit" name="register_btn" class="btn btn-success"  required>Register</button>
                            <a href="login.php">Already have an account?</a>
                        </form>   
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php include("includes/footer.php"); ?>