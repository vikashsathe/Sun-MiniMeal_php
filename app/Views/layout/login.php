
<?= view('layout/header') ?>




<div class="container-fluid w-100 login_logout">
    <div class="row d-flex justify-content-center align-items-center ">
      <form class="col-lg-6 mt-170 mb-5 p-5 form" method="post" action="">
      
        <div class="mb-4">
    <h1 class="mb-5">Login für registriert Nutzer</h1>

   <input type="gmail" class="form-control" name="email" placeholder="E-Main ID">
  </div>
  <div class="mb-4">
    <input type="password" class="form-control" name="password"  placeholder="Password">
  </div>

  <div class="d-flex gap-5">
  <button type="submit" class="btn btn-primary col-7">Login</button>
  <a href="<?= site_url('register') ?>" class="btn btn-secondary  col-3">SignUp</a>
  </div>
</form>
    </div>
</div>

<?= view('layout/footer') ?>




