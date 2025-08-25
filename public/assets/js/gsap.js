function homeAnim() {
  const buttons = document.querySelectorAll(".custom_pri_btn");
  buttons.forEach((btn) => {
    const btn1 = btn.querySelector(".custom_pri_div1");

    btn.addEventListener("mouseenter", () => {
      gsap.to(btn1, {
        x: 0,
        duration: 0.5,
        ease: "power2.out",
        zIndex: 30,
      });
    });

    btn.addEventListener("mouseleave", () => {
      gsap.to(btn1, {
        x: "-100%",
        duration: 0.5,
        ease: "power2.in",
      });
    });
  });

  const Sec_button = document.querySelectorAll(".custom_sec_btn");
  Sec_button.forEach((btn) => {
    const secBtn = btn.querySelector(".custom_sec_div1");
    const text = btn.querySelector(".secBtn-p");

    btn.addEventListener("mouseenter", () => {
      gsap.to(secBtn, {
        x: 0,
        duration: 0.5,
        ease: "power2.out",
        zIndex: 30,
      });

      gsap.to(text, {
        color: "#004e42",
        zIndex: 30,
        duration:0
      });
    });

    btn.addEventListener("mouseleave", () => {
      gsap.to(secBtn, {
        x: "-100%",
        duration: 0.5,
        ease: "power2.in",
      });

      gsap.to(text, {
        color: "#fff",
        zIndex: 31,
        duration:0
      });
    });
  });



  // btn refresh animation

  gsap.to(".Hero .btn", {
    scale: 1,
    duration: 0.1,
    opacity: 1,
    ease: "power2.out",
    delay: 0.35,
  });
  gsap.set(".Hero .btn", {
    scale: 0,
    opacity: 0,
  });

  // section 02 animaiton

  gsap.from(".section-02 .home_sec02_title", {
    y: 50,
    opacity: 0,
    duration: 0.5,

    scrollTrigger: {
      trigger: ".section-02",
      scoller: "body",
      start: "top 90%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  gsap.from(".section-02 .home_sec02_card", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    delay: 0.5,
    scrollTrigger: {
      trigger: ".section-02",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  gsap.from(".section-02 .home_sec02_card-p", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    delay: 0.5,
    scrollTrigger: {
      trigger: ".section-02",
      scoller: "body",
      start: "top 50%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section-02 .sec02-bottom-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    delay: 0.5,
    scrollTrigger: {
      trigger: ".section-02",
      scoller: "body",
      start: "top 20%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 03 animaiton

  gsap.from(".section03 .sec03-title", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    delay: 0.5,
    stagger: 0.15,
    scrollTrigger: {
      trigger: ".section03",
      scoller: "body",
      start: "top 90%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section03 .sec03-img", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    delay: 0.5,
    stagger: 0.15,
    scrollTrigger: {
      trigger: ".section03",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 04 animaiton

  gsap.from(".section04 .sec04_top", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    delay: 0.5,
    stagger: 0.15,
    scrollTrigger: {
      trigger: ".section04",
      scoller: "body",
      start: "top 85%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section04 .sec04_bottom", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    delay: 0.5,
    stagger: 0.15,
    scrollTrigger: {
      trigger: ".section04",
      scoller: "body",
      start: "top 85%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 05 animaiton

  gsap.from(".section05 .sec05-title", {
    scale: 0.6,
    opacity: 0,
    duration: 0.3,
    scrollTrigger: {
      trigger: ".section05",
      scoller: "body",
      scrub: 2,
      start: "top 100%",
      end: "top 50%",
    },
    filter: "blur(10px)",
  });

  // section 06 animaiton
  gsap.from(".sectino06 .sec06_p", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".sectino06",
      scoller: "body",
      start: "top 70%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".sectino06 .sec06_btn", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".sectino06",
      scoller: "body",
      start: "top 60%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 07 animaiton
  gsap.from(".section07 .sec07_btn", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section07",
      scoller: "body",
      start: "top 60%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 08 animaiton
  gsap.from(".section08 .sec08_top", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section08",
      scoller: "body",
      start: "top 75%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section08 .sec08_bottom", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section08",
      scoller: "body",
      start: "top 40%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 09 animaiton
  gsap.from(".section09 .sec09-title", {
    y: 30,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-head01", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 75%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-p01", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 70%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-head02", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 65%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-p02", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 60%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-head03", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 55%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-p03", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 50%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-head04", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 45%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-p04", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 40%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-head05", {
    scale: 0.3,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 35%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-btn", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 20%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section09 .sec09-muteText", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section09",
      scoller: "body",
      start: "top 10%",
      end: "top -100%",
    },
    filter: "blur(10px)",
    filter: "blur(10px)",
  });

  // section 10 animaiton
  gsap.from(".section10 .sec10-img", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section10",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section10 .sec10-p", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section10",
      scoller: "body",
      start: "top 45%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section10 .sec10-btn", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section10",
      scoller: "body",
      start: "top 35%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 12 animaiton
  gsap.from(".section12 .sec12-img", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section12",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section12 .sec12-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section12",
      scoller: "body",
      start: "top 75%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 13 animaiton
  gsap.from(".section13 .sec13-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section13",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 14 animaiton
  gsap.from(".sectino14 .sec14-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".sectino14",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 15 animaiton
  gsap.from(".section15 .sec15-title", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section15",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  gsap.from(".section15 .sec15-card-name", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section15",
      scoller: "body",
      start: "top 30%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section15 .sec15-card-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section15",
      scoller: "body",
      start: "top 20%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 16 animaiton
  gsap.from(".sectino16 .sec16-head", {
    y: 40,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".sectino16",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".sectino16 .sec16-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".sectino16",
      scoller: "body",
      start: "top 70%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 17 animaiton

  gsap.from(".section17 .sec17-img", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section17",
      scoller: "body",
      start: "top 70%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section17 .sec17-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section17",
      scoller: "body",
      start: "top 60%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 18 animaiton

  gsap.from(".section18 .sec18-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section18",
      scoller: "body",
      start: "top 70%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });
  gsap.from(".section18 .sec18-btn", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section18",
      scoller: "body",
      start: "top 65%",
      end: "top -100%",
    },
    filter: "blur(10px)",
  });

  // section 19 animaiton

  gsap.from(".section19 .sec19-text", {
    scale: 0.6,
    opacity: 0,
    duration: 0.5,
    scrollTrigger: {
      trigger: ".section19",
      scoller: "body",
      start: "top 80%",
      end: "top -100%",
    },
  });
}
homeAnim();




function productAnim(){

let countElements = document.querySelectorAll(".count");

countElements.forEach((countEl) => {
  let targetVal = parseInt(countEl.getAttribute("targetValue"));
  let counter = { val: 0 };

  gsap.fromTo(
    counter,
    { val: 0 },
    {
      val: targetVal,
      duration: 1.4,
      onUpdate: function () {
        countEl.textContent = Math.floor(counter.val) + "%";
      },
      scrollTrigger: {
        trigger: ".countTrigger",
        scroller: "body",
        start: "top 55%",
        once: true,
        // markers: true,
      }
    }
  );
});

}
productAnim();


var main = document.querySelector(".mainImageDiv");
var cursor = document.querySelector(".cursor");


 
cursor.style.display = "none";
main.addEventListener("mouseenter", () => {
  cursor.style.display = "block";
});
main.addEventListener("mouseleave", () => {
  cursor.style.display = "none";
});

main.addEventListener("mousemove", function (dets) {
  var rect = main.getBoundingClientRect(); 

 gsap.to(cursor, {
  x: dets.clientX - rect.left - 260, 
  y: dets.clientY - rect.top - 250,
  duration: 0,
});
}); 






