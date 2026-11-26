<?php 
include 'header.php';
require 'db.php';

$id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD']== 'POST'){
    $full_name = $_POST['full_name'];
    $email= $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET full_name='$full_name', email='$email', phone='$phone', course='$course' WHERE id=$id";
    $conn->query($sql);

    header('Location: index.php?msg=updated');
    exit;

    

}

$result = $conn->query("SELECT * FROM students WHERE id = $id");
$student = $result->fetch_assoc();

?>


<div class="row mt-3 justify-content-center">
  <div class="col-lg-6">
    <h5>Edit student Record</h5>

    <form class="border p-3" method="post" action="edit.php?id=<?= $student['id'] ?>">
      <div class="mb-3">
        <div>
          <label for="full_name" class="form-label">Full Name</label>
          <input type="text" class="form-control" id="full_name" name="full_name" aria-describedby="nameHelp" value="<?= $student['full_name'] ?>">
        </div>

        <div>
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" value="<?= $student['email'] ?>">
        </div>

        <div>
          <label for="phone" class="form-label">Phone</label>
          <input type="number" class="form-control" id="phone" name="phone" aria-describedby="phoneHelp" value="<?= $student['phone'] ?>">
        </div>

        <div>
          <label for="course" class="form-label">Course</label>
          <select class="form-select" id="course" name="course" aria-label="Default select example">
            <option value="">Select Course</option>
            <option value="Computer science" <?= $student['course'] == 'Computer science' ? 'selected' : '' ?>>Computer science</option>
            <option value="Computer engineering" <?= $student['course'] == 'Computer engineering' ? 'selected' : '' ?>>Computer engineering</option>
            <option value="IT" <?= $student['course'] == 'IT' ? 'selected' : '' ?>>IT</option>
          </select>
        </div>

      </div>
      <a href="index.php" class="btn btn-secondary">cancel</a>
      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
</div>



<?php include 'footer.php';?>