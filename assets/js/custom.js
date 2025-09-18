$(document).ready(function () {
  
  $(document).on("click", ".increment-btn", function (e) {
    e.preventDefault();

    var qty = $(this).closest(".item_data").find(".input-qty").val();

    var value = parseInt(qty, 10);
    value = isNaN(value) ? 0 : value;
    if (value < 10) {
      value++;
      $(this).closest(".item_data").find(".input-qty").val(value);
    }
  });

  $(document).on("click", ".decrement-btn", function (e) {
    e.preventDefault();

    var qty = $(this).closest(".item_data").find(".input-qty").val();

    var value = parseInt(qty, 10);
    value = isNaN(value) ? 0 : value;
    if (value > 1) {
      value--;
      $(this).closest(".item_data").find(".input-qty").val(value);
    }
  });

  $(document).on("click", ".addToCart-btn", function (e) {
    e.preventDefault();

    var qty = $(this).closest(".item_data").find(".input-qty").val();
    var item_id = $(this).val();

    $.ajax({
      method: "POST",
      url: "functions/handlecart.php",
      data: {
        item_id: item_id,
        item_qty: qty,
        scope: "add",
      },
      success: function (response) {
        if (response == 201) {
          alertify.success("Item added to cart");
        }
        if (response == "existing") {
          alertify.success("Item already in cart");
        } else if (response == 401) {
          alertify.success("Login to continue");
        } else if (response == 500) {
          alertify.success("Something went wrong");
        }
      },
    });
  });

  $(document).on("click", ".updateQty", function () {
    var qty = $(this).closest(".item_data").find(".input-qty").val();
    var item_id = $(this).closest(".item_data").find(".itemId").val();

    $.ajax({
      method: "POST",
      url: "functions/handlecart.php",
      data: {
        item_id: item_id,
        item_qty: qty,
        scope: "update",
      },
      success: function (response) {
        // alert(response);
      },
    });
  });

  $(document).on("click", ".deleteItem", function () {
    var cart_id = $(this).val();
    // alert(cart_id);
    $.ajax({
      method: "POST",
      url: "functions/handlecart.php",
      data: {
        cart_id: cart_id,
        scope: "delete",
      },
      success: function (response) {
        if (response == 200) {
          alertify.success("Item deleted from cart");
          $("#mycart").load(location.href + " #mycart");
        } else {
          alertify.success(response);
        }
        // alert(response);
      },
    });
  });
});
