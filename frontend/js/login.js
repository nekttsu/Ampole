document.getElementById("loginForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const data = {
    username: document.getElementById("login-username").value,
    password: document.getElementById("login-password").value
  };
  // fetch tava buscando /backend/login.php
  const res = await fetch("http://localhost:8080/login.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data)
  });

  const result = await res.json();
  alert(result.message);

  if (result.success) {
    window.location.href = "dashboard.html";
  }
});
