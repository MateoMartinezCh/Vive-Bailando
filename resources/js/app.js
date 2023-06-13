import "./bootstrap";
import "flowbite";
import Alpine from "alpinejs";

// Initialization for ES Users
import {
    Input,
    Ripple,
    initTE,
  } from "tw-elements";
  
  initTE({ Input, Ripple });

window.Alpine = Alpine;

Alpine.start();

window.addEventListener("scroll", function () {
  var video = document.getElementById("myVideo");
  var overlay = document.getElementById("darkOverlay");

  var scrollPosition =
    window.pageYOffset || document.documentElement.scrollTop;
  var targetPosition = 700; // Altura a la que el video estará completamente tapado
  var maxOpacity = 0.99; // Opacidad máxima cuando el video esté tapado por completo
  var overlayOpacity = Math.min(
    scrollPosition / targetPosition,
    maxOpacity
  );

  overlay.style.transition = "background-color 0.5s"; // Ajusta la duración de la transición según tus necesidades
  overlay.style.backgroundColor = `rgba(9, 20, 44, ${overlayOpacity})`;
});


