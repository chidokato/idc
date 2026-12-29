
window.addEventListener('scroll', function() {
    var header = document.getElementById('header');
    if (!header) return;
    if (window.scrollY > 0) {
        header.classList.add('active');
    } else {
        header.classList.remove('active');
    }
});

var mainMenu = document.getElementById('navbarToggler');
if (mainMenu) {
    mainMenu.onclick = function() { toggleActive(); };
}
function toggleActive() {
    if (!mainMenu) return;
    mainMenu.classList.toggle("active");
    var hdr = document.querySelector('header');
    if (hdr) hdr.classList.toggle("show");
}

function myFunctLink(element) {
    if (element && element.attributes && element.attributes.href) {
        location.href = element.attributes.href.value;
    }
}

