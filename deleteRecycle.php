<!DOCTYPE html>
<html>
    <meta name="author" content="Jamar Brown">
    <meta name="Description" content="Delete recycling record">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
<head>
<title>EcoRecycle Solutions - Delete Record</title>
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
    <h2 class="text_aligned">Delete Recycling Record</h2>
    <p class="text_aligned w3-large">Remove a person from the recycling system</p>
    
    <div class="text_aligned" style="margin-top:48px;">
        <form action="" method="post" id="deleteForm">
            Person ID: 
            <select name="person_id" id="personSelect" required>
                <option value="">Select a Person</option>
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

                // Get all person IDs for dropdown
                $sql = "SELECT person_id, name FROM Person ORDER BY person_id";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row["person_id"] . "'>" . $row["person_id"] . " - " . $row["name"] . "</option>";
                    }
                }
                $conn->close();
                ?>
            </select><br><br><br>
            <input class="button_center" type="submit" name="submit" value="Delete Person">
        </form>
    </div>
    <br>

    <?php
    // Enable error reporting
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if (isset($_POST["submit"])) {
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

        $person_id = $_POST["person_id"];
        
        // First get the person details before deleting - FIXED: removed material_type and amount
        $sql1 = "SELECT person_id, name FROM Person WHERE person_id = '$person_id'";
        $result1 = $conn->query($sql1);

        if ($result1->num_rows > 0) {
            // JUST DELETE FROM PERSON - CASCADE WILL AUTO-DELETE Recycling_Record
            $sql2 = "DELETE FROM Person WHERE person_id = '$person_id'";
            $result2 = $conn->query($sql2);
            
            if ($result2 === TRUE) {
                $row = $result1->fetch_assoc();    
                echo "<div class='text_aligned'><b>The person below was deleted successfully:</b> <br><br>
                      Person ID: " . $row["person_id"] . "<br>
                      Name: " . $row["name"] . "<br>
                      <br><i>(ON DELETE CASCADE automatically removed all recycling records)</i></div>";     
            } else {
                echo "<div class='text_aligned'>Error deleting person: " . $conn->error . "</div>";
            }
        } else {
            echo "<div class='text_aligned'>Person does not exist!</div>";
        }
        $conn->close();
    }
    ?>
</div>

<!-- Footer -->
<footer class="w3-center w3-black w3-padding-32">
  <p>Powered by EcoRecycle Solutions</p>
</footer>


<script src="js/delete.js"></script>
<script src="js/links.js"></script>

</body>
</html>