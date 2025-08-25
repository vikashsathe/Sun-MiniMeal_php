window.addEventListener("DOMContentLoaded", function () {
  const nav = document.querySelector(".navbar");

  if (window.location.pathname === "/") {
    nav.style.background = "transparent";
  } else {
    nav.style.background = "#004e42";
  }

  window.addEventListener("scroll", function () {
    if (window.scrollY > 0) {
      nav.classList.add("scrolled");
    } else {
      nav.classList.remove("scrolled");
    }
  });
});

const sidebar = document.getElementById("full");
const openBtn = document.querySelector(".menu");
const closeBtn = document.querySelector(".close");

openBtn.addEventListener("click", () => {
  sidebar.classList.add("open");
});

closeBtn.addEventListener("click", () => {
  sidebar.classList.remove("open");
});

// nav_minimeal
var nav_minimeal_open = document.querySelector(".nav_minimeal_open");
var nav_minimeal = document.querySelector(".nav_minimeal");
var navMid = document.querySelector(".navMid");

nav_minimeal_open.addEventListener("mouseenter", () => {
  nav_minimeal.classList.add("show");
});

nav_minimeal.addEventListener("mouseleave", () => {
  nav_minimeal.classList.remove("show");
});

const wordLimit = 28;

document.querySelectorAll(".sec15-card-text").forEach((para) => {
  const fullText = para.getAttribute("data-full-text");
  const toggleBtn = para.parentElement.querySelector(".sec15-card-toggle");
  const msgDate = para.parentElement.querySelector(".msgDate");

  if (!fullText || fullText.trim() === "") {
    para.textContent = "";
    if (toggleBtn) toggleBtn.style.display = "none";
    if (msgDate) msgDate.style.display = "block";
    return;
  }

  const words = fullText.trim().split(/\s+/);

  if (words.length > wordLimit) {
    const shortText = words.slice(0, wordLimit).join(" ") + `...`;
    para.textContent = shortText;
    let isExpanded = false;

    if (toggleBtn) {
      toggleBtn.style.display = "block";
      toggleBtn.textContent = "mehr";
      toggleBtn.classList.remove("text-stop");
      toggleBtn.classList.add("text-play");
    }

    if (msgDate) msgDate.style.display = "none";
    toggleBtn.addEventListener("click", () => {
      if (isExpanded) {
        para.textContent = shortText;
        toggleBtn.textContent = "mehr";
        toggleBtn.classList.remove("text-stop");
        toggleBtn.classList.add("text-play");

        console.log(toggleBtn);
        if (msgDate) msgDate.style.display = "none";
        isExpanded = false;
      } else {
        para.textContent = fullText;
        toggleBtn.textContent = "weniger";
        toggleBtn.classList.remove("text-play");
        toggleBtn.classList.add("text-stop");

        console.log(toggleBtn);
        if (msgDate) msgDate.style.display = "block";
        isExpanded = true;
      }
    });
  } else {
    para.textContent = fullText;
    if (toggleBtn) toggleBtn.style.display = "none";
    if (msgDate) msgDate.style.display = "block";
  }
});

function msgScroll() {
  $(document).ready(function () {
    var owl = $("#owl-demo");

    owl.owlCarousel({
      autoPlay: 2000,
      items: 4,
      itemsDesktop: [1000, 4],
      itemsDesktopSmall: [900, 2],
      itemsTablet: [600, 1],
      itemsMobile: false,
    });

    $(document).on("click", ".next", function () {
      owl.trigger("owl.next");
    });

    $(document).on("click", ".prev", function () {
      owl.trigger("owl.prev");
    });

    $(document).on("click", ".text-play", function () {
      owl.trigger("owl.play", 2000);
    });

    $(document).on("click", ".text-stop", function () {
      owl.trigger("owl.stop");
    });
  });
}
msgScroll();

function changeImage(el) {
  document.getElementById("mainImage").src = el.src;
}

// prudcut image scale Demo

var mainImagePro = document.querySelector(".pro_scale_image");
var sideDiv = document.querySelector(".imageScale");
var mainImgeScale = document.querySelector("#mainImage");
var cursor = document.querySelector(".cursor");

mainImagePro.addEventListener("mousemove", (e) => {
  if (window.innerWidth < 992) {
    sideDiv.style.display = "none";
    cursor.style.display = "none";
    return;
  }

  sideDiv.style.display = "inline";
  sideDiv.style.zIndex = "2";
  mainImagePro.style.cursor = "crosshair";

  let effectImg = mainImagePro.getBoundingClientRect();
  let x = e.clientX - effectImg.left;
  let y = e.clientY - effectImg.top;
  let xPercent = (x / effectImg.width) * 100;
  let yPercent = (y / effectImg.height) * 100;

  sideDiv.style.backgroundImage = `url(${mainImagePro.src})`;
  sideDiv.style.backgroundSize = "350% 350%";
  sideDiv.style.backgroundRepeat = "no-repeat";
  sideDiv.style.backgroundPosition = "center";

  sideDiv.style.backgroundPosition = `${xPercent}% ${yPercent}%`;
});

mainImagePro.addEventListener("mouseleave", () => {
  sideDiv.style.display = "none";
});

let currentIndex = 0;

function showImage(index) {
  const mainImage = document.getElementById("mainImage");
  mainImage.src = images[index];

  const thumbs = document.querySelectorAll(".thumb-img");

  if (index >= 0 && index < thumbs.length) {
    thumbs[index].scrollIntoView({
      behavior: "smooth",
      block: "center",
    });
  }
}

function changeImage(img) {
  const mainImage = document.getElementById("mainImage");
  mainImage.src = img.src;
  currentIndex = images.findIndex((src) => src === img.src);
}

function prevImage() {
  if (currentIndex > 0) {
    currentIndex--;
    showImage(currentIndex);
  }
}

function nextImage() {
  if (currentIndex < images.length - 1) {
    currentIndex++;
    showImage(currentIndex);
  }
}

// product section 03

document.querySelectorAll("#pro04_collap .collapse").forEach((el) => {
  el.addEventListener("show.bs.collapse", function () {
    const icon = this.previousElementSibling.querySelector("img");
    icon.src = "../assets/image/Product_img/minus-solid.svg";
    icon.classList.add("rotate");
  });

  el.addEventListener("hide.bs.collapse", function () {
    const icon = this.previousElementSibling.querySelector("img");
    icon.src = "../assets/image/Product_img/plus-solid.svg";
    icon.classList.remove("rotate");
  });
});

// Home section 05

document.querySelectorAll("#homeSec_05 .collapse").forEach((el) => {
  el.addEventListener("show.bs.collapse", function () {
    const icon = this.previousElementSibling.querySelector("img");
    icon.src = "../assets/image/Home_img/subtract-line.svg";
    icon.classList.add("rotate");
  });

  el.addEventListener("hide.bs.collapse", function () {
    const icon = this.previousElementSibling.querySelector("img");
    icon.src = "../assets/image/Home_img/add-line.svg";
    icon.classList.remove("rotate");
  });
});

var sideImgDiv = document.querySelector(".sideImg");
var thumbs = sideImgDiv.querySelectorAll(".thumb-img");
var slideDownArrow = document.querySelector(".slideDownArrow");
var slideUpArrow = document.querySelector(".slideUpArrow");

if (thumbs.length > 5) {
  sideImgDiv.style.overflowY = "scroll";
  sideImgDiv.style.maxHeight = "500px";
  sideImgDiv.style.scrollbarWidth = "none";
}
function toggleArrows() {
  if (window.innerWidth < 576) {
    slideDownArrow.style.display = "none";
    slideUpArrow.style.display = "none";
  } else {
    slideDownArrow.style.display = "block";
    slideUpArrow.style.display = "block";
  }
}

window.addEventListener("resize", toggleArrows);
toggleArrows();

let lastScrollTop = 0;
sideImgDiv.addEventListener("scroll", () => {
  let currentScroll = sideImgDiv.scrollTop;
  let maxScroll = sideImgDiv.scrollHeight - sideImgDiv.clientHeight;

  if (currentScroll === 0) {
    console.log("Reached top");
    slideUpArrow.classList.add("d-none");
  } else if (currentScroll >= maxScroll) {
    console.log("Reached bottom");
    slideDownArrow.classList.add("d-none");
  } else if (currentScroll > lastScrollTop) {
    console.log("Scrolling down");
    slideUpArrow.classList.remove("d-none");
  } else if (currentScroll < lastScrollTop) {
    console.log("Scrolling up");
    slideDownArrow.classList.remove("d-none");
  }

  lastScrollTop = currentScroll;
});

// Home Bottom dropDownMessage

function setActive(link, divId) {
  document
    .querySelectorAll(".nav-link")
    .forEach((el) => el.classList.remove("active"));
  link.classList.add("active");
  document
    .querySelectorAll(".dropDownMessage")
    .forEach((el) => el.classList.add("d-none"));
  document.getElementById(divId).classList.remove("d-none");
}

// mesasageDiv

const container = document.getElementById("review-container");
const nextBtn = document.getElementById("next-btn");
const prevBtn = document.getElementById("prev-btn");

const getCardWidth = () => {
  const card = container.querySelector(".flex-shrink-0");
  return card ? card.offsetWidth + 16 : 0;
};

const getMaxScroll = () => {
  return container.scrollWidth - container.clientWidth;
};

nextBtn.addEventListener("click", () => {
  const cardWidth = getCardWidth();
  if (container.scrollLeft + cardWidth >= getMaxScroll()) {
    container.scrollLeft = 0;
  } else {
    container.scrollLeft += cardWidth;
  }
});

prevBtn.addEventListener("click", () => {
  const cardWidth = getCardWidth();
  if (container.scrollLeft - cardWidth < 0) {
    container.scrollLeft = getMaxScroll();
  } else {
    container.scrollLeft -= cardWidth;
  }
});

// cart js

function updateCartCount() {
  fetch("/cart-count")
    .then((res) => res.json())
    .then((data) => {
      const count = data.count || 0;
      document.getElementById("cart-count").innerText = count;
    });
}
function priceIncrease() {
  const allCarts = document.querySelectorAll(".cart-item");
  const totalBox = document.querySelector(".total-price");
  const discount = document.querySelector(".discount");
  const finalPrice = document.querySelector(".finalPrice");
  const addCoupon = document.querySelector(".addCoupon");
  const couponSeciton = document.querySelector(".couponSeciton");

  const coupons = [
    { code: "flat5", discount: "5%" },
    { code: "flat10", discount: "10%" },
    { code: "flat15", discount: "15%" },
    { code: "flat20", discount: "20%" },
    { code: "flat25", discount: "25%" },
    { code: "flat30", discount: "30%" },
  ];

  addCoupon.addEventListener("click", () => {
    const code = couponSeciton.value.toLowerCase();
    const found = coupons.find((c) => c.code === code);

    if (found) {
      const discountPercent = parseFloat(found.discount.replace("%", ""));
      const total = parseFloat(totalBox.innerHTML.replace(" €", ""));
      const discountAmount = (total * discountPercent) / 100;
      discount.innerHTML = discountAmount.toFixed(2) + " €";
      const finalPric = total - discountAmount;
      finalPrice.innerHTML = finalPric.toFixed(2) + " €";
    } else {
      alert("Invalid Coupon !");
    }
  });

  function updateTotal() {
    let total = 0;
    allCarts.forEach((cart) => {
      const input = cart.querySelector(".cart_in");
      const price = cart.querySelector(".price");
      const base = parseFloat(price.dataset.base);
      let qty = parseInt(input.value);
      total += base * qty;
    });

    totalBox.innerHTML = total.toFixed(2) + " €";

    const dis = parseFloat(discount.innerHTML.replace(" €", ""));
    const finalPric = total - dis;
    finalPrice.innerHTML = finalPric.toFixed(2) + " €";
    localStorage.setItem("finalPrice", finalPric.toFixed(2));
  }

  allCarts.forEach((cart) => {
    const minus = cart.querySelector(".ri-subtract-line");
    const input = cart.querySelector(".cart_in");
    const plus = cart.querySelector(".ri-add-fill");
    const price = cart.querySelector(".price");
    const close = cart.querySelector(".ri-close-line");
    const confirmDelete = document.querySelector("#confirmDelete");

    const itemId = cart.dataset.id;

    const basePrice = parseFloat(price.dataset.base);
    let val = parseInt(input.value);
    price.innerHTML = (val * basePrice).toFixed(2) + " €";

    minus.addEventListener("click", () => {
      if (val <= 0) return;

      val--;
      input.value = val;
      price.innerHTML = (val * basePrice).toFixed(2) + " €";
      updateTotal();

      if (val === 0) {
        fetch("/remove-from-cart", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ id: itemId }),
        })
          .then((res) => res.json())
          .then((data) => {
            if (data.success) {
              cart.remove();
              updateTotal();
              updateCartCount();

              const remainingCarts = document.querySelectorAll(".cart-item");
              if (remainingCarts.length === 0) {
                location.reload();
              }
            }
          });
      } else {
        fetch("/update-cart", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ id: itemId, qty: val }),
        })
          .then((res) => res.json())
          .then(() => updateCartCount());
      }
    });

    plus.addEventListener("click", () => {
      val += 1;
      input.value = val;
      price.innerHTML = (val * basePrice).toFixed(2) + " €";
      updateTotal();
      fetch("/update-cart", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ id: itemId, qty: val }),
      })
        .then((res) => res.json())
        .then(() => updateCartCount());
    });

    close.addEventListener("click", () => {
      fetch("/remove-from-cart", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ id: itemId }),
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            cart.remove();
            updateTotal();
            updateCartCount();
            location.reload();
          }
        });
    });
  });
  updateTotal();

  const total = parseFloat(totalBox.innerHTML.replace(" €", ""));
  const dis = parseFloat(discount.innerHTML.replace(" €", ""));
  const finalPric = total - dis;
  finalPrice.innerHTML = finalPric.toFixed(2) + " €";
}

function addressDisplay() {
  const addressContainer = document.querySelector(".addressContainer");
  const addressCard = document.querySelector(".addressCard");
  const close = document.querySelector(".ri-close-large-line");
  const addressBtns = document.querySelectorAll(".addressBtn");
  const cancel = document.querySelector(".cancel");

  addressBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      addressContainer.classList.remove("d-none");
      setTimeout(() => {
        addressContainer.classList.add("show");
      }, 5);
    });
  });

  close.addEventListener("click", () => {
    hidePopup();
  });

  cancel.addEventListener("click", () => {
    hidePopup();
  });

  addressContainer.addEventListener("click", (e) => {
    if (!addressCard.contains(e.target)) {
      hidePopup();
    }
  });

  function hidePopup() {
    addressContainer.classList.remove("show");
    setTimeout(() => {
      addressContainer.classList.add("d-none");
    }, 300);
  }
}

checkoutBtn.addEventListener("click", checkoutFunc);

function checkoutFunc() {
  const checkoutContainer = document.querySelector(".checkoutContainer");
  const paymentDiv = document.querySelector(".paymentDiv");
  const paymentClose = document.querySelector(".paymentClose");
  const paymentcancel = document.querySelector(".paymentcancel");

  checkoutContainer.classList.remove("d-none");
  setTimeout(() => {
    checkoutContainer.classList.add("show");
  }, 0);

  paymentClose.addEventListener("click", hidePopup, { once: true });
  paymentcancel.addEventListener("click", hidePopup, { once: true });

  checkoutContainer.addEventListener(
    "click",
    (e) => {
      if (!paymentDiv.contains(e.target)) {
        hidePopup();
      }
    },
    { once: true }
  );

  function hidePopup() {
    checkoutContainer.classList.remove("show");
    setTimeout(() => {
      checkoutContainer.classList.add("d-none");
    }, 300);
  }
}

function countryDataChnage() {
  const statesByCountry = {
    India: [
      "Andhra Pradesh",
      "Arunachal Pradesh",
      "Assam",
      "Bihar",
      "Chhattisgarh",
      "Goa",
      "Gujarat",
      "Haryana",
      "Himachal Pradesh",
      "Jharkhand",
      "Karnataka",
      "Kerala",
      "Madhya Pradesh",
      "Maharashtra",
      "Manipur",
      "Meghalaya",
      "Mizoram",
      "Nagaland",
      "Odisha",
      "Punjab",
      "Rajasthan",
      "Sikkim",
      "Tamil Nadu",
      "Telangana",
      "Tripura",
      "Uttar Pradesh",
      "Uttarakhand",
      "West Bengal",
      "Delhi",
      "Jammu & Kashmir",
    ],
    USA: [
      "California",
      "Texas",
      "Florida",
      "New York",
      "Illinois",
      "Pennsylvania",
    ],
    UK: ["England", "Scotland", "Wales", "Northern Ireland"],
    Japan: ["Hokkaido", "Tohoku", "Kanto", "Chubu"],
    Australia: [
      "New South Wales",
      "Victoria",
      "Queensland",
      "Western Australia",
    ],
    Germany: ["Bavaria", "Berlin", "Hamburg", "Hesse"],
    France: ["Île-de-France", "Brittany"],
    China: ["Beijing", "Shanghai", "Guangdong"],
    Italy: ["Lombardy", "Lazio", "Sicily"],
    UAE: ["Abu Dhabi", "Dubai", "Sharjah"],
  };

  const countryCodes = {
    India: "+91",
    USA: "+1",
    UK: "+44",
    Japan: "+81",
    Australia: "+61",
    Germany: "+49",
    France: "+33",
    China: "+86",
    Italy: "+39",
    UAE: "+971",
  };

  const countrySel = document.getElementById("country");
  const stateSel = document.getElementById("state");
  const codeSel = document.getElementById("country_code");

  countrySel.addEventListener("change", () => {
    const country = countrySel.value;

    const states = statesByCountry[country] || [];
    stateSel.innerHTML = "<option selected disabled>Select State</option>";
    states.forEach((state) => {
      const opt = document.createElement("option");
      opt.value = state;
      opt.textContent = state;
      stateSel.appendChild(opt);
    });

    const code = countryCodes[country];
    for (let i = 0; i < codeSel.options.length; i++) {
      if (codeSel.options[i].value === code) {
        codeSel.selectedIndex = i;
        break;
      }
    }
  });
}
