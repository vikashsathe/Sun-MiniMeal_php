<?= view('layout/header') ?>

<div class="container">
  <div class="row d-flex justify-content-center align-items-start">


    <div class="mt-100 mb-5 bor">
      <h1 class="text-center mt-5">Profile</h1>
      <div class="d-flex justify-content-center align-items-start gap-4">
        <div class="col-3 mt-5 mb-5">
          <div class="col-12 position-relative profile_imgDiv">
            <img
              src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8cHJvZmVzc2lvbmFsJTIwcHJvZmlsZXxlbnwwfHwwfHx8MA%3D%3D"
              alt="img_fluid" class="img-fluid profile_img">
            <p class="position-absolute d-flex justify-content-center align-items-center"
              style="top:15px;right:15px; border-radius:50%; width:30px; height:30px; cursor:pointer"><i
                class="ri-pencil-fill fs-3"></i></p>
          </div>
        </div>





        <div class="col-md-7 mt-5 mb-5">
      <div class="mb-4">
        <div class="row g-2">
          <div class="col-md-2">
            <input type="text" class="form-control"  readonly value="<?= esc($address['salutation'] ?? '') ?>">             
          </div>
          <div class="col-md-5">
            <input type="text" class="form-control" placeholder="First Name" readonly value="<?= esc($address['first_name'] ?? '') ?>">
          </div>
          <div class="col-md-5">
            <input type="text" class="form-control" placeholder="Last Name" readonly value="<?= esc($address['last_name'] ?? "") ?>">
          </div>
          <div class="col-12 mt-2">
            <input type="email" class="form-control" placeholder="Email" readonly value="<?= esc($user->email) ?>">
          </div>
          <div class="col-md-6 mt-2">
            <input type="text" class="form-control" placeholder="Username" readonly value="<?= esc($user->username) ?>">
          </div>
          <div class="col-md-6 mt-2">
            <input type="password" class="form-control" placeholder="Password" readonly value="<?= esc($user->password) ?>">
          </div>
        </div>
      </div>

      <div class="mb-4">
        <h4>Address Info</h4>
<div class="row g-2">
  <div class="col-6"><input type="text" class="form-control" readonly placeholder="Address Extension" value="<?= esc($address['address_extension'] ?? '') ?>"></div>
  <div class="col-6"><input type="text" class="form-control" readonly placeholder="Street" value="<?= esc($address['street'] ?? '') ?>"></div>
  <div class="col-md-6"><input type="text" class="form-control" readonly placeholder="City" value="<?= esc($address['city'] ?? '') ?>"></div>
  <div class="col-md-6"><input type="text" class="form-control" readonly placeholder="State" value="<?= esc($address['state'] ?? '') ?>"></div>
  <div class="col-md-4"><input type="text" class="form-control" readonly placeholder="Country" value="<?= esc($address['country'] ?? '') ?>"></div>
  <div class="col-md-4"><input type="text" class="form-control" readonly placeholder="Postal Code" value="<?= esc($address['postal_code'] ?? '') ?>"></div>
  <div class="col-md-4"><input type="text" class="form-control" readonly placeholder="DHL Customer Number" value="<?= esc($address['dhl_customer_number'] ?? '') ?>"></div>
  <div class="col-md-2"><input type="text" class="form-control" readonly placeholder="Country Code" value="<?= esc($address['country_code'] ?? '') ?>"></div>
  <div class="col-md-5"><input type="text" class="form-control" readonly placeholder="Telephone" value="<?= esc($address['telephone'] ?? '') ?>"></div>
  <div class="col-md-5"><input type="text" class="form-control" readonly placeholder="Number" value="<?= esc($address['number'] ?? '') ?>"></div>
</div>


        
      </div>

      <div class="d-flex gap-3">
        <a href="<?= site_url('user/update') ?>" class="btn btn-primary col">Edit Profile</a>
        <a href="<?= site_url('logout') ?>" class="btn btn-outline-secondary col">Logout</a>
      </div>
    </div>

      </div>
    </div>

  </div>


</div>
</div>

<?= view('layout/footer') ?>