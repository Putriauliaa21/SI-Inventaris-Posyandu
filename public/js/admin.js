// Toggle Sidebar
const toggleSidebar = document.getElementById("toggleSidebar");
const closeSidebar = document.getElementById("closeSidebar");
const sidebar = document.getElementById("sidebar");
const sidebarOverlay = document.getElementById("sidebarOverlay");

toggleSidebar.addEventListener("click", () => {
    sidebar.classList.add("active");
    sidebarOverlay.classList.add("active");
});

closeSidebar.addEventListener("click", () => {
    sidebar.classList.remove("active");
    sidebarOverlay.classList.remove("active");
});

sidebarOverlay.addEventListener("click", () => {
    sidebar.classList.remove("active");
    sidebarOverlay.classList.remove("active");
});

// Submenu Toggle
const menuItems = document.querySelectorAll(".sidebar-menu .nav-link");

menuItems.forEach((item) => {
    item.addEventListener("click", (e) => {
        const submenu = item.nextElementSibling;

        if (submenu && submenu.classList.contains("submenu")) {
            e.preventDefault();

            const parent = item.parentElement;
            const allItems = document.querySelectorAll(
                ".sidebar-menu .nav-item"
            );

            allItems.forEach((navItem) => {
                if (
                    navItem !== parent &&
                    navItem.classList.contains("active")
                ) {
                    navItem.classList.remove("active");
                }
            });

            parent.classList.toggle("active");
        }
    });
});

// Set active menu based on current page
const currentPath = window.location.pathname;
const navLinks = document.querySelectorAll(".sidebar-menu .nav-link");

navLinks.forEach((link) => {
    if (link.getAttribute("href") === currentPath) {
        link.classList.add("active");

        // Open parent submenu if exists
        const parentItem = link.closest(".nav-item");
        if (parentItem && parentItem.querySelector(".submenu")) {
            parentItem.classList.add("active");
        }
    }
});

// Smooth scroll for dropdowns
document.querySelectorAll(".dropdown-menu").forEach((dropdown) => {
    dropdown.addEventListener("show.bs.dropdown", function () {
        this.style.maxHeight = "400px";
        this.style.overflowY = "auto";
    });
});

// Search functionality (placeholder)
const searchInput = document.querySelector(".header-search input");
if (searchInput) {
    searchInput.addEventListener("input", (e) => {
        const searchTerm = e.target.value.toLowerCase();
        console.log("Searching for:", searchTerm);
        // Add your search logic here
    });
}

// Auto-hide notifications badge after viewing
const notificationDropdown = document.querySelector(
    '.dropdown-toggle[data-bs-toggle="dropdown"]'
);
if (notificationDropdown) {
    notificationDropdown.addEventListener("click", () => {
        const badge = notificationDropdown.querySelector(".badge");
        if (badge) {
            setTimeout(() => {
                badge.style.opacity = "0";
                setTimeout(() => {
                    badge.style.display = "none";
                }, 300);
            }, 2000);
        }
    });
}

// Add animation to stat cards on scroll
const statCards = document.querySelectorAll(".stat-card");
const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = "0";
            entry.target.style.transform = "translateY(20px)";

            setTimeout(() => {
                entry.target.style.transition = "all 0.5s ease";
                entry.target.style.opacity = "1";
                entry.target.style.transform = "translateY(0)";
            }, 100);

            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

statCards.forEach((card) => {
    observer.observe(card);
});

// Prevent dropdown from closing when clicking inside
document.querySelectorAll(".dropdown-menu").forEach((dropdown) => {
    dropdown.addEventListener("click", (e) => {
        e.stopPropagation();
    });
});

// Auto-close mobile sidebar when clicking menu item (without submenu)
if (window.innerWidth < 992) {
    document.querySelectorAll(".sidebar-menu .nav-link").forEach((link) => {
        if (
            !link.nextElementSibling ||
            !link.nextElementSibling.classList.contains("submenu")
        ) {
            link.addEventListener("click", () => {
                sidebar.classList.remove("active");
                sidebarOverlay.classList.remove("active");
            });
        }
    });
}

// Handle window resize
let resizeTimer;
window.addEventListener("resize", () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove("active");
            sidebarOverlay.classList.remove("active");
        }
    }, 250);
});
