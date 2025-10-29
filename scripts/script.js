// Sidebar toggle functionality
const sidebar = document.getElementById("sidebar");
const mainContent = document.getElementById("mainContent");
const toggleBtn = document.getElementById("toggleSidebar");
const menuIcon = document.getElementById("menuIcon");
const closeIcon = document.getElementById("closeIcon");

let sidebarOpen = true;

toggleBtn.addEventListener("click", () => {
  sidebarOpen = !sidebarOpen;

  if (sidebarOpen) {
    sidebar.classList.remove("hidden");
    mainContent.classList.remove("expanded");
    toggleBtn.classList.remove("sidebar-hidden");
    menuIcon.style.display = "none";
    closeIcon.style.display = "block";
  } else {
    sidebar.classList.add("hidden");
    mainContent.classList.add("expanded");
    toggleBtn.classList.add("sidebar-hidden");
    menuIcon.style.display = "block";
    closeIcon.style.display = "none";
  }
});

// Navigation active state
const navItems = document.querySelectorAll(".nav-item");
const currentPage = window.location.pathname.split("/").pop() || "index.html";

navItems.forEach((item) => {
  const href = item.getAttribute("href");
  if (href === currentPage || (currentPage === "" && href === "index.html")) {
    item.classList.add("active");
  } else {
    item.classList.remove("active");
  }
});

// Action buttons
const actionButtons = document.querySelectorAll(".action-btn");
actionButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    console.log("[v0] Action clicked:", btn.querySelector("span").textContent);
    alert(`Action: ${btn.querySelector("span").textContent}`);
  });
});

// Book buttons
const bookButtons = document.querySelectorAll(".book-btn");
bookButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    const roomCard = btn.closest(".room-card");
    const roomName = roomCard.querySelector("h3").textContent;
    console.log("[v0] Booking room:", roomName);
    alert(`Booking ${roomName}...`);
  });
});

// Responsive sidebar for mobile
function handleResize() {
  if (window.innerWidth <= 768) {
    sidebar.classList.add("hidden");
    mainContent.classList.add("expanded");
    toggleBtn.classList.add("sidebar-hidden");
    menuIcon.style.display = "block";
    closeIcon.style.display = "none";
    sidebarOpen = false;
  } else {
    sidebar.classList.remove("hidden");
    mainContent.classList.remove("expanded");
    toggleBtn.classList.remove("sidebar-hidden");
    menuIcon.style.display = "none";
    closeIcon.style.display = "block";
    sidebarOpen = true;
  }
}

window.addEventListener("resize", handleResize);
handleResize();

// Account dropdown toggle
const userProfileBtn = document.getElementById("userProfileBtn");
const accountDropdown = document.getElementById("accountDropdown");

if (userProfileBtn && accountDropdown) {
  userProfileBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    userProfileBtn.classList.toggle("open");
    accountDropdown.classList.toggle("open");
  });

  // Close when clicking outside
  document.addEventListener("click", (e) => {
    const clickedInside = userProfileBtn.contains(e.target) || accountDropdown.contains(e.target);
    if (!clickedInside) {
      userProfileBtn.classList.remove("open");
      accountDropdown.classList.remove("open");
    }
  });

  // Close on Escape
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      userProfileBtn.classList.remove("open");
      accountDropdown.classList.remove("open");
    }
  });
}

