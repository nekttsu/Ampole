document.getElementById("registerForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  // IDs tavam sem "reg-" entao nao encontravam nada
  const data = {
    username: document.getElementById("reg-username").value,
    email: document.getElementById("reg-email").value,
    password: document.getElementById("reg-password").value,
    confirm: document.getElementById("reg-confirm").value
  };

  console.log("Enviando dados:", data);

  const res = await fetch("http://localhost:8080/register.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data)
  });

  const result = await res.json();
  alert(result.message);
});
