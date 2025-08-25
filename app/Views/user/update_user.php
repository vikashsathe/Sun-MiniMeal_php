<?= view('layout/header') ?>

<div class="container">
    <div class="row d-flex justify-content-center align-items-center">
        <div class="mt-100 mb-5 bor">
            <h1 class="text-center mt-5">Edit Your Profile</h1>
            <div class="d-flex justify-content-center align-items-start gap-5">
                <div class="col-3 mt-5 mb-5">
                    <div class="col-12 position-relative profile_imgDiv">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8cHJvZmVzc2lvbmFsJTIwcHJvZmlsZXxlbnwwfHwwfHx8MA%3D%3D"
                            alt="img_fluid" class="img-fluid profile_img">
                        <p class="position-absolute d-flex justify-content-center align-items-center"
                            style="top:15px;right:15px; border-radius:50%; width:30px; height:30px; cursor:pointer"><i
                                class="ri-pencil-fill fs-3"></i></p>
                    </div>
                </div>

                <div class="col-md-7 mt-5 mb-5">

                    <form method="post" action="/user/update">
                        <div class="mb-4">
                            <div class="row g-2">
                                <div class="col-md-2">
                                    <select name="salutation" class="form-select form-control">
                                        <option value="Mr" <?= ($address['salutation'] ?? '') === 'Mr' ? 'selected' : '' ?>>Mr</option>
                                        <option value="Ms" <?= ($address['salutation'] ?? '') === 'Ms' ? 'selected' : '' ?>>Ms</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" placeholder="First Name" name="first_name"
                                        value="<?= esc($address['first_name'] ?? '') ?>">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="last_name" placeholder="Last Name"
                                        value="<?= esc($address['last_name'] ?? '') ?>">
                                </div>
                                <div class="col-12 mt-2">
                                    <input type="email" class="form-control" name="email" readonly
                                        value="<?= esc($user['email'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <input type="text" class="form-control" name="username" readonly
                                        value="<?= esc($user['username'] ?? '') ?>">
                                </div>
                                <div class="col-md-6 mt-2">
                                        <input type="password" name="old_password" class="form-control" placeholder="Enter password" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h4>Address Info</h4>
                            <div class="row g-2">
                                <div class="col-6"><input type="text" class="form-control" name="address_extension"
                                        placeholder="address_extension"
                                        value="<?= esc($address['address_extension'] ?? '') ?>"></div>
                                <div class="col-6"><input type="text" class="form-control" name="street"
                                        placeholder="Street" value="<?= esc($address['street'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="text" class="form-control" name="city"
                                        placeholder="City" value="<?= esc($address['city'] ?? '') ?>"></div>
                                <div class="col-md-6">
                                     <select name="state" id="state" class="form-select form-control">
                                        <option selected disabled>Select State</option>
                                    </select>
                                    </div>
                                <div class="col-md-4">
                                  <select name="country" id="country" class="form-select form-control">
                                    <option selected disabled>Select Country</option>
                                     <option value="India" <?= ($address['country'] ?? '') === 'India' ? 'selected' : '' ?>>India</option>
<option value="USA" <?= ($address['country'] ?? '') === 'USA' ? 'selected' : '' ?>>USA</option>
<option value="UK" <?= ($address['country'] ?? '') === 'UK' ? 'selected' : '' ?>>UK</option>
<option value="Japan" <?= ($address['country'] ?? '') === 'Japan' ? 'selected' : '' ?>>Japan</option>
<option value="Australia" <?= ($address['country'] ?? '') === 'Australia' ? 'selected' : '' ?>>Australia</option>
<option value="Germany" <?= ($address['country'] ?? '') === 'Germany' ? 'selected' : '' ?>>Germany</option>
<option value="France" <?= ($address['country'] ?? '') === 'France' ? 'selected' : '' ?>>France</option>
<option value="China" <?= ($address['country'] ?? '') === 'China' ? 'selected' : '' ?>>China</option>
<option value="Italy" <?= ($address['country'] ?? '') === 'Italy' ? 'selected' : '' ?>>Italy</option>
<option value="UAE" <?= ($address['country'] ?? '') === 'UAE' ? 'selected' : '' ?>>UAE</option>

                                    </select>


                                    </div>
                                <div class="col-md-4"><input type="text" class="form-control" name="postal_code"
                                        placeholder="Postal Code" value="<?= esc($address['postal_code'] ?? '') ?>">
                                </div>
                                <div class="col-md-4"><input type="text" class="form-control" name="dhl_customer_number"
                                        placeholder="DHL Customer Number"
                                        value="<?= esc($address['dhl_customer_number'] ?? '') ?>"></div>
                                <div class="col-md-3">
                                     <select name="country_code" id="country_code" class="form-select form-control">
                                       <option value="+91" <?= ($address['country_code'] ?? '') === '+91' ? 'selected' : '' ?>>India (+91)</option>
<option value="+1" <?= ($address['country_code'] ?? '') === '+1' ? 'selected' : '' ?>>USA (+1)</option>
<option value="+44" <?= ($address['country_code'] ?? '') === '+44' ? 'selected' : '' ?>>UK (+44)</option>
<option value="+81" <?= ($address['country_code'] ?? '') === '+81' ? 'selected' : '' ?>>Japan (+81)</option>
<option value="+61" <?= ($address['country_code'] ?? '') === '+61' ? 'selected' : '' ?>>Australia (+61)</option>
<option value="+49" <?= ($address['country_code'] ?? '') === '+49' ? 'selected' : '' ?>>Germany (+49)</option>
<option value="+33" <?= ($address['country_code'] ?? '') === '+33' ? 'selected' : '' ?>>France (+33)</option>
<option value="+86" <?= ($address['country_code'] ?? '') === '+86' ? 'selected' : '' ?>>China (+86)</option>
<option value="+39" <?= ($address['country_code'] ?? '') === '+39' ? 'selected' : '' ?>>Italy (+39)</option>
<option value="+971" <?= ($address['country_code'] ?? '') === '+971' ? 'selected' : '' ?>>UAE (+971)</option>

                                    </select>

                                   
                                </div>
                                 <div class="col-md-5"><input type="text" class="form-control" name="number"
                                        placeholder="Numer" value="<?= esc($address['number'] ?? '') ?>"></div>
                                <div class="col-md-4"><input type="text" class="form-control" name="telephone"
                                        placeholder="Telephone" value="<?= esc($address['telephone'] ?? '') ?>"></div>
                               

                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-secondary col-5 px-4">Update</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>







<?= view('layout/footer') ?>

<script>
    countryDataChnage();
</script>




