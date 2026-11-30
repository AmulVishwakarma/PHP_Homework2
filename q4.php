<?php
$conn = new mysqli('localhost','root','','emp_db');
if(! $conn){
echo'Database not connected';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>
    <form action="" method="POST">
        Full Name:
        <input type="text" name="name"><br>
        Email:
        <input type="text" name="email"><br>
        Password:
        <input type="password" name="pass" id=""><br>
        Confirm Password:
        <input type="password" name="cpass" id=""><br>
        Job Title:
        <input type="text" name="job_title"> <br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];
    $job_title = $_POST['job_title'];

    if(empty($name) || empty($email) || empty($pass) || empty($cpass) || empty($job_title)){
        echo '<script>alert("Fields cannot be empty")</script>';
    } 
    elseif($pass!=$cpass){
        echo '<script>alert("Passwords do not match")</script>';
    }
    elseif(! filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo '<script>alert("Invalid email format")</script>';
    }
    else{
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $sql = $conn->prepare('insert into emp(name,email,password,job_title) values (?,?,?,?)');
        $sql->bind_param('ssss', $name, $email, $hashed, $job_title);
        if($sql->execute()){
            echo '<script>alert("Registration Successful")</script>';
        } else{
            echo '<script>alert("Error: Registration Not Successful")</script>';
        }
    }


}
?>