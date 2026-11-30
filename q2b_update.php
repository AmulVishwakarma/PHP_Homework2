<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employees</title>
</head>
<body>
    <form action="" method="POST">
        ID:
        <input type="text" name="id"><br>
        Salary:
        <input type="text" name="salary"><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php
include 'q1_db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id = $_POST['id'];
    $salary = $_POST['salary'];

    $sql = $conn->prepare('update employees set salary = ? where id = ?');
    $sql->bind_param('di', $salary, $id);
    if($sql->execute()){
        echo "Data Updated";    
    } else{
        echo "Data Not Updated";
    }
}
?>