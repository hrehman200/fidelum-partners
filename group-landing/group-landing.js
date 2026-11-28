(function () {
  "use strict";

  document.documentElement.classList.remove("no-js");

  var reveals = document.querySelectorAll(".fg-reveal");
  if ("IntersectionObserver" in window && reveals.length) {
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-in");
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: "0px 0px -10% 0px" }
    );
    reveals.forEach(function (el) {
      io.observe(el);
    });
    // Safety: reveal anything still hidden after first paint window.
    window.setTimeout(function () {
      reveals.forEach(function (el) {
        if (!el.classList.contains("is-in")) {
          el.classList.add("is-in");
        }
      });
    }, 1200);
  } else {
    reveals.forEach(function (el) {
      el.classList.add("is-in");
    });
  }

})();
