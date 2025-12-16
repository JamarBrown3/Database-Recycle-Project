<!DOCTYPE html>
<html>
<head>
    <meta name="author" content="Jamar Brown">
    <meta name="Description" content="Update recycling record">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>EcoRecycle Solutions - Update Record</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<!-- Navbar (sit on top) -->
<div class="w3-top">
  <div class="w3-bar w3-white w3-card" id="myNavbar">
    <a href="index.html" class="w3-bar-item w3-button w3-wide">ECO RECYCLE</a>
    <!-- Right-sided navbar links -->
    <div class="w3-right w3-hide-small">
      <a href="index.html#about" class="w3-bar-item w3-button">ABOUT</a>
      <a href="index.html#services" class="w3-bar-item w3-button"><i class="fa fa-recycle"></i> SERVICES</a>
      <a href="index.html#impact" class="w3-bar-item w3-button"><i class="fa fa-chart-line"></i> IMPACT</a>
      <a href="index.html#contact" class="w3-bar-item w3-button"><i class="fa fa-envelope"></i> CONTACT</a>
    </div>
    <!-- Hide right-floated links on small screens and replace them with a menu icon -->
    <a href="javascript:void(0)" class="w3-bar-item w3-button w3-right w3-hide-large w3-hide-medium" onclick="w3_open()">
      <i class="fa fa-bars"></i>
    </a>
  </div>
</div>

<!-- Sidebar on small screens when clicking the menu icon -->
<nav class="w3-sidebar w3-bar-block w3-black w3-card w3-animate-left w3-hide-medium w3-hide-large" style="display:none" id="mySidebar">
  <a href="javascript:void(0)" onclick="w3_close()" class="w3-bar-item w3-button w3-large w3-padding-16">Close ×</a>
  <a href="index.html#about" onclick="w3_close()" class="w3-bar-item w3-button">ABOUT</a>
  <a href="index.html#services" onclick="w3_close()" class="w3-bar-item w3-button">SERVICES</a>
  <a href="index.html#impact" onclick="w3_close()" class="w3-bar-item w3-button">IMPACT</a>
  <a href="index.html#contact" onclick="w3_close()" class="w3-bar-item w3-button">CONTACT</a>
</nav>

<div style="margin-top:100px;"></div>

<div class="container">
    <nav class="navbar">
        <ul class="nav--list" id="navbar">
            
        </ul>
    </nav>
</div>

<!-- Main Content -->
<div class="w3-container" style="padding:64px 16px">
    <h2 class="text_aligned">Update Recycling Record</h2>
    
    <?php
    $servername = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "Recycle";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    // Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $person_id = $_POST["person_id"];
        $person_name = $_POST["person_name"];
        $material_name = $_POST["material_name"];
        $total_recycled = $_POST["total_recycled"];

        // Check if person exists
        $sql = "SELECT person_id FROM Person WHERE person_id = '$person_id'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          // Update person table
          $sql1 = "UPDATE Person SET name = '$person_name' WHERE person_id = '$person_id'";
          $result1 = $conn->query($sql1);
          
          // Update recycling record table - date updates automatically
          $sql2 = "UPDATE Recycling_Record 
                   SET material_id = (SELECT material_id FROM Materials WHERE material_name = '$material_name'), 
                       total_recycled = '$total_recycled'
                   WHERE person_id = '$person_id'";
          $result2 = $conn->query($sql2);
          
          echo "<p class='text_aligned' style='color: green;'>Record updated successfully</p>"; 
        } else {
          echo "<p class='text_aligned' style='color: red;'>Person does not exist!</p>";
        }
    }
    ?>

    <!-- UPDATE FORM -->
    <div class="text_aligned">
        <form action="updateRecycle.php" method="post">
            <table border="1">
                <caption><strong>Update Recycling Record</strong></caption>
                <tr>
                    <td>Person ID:</td>
                    <td>
                        <select name="person_id" required>
                            <option value="">Select Person ID</option>
                            <?php
                            // Get all person IDs for dropdown
                            $sql = "SELECT person_id, name FROM Person ORDER BY person_id";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row["person_id"] . "'>" . $row["person_id"] . " - " . $row["name"] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Name:</td>
                    <td><input type="text" name="person_name" required></td>
                </tr>
                <tr>
                    <td>Material:</td>
                    <td>
                        <select name="material_name" required>
                            <option value="">Select Material</option>
                            <option value="Plastic">Plastic</option>
                            <option value="Paper">Paper</option>
                            <option value="Glass">Glass</option>
                            <option value="Metal">Metal</option>
                            <option value="Cardboard">Cardboard</option>
                            <option value="Electronics">Electronics</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Total Recycled:</td>
                    <td><input type="number" name="total_recycled" step="0.01" required></td>
                </tr>
            </table><br>
            <input class="button_center" type="submit" value="Update Recycling Record">
        </form>
    </div>

    <?php
    $conn->close();
    ?>
</div>

<!-- Footer -->
<footer class="w3-center w3-black w3-padding-32">
  <p>Powered by EcoRecycle Solutions</p>
</footer>

<script src="js/update.js"></script>
<script src="js/links.js"></script>

</script>

</body>
</html>