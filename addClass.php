<?php
session_start();


if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
$message='';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    include 'connection.php';
    

   
    $tableNameT= mysqli_real_escape_string($conn, $_POST['className']);
    
    // check class  already exit
    $sql = "SELECT * FROM class_list WHERE class_name ='$tableNameT'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result)>0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['ClassID'] = $row['class_name_id'];
        $_SESSION['ClassName'] = $row['class_name'];
        $_SESSION['classExistMessage'] = 'class alredy exist';
        header('Location:addStudent.php');
        exit();
            
        }
   
   // CREATING NEW CLASS
   $sql ="CREATE TABLE $tableNameT(s_id int primary key auto_increment, 
   s_fname varchar(100) not null,
  s_sname varchar(100) not null,
  s_oname varchar(100) not null,
   s_gender varchar(15) not null,
   s_class varchar(20) not null,
   s_admission_session varchar(20) not null,
   s_exam_session varchar(20) not null,
   s_term varchar(20) not null
   
  ); ";
    if (mysqli_query($conn, $sql)) {
        
        $addToList="INSERT INTO  class_list(class_name)VALUES ('$tableNameT')";
        if (mysqli_query($conn, $addToList)) {
            echo "Class added successfully.";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
        echo 'unable to class';
    }


    ////////////////////////////////////////////
} else{
    $message='could not add class';
}  


/// the codes below displays the teachers list



?>

<?php
include 'connection.php';

$sql = "SELECT * FROM class_list";
$result = mysqli_query($conn, $sql);
?>



<table border="1">
<tr>
<th>CLASS ID</th>
<th>CLASS NAME</th>
<th>Actions</th>
</tr>
<?php while ($user = mysqli_fetch_assoc($result)): ?>
<tr>
<td><?= htmlspecialchars($user['class_name_id']) ?></td>
<td><?= htmlspecialchars($user['class_name']) ?></td>
<td>

<a href="updateClass.php?id=<?= $user['class_name_id'] ?>">Edit</a> |
<a href="deleteClass.php?id=<?= $user['class_name_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title> Add Class</title>
</head>
<body>
<h1>Add Class</h1>

<?php if (!empty($message)): ?>
<p style="color: red;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>
<form method="POST" action="addClass.php">
<label for="className"> Class Name:</label><br>
<input type="text" id="className" name="className" required><br><br>

<input type="submit" value='Add Class'>
</form>
</body>
</html>
