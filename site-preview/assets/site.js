const header = document.querySelector(".site-header");
const toggle = document.querySelector(".nav-toggle");
if (header && toggle) {
  toggle.addEventListener("click", () => {
    const open = header.classList.toggle("open");
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
  });
}

const form = document.querySelector("#quote-form");
if (form) {
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const data = new FormData(form);
    const lines = [
      `Name: ${data.get("name") || ""}`,
      `Email: ${data.get("email") || ""}`,
      `Number: ${data.get("number") || ""}`,
      `Address: ${data.get("address") || ""}`,
      "",
      `${data.get("comment") || ""}`,
    ];
    const href = "mailto:info@kttsolologistics.co.za"
      + "?subject=" + encodeURIComponent("Delivery request")
      + "&body=" + encodeURIComponent(lines.join("\n"));
    window.location.href = href;
  });
}
