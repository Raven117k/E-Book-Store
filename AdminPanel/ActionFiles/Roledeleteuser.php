<?php

require('Connection.php');

$delete_user = $_GET["roleId"];

$delteQuery = "DELETE FROM user_role WHERE role_id = $delete_user ";

$result = mysqli_query($connectionString, $delteQuery);

header('location:../RoleList.php');


?>