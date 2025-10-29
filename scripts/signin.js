const signinForm = document.getElementById("signinForm")

signinForm.addEventListener("submit", (e) => {
  e.preventDefault()

  const email = document.getElementById("email").value
  const password = document.getElementById("password").value
  const remember = document.getElementById("remember").checked

  // Simple validation (in real app, this would be server-side)
  if (email && password) {
    console.log("[v0] Sign in attempt:", { email, remember })

    // Store session (simplified)
    if (remember) {
      localStorage.setItem("userSession", JSON.stringify({ email, loggedIn: true }))
    }

    // Redirect to dashboard
    window.location.href = "index.html"
  }
})
