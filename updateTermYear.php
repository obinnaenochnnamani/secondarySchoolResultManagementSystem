<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}


?>

<?php

include 'connection.php';
if(isset($_POST['updateTermSession'])){
    echo "im there";
    $currentYear=mysqli_real_escape_string($conn, $_POST['session']);
    $currentTerm=mysqli_real_escape_string($conn, $_POST['term']);
    echo "$currentYear";
    echo "$currentTerm";

    $updateNow="UPDATE teacherstable SET current_term='$currentTerm', current_year='$currentYear'";
    $res=mysqli_query($conn, $updateNow);

    if($res){
        $updateAdmin="UPDATE staff SET current_term='$currentTerm', current_year='$currentYear'";
    $res=mysqli_query($conn, $updateAdmin);
            if($res){
                        
                $updateAdmin="UPDATE student_table SET s_exam_session='$currentYear', s_term='$currentTerm'";
                $res=mysqli_query($conn, $updateAdmin);

                if($res){
        
                    $updateAdmin="UPDATE add_class_table SET current_term='$currentTerm', current_year='$currentYear'";
                    $res=mysqli_query($conn, $updateAdmin);
                    if($res){
                        $updateAdmin="UPDATE add_subject_table SET current_term='$currentTerm', current_year='$currentYear'";
                    $res=mysqli_query($conn, $updateAdmin);

                        if($res){
                            echo "all update went successfuly"; 
                        }else{
                            echo "could not update cl";  
                        }


                    }else{
                        echo "could not update class";  
                    }

                }else{
                    echo "could not update student";  
                }

            }else{
                echo "could not update admin";
            }

    }else{
        echo "could not update teacher";
    }


}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update</title>
</head>
<body>
    <h2>update</h2>

    <form action="" method="post">
        <input type="text" name="session" required>
        <select name="term" id="term" require>
            <option value="">--select term--</option>
            <option value="first">First Term</option>
            <option value="second">Second Term</option>
            <option value="third">Third Term</option>
        </select>
        <button type="submit" name="updateTermSession">update</button>
    </form>
    <h2>Current Session and Term</h2>
        <table border="1">
            <tr>
                <th>term</th>
                <th>session </th>
            </tr>
            <?php
            $pickSessionTerm="SELECT *FROM staff ";
            $res=mysqli_query($conn,$pickSessionTerm);
            if(mysqli_num_rows($res)>0){

                while($row=mysqli_fetch_assoc($res)){
                    ?>
                    <tr>
                        <td><?Php echo $row['current_term'];?></td>
                        <td><?Php echo $row['current_year'];?></td>
                    </tr>
                    <?php
                }
            }

            ?>
        </table>
</body>
</html>