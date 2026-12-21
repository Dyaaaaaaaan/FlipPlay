"use strict";

// Validasi form kontak pada halaman yang memiliki contactForm
const contactForm = document.querySelector("#contactForm");

if (contactForm) {
  const nameInput = document.querySelector("#name");
  const emailInput = document.querySelector("#email");
  const messageInput = document.querySelector("#message");
  const formMessage = document.querySelector("#formMessage");

  function showFormMessage(message, color) {
    formMessage.textContent = message;
    formMessage.style.color = color;
  }

  contactForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const name = nameInput.value.trim();
    const email = emailInput.value.trim();
    const message = messageInput.value.trim();

    if (name === "" || email === "" || message === "") {
      showFormMessage("Semua kolom wajib diisi.", "red");
      return;
    }

    if (!emailInput.validity.valid) {
      showFormMessage("Email Format not valid.", "red");
      return;
    }

    showFormMessage(
      `Thank you, ${name}! Form validated successfully.`,
      "green"
    );

    contactForm.reset();
  });
}
