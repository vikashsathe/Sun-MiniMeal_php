<?= view('layout/header') ?>
<section class="bg-white">
    <div class="container">
        <div class="row">
            <div class="py-5 col-12 d-flex justify-content-center">
                <div class="col-6 px-3 py-4 d-flex justify-content-center">
                    <div class="col-8 mt-50">
                        <p class="fs-14 shopIcon"><i class="ri-arrow-left-line"></i> <i
                                class="ri-store-line p-1 bor rounded-5"></i> SUN AG</p>
                        <p class="fs-14 backIcon d-none"><i class="ri-arrow-left-line"></i> BACK</p>

                        <p class="fs-18 pt-5">Choose a currency:</p>
                        <div class="d-flex justify-content-between">
                            <div class="col-6 rounded-2 bor d-flex px-3 py-2 gap-2 align-items-center inrDiv"
                                style="width:48%; cursor: pointer;">
                                <img src="https://js.stripe.com/v3/fingerprinted/img/FlagIcon-IN-6a39178b5f1aad80f20d542659e2ac98.svg"
                                    alt="">
                                    <div>
                                        <span class="" id="">₹</span>
                                <span class="final-price-box" id="inr">0.00</span>
                                </div>
                            </div>
                            <div class="col-6 rounded-2 bor d-flex px-3 py-2 gap-2 align-items-center euroDiv"
                                style="width:48%; cursor: pointer;">
                                <img src="https://js.stripe.com/v3/fingerprinted/img/FlagIcon-EU-80d53aa74e8cf703577cb29d7cf745bd.svg"
                                    alt="">
                                    <div>
                                    <span class="" id="">€</span>
                                    <span class="" id="euro">0.00</span>
                                    </div>
                            </div>
                        </div>
                        <div class="position-relative">
                        <p class="text-muted fs-13 m-0 pt-2 px-1 inputBottomText">Exchange rate and fees of your bank may apply</p>
                        <p class="text-muted position-absolute w-50 fs-13 m-0 pt-2 rounded-2 px-2 py-3 bg-white popupMsg d-none" style="left:80px;top:30px ;text-align:justify;box-shadow: rgba(0, 0, 0, 0.16) 0px 10px 36px 0px, rgba(0, 0, 0, 0.06) 0px 0px 0px 1px;">This message includes 4% fee to guarantee the exchange rate during checkout</p>
                        </div>

                        <div class="d-flex pt-5 justify-content-between">
                            <p>Minimeal</p>
                            <p class="selectPrice">0.00 €</p>
                        </div>

                    </div>
                </div>
                <div class="col-6 px-3 py-4 d-flex justify-content-center">
                    <div class="col-8 mt-50 bor rounded-3 px-4 py-3" style="box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;">
                        <div class="px-3 mb-2 text-dark d-flex justify-content-between align-items-center">
                            <h4>link</h4>
                            <h5 class="text-mute">...</h5>
                        </div>
                        <h5 class="px-5 text-dark">Verify your phone number</h5>
                        <p class="mt-3 fs-16 px-5">Before we can send a code to your email, we need to verify additional information about you. Please enter your phone number ending in ••12.</p>
                        <div class="bor px-1 d-flex rounded-2 m-2 mt-4">
                        <select class="m-1 p-2 col-2 text-center rounded-2 bg-light" name="country" id="">
                            <option value="IN">+91</option>
                            <option value="US">+1</option>
                            <option value="GB">+44</option>
                            <option value="CA">+1</option>
                            <option value="AU">+61</option>
                        </select>
                        <input type="text" class="form-control fs-18 fw-light m-0 p-2 rounded-2 border-0" placeholder="0812345678" style="letter-spacing: 1px">
                        </div>
                         <div class="bor p-2 mt-4 text-center d-flex rounded-2 m-2 fs-18 fw-semibold text-muted justify-content-center align-items-center" style="cursor: pointer; background-color: #00D66F;">
                            Verify
                         </div>
                         <div class="bor p-2 mt-2 text-center d-flex rounded-2 m-2 fs-18 fw-semibold justify-content-center align-items-center" style="cursor: pointer;">
                            Back
                         </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<?= view('layout/footer') ?>


<script>
    const euroInput = document.getElementById("euro");
    const inrSpan = document.getElementById("inr");
    const selectPrice = document.querySelector(".selectPrice");
    const euroDiv = document.querySelector(".euroDiv");
    const inrDiv = document.querySelector(".inrDiv");
    const inputBottomText = document.querySelector(".inputBottomText");

    const rate = 104.3523;
    const savedPrice = localStorage.getItem("finalPrice");

    let euroValue = 0;
    let inrValue = 0;

    if (savedPrice) {
        euroValue = parseFloat(savedPrice);
        inrValue = euroValue * rate;

        euroInput.innerText = euroValue.toFixed(2);
        inrSpan.innerText = inrValue.toFixed(2);

        selectPrice.innerText = `${euroValue.toFixed(2)} €`;
    }

    euroDiv.addEventListener("click", () => {
        selectPrice.innerText = `${euroValue.toFixed(2)} €`;
        euroDiv.style.backgroundColor = "#f0f0f0";
        inrDiv.style.backgroundColor = "transparent";
        inputBottomText.innerText = `Exchange rate and fees of your bank may apply`;
    });

    inrDiv.addEventListener("click", () => {
        selectPrice.innerText = `${inrValue.toFixed(2)} ₹`;
        inrDiv.style.backgroundColor = "#f0f0f0";
        euroDiv.style.backgroundColor = "transparent"; 
        inputBottomText.innerHTML = `1 EUR = ${rate} INR <span class="inrMessage">(includes 4% conversion fee)</span>`;



         const inrMessage = document.querySelector(".inrMessage");
         const popupMsg = document.querySelector(".popupMsg")

    inrMessage.addEventListener("mouseenter", () => {
        popupMsg.classList.remove("d-none");
    });

    inrMessage.addEventListener("mouseleave", () => {
    popupMsg.classList.add("d-none");
    });


    });

    // Back/shop icon hover effect
    const shopIcon = document.querySelector(".shopIcon");
    const backIcon = document.querySelector(".backIcon");

    shopIcon.addEventListener("mouseenter", () => {
        shopIcon.classList.add("d-none");
        backIcon.classList.remove("d-none")
    });

    shopIcon.addEventListener("mouseleave", () => {
        shopIcon.classList.remove("d-none");
        backIcon.classList.add("d-none");
    });



</script>
