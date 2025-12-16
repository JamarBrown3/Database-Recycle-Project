function collectData() {
    console.log("Inside the collect Data");
    // Create variables
    var mainName = "";
    var email = "";
    var subject = "";
    var message = "";
    // Get values from form elements
    mainName = document.getElementById("Name").value;
    console.log("Name: " + mainName);
    email = document.getElementById("Email").value;
    console.log("Email: " + email);
    subject = document.getElementById("Subject").value;
    console.log("Subject: " + subject);
    message = document.getElementById("Message").value;
    console.log("Message: " + message);

}

