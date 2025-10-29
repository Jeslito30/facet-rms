// Get teacher ID from localStorage
const teacherId = localStorage.getItem("viewTeacherId")
const teachers = JSON.parse(localStorage.getItem("teachers")) || []
const teacher = teachers.find((t) => t.id === teacherId)

// Account dropdown
const userProfileBtn = document.getElementById("userProfileBtn")
const accountDropdown = document.getElementById("accountDropdown")

userProfileBtn.addEventListener("click", (e) => {
  e.stopPropagation()
  userProfileBtn.classList.toggle("active")
  accountDropdown.classList.toggle("active")
})

document.addEventListener("click", () => {
  userProfileBtn.classList.remove("active")
  accountDropdown.classList.remove("active")
})

accountDropdown.addEventListener("click", (e) => {
  e.stopPropagation()
})

if (teacher) {
  // Populate form fields
  document.getElementById("firstName").value = teacher.firstName
  document.getElementById("middleName").value = teacher.middleName || ""
  document.getElementById("lastName").value = teacher.lastName
  document.getElementById("email").value = teacher.email
  document.getElementById("idNumber").value = teacher.idNumber
  document.getElementById("contactNumber").value = teacher.contactNumber

  // Format birthdate
  const date = new Date(teacher.birthdate)
  const formattedDate = date.toLocaleDateString("en-US", { month: "long", day: "numeric", year: "numeric" })
  document.getElementById("birthdate").value = formattedDate

  // Populate preview card
  document.getElementById("previewId").textContent = teacher.idNumber
  document.getElementById("previewName").textContent =
    `${teacher.lastName}, ${teacher.firstName} ${teacher.middleName || ""}`
  document.getElementById("previewBirthdate").textContent = date.toLocaleDateString("en-US", {
    month: "2-digit",
    day: "2-digit",
    year: "numeric",
  })
  document.getElementById("previewContact").textContent = teacher.contactNumber
  document.getElementById("previewEmail").textContent = teacher.email
  document.getElementById("previewDepartment").textContent = teacher.department

  if (teacher.profilePicture) {
    document.getElementById("previewImage").innerHTML =
      `<img src="${teacher.profilePicture}" alt="${teacher.firstName}">`
  }
} else {
  // Redirect if teacher not found
  window.location.href = "teachers.html"
}
