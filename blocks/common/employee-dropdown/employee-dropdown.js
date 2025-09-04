    // const button = document.getElementById("dropdownButton");
    // const menu = document.getElementById("dropdownMenu");

    // button.addEventListener("click", () => {
    //     menu.classList.toggle("hidden");
    // });

    // // Optional: close dropdown when clicking outside
    // document.addEventListener("click", (e) => {
    //     if (!button.contains(e.target) && !menu.contains(e.target)) {
    //         menu.classList.add("hidden");
    //     }
    // });

    // drop.js
document.addEventListener("DOMContentLoaded", () => {
    // Loop all dropdown buttons by id prefix
    document.querySelectorAll("[id^='dropdownButton_']").forEach(button => {
        const dropdownId = button.id.replace("dropdownButton_", "");
        const menu = document.getElementById("dropdownMenu_" + dropdownId);

        if (!menu) return;

        button.addEventListener("click", (e) => {
            e.stopPropagation(); // prevent immediate close
            menu.classList.toggle("hidden");
        });

        // Close when clicking outside
        document.addEventListener("click", (e) => {
            if (!button.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add("hidden");
            }
        });
    });
});
