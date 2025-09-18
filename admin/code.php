<?php


include('../config/dbconfig.php');
include('../functions/myfunctions.php');


if(isset($_POST['add_category_btn']))
{
    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = isset($_POST['status']) ? '1':'0'; 
    $popular = isset($_POST['popular']) ? '1' : '0';

    $image = $_FILES['image']['name'];

    $path = "../uploads";

    $image_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time().'.'.$image_ext;

    $category_query = "INSERT INTO categories (name,description,status,popular,image) VALUES ('$name','$description','$status','$popular','$filename')";

    $category_query_run = mysqli_query($conn, $category_query);

    if($category_query_run)
    {
        move_uploaded_file($_FILES['image']['tmp_name'], $path.'/'.$filename);
        redirect("add-category.php", "Category added successfully");
    }
    else
    {
        redirect("add-category.php", "Something went wrong");
    }

}
else if(isset($_POST['update_category_btn']))
{
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = isset($_POST['status'])? '1':'0'; 
    $popular = isset($_POST['popular'])? '1' : '0';

    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if($new_image != "")
    {
        // $update_filename = $new_image;
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $update_filename = time().'.'.$image_ext;
    
    }
    else
    {
        $update_filename = $old_image;
    }
    
    $path = "../uploads";
    $update_query = "UPDATE categories SET name='$name',description='$description',status='$status',popular='$popular',image='$update_filename' WHERE id='$category_id' ";

    $update_query_run = mysqli_query($conn, $update_query);

    if($update_query_run)
    {
       if($_FILES['image']['name'] != "")
       {
        move_uploaded_file($_FILES['image']['tmp_name'], $path.'/'.$update_filename);
        if(file_exists("../uploads/".$old_image))
        {
            unlink("../uploads".$old_image);
        }
       }
       redirect("edit-category.php?id=$category_id", "Category updated successfully");
    }
    else
    {
        redirect("edit-category.php?id=$category_id", "Something went wrong");
    }
}
else if(isset($_POST['delete_category_btn']))
{
    $category_id = mysqli_real_escape_string($conn,$_POST['category_id']);

    $category_query = "SELECT * FROM categories WHERE id='$category_id'";
    $category_query_run = mysqli_query($conn, $category_query);
    $category_data = mysqli_fetch_array($category_query_run);
    $image = $category_data['image'];

    $delete_query = "DELETE FROM categories WHERE id='$category_id' ";
    $delete_query_run = mysqli_query($conn, $delete_query);

    if($delete_query_run)
    {
        if(file_exists("../uploads".$image))
        {
            unlink("../uploads".$image);
        }
        // redirect("category.php","Category deleted successfully");
        echo 200;
    }
    else
    {
        // redirect("category.php","Something went wrong");
        echo 500;
    }
}
if(isset($_POST['add_item_btn']))
{
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $batch_no = $_POST['batch_no'];
    $company = $_POST['company'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];
    $expiry_date = date('Y-m-d', strtotime($_POST['exp_date']));
    $status = isset($_POST['status']) ? '1':'0'; 
    $popular = isset($_POST['popular']) ? '1' : '0';

    $image = $_FILES['image']['name'];

    $path = "../uploads";

    $image_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time().'.'.$image_ext;

    $items_query = "INSERT INTO items (category_id,name,batch_no,company,price,quantity,description,exp_date,status,popular,image) VALUES ('$category_id','$name','$batch_no','$company','$price','$quantity','$description','$expiry_date','$status','$popular','$filename')";

    $items_query_run = mysqli_query($conn, $items_query);

    if($items_query_run)
    {
        move_uploaded_file($_FILES['image']['tmp_name'], $path.'/'.$filename);
        redirect("add-items.php", "Item added successfully");
    }
    else
    {
        redirect("add-items.php", "Something went wrong");
    }

}
else if(isset($_POST['update_items_btn']))
{
    $item_id=$_POST['item_id'];
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $batch_no = $_POST['batch_no'];
    $company = $_POST['company'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];
    $expiry_date = date('Y-m-d', strtotime($_POST['exp_date']));
    $status = isset($_POST['status']) ? '1':'0'; 
    $popular = isset($_POST['popular']) ? '1' : '0';

    $path = "../uploads";


    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if($new_image != "")
    {
        // $update_filename = $new_image;
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $update_filename = time().'.'.$image_ext;
    
    }
    else
    {
        $update_filename = $old_image;
    }
    
   $update_item_query = "UPDATE items SET category_id='$category_id',name='$name',batch_no='$batch_no',company='$company',
   price='$price',quantity='$quantity',description='$description',exp_date='$expiry_date',status='$status',
   popular='$popular',image='$update_filename' WHERE id='$item_id' ";
    
    $update_item_query_run = mysqli_query($conn, $update_item_query);

    if( $update_item_query_run)
    {
        if($_FILES['image']['name'] != "")
       {
        move_uploaded_file($_FILES['image']['tmp_name'], $path.'/'.$update_filename);
        if(file_exists("../uploads/".$old_image))
        {
            unlink("../uploads/".$old_image);
        }
       }
       redirect("edit-items.php?id=$item_id", "Item updated successfully");
    }
    else
    {
        redirect("edit-items.php?id=$item_id", "Something went wrong");
    }
}
else if(isset($_POST['delete_item_btn']))
{
    $item_id = mysqli_real_escape_string($conn,$_POST['item_id']);

    $item_query = "SELECT * FROM items WHERE id='$item_id'";
    $item_query_run = mysqli_query($conn, $item_query);
    $item_data = mysqli_fetch_array($item_query_run);
    $image = $item_data['image'];

    $delete_query = "DELETE FROM items WHERE id='$item_id' ";
    $delete_query_run = mysqli_query($conn, $delete_query);

    if($delete_query_run)
    {
        if(file_exists("../uploads".$image))
        {
            unlink("../uploads".$image);
        }
       // redirect("items.php","Item deleted successfully");
        echo 200;
    }
    else
    {
      //  redirect("items.php","Something went wrong");
      echo 500;
    }

}
else
{
    header('Location: ../index.php');
}

?>