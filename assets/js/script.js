let button = document.querySelector("#button");

if (button) {
    button.addEventListener("click", function () {
        window.location.href = "students/add_student.php";
    });
}

window.addEventListener("load", function () {
    var loader = document.getElementById("loader-wrapper");
    if (loader) {
        loader.style.display = "none";
    }
});

const menuToggle = document.getElementById("menu-toggle");
const sidebarToggle = document.getElementById("sidebar-toggle");
const sidebarClose = document.getElementById("sidebar-close");
const navList = document.getElementById("nav-list");
const sidebar = document.getElementById("main-sidebar");
const overlay = document.getElementById("mobile-overlay");
const navLinks = document.querySelectorAll("#nav-list a");
const sideLinks = document.querySelectorAll("#main-sidebar a");
const userMenuToggle = document.getElementById("user-menu-toggle");
const userMenuPanel = document.getElementById("user-menu-panel");

function setExpandedState(buttonRef, isExpanded) {
    if (buttonRef) {
        buttonRef.setAttribute("aria-expanded", isExpanded ? "true" : "false");
        buttonRef.classList.toggle("is-active", isExpanded);
    }
}

function closeNavMenu() {
    if (!navList) return;
    navList.classList.remove("mobile-open");
    document.body.classList.remove("nav-open");
    setExpandedState(menuToggle, false);
}

function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove("mobile-open");
    document.body.classList.remove("sidebar-open");
    setExpandedState(sidebarToggle, false);
}

function syncOverlay() {
    if (!overlay) return;
    const isOpen = document.body.classList.contains("nav-open") || document.body.classList.contains("sidebar-open");
    overlay.classList.toggle("active", isOpen);
}

function closeUserMenu() {
    if (!userMenuPanel) return;
    userMenuPanel.classList.remove("open");
    setExpandedState(userMenuToggle, false);
}

if (menuToggle && navList) {
    menuToggle.addEventListener("click", function () {
        const willOpen = !navList.classList.contains("mobile-open");

        if (willOpen) {
            closeSidebar();
            navList.classList.add("mobile-open");
            document.body.classList.add("nav-open");
        } else {
            closeNavMenu();
        }

        setExpandedState(menuToggle, willOpen);
        syncOverlay();
    });
}

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener("click", function () {
        const willOpen = !sidebar.classList.contains("mobile-open");

        if (willOpen) {
            closeNavMenu();
            sidebar.classList.add("mobile-open");
            document.body.classList.add("sidebar-open");
        } else {
            closeSidebar();
        }

        setExpandedState(sidebarToggle, willOpen);
        syncOverlay();
    });
}

if (sidebarClose) {
    sidebarClose.addEventListener("click", function () {
        closeSidebar();
        syncOverlay();
    });
}

if (overlay) {
    overlay.addEventListener("click", function () {
        closeNavMenu();
        closeSidebar();
        closeUserMenu();
        syncOverlay();
    });
}

if (navLinks.length) {
    navLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            closeNavMenu();
            closeUserMenu();
            syncOverlay();
        });
    });
}

if (sideLinks.length) {
    sideLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            closeSidebar();
            closeUserMenu();
            syncOverlay();
        });
    });
}

if (userMenuToggle && userMenuPanel) {
    userMenuToggle.addEventListener("click", function (event) {
        event.stopPropagation();
        const willOpen = !userMenuPanel.classList.contains("open");
        userMenuPanel.classList.toggle("open", willOpen);
        setExpandedState(userMenuToggle, willOpen);
    });

    document.addEventListener("click", function (event) {
        if (!userMenuPanel.contains(event.target) && !userMenuToggle.contains(event.target)) {
            closeUserMenu();
        }
    });
}

window.addEventListener("resize", function () {
    if (window.innerWidth > 768) {
        closeNavMenu();
        closeSidebar();
        syncOverlay();
    }
    if (window.innerWidth > 900) {
        closeUserMenu();
    }
});
