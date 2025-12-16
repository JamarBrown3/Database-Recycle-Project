<!DOCTYPE html>
<html>
    <meta name="author" content="Jamar Brown">
    <meta name="Description" content="Insert recycling record result">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
<head>
<title>EcoRecycle Solutions - Insert Result</title>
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
    <h2 class="text_aligned">Insert Recycling Record Result</h2>
    
    <div class="text_aligned" style="margin-top:48px;">
        <?php
        // Enable error reporting
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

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
        if (empty($_POST['person_id'])) {
            die("Error: No form data received. Please go back and fill out the form.");
        }

        // Get form data
        $person_id = $_POST['person_id'];
        $name = $_POST['name'];
        $material_id = $_POST['material_id'];
        $total_recycled = $_POST['total_recycled'];

        // Check if person already exists
        $check_sql = "SELECT * FROM Person WHERE person_id = $person_id";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows == 0) {
            // Insert new person if they don't exist - WITHOUT material_type and amount!
            $insert_person_sql = "INSERT INTO Person (person_id, name) 
                    VALUES ($person_id, '$name')";
            
            if ($conn->query($insert_person_sql) === TRUE) {
                echo "New person added successfully.<br>";
            } else {
                echo "Error adding person: " . $conn->error . "<br>";
            }
        } else {
            die("Error: Person ID $person_id already exists in the database. Cannot insert duplicate.");
        }

        // Insert recycling record
        $insert_recycling_sql = "INSERT INTO Recycling_Record (person_id, material_id, total_recycled) 
                                 VALUES ($person_id, $material_id, $total_recycled)";

        if ($conn->query($insert_recycling_sql) === TRUE) {
            echo "<strong>Record was successfully saved!</strong><br>";
            
            // Show the new record
            $show_sql = "SELECT p.person_id, p.name, m.material_name, r.total_recycled, r.recycled_date 
                         FROM Person p 
                         JOIN Recycling_Record r ON p.person_id = r.person_id 
                         JOIN Materials m ON r.material_id = m.material_id 
                         WHERE p.person_id = $person_id";
            $result = $conn->query($show_sql);
            
            if ($result->num_rows > 0) {
                echo "<h3>New Record:</h3>";
                echo "<table style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
                echo "<tr style='background-color: #4CAF50; color: white;'>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Person ID</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Name</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Material</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Total Recycled</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Recycled Date</th>
                      </tr>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr style='background-color: #f2f2f2;'>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$row[person_id]</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$row[name]</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$row[material_name]</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$row[total_recycled]</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$row[recycled_date]</td>
                          </tr>";
                }
                echo "</table>";
            }
        } else {
            echo "Error inserting recycling record: " . $conn->error . "<br>";
        }

        $conn->close();
        ?>
        
        <br><br>
        <a href="insertRecycle.html" style="background-color: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            Insert Another Record
        </a>
        &nbsp;&nbsp;
        <a href="recycle_display.php" style="background-color: #008CBA; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            View All Records
        </a>
    </div>
</div>

<!-- Footer -->
<footer class="w3-center w3-black w3-padding-32">
  <p>Powered by EcoRecycle Solutions</p>
</footer>

<script src="js/insert.js"></script>
<script src="js/links.js"></script>

</body>
</html>