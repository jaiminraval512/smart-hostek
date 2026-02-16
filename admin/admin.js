const adminToggle = document.getElementById("admin-menu-toggle");
const adminSidebar = document.querySelector(".main_container .sidebar");
const adminOverlay = document.getElementById("admin-mobile-overlay");
const adminSidebarLinks = document.querySelectorAll(".main_container .sidebar a");

function closeAdminSidebar() {
    const container = document.querySelector(".main_container");
    if (!container) return;

    container.classList.remove("sidebar-open");
    document.body.classList.remove("admin-menu-open");

    if (adminOverlay) {
        adminOverlay.classList.remove("active");
    }

    if (adminToggle) {
        adminToggle.setAttribute("aria-expanded", "false");
    }
}

if (adminToggle && adminSidebar) {
    adminToggle.addEventListener("click", function () {
        const container = document.querySelector(".main_container");
        if (!container) return;

        const willOpen = !container.classList.contains("sidebar-open");
        container.classList.toggle("sidebar-open", willOpen);
        document.body.classList.toggle("admin-menu-open", willOpen);

        if (adminOverlay) {
            adminOverlay.classList.toggle("active", willOpen);
        }

        adminToggle.setAttribute("aria-expanded", willOpen ? "true" : "false");
    });
}

if (adminOverlay) {
    adminOverlay.addEventListener("click", closeAdminSidebar);
}

if (adminSidebarLinks.length) {
    adminSidebarLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            if (window.innerWidth <= 992) {
                closeAdminSidebar();
            }
        });
    });
}

window.addEventListener("resize", function () {
    if (window.innerWidth > 992) {
        closeAdminSidebar();
    }
});
