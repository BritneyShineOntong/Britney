 <?php
include 'db.php';

if(isset($_POST['submit'])){

$name = $_POST['name'];
$course = $_POST['course'];
$email = $_POST['email'];

$sql = "INSERT INTO student (name, course, email)
        VALUES ('$name','$course','$email')";

$conn->query($sql);

header("Location: index.php");
}
?>


    <h2>Add Student</h2>

    <form method="POST">

        Name:
        <input type="text" name="name" required>
        <br><br>

        Course:
        <input type="text" name="course" required>
        <br><br>

        Email:
        <input type="email" name="email" required>
        <br><br>


        <button type="submit" name="submit">Save</button>

</form>  