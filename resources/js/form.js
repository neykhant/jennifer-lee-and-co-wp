
// document.addEventListener("DOMContentLoaded", function () {
//   const numberInputs = document.querySelectorAll(
//     '.valid-text-check .ginput_container.ginput_container_text input[type="text"]'
//   );

//   numberInputs.forEach((input) => {
//     // ✅ Allow only number keys (0–9), Backspace, Delete, Arrow keys, and Tab
//     input.addEventListener("keydown", (e) => {
//       const allowedKeys = [
//         "Backspace",
//         "Delete",
//         "ArrowLeft",
//         "ArrowRight",
//         "Tab",
//       ];

//       // Check if key is a number or allowed control key
//       if (
//         !(
//           (e.key >= "0" && e.key <= "9") || 
//           allowedKeys.includes(e.key)
//         )
//       ) {
//         e.preventDefault();
//       }
//     });

//     // ✅ Prevent pasting non-numeric values
//     input.addEventListener("paste", (e) => {
//       const paste = (e.clipboardData || window.clipboardData).getData("text");
//       if (!/^\d+$/.test(paste)) {
//         e.preventDefault();
//       }
//     });

//     // ✅ Remove non-numeric characters if somehow entered
//     input.addEventListener("input", () => {
//       input.value = input.value.replace(/\D/g, ""); // remove all non-digits
//     });
//   });
// });


 document.addEventListener("keydown", (e) => {
        if (
            e.target.matches('.valid-text-check .ginput_container.ginput_container_text input[type="text"]')
        ) {
            const allowedKeys = ["Backspace", "Delete", "ArrowLeft", "ArrowRight", "Tab"];
            if (!((e.key >= "0" && e.key <= "9") || allowedKeys.includes(e.key))) {
                e.preventDefault();
            }
        }
    });

    document.addEventListener("paste", (e) => {
        if (
            e.target.matches('.valid-text-check .ginput_container.ginput_container_text input[type="text"]')
        ) {
            const paste = (e.clipboardData || window.clipboardData).getData("text");
            if (!/^\d+$/.test(paste)) e.preventDefault();
        }
    });

    document.addEventListener("input", (e) => {
        if (
            e.target.matches('.valid-text-check .ginput_container.ginput_container_text input[type="text"]')
        ) {
            e.target.value = e.target.value.replace(/\D/g, "");
        }
    });