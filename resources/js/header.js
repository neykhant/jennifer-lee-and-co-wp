// document.addEventListener("DOMContentLoaded", () => {
//   const menuLink = document.querySelector(
//     ".primary-menu-menu-container .primary-menu-li:nth-child(2) > a"
//   );

//   if (menuLink) {
//     menuLink.addEventListener("click", (e) => {
//       e.preventDefault();
//       const section = document.querySelector("#home-page-gallery");
//       if (!section) return;

//       const headerOffset = 100; // adjust if header overlaps
//       const offsetTop =
//         section.getBoundingClientRect().top + window.scrollY - headerOffset;

//       window.scrollTo({
//         top: offsetTop,
//         behavior: "smooth",
//       });
//     });
//   } else {
//     console.warn("Menu link not found");
//   }
// });
