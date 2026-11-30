<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Employees</title>
</head>
<body>
    <form action="" method="POST">
        ID:
        <input type="text" name="id"> <br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php
include 'q1_db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id = $_POST['id'];

    $sql = $conn->prepare('delete from employees where id = ?');
    $sql->bind_param('i',$id);
    if($sql->execute()){
        echo "Data Deleted";
    } else{
        echo "Data Not Deleted";
    }
}
?>