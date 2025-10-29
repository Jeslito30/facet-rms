// Initialize teachers data
const teachers = JSON.parse(localStorage.getItem("teachers")) || [
  {
    id: "2023-0222",
    firstName: "Jeslito",
    middleName: "Galagar",
    lastName: "Geverola",
    email: "jeslito.geverola@dorsu.edu.ph",
    idNumber: "2023-0222",
    contactNumber: "09983036136",
    birthdate: "2005-01-30",
    department: "BS-Information Technology",
    status: "Active",
    profilePicture: "../../assets/images/teacher-profile-photo.jpg",
  },
  {
    id: "2023-0123",
    firstName: "Joshua",
    middleName: "Chamen",
    lastName: "Serrano",
    email: "joshua.serrano@dorsu.edu.ph",
    idNumber: "2023-0123",
    contactNumber: "09123456789",
    birthdate: "2004-05-15",
    department: "BS-Information Technology",
    status: "Offline",
    profilePicture: null,
  },
  {
    id: "2023-0234",
    firstName: "Kurt Jhon",
    middleName: "Garcia",
    lastName: "Blanco",
    email: "kurt.blanco@dorsu.edu.ph",
    idNumber: "2023-0234",
    contactNumber: "09234567890",
    birthdate: "2003-11-20",
    department: "BS-Information Technology",
    status: "Offline",
    profilePicture: null,
  },
]

let currentView = "grid"
let editingTeacherId = null

// DOM Elements
const teachersContainer = document.getElementById("teachersContainer")
const searchInput = document.getElementById("searchInput")
const statusFilterDropdown = document.getElementById("filterTeachers")
const departmentFilterDropdown = document.getElementById("filterDepartment")
const gridViewBtn = document.getElementById("gridViewBtn")
const listViewBtn = document.getElementById("listViewBtn")
const createEditBtn = document.getElementById("createEditBtn")
const teacherModal = document.getElementById("teacherModal")
const closeModal = document.getElementById("closeModal")
const cancelBtn = document.getElementById("cancelBtn")
const teacherForm = document.getElementById("teacherForm")
const resultsCount = document.getElementById("resultsCount")

// Account dropdown is handled by script.js

// Render teachers
function renderTeachers(teachersToRender = teachers) {
  teachersContainer.innerHTML = ""
  teachersContainer.className = currentView === "grid" ? "teachers-grid" : "teachers-grid list-view"

  teachersToRender.forEach((teacher) => {
    const teacherCard = document.createElement("div")
    teacherCard.className = "teacher-card"
    teacherCard.innerHTML = `
      <div class="teacher-card-header">
        <div class="teacher-avatar">
          ${teacher.profilePicture ? `<img src="${teacher.profilePicture}" alt="${teacher.firstName}">` : `<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`}
        </div>
        <div class="teacher-info">
          <div class="teacher-id-status">
            <span class="teacher-id">${teacher.idNumber}</span>
            <span class="teacher-status ${teacher.status.toLowerCase()}">${teacher.status}</span>
          </div>
          <p class="teacher-name">${teacher.lastName}, ${teacher.firstName} ${teacher.middleName || ""}</p>
          <p class="teacher-department">Department<br>${teacher.department}</p>
        </div>
      </div>
      <div class="teacher-actions">
        <button class="btn-view" onclick="viewTeacher('${teacher.id}')">View Details</button>
        <button class="btn-edit" onclick="editTeacher('${teacher.id}')">Edit</button>
      </div>
    `
    teachersContainer.appendChild(teacherCard)
  })

  resultsCount.textContent = `Found ${teachersToRender.length} teacher${teachersToRender.length !== 1 ? "s" : ""}`
}

// View teacher details
window.viewTeacher = (id) => {
  localStorage.setItem("viewTeacherId", id)
  window.location.href = "teacher-details.html"
}

// Edit teacher
window.editTeacher = (id) => {
  const teacher = teachers.find((t) => t.id === id)
  if (!teacher) return

  editingTeacherId = id
  document.getElementById("modalTitle").textContent = "Edit Teacher"
  document.getElementById("firstName").value = teacher.firstName
  document.getElementById("middleName").value = teacher.middleName || ""
  document.getElementById("lastName").value = teacher.lastName
  document.getElementById("email").value = teacher.email
  document.getElementById("idNumber").value = teacher.idNumber
  document.getElementById("contactNumber").value = teacher.contactNumber
  document.getElementById("birthdate").value = teacher.birthdate
  document.getElementById("department").value = teacher.department
  document.getElementById("status").value = teacher.status

  teacherModal.classList.add("active")
}

// Filter and search
function filterAndSearchTeachers() {
  const searchTerm = searchInput.value.toLowerCase()
  const statusFilter = statusFilterDropdown.value
  const departmentFilter = departmentFilterDropdown.value

  const filtered = teachers.filter((teacher) => {
    const matchesSearch =
      teacher.firstName.toLowerCase().includes(searchTerm) ||
      teacher.lastName.toLowerCase().includes(searchTerm) ||
      teacher.idNumber.toLowerCase().includes(searchTerm) ||
      teacher.email.toLowerCase().includes(searchTerm)

    const matchesStatus = statusFilter === "all" || teacher.status.toLowerCase() === statusFilter
    const matchesDepartment = departmentFilter === "all" || teacher.department.includes(departmentFilter)

    return matchesSearch && matchesStatus && matchesDepartment
  })

  renderTeachers(filtered)
}

searchInput.addEventListener("input", filterAndSearchTeachers)
statusFilterDropdown.addEventListener("change", filterAndSearchTeachers)
departmentFilterDropdown.addEventListener("change", filterAndSearchTeachers)

// View toggle
gridViewBtn.addEventListener("click", () => {
  currentView = "grid"
  gridViewBtn.classList.add("active")
  listViewBtn.classList.remove("active")
  renderTeachers()
})

listViewBtn.addEventListener("click", () => {
  currentView = "list"
  listViewBtn.classList.add("active")
  gridViewBtn.classList.remove("active")
  renderTeachers()
})

// Modal controls
createEditBtn.addEventListener("click", () => {
  editingTeacherId = null
  document.getElementById("modalTitle").textContent = "Create New Teacher"
  teacherForm.reset()
  teacherModal.classList.add("active")
})

closeModal.addEventListener("click", () => {
  teacherModal.classList.remove("active")
})

cancelBtn.addEventListener("click", () => {
  teacherModal.classList.remove("active")
})

// Form submission
teacherForm.addEventListener("submit", (e) => {
  e.preventDefault()

  const formData = {
    firstName: document.getElementById("firstName").value,
    middleName: document.getElementById("middleName").value,
    lastName: document.getElementById("lastName").value,
    email: document.getElementById("email").value,
    idNumber: document.getElementById("idNumber").value,
    contactNumber: document.getElementById("contactNumber").value,
    birthdate: document.getElementById("birthdate").value,
    department: document.getElementById("department").value,
    status: document.getElementById("status").value,
    profilePicture: "../../assets/images/teacher-profile-photo.jpg",
  }

  if (editingTeacherId) {
    const index = teachers.findIndex((t) => t.id === editingTeacherId)
    teachers[index] = { ...teachers[index], ...formData }
  } else {
    formData.id = formData.idNumber
    teachers.push(formData)
  }

  localStorage.setItem("teachers", JSON.stringify(teachers))
  renderTeachers()
  teacherModal.classList.remove("active")
  teacherForm.reset()
})

// Initial render when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
  renderTeachers()
})
