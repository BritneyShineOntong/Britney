<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM student WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "UPDATE student
        SET name='$name', course='$course', email='$email'
        WHERE id=$id";

$conn->query($sql);

header("Location: index.php");
}
?>


    <h2>Edit Student</h2>

    <form method="POST">

        Name:
        <input type="text" name="name" value="<?php echo $row['name']; ?>">
        <br><br>

        Course:
        <input type="text" name="course" value="<?php echo $row['course']; ?>">
        <br><br>

        Email:
        <input type="email" name="email" value="<?php echo $row['email']; ?>">
        <br><br>

        <button type="submit" name="update">Update</button>

</form>