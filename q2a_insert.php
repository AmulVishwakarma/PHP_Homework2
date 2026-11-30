<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employees</title>
</head>
<body>
    <form action="" method="POST">
        Name:
        <input type="text" name="name"><br>
        Job Title:
        <input type="text" name="job_title"><br>
        Salary:
        <input type="text" name="salary"><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php
include 'q1_db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name'];
    $job_title = $_POST['job_title'];
    $salary = $_POST['salary'];

    $sql = $conn->prepare('insert into employees(name,position,salary) values (?,?,?)');
    $sql->bind_param('ssd', $name, $job_title, $salary);
    if($sql->execute()){
        echo "Data Inserted";
    } else{
        echo "Data Not Inserted";
    }
}
?>