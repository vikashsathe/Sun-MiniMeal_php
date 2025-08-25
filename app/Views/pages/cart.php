<?= view('layout/header') ?>
<section class="pro_list pt-130 ms-pt-92 bg-white">
    <div class="container">
        <div class="row">
            <h4 class="text-center fw-semibold">Checkout (Bestellung abschließen)</h4>


            <?php if (!empty($cart)): ?>
                <div class="row g-0 d-flex justify-content-between">
                    <div class="col-7 mt-2 mb-5 d-flex gap-3 flex-column px-3">
                        <div class="col-12">
                            <div class="col-12 border rounded-3 overflow-hidden" style="min-height:245px">
                                <div class="col-12 bg-green-600 text-white">
                                    <h5 class="px-4 py-2 m-0">Warenkorb</h5>
                                </div>

                                <?php foreach ($cart as $key => $item): ?>

                                    <?php if (!isset($item['id']))
                                        ; ?>
                                    <div class="row overflow-hidden d-flex align-items-center cart-item"
                                        data-id="<?= esc($key) ?>">


                                        <div class="col-12 d-flex align-items-center py-2"
                                            style="border-bottom:1px solid rgba(211, 211, 211, 0.454)">

                                            <div class="col-4">
                                                <img src="<?= esc($item['image']) ?>" class="img-fluid" alt="">

                                            </div>
                                            <div class="col-8 px-4">
                                                <div class="col-12 d-flex justify-content-between align-items-center">
                                                    <h5><?= esc($item['name']) ?></h5>
                                                    <p class="m-0 fs-2 close" style="width:40px; cursor:pointer">
                                                        <i class="ri-close-line"></i>
                                                    </p>
                                                </div>
                                                <p class="fw-light">Gewicht: 1.3 kg</p>
                                                <div
                                                    class="col-12 d-flex text-center justify-content-between align-items-center">
                                                    <div class="d-flex col-6 position-relative bor overflow-hidden rounded-3">
                                                        <p class="position-absolute d-flex  fs-4 justify-content-center align-items-center h-100"
                                                            style="width:40px; left:0px; background:#faed9e;cursor:pointer">
                                                            <i class="ri-subtract-line"></i>
                                                        </p>
                                                        <input type="text" id="cart_in"
                                                            class="w-100 cart_input cart_in text-center px-3 py-1"
                                                            value="<?= esc($item['qty'] ?? 1) ?>" style="border:none">
                                                        <p class="position-absolute d-flex  fs-4 justify-content-center align-items-center h-100"
                                                            style="width:40px; right:0px; background:#faed9e;cursor:pointer">
                                                            <i class="ri-add-fill"></i>
                                                        </p>

                                                    </div>
                                                    <h6 class="fw-bold price" data-base="<?= esc($item['price']) ?>">
                                                        <?= esc($item['price']) ?> €
                                                    </h6>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <hr class="m-0">
                        <div class="col-12 border rounded-3 overflow-hidden" style="max-height:140px; min-height:140px">
                            <div class="col-12 bg-green-600 text-white">
                                <div class="d-flex justify-content-between px-4 py-2 align-items-center"
                                    style="white-space:nowrap">
                                    <h6 class=" m-0">Lieferadresse (in Deutschland auch an Paketstationen möglich)</h6>
                                    <p class="btn btn-primary rounded-2 m-0 addressBtn"><i class="fa-regular fa-pen-to-square"></i> Adresse
                                        bearbeiten</p>
                                </div>
                            </div>




                         <?php if (!empty($address)): ?>
    <div class="address-box px-4 py-3">
        <h6 class="fw-normal" style="line-height:24px"><?= esc(data: $address['salutation'] .'. '.$address['first_name'] .', '. $address['address_extension'] . ' ' . $address['last_name'] .', '. $address['street'] .', '.$address['city'] . ', ' .$address['state'] . ', ' .$address['country'] . '-' .$address['postal_code'] . ', ' .$address['country_code'] . ', ' .$address['number'] .', '. $address['telephone']) ?> </h6>
    
    </div>
<?php else: ?>
    <p class="px-4 py-2">...</p>
<?php endif; ?>

                        </div>
                    </div>
                    <div class="col-5 border rounded-3 mt-2 mb-5 overflow-hidden"
                        style="max-height:420px; min-height:420px">
                        <div class="col-12 w-100 bg-green-600 text-white">
                            <h5 class="px-4 py-2">Gesamt</h5>
                        </div>

                        <div class="d-flex justify-content-between align-items-center px-4">
                            <p class="m-0">Zwischensumme</p>
                            <h6 class="m-0 total-price">0.00 €</h6>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between align-items-center px-4">
                            <div class="d-flex col-8 position-relative bor overflow-hidden rounded-3">
                                <input type="text" class="w-100 cart_input couponSeciton  px-3 py-2" placeholder="Coupon"
                                    style="border:none">
                                <p class="position-absolute d-flex  fs-4 justify-content-center align-items-center h-100"
                                    style="width:40px; right:0px; background:#faed9e;cursor:pointer"><i
                                        class="ri-add-fill addCoupon"></i></p>
                            </div>

                            <h6 class="m-0 discount"> 0.00 €</h6>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between align-items-center px-4">
                            <p class="m-0">Lieferung <i class="ri-information-2-fill fs-5"></i></p>
                            <h6 class="m-0">0.00 €</h6>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between align-items-center px-4">
                            <h6 class="m-0">Gesamt</h6>
                            <h6 class="m-0 finalPrice">0.00 €</h6>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-center align-items-center px-4">
                            <p class="m-0 text-center fs-5 btn fw-bold btn-primary col-12 rounded-2 checkoutBtn">Checkout
                                (Bestellung
                                abschließen)
                            </p>
                        </div>
                        <div class="d-flex gap-2 px-4 mt-2 mb-2">
                            <input type="checkbox" id="checkbox1">
                            <label for="checkbox1">Hiermit akzeptiere ich die <b>AGB</b></label>
                        </div>
                        <div class="d-flex gap-2 mb-3 px-4" style="white-space:nowrap">
                            <input type="checkbox" id="checkbox2">
                            <label for="checkbox2">Hiermit verzichte ich ausdrücklich auf das <b>Widerrufsrecht</b></label>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <div class="row g-0 d-flex justify-content-center align-items-center">
                    <div
                        class="col-12 mt-2 mb-5 bor d-flex justify-content-center align-items-center flex-column rounded-2 overflow-hidden">
                        <div class="col-12 w-100 bg-green-600 text-white">
                            <h5 class="px-4 py-2 m-0">Warenkorb</h5>
                        </div>

                        <h4 class="text-center mt-2 fs-bold">Du hast keinen Artikel im Warenkorb. Bitte füge einen Artikel
                            deinem Warenkorb bei.</h4>
                        <div class=" mt-4 mb-5">
                            <a href="<?= site_url('product_list') ?>" class="btn btn-primary rounded-2"> <i
                                    class="fa fa-cart-plus"></i> JETZT KAUFEN</a>
                        </div>



                        <div class="col-12 justify-content-start px-4">
                            <p class="btn btn-primary rounded-2 addressBtn"><i class="fa-regular fa-pen-to-square"></i>
                                Adresse bearbeiten
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="contaier addressContainer position-fixed d-none"
        style="top: 50%; left: 50%; transform: translate(-50%, -50%)">

        <form action="<?= site_url('address/save') ?>" method="post">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-6 addressCard bor g-0">


                    <div class="d-flex justify-content-between mt-4 px-4" style="border-bottom:1px solid #d1ac70">
                        <h5>Shipping Address</h5>
                        <p><i class="ri-close-large-line"></i></p>
                    </div>

                    <div class="mt-3 px-4">
                        <h6 class="mb-1"><label for="salutation">Salutation</label></h6>
                        <select name="salutation" id="salutation" class="px-3 py-2 rounded-2 col-5 custom-select">
    <option value="" disabled <?= empty($address['salutation']) ? 'selected' : '' ?>>Please Select</option>
    <option value="Mr" <?= ($address['salutation'] ?? '') === 'Mr' ? 'selected' : '' ?>>Mr</option>
    <option value="Ms" <?= ($address['salutation'] ?? '') === 'Ms' ? 'selected' : '' ?>>Ms</option>
</select>

                    </div>


                    <div class="d-flex justify-content-between mt-3 gap-4 px-4">
                        <div class="d-flex flex-column col-6">
                            <label for="first_name">First Name*</label>
                           <input type="text" id="first_name" name="first_name" class="px-3 py-2 rounded-2 col-11" value="<?= $address['first_name'] ?? '' ?>">


                        </div>
                        <div class="d-flex flex-column col-6">
                            <label for="last_name">Last Name*</label>
                            <input type="text" id="last_name" name="last_name" class="px-3 py-2 rounded-2 col-11" value="<?= $address['last_name'] ?? '' ?>">
                        </div>
                    </div>


                    <div class="d-flex justify-content-between mt-3 gap-4 px-4">
                        <div class="d-flex flex-column col-6">
                            <label for="street">Street*</label>
                            <input type="text" id="street" name="street" class="px-3 py-2 rounded-2 col-11" value="<?= $address['street'] ?? '' ?>">
                        </div>
                        <div class="d-flex flex-column col-6">
                            <label for="number">Number*</label>
                            <input type="text" id="number" name="number" class="px-3 py-2 rounded-2 col-11" value="<?= $address['number'] ?? '' ?>">
                        </div>
                    </div>


                    <div class="d-flex flex-column col-12 mt-3 px-4">
                        <label for="address_extension">Address Extension (e.g. Company)</label>
                        <input type="text" id="address_extension" name="address_extension"
                            class="px-3 py-2 rounded-2 col-12" value="<?= $address['address_extension'] ?? '' ?>">
                    </div>


                    <div class="row d-flex justify-content-between mt-3 px-4">
                        <div class="d-flex flex-column">
                            <label for="dhl_customer_number">DHL Customer Number (for delivery to DHL
                                Packstation)</label>
                            <input type="text" id="dhl_customer_number" name="dhl_customer_number"
                                class="px-3 py-2 rounded-2 col-12" value="<?= $address['dhl_customer_number'] ?? '' ?>">
                        </div>
                    </div>


                    <div class="d-flex justify-content-between mt-3 gap-4 px-4">
                        <div class="d-flex flex-column col-6">
                            <label for="postal_code">Postal Code*</label>
                            <input type="text" id="postal_code" name="postal_code" class="px-3 py-2 rounded-2 col-11" value="<?= $address['postal_code'] ?? '' ?>">
                        </div>
                        <div class="d-flex flex-column col-6">
                            <label for="city">City*</label>
                            <input type="text" id="city" name="city" class="px-3 py-2 rounded-2 col-11" value="<?= $address['city'] ?? '' ?>">
                        </div>
                    </div>


                    <div class="d-flex justify-content-between mt-3 gap-4 px-4">
                        <div class="d-flex flex-column col-6">
                            <h6><label for="country">Country*</label></h6>
                            <select id="country" name="country" class="px-3 py-2 rounded-2 col-11 custom-select">
                                <option value="" disabled <?= empty($address['country']) ? 'selected' : '' ?>>Please Country</option>
                                <option value="India" <?= ($address['country'] ?? '') === 'India' ? 'selected' : '' ?>>India</option>
                                <option value="USA" <?= ($address['country'] ?? '') === 'USA' ? 'selected' : '' ?>>USA</option>
                                <option value="UK" <?= ($address['country'] ?? '') === 'UK' ? 'selected' : '' ?>>UK</option>
                                <option value="Japan" <?= ($address['country'] ?? '') === 'Japan' ? 'selected' : '' ?>>Japan</option>
                                <option value="Australia" <?= ($address['country'] ?? '') === 'Australia' ? 'selected' : '' ?>>Australia</option>
                                <option value="Germany" <?= ($address['country'] ?? '') === 'Germany' ? 'selected' : '' ?>>Germany</option>
                                <option value="France" <?= ($address['country'] ?? '') === 'France' ? 'selected' : '' ?>>France</option>
                                <option value="China" <?= ($address['country'] ?? '') === 'China' ? 'selected' : '' ?>>China</option>
                                <option value="Italy" <?= ($address['country'] ?? '') === 'China' ? 'selected' : '' ?>>China</option>
                                <option value="UAE" <?= ($address['country'] ?? '') === 'UAE' ? 'selected' : '' ?>>UAE</option>

                            </select>
                        </div>
                        <div class="d-flex flex-column col-6">
                            <h6><label for="state">State*</label></h6>
                            <select id="state" name="state" class="px-3 py-2 rounded-2 col-11 custom-select">
                                <option value="" disabled>Select State</option>

                            </select>
                        </div>
                    </div>


                    <div class="d-flex justify-content-between mt-3 gap-2 px-4">
                        <div class="d-flex flex-column col-4">
                            <h6><label for="country_code">Country Code*</label></h6>
                            <select id="country_code" name="country_code"
                                class="px-3 py-2 rounded-2 col-11 custom-select">
                                  <option value="" disabled <?= empty($address['country_code']) ? 'selected' : '' ?>>Please State</option>
                                <option value="+91" <?= ($address['country_code'] ?? '') === '+91' ? 'selected' : '' ?>>India (+91)</option>
                                <option value="+1" <?= ($address['country_code'] ?? '') === '+1' ? 'selected' : '' ?>>USA (+1)</option>
                                <option value="+44" <?= ($address['country_code'] ?? '') === '+44' ? 'selected' : '' ?>>UK (+44) </option>
                                <option value="+81" <?= ($address['country_code'] ?? '') === '+81' ? 'selected' : '' ?>>Japan (+81) </option>
                                <option value="+61" <?= ($address['country_code'] ?? '') === '+61' ? 'selected' : '' ?>>Australia (+61) </option>
                                <option value="+49" <?= ($address['country_code'] ?? '') === '+49' ? 'selected' : '' ?>>Germany (+49) </option>
                                <option value="+33" <?= ($address['country_code'] ?? '') === '+33' ? 'selected' : '' ?>>France (+33) </option>
                                <option value="+86" <?= ($address['country_code'] ?? '') === '+86' ? 'selected' : '' ?>>China (+86) </option>
                                <option value="+39" <?= ($address['country_code'] ?? '') === '+39' ? 'selected' : '' ?>>China (+39) </option>
                                <option value="+971" <?= ($address['country_code'] ?? '') === '+971' ? 'selected' : '' ?>>UAE (+971) </option>
                            </select>
                        </div>
                        <div class="d-flex flex-column col-4">
                            <label for="telephone">Phone*</label>
                            <input type="text" id="telephone" name="telephone" class="px-3 py-2 rounded-2 col-11" value="<?= $address['telephone'] ?? '' ?>">
                        </div>
                        <div class="d-flex flex-column col-4">
                            <label for="email">Email*</label>
                            <input type="email" id="email" name="email" class="px-3 py-2 rounded-2 col-11"
                                value="<?= esc($user['email']) ?>">


                        </div>
                    </div>


                    <div class="d-flex align-items-center justify-content-start gap-2 px-4 mt-3 mb-3">
                        <input type="checkbox" id="same_as_billing">
                        <label for="same_as_billing" class="m-0">Shipping address is same as billing address</label>
                    </div>


                    <div class="d-flex justify-content-end gap-3 p-4 py-4" style="border-top:1px solid #d1ac70">
                        <button type="button" class="cancel btn bg-dark text-white m-0">Cancel</button>
                        <button type="submit" class="btn btn-primary m-0">Save</button>
                    </div>

                </div>
            </div>
        </form>

    </div>



    <div class="contaier checkoutContainer position-fixed d-none"
        style="top: 50%; left: 50%; transform: translate(-50%, -50%)">
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-7 bor g-0 paymentDiv">
                <div class="d-flex justify-content-between mt-3 px-4" style="border-bottom:1px solid #d1ac70">
                    <h5 class="">Jetzt bestellen</h5>
                    <p style="cursor: pointer"><i class="ri-close-large-line paymentClose"></i></p>
                </div>

                <div class="px-3">

                    <a href="<?= site_url('checkout') ?>">
                    <div class="mt-4 btn btn-primary fw-semibold p-3 align-items-center rounded-5 d-flex justify-content-between"
                        style="border:1px solid #d1ac70">
                        <p class="m-0">paypal</p>
                        <p class="m-0">Mit Paypal zahlen</p>
                    </div>
                </a>
                  <a href="<?= site_url('checkout') ?>">
                    <div class="mt-4 btn btn-primary fw-semibold p-3 align-items-center rounded-5 d-flex justify-content-between"
                        style="border:1px solid #d1ac70">
                        <p class="m-0">Kreditkarte (Stripe)</p>
                        <p class="m-0">Mit Kreditkarte zahlen</p>
                    </div>
                    </a>
                </div>

                <div class="mt-4 px-3 w-100" style="border-top:1px solid #d1ac70">
                    <p class="col-2 p-2 text-center border rounded-2 text-white mt-3 paymentcancel"
                        style="background: rgb(108 117 125); cursor: pointer;">Abbrechen</p>
                </div>



            </div>
        </div>


    </div>
</section>


<?= view('layout/footer') ?>


<script>

    document.addEventListener("DOMContentLoaded", function () {
        addressDisplay();

    });

    priceIncrease();
    addressDisplay()
    countryDataChnage();


    function checkOutBtn() {
        const checkoutBtn = document.querySelector(".checkoutBtn");
        const addressBtns = document.querySelectorAll(".addressBtn");
        const addressContainer = document.querySelector(".addressContainer");
        const checkoutPay = document.querySelector(".checkoutPay")
        const checkbox1 = document.querySelector("#checkbox1");
        const checkbox2 = document.querySelector("#checkbox2");

        <?php if (!empty($address)): ?>

               checkoutBtn.addEventListener("click", () => {
                if (checkbox1.checked && checkbox2.checked) {
                    checkoutFunc();
                } else {
                    if (!checkbox1.checked) {
                        checkbox1.classList.add("shake");
                        checkbox1.addEventListener("animationend", () => {
                            checkbox1.classList.remove("shake");
                                 
                        }, { once: true });
                    
                    }
                    if (!checkbox2.checked) {
                        checkbox2.classList.add("shake");
                        checkbox2.addEventListener("animationend", () => {
                            checkbox2.classList.remove("shake");
                        }, { once: true });
                    }
                }
            });    
        <?php else: ?>
 checkoutBtn.addEventListener("click", () => {
                addressContainer.classList.remove("d-none");
                setTimeout(() => {
                 addressContainer.classList.add("show");
             }, 5);
             });
         
        <?php endif; ?>
    }
    checkOutBtn();




</script>



