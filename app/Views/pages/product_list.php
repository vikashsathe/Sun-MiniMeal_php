<?= view('layout/header') ?>



<section class="pro_list pt-130 ms-pt-92 bg-white">
  <div class="container">
    <div class="row d-flex justify-content-center align-items-center">
      <h5 class="text-center">Alle Produkte</h5>
      <div class="col-12 col-md-12 d-flex justify-content-between align-items-center flex-wrap">

        <?php foreach ($products as $product): ?>
          <form action="<?= site_url('cart/add') ?>" method="post" class="col-12 col-md-4 p-3">
            <div class="col-12 border mb-5 form">

              <img src="<?= esc($product['image']) ?>" class="img-fluid col-12 p-3"
                style="min-height:320px;max-height:320px; object-fit:cover">
              <input type="hidden" name="product_image" value="<?= esc($product['image']) ?>">
              <h5 class="mt-3 px-4"><?= esc($product['name']) ?></h5>
              <p class="fw-light px-4 mt-2">Produktübersicht</p>
              <p class="fw-light px-4 mt-2">Hochleistungsnahrung | 3x so effizient wie normale Ernährung</p>



              <a class="text-green-600" href="<?= site_url('product') ?>">
                <p class="fw-normal px-4 text-end mt-2">Mehr Informationen</p>
              </a>
              <input type="hidden" name="product_name" value="<?= esc($product['name']) ?>">

              <div class="d-flex justify-content-between align-items-center px-4 py-3 bor"
                style="background:rgba(0, 0, 0, 0.03)">
                <p class="btn btn-secondary m-0"><?= esc($product['price']) ?> €</p>
                <input type="hidden" name="product_price" value="<?= esc($product['price']) ?>">
  <button type="submit" class="btn col-5 btn-secondary">Hinzufügen</button>


              </div>
            </div>
          </form>
        <?php endforeach; ?>

      </div>
    </div>
  </div>
</section>


<?= view('layout/footer') ?>









