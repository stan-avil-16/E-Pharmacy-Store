$(document).ready(function () {
  
    $(document).on('click','.delete_item_btn', function (e) {
        e.preventDefault();

        var id = $(this).val();
        // alert(id);

        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    type: "POST",
                    url: "code.php",
                    data: {
                        'item_id': id,
                        'delete_item_btn': true
                    },
                    success: function (response) {
                        
                        if(response == 200)
                        {
                            swal("Success!", "Item deleted successfully!", "success");
                            $("#items_table").load(location.href + " #items_table");
                        }
                        else if(response == 500)
                        {
                            swal("Error!", "Something went wrong!", "error");
                        }
                    }
              });
          
            }
          });
    });

    $(document).on('click','.delete_category_btn', function (e) {
        e.preventDefault();

        var id = $(this).val();
        // alert(id);

        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    type: "POST",
                    url: "code.php",
                    data: {
                        'category_id': id,
                        'delete_category_btn': true
                    },
                    success: function (response) {
                        
                        if(response == 200)
                        {
                            swal("Success!", "Category deleted successfully!", "success");
                            $("#category_table").load(location.href + " #category_table");
                        }
                        else if(response == 500)
                        {
                            swal("Error!", "Something went wrong!", "error");
                        }
                    }
              });
          
            }
          });
    });
});