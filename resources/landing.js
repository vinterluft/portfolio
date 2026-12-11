const swinger = document.getElementById("swinger");

gsap.fromTo(
  swinger,
  { rotate: 105 },
  { rotate: 65, duration: 1.5, ease: "power1.inOut", repeat: -1, yoyo: true },
);
