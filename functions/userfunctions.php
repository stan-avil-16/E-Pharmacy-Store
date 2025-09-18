<?php 
session_start();
include('config/dbconfig.php');

function getAllActive($table)
{
    global $conn;
    $query = "SELECT * FROM $table WHERE status='0' ";
    return $query_run = mysqli_query($conn, $query);
}
function getNameActive($table, $name)
{
    global $conn;
    $query = "SELECT * FROM $table WHERE name='$name' AND status='0' LIMIT 1";
    return $query_run = mysqli_query($conn, $query);
}
function getProdByCategory($category_id)
{
    global $conn;
    $query = "SELECT * FROM items WHERE category_id='$category_id' AND status='0' ";
    return $query_run = mysqli_query($conn, $query);
}
function getIDActive($table, $id)
{
    global $conn;
    $query = "SELECT * FROM $table WHERE id='$id' AND status='0' ";
    return $query_run = mysqli_query($conn, $query);
}

function getCartItems()
{
    global $conn;
    $userId =  $_SESSION['auth_user']['user_id'];
    $query = "SELECT c.id as cid, c.item_id, c.item_qty, i.id as iid, i.name, i.image, i.price
     FROM carts c, items i WHERE c.item_id = i.id AND c.user_id ='$userId' ORDER BY c.id DESC";
    return $query_run = mysqli_query($conn, $query);
}

function redirect($url, $message)
{
    $_SESSION['message'] = $message;    
    header('Location: '.$url);
    exit();
}

?>