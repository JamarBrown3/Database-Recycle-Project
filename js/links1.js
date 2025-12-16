var navbar = [
    {href: "index.html", text: "Main Page"},
    {href: "recycle_display.php", text: "Display Table"},
    {href: "insertRecycle.html", text: "Add Record"},
    {href: "deleteRecycle.php", text: "Delete Record"},
    {href: "updateRecycle.php", text: "Update Record"},
];

function initNav() {
    var nav_link = "";
    for(var i = 0; i < navbar.length; i++){
        nav_link += '<li class="item"><a href="' + navbar[i].href + '">' + navbar[i].text + '</a></li>';
    }
    
    var navbarElement = document.getElementById("navbar");
    if(navbarElement) {
        navbarElement.innerHTML = nav_link;
    } else {
        console.error("Element with id 'navbar' not found!");
    }
}

// Initialize when page loads
if(document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initNav);
} else {
    initNav();
}
