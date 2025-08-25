
<?= view('layout/header') ?>

<div class="container-fluid login_logout">
    <div class="row d-flex justify-content-center align-items-center ">
      <form class="col-lg-6 mt-170 mb-5 p-5 form" method="post" action="">
        <div class="mb-4">
    <h1 class="mb-5">registriert Nutzer</h1>
   <input type="gmail" required class="form-control" name="email" placeholder="E-Main ID">
  </div>
  <div class="mb-4">
    <input type="text" required class="form-control" name="username"  placeholder="Username">
  </div>
  <div class="mb-4">
    <input type="password" required class="form-control" name="password"  placeholder="Password">
  </div>
  <div class="d-flex gap-5">
  <button type="submit" class="btn btn-primary col-7">Ragister</button>
  <a href="<?= site_url('login') ?>" class="btn btn-secondary  col-3">Login</a>
  </div>
</form>
    </div>
</div>


<?= view('layout/footer') ?>




