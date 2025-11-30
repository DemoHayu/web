document.addEventListener("DOMContentLoaded", () => {
  const openers = document.querySelectorAll("[data-open]");
  const closers = document.querySelectorAll("[data-close]");
  const deleteButtons = document.querySelectorAll("[data-delete-action]");

  function open(id) {
    const m = document.getElementById(id);
    if (m) m.classList.add("open");
  }
  function close(id) {
    const m = document.getElementById(id);
    if (m) m.classList.remove("open");
  }

  openers.forEach((btn) => {
    btn.addEventListener("click", () => {
      const id = btn.getAttribute("data-open");
      const modal = document.getElementById(id);
      if (!modal) return;
      const form = modal.querySelector("form");
      if (form && btn.dataset.actionUpdate) {
        const itemId = btn.dataset.id;
        form.action = window.BASE_URL + btn.dataset.actionUpdate + itemId;
      }
      // Fill inputs
      const inputs = modal.querySelectorAll(
        "input[name], select[name], textarea[name]"
      );
      inputs.forEach((el) => {
        const name = el.name;
        if (btn.dataset.hasOwnProperty(name)) {
          el.value = btn.dataset[name];
        }
      });
      // Fill show fields
      const fields = modal.querySelectorAll("[data-field]");
      fields.forEach((el) => {
        const key = el.getAttribute("data-field");
        if (btn.dataset.hasOwnProperty(key)) {
          el.textContent = btn.dataset[key];
        }
      });
      open(id);
    });
  });

  closers.forEach((btn) =>
    btn.addEventListener("click", () => {
      const id = btn.getAttribute("data-close");
      close(id);
    })
  );

  deleteButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      if (!confirm("Hapus data ini?")) return;
      const actionBase = btn.getAttribute("data-delete-action");
      const id = btn.getAttribute("data-id");
      const form = document.getElementById("global-delete-form");
      form.action = window.BASE_URL + actionBase + id;
      form.submit();
    });
  });
});
