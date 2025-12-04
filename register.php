<!DOCTYPE html>
<html>
<head>
  <title>Registrasi Mahasiswa</title>
</head>
<body>
  <h1>Form Registrasi Mahasiswa</h1>

  <form method="post" action="">
    <label>Nama:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Usia:</label><br>
    <input type="number" name="age" required><br><br>

    <label>Jurusan:</label><br>
    <input type="text" name="major" required><br><br>

    <input type="submit" value="Daftar">
  </form>

  <hr>

  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

      
      $student = [
        "name" => htmlspecialchars($_POST["name"]),
        "age" => $_POST["age"],
        "major" => htmlspecialchars($_POST["major"])
      ];

      
      echo "<h3>Pendaftaran Berhasil!</h3>";
      echo "<p>Nama: {$student['name']}</p>";
      echo "<p>Usia: {$student['age']}</p>";
      echo "<p>Jurusan: {$student['major']}</p>";
    }
  ?>
</body>
</html>