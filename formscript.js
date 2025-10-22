document.getElementById("contactForm").addEventListener("submit", function(event) {
  let name = document.getElementById("name").value.trim();
  let email = document.getElementById("email").value.trim();
  let message = document.getElementById("message").value.trim();

  let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

  if (name === "" || email === "" || message === "") {
    alert("⚠️ Please fill in all fields!");
    event.preventDefault();
    return;
  }

  if (!email.match(emailPattern)) {
    alert("⚠️ Please enter a valid email address!");
    event.preventDefault();
    return;
  }
});
