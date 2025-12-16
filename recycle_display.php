<!DOCTYPE html>
<html>
    <meta name="author" content="Jamar Brown">
    <meta name="Description" content="This is the display of the database">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/display.css">
<head>
<title>EcoRecycle Solutions - Display Records</title>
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
    <h2 class="w3-center">Recycling Records</h2>
    <p class="w3-center w3-large">View all recycling data in the system</p>
    
    <div style="margin-top:48px">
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

        // FIXED: Use * to get all columns from view
        $sql = "SELECT * FROM complete_recycling_view";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
          // Get first row to see column names
          $first_row = $result->fetch_assoc();
          $columns = array_keys($first_row);
          
          // Check if we have the expected columns
          $has_person_id = in_array('person_id', $columns);
          $has_person_name = in_array('person_name', $columns);
          $has_material = in_array('material', $columns) || in_array('material_name', $columns);
          
          // Reset result pointer
          $result->data_seek(0);
          
          echo "<table class='custom-table'>";
          echo "<tr>
                <th style='background-color: #00bcd4 !important; color: white !important; padding: 12px !important;'>Person ID</th>
                <th style='background-color: #00bcd4 !important; color: white !important; padding: 12px !important;'>Name</th>
                <th style='background-color: #00bcd4 !important; color: white !important; padding: 12px !important;'>Material</th>
                <th style='background-color: #00bcd4 !important; color: white !important; padding: 12px !important;'>Recycled Date</th>
                <th style='background-color: #00bcd4 !important; color: white !important; padding: 12px !important;'>Total Recycled</th>
              </tr>";
          
          while($row = $result->fetch_assoc()) {    
            $person_id = $has_person_id ? $row['person_id'] : '';
            $person_name = $has_person_name ? $row['person_name'] : ($row['name'] ?? '');
            $material = isset($row['material']) ? $row['material'] : ($row['material_name'] ?? '');
            $recycled_date = $row['recycled_date'] ?? '';
            $total_recycled = $row['total_recycled'] ?? '';
            
            echo "<tr>
                    <td>$person_id</td>
                    <td>$person_name</td>
                    <td>$material</td>
                    <td>$recycled_date</td>
                    <td>$total_recycled</td>
                  </tr>";	
          }
          echo "</table>";
        } else {
          echo "<p class='w3-center'>No recycling records found.</p>";
          if (!$result) {
            echo "<!-- SQL Error: " . $conn->error . " -->";
          }
        }
        
        $conn->close();
        ?>
    </div>
</div>

<!-- Footer -->
<footer class="w3-center w3-black w3-padding-32">
  <p>Powered by EcoRecycle Solutions</p>
</footer>


<script src="js/display.js"></script>
<script src="js/links.js"></script>


</body>
</html>