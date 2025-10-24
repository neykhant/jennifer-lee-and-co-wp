// document.addEventListener("DOMContentLoaded", function () {
//   // Select all number fields inside WPForms or Gravity Forms
//   const numberInputs = document.querySelectorAll(
//     '.valid-text-check .ginput_container.ginput_container_text input[type="text"]'
//   );
//   numberInputs.forEach((input) => {
//     // ✅ Prevent typing minus (-), plus (+), or 'e'
//     input.addEventListener("keydown", (e) => {
//       if (e.key === "-" || e.key === "e") {
//         e.preventDefault();
//       }
//     });

//     // ✅ Prevent pasting any negative number
//     input.addEventListener("paste", (e) => {
//       const paste = (e.clipboardData || window.clipboardData).getData("text");
//       if (paste.includes("-")) {
//         e.preventDefault();
//       }
//     });

//     // ✅ Remove value if it somehow becomes negative (extra safety)
//     input.addEventListener("input", () => {
//       if (input.value < 0) {
//         input.value = "";
//       }
//     });
//   });
// });



document.addEventListener("DOMContentLoaded", function () {
  const numberInputs = document.querySelectorAll(
    '.valid-text-check .ginput_container.ginput_container_text input[type="text"]'
  );

  numberInputs.forEach((input) => {
    // ✅ Allow only number keys (0–9), Backspace, Delete, Arrow keys, and Tab
    input.addEventListener("keydown", (e) => {
      const allowedKeys = [
        "Backspace",
        "Delete",
        "ArrowLeft",
        "ArrowRight",
        "Tab",
      ];

      // Check if key is a number or allowed control key
      if (
        !(
          (e.key >= "0" && e.key <= "9") || 
          allowedKeys.includes(e.key)
        )
      ) {
        e.preventDefault();
      }
    });

    // ✅ Prevent pasting non-numeric values
    input.addEventListener("paste", (e) => {
      const paste = (e.clipboardData || window.clipboardData).getData("text");
      if (!/^\d+$/.test(paste)) {
        e.preventDefault();
      }
    });

    // ✅ Remove non-numeric characters if somehow entered
    input.addEventListener("input", () => {
      input.value = input.value.replace(/\D/g, ""); // remove all non-digits
    });
  });
});
