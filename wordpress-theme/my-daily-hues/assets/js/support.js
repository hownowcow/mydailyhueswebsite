const form = document.querySelector("#support-form");

form?.addEventListener("submit", (event) => {
  event.preventDefault();
  const data = new FormData(form);
  const name = String(data.get("name") || "").trim();
  const email = String(data.get("email") || "").trim();
  const message = String(data.get("message") || "").trim();
  const subject = encodeURIComponent(`My Daily Hues support request from ${name}`);
  const body = encodeURIComponent(`Name: ${name}\nEmail: ${email}\n\n${message}`);
  const recipient = window.mdhSupport?.email || "info@cowts.com";
  window.location.href = `mailto:${recipient}?subject=${subject}&body=${body}`;
});
