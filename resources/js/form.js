document.addEventListener("DOMContentLoaded", function () {
  // Select all number fields inside WPForms or Gravity Forms
  const numberInputs = document.querySelectorAll(
    '.ginput_container_number input[type="number"]'
  );

  numberInputs.forEach((input) => {
    // ✅ Prevent typing minus (-), plus (+), or 'e'
    input.addEventListener("keydown", (e) => {
      if (e.key === "-" || e.key === "e") {
        e.preventDefault();
      }
    });

    // ✅ Prevent pasting any negative number
    input.addEventListener("paste", (e) => {
      const paste = (e.clipboardData || window.clipboardData).getData("text");
      if (paste.includes("-")) {
        e.preventDefault();
      }
    });

    // ✅ Remove value if it somehow becomes negative (extra safety)
    input.addEventListener("input", () => {
      if (input.value < 0) {
        input.value = "";
      }
    });
  });
});
