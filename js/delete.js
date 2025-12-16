function w3_open() {
    document.getElementById("mySidebar").style.display = "block";
}

function w3_close() {
    document.getElementById("mySidebar").style.display = "none";
}

// Prevent form from causing page jump
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('deleteForm');
    if(form) {
        form.addEventListener('submit', function(e) {
            // Form will submit normally, no need to prevent default
        });
    }
});