// Sample room data
const sampleRooms = [
  {
    id: 1,
    name: "ComLab 1",
    description: "Large laboratory room perfect for a big class",
    capacity: 40,
    building: "IT Building",
    floor: "2nd Floor",
    status: "Available",
    startTime: "09:30",
    endTime: "10:30",
    amenities: { wifi: true, powerSocket: true, projector: true },
  },
  {
    id: 2,
    name: "ComLab 2",
    description: "Large laboratory room perfect for a big class",
    capacity: 40,
    building: "IT Building",
    floor: "2nd Floor",
    status: "Available",
    startTime: "08:00",
    endTime: "09:00",
    amenities: { wifi: true, powerSocket: true, projector: true },
  },
  {
    id: 3,
    name: "ComLab 3",
    description: "Large laboratory room perfect for a big class",
    capacity: 40,
    building: "IT Building",
    floor: "1st Floor",
    status: "Available",
    startTime: "11:00",
    endTime: "12:00",
    amenities: { wifi: true, powerSocket: true, projector: true },
  },
  {
    id: 4,
    name: "ComLab 4",
    description: "Large laboratory room perfect for a big class",
    capacity: 40,
    building: "IT Building",
    floor: "1st Floor",
    status: "Available",
    startTime: "18:00",
    endTime: "19:30",
    amenities: { wifi: true, powerSocket: true, projector: true },
  },
  {
    id: 5,
    name: "NETLAB",
    description: "Large laboratory room perfect for a big class",
    capacity: 40,
    building: "IT Building",
    floor: "1st Floor",
    status: "Available",
    startTime: "14:00",
    endTime: "15:00",
    amenities: { wifi: true, powerSocket: true, projector: true },
  },
  {
    id: 6,
    name: "FaCET Ext. A",
    description: "FaCET extension room with lots of features",
    capacity: 40,
    building: "FaCET Building",
    floor: "1st Floor",
    status: "Occupied",
    startTime: "11:00",
    endTime: "12:00",
    amenities: { wifi: true, powerSocket: true, projector: true },
  },
]

// Initialize rooms from localStorage or use sample data
const rooms = JSON.parse(localStorage.getItem("rooms")) || sampleRooms
let currentView = "grid"
let editingRoomId = null

// DOM Elements
const roomsContainer = document.getElementById("roomsContainer")
const roomCount = document.getElementById("roomCount")
const searchInput = document.getElementById("searchInput")
const sizeFilter = document.getElementById("sizeFilter")
const roomFilter = document.getElementById("roomFilter")
const gridViewBtn = document.getElementById("gridViewBtn")
const listViewBtn = document.getElementById("listViewBtn")
const createEditBtn = document.getElementById("createEditBtn")
const roomModal = document.getElementById("roomModal")
const closeModal = document.getElementById("closeModal")
const cancelBtn = document.getElementById("cancelBtn")
const roomForm = document.getElementById("roomForm")
const modalTitle = document.getElementById("modalTitle")

// Delete modal elements
const deleteModal = document.getElementById("deleteModal")
const closeDeleteModal = document.getElementById("closeDeleteModal")
const cancelDeleteBtn = document.getElementById("cancelDeleteBtn")
const confirmDeleteBtn = document.getElementById("confirmDeleteBtn")
const deleteRoomName = document.getElementById("deleteRoomName")
let roomToDelete = null

// Save rooms to localStorage
function saveRooms() {
  localStorage.setItem("rooms", JSON.stringify(rooms))
}

// Format time to 12-hour format
function formatTime(time) {
  const [hours, minutes] = time.split(":")
  const hour = Number.parseInt(hours)
  const ampm = hour >= 12 ? "PM" : "AM"
  const displayHour = hour % 12 || 12
  return `${displayHour}:${minutes} ${ampm}`
}

// Create room card HTML
function createRoomCard(room, viewType) {
  const timeRange = `${formatTime(room.startTime)} - ${formatTime(room.endTime)}`

  const amenitiesHTML = []
  if (room.amenities.wifi) {
    amenitiesHTML.push(`
      <div class="amenity-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 20h.01"/>
          <path d="M2 8.82a15 15 0 0 1 20 0"/>
          <path d="M5 12.859a10 10 0 0 1 14 0"/>
          <path d="M8.5 16.429a5 5 0 0 1 7 0"/>
        </svg>
        <span>Wifi</span>
      </div>
    `)
  }
  if (room.amenities.powerSocket) {
    amenitiesHTML.push(`
      <div class="amenity-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
        </svg>
        <span>Power Socket</span>
      </div>
    `)
  }
  if (room.amenities.projector) {
    amenitiesHTML.push(`
      <div class="amenity-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 7 3 5"/>
          <path d="M9 6V3"/>
          <path d="m13 7 2-2"/>
          <circle cx="9" cy="13" r="3"/>
          <path d="M11.83 12H20a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h2.17"/>
          <path d="M16 16h2"/>
        </svg>
        <span>Projector</span>
      </div>
    `)
  }

  if (viewType === "grid") {
    return `
      <div class="room-card-detailed">
        <div class="room-card-header">
          <div class="room-card-title">
            <h3>${room.name}</h3>
            <div class="room-card-time">(${timeRange})</div>
          </div>
          <span class="room-status-badge ${room.status.toLowerCase()}">${room.status}</span>
        </div>
        <p class="room-card-description">${room.description}</p>
        <div class="room-card-info">
          <div class="room-info-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span>${room.capacity} people</span>
          </div>
          <div class="room-info-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <span>${room.building}, ${room.floor}</span>
          </div>
        </div>
        <div class="room-amenities">
          <div class="room-amenities-label">Amenities</div>
          <div class="amenities-list">
            ${amenitiesHTML.join("")}
          </div>
        </div>
        <div class="room-card-actions">
          <button class="btn-outline" onclick="editRoom(${room.id})">View Details</button>
          <button class="btn-orange" onclick="bookRoom(${room.id})">Book Now</button>
          <button class="btn-delete" onclick="deleteRoom(${room.id})" title="Delete Room">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 6h18" />
              <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
              <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
              <line x1="10" x2="10" y1="11" y2="17" />
              <line x1="14" x2="14" y1="11" y2="17" />
            </svg>
          </button>
        </div>
      </div>
    `
  } else {
    return `
      <div class="room-card-list">
        <div class="room-card-list-content">
          <div>
            <div class="room-card-header" style="margin-bottom: 8px;">
              <div class="room-card-title">
                <h3>${room.name}</h3>
                <div class="room-card-time">(${timeRange})</div>
              </div>
              <span class="room-status-badge ${room.status.toLowerCase()}">${room.status}</span>
            </div>
            <p class="room-card-description" style="margin-bottom: 0;">${room.description}</p>
          </div>
          <div class="room-info-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span>${room.capacity} people</span>
          </div>
          <div class="room-info-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <span>${room.building}, ${room.floor}</span>
          </div>
          <div class="amenities-list">
            ${amenitiesHTML.join("")}
          </div>
        </div>
        <div class="room-card-list-actions">
          <button class="btn-outline" onclick="editRoom(${room.id})">View Details</button>
          <button class="btn-orange" onclick="bookRoom(${room.id})">Book Now</button>
          <button class="btn-delete" onclick="deleteRoom(${room.id})" title="Delete Room">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 6h18" />
              <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
              <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
              <line x1="10" x2="10" y1="11" y2="17" />
              <line x1="14" x2="14" y1="11" y2="17" />
            </svg>
          </button>
        </div>
      </div>
    `
  }
}

// Filter rooms
function filterRooms() {
  const searchTerm = searchInput.value.toLowerCase()
  const sizeValue = sizeFilter.value
  const statusValue = roomFilter.value

  const filtered = rooms.filter((room) => {
    const matchesSearch =
      room.name.toLowerCase().includes(searchTerm) ||
      room.description.toLowerCase().includes(searchTerm) ||
      room.building.toLowerCase().includes(searchTerm)

    let matchesSize = true
    if (sizeValue === "small") matchesSize = room.capacity <= 20
    if (sizeValue === "medium") matchesSize = room.capacity > 20 && room.capacity <= 40
    if (sizeValue === "large") matchesSize = room.capacity > 40

    let matchesStatus = true
    if (statusValue === "available") matchesStatus = room.status === "Available"
    if (statusValue === "occupied") matchesStatus = room.status === "Occupied"

    return matchesSearch && matchesSize && matchesStatus
  })

  return filtered
}

// Render rooms
function renderRooms() {
  const filtered = filterRooms()
  roomCount.textContent = filtered.length

  if (filtered.length === 0) {
    roomsContainer.innerHTML = `
      <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #666;">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 16px; opacity: 0.5;">
          <circle cx="11" cy="11" r="8"/>
          <path d="m21 21-4.3-4.3"/>
        </svg>
        <p style="font-size: 16px; font-weight: 500;">No rooms found</p>
        <p style="font-size: 14px; margin-top: 8px;">Try adjusting your search or filters</p>
      </div>
    `
    return
  }

  roomsContainer.className = currentView === "grid" ? "rooms-grid" : "rooms-list"
  roomsContainer.innerHTML = filtered.map((room) => createRoomCard(room, currentView)).join("")
}

// View toggle
gridViewBtn.addEventListener("click", () => {
  currentView = "grid"
  gridViewBtn.classList.add("active")
  listViewBtn.classList.remove("active")
  renderRooms()
})

listViewBtn.addEventListener("click", () => {
  currentView = "list"
  listViewBtn.classList.add("active")
  gridViewBtn.classList.remove("active")
  renderRooms()
})

// Search and filter
searchInput.addEventListener("input", renderRooms)
sizeFilter.addEventListener("change", renderRooms)
roomFilter.addEventListener("change", renderRooms)

// Modal functions
function openModal(isEdit = false, roomId = null) {
  editingRoomId = roomId
  modalTitle.textContent = isEdit ? "Edit Room" : "Create New Room"

  if (isEdit && roomId) {
    const room = rooms.find((r) => r.id === roomId)
    if (room) {
      document.getElementById("roomName").value = room.name
      document.getElementById("roomDescription").value = room.description
      document.getElementById("roomCapacity").value = room.capacity
      document.getElementById("roomBuilding").value = room.building
      document.getElementById("roomFloor").value = room.floor
      document.getElementById("roomStatus").value = room.status
      document.getElementById("roomStartTime").value = room.startTime
      document.getElementById("roomEndTime").value = room.endTime
      document.getElementById("amenityWifi").checked = room.amenities.wifi
      document.getElementById("amenityPowerSocket").checked = room.amenities.powerSocket
      document.getElementById("amenityProjector").checked = room.amenities.projector
    }
  } else {
    roomForm.reset()
  }

  roomModal.classList.add("active")
}

function closeModalFunc() {
  roomModal.classList.remove("active")
  editingRoomId = null
  roomForm.reset()
}

createEditBtn.addEventListener("click", () => openModal(false))
closeModal.addEventListener("click", closeModalFunc)
cancelBtn.addEventListener("click", closeModalFunc)

// Close modal on outside click
roomModal.addEventListener("click", (e) => {
  if (e.target === roomModal) {
    closeModalFunc()
  }
})

// Form submission
roomForm.addEventListener("submit", (e) => {
  e.preventDefault()

  const roomData = {
    name: document.getElementById("roomName").value,
    description: document.getElementById("roomDescription").value,
    capacity: Number.parseInt(document.getElementById("roomCapacity").value),
    building: document.getElementById("roomBuilding").value,
    floor: document.getElementById("roomFloor").value,
    status: document.getElementById("roomStatus").value,
    startTime: document.getElementById("roomStartTime").value,
    endTime: document.getElementById("roomEndTime").value,
    amenities: {
      wifi: document.getElementById("amenityWifi").checked,
      powerSocket: document.getElementById("amenityPowerSocket").checked,
      projector: document.getElementById("amenityProjector").checked,
    },
  }

  if (editingRoomId) {
    // Edit existing room
    const index = rooms.findIndex((r) => r.id === editingRoomId)
    if (index !== -1) {
      rooms[index] = { ...rooms[index], ...roomData }
    }
  } else {
    // Create new room
    const newRoom = {
      id: Date.now(),
      ...roomData,
    }
    rooms.push(newRoom)
  }

  saveRooms()
  renderRooms()
  closeModalFunc()
})

// Global functions for onclick handlers
window.editRoom = (roomId) => {
  openModal(true, roomId)
}

window.bookRoom = (roomId) => {
  const room = rooms.find((r) => r.id === roomId)
  if (room) {
    alert(`Booking ${room.name}...\n\nThis would open a booking form in a real application.`)
  }
}

// Delete room functionality
window.deleteRoom = (roomId) => {
  const room = rooms.find((r) => r.id === roomId)
  if (room) {
    roomToDelete = room
    deleteRoomName.textContent = room.name
    deleteModal.classList.add("active")
  }
}

// Delete modal functions
function openDeleteModal(room) {
  roomToDelete = room
  deleteRoomName.textContent = room.name
  deleteModal.classList.add("active")
}

function closeDeleteModalFunc() {
  deleteModal.classList.remove("active")
  roomToDelete = null
}

// Delete modal event listeners
closeDeleteModal.addEventListener("click", closeDeleteModalFunc)
cancelDeleteBtn.addEventListener("click", closeDeleteModalFunc)

// Close delete modal on outside click
deleteModal.addEventListener("click", (e) => {
  if (e.target === deleteModal) {
    closeDeleteModalFunc()
  }
})

// Confirm delete
confirmDeleteBtn.addEventListener("click", () => {
  if (roomToDelete) {
    // Remove room from array
    const index = rooms.findIndex((r) => r.id === roomToDelete.id)
    if (index !== -1) {
      rooms.splice(index, 1)
      saveRooms()
      renderRooms()
      
      // Show success message
      showNotification(`Room "${roomToDelete.name}" has been deleted successfully.`, "success")
    }
    closeDeleteModalFunc()
  }
})

// Notification function
function showNotification(message, type = "info") {
  // Create notification element
  const notification = document.createElement("div")
  notification.className = `notification notification-${type}`
  notification.innerHTML = `
    <div class="notification-content">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 12l2 2 4-4"/>
        <circle cx="12" cy="12" r="10"/>
      </svg>
      <span>${message}</span>
    </div>
  `
  
  // Add to body
  document.body.appendChild(notification)
  
  // Show notification
  setTimeout(() => {
    notification.classList.add("show")
  }, 100)
  
  // Remove notification after 3 seconds
  setTimeout(() => {
    notification.classList.remove("show")
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification)
      }
    }, 300)
  }, 3000)
}

// Initial render
renderRooms()
