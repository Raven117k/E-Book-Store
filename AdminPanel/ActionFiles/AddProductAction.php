<?php
require('Connection.php');

if (isset($_POST["ADDPRO"])) {

    $bookname = $_POST["productname"];
    $bookimage = $_FILES["productimage"];
    $bookdesc = $_POST["productdesc"];
    $bookprice = $_POST["productprice"];
    $bookcat = $_POST["procat"];
    $bookauthor = $_POST["bookauthor"];
    $bookpublisher = $_POST["bookpublisher"];


    

    $Product_imageName =  $bookimage["name"];
    $Product_image_Explode = explode('.', $Product_imageName);
    $Product_image_Extension =strtolower($Product_image_Explode[1]);
    $Product_imageAddress_A =  $bookimage["tmp_name"];
    $Product_imageAddress_B = "images/ProImages/" . $Product_imageName;


    // File type validation
    if (in_array($Product_image_Extension, ['jpg', 'jpeg', 'png'])) {
        
        // Ensure directory exists
        if (!is_dir('images/ProImages/')) {
            mkdir('images/ProImages/', 0755, true);
        }

        // Move the uploaded file
        if (move_uploaded_file($Product_imageAddress_A, $Product_imageAddress_B)) {

            // Prepare SQL statement
            $myqueryy = "INSERT INTO `bookdetails`( `book_name`,`book_image`,`bookprice`,`bookdesc`,`book_category`,`bookauthor`, `bookpublisher`) VALUES ('$bookname','$Product_imageAddress_B','$bookprice','$bookdesc','$bookcat','$bookauthor','$bookpublisher');";
            $stmt = mysqli_query($connectionString ,$myqueryy);
          
          
            header('location:../ProductList.php');
          
          

           

        } else {
            echo "Failed to move uploaded file.";
        }

    } else {
        echo "File format is not supported.";
    }
}

?>
