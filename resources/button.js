const button = document.querySelector(".btn");

if (button) {
  button.addEventListener("mouseenter", () => {
    gsap.to(button, {
      y: -5,
      rotation: gsap.utils.random(-5, 5),
      scale: 1.04,
      color: "#fefffc",
      borderColor: "#573280",
      backgroundColor: "#573280",
      duration: 0.7,
      ease: "back.out(2.2)",
      overwrite: "auto",
    });
  });

  button.addEventListener("mouseleave", () => {
    gsap.to(button, {
      y: 0,
      rotation: 0,
      scale: 1,
      color: "#9792e3",
      borderColor: "#9792e3",
      backgroundColor: "transparent",
      duration: 0.45,
      ease: "elastic.out(1, 0.5)",
      overwrite: "auto",
    });
  });
}
