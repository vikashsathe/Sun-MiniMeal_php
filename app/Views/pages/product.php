<script>
     const images = [
     <?php foreach ($images as $i => $img): ?>
           "<?= base_url($img['path']) ?>"<?= $i < count($images) - 1 ? ',' : '' ?>
     <?php endforeach; ?>
  ];
</script>

<?= view('layout/header') ?>
<section class="pro_sec01 pt-130 ms-pt-92">

  <div class="container">
    <div
      class="row d-flex justify-content-center align-items-center justify-content-lg-start align-items-md-start gap-md-5 gap-0">
      <div class="col-12 g-0 col-lg-6">

        <div class="row d-flex justify-content-evenly">
          <div class="col-md-2 col-lg-2 col-12 position-relative d-flex justify-content-center align-items-start">
            <div
              class="col-12 d-none d-md-inline d-md-flex flex-column gap-2 justify-content-between align-items-center sideImg" style="max-height:500px;">
              <?php foreach ($images as $img): ?>
                <div class="col-12" style="width:90px; height:90px;">
                  <img src="<?= base_url($img['path']) ?>" 
     alt="<?= esc($img['name']) ?>" 
     class="bor img-fluid thumb-img" 
     style="width:100%; height:100%; object-fit:cover;" 
     onmouseenter="changeImage(this)" />
                </div>
              <?php endforeach; ?>
            </div>


            <div class="col-12 slideDownArrow">
              <img src="../assets/arrow-down-s-line.svg" class="" onclick="nextImage()" alt="">
            </div>
            <div class="col-12 slideUpArrow">
              <img src="../assets/arrow-up-s-line.svg" class="" onclick="prevImage()" alt="">
            </div>

          </div>
          <div class="col-md-9 col-lg-9 col-12 g-0 text-center mainImageDiv position-relative d-flex bor justify-content-center align-items-center" style="cursor:crosshair">

             <img
              src='data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="3" height="3"><rect width="3" height="3" fill="%238DACDA"/></svg>'
              class="position-absolute cursor"
              style="width: 140px; height: 80px; opacity:0.2;  pointer-events: none;" alt="">  

            <div class="supportDiv" style="">
              <img id="mainImage"
                src="<?= base_url($img['path']) ?? 'https://images.unsplash.com/photo-1746647396708-607eea988270?q=80&w=988&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D' ?>"
                class="pro_scale_image col-12 bor" height="100%" style="object-fit: contain" />
            </div>

            <div class="mobile-arrows d-md-none mt-2">
              <button class="arrow-btn" onclick="prevImage()">&#8592;</button>
              <button class="arrow-btn" onclick="nextImage()">&#8594;</button>

            </div>
          </div>
          <div
            class="row d-flex justify-content-md-end align-items-center justify-content-center mt-1 mt-md-5 gap-4 g-0 me-md-5 me-0 ">

            <div class="col-2 col-md-2 d-flex gap-2 flex-column align-items-center text-center fw-light">
              <img src="../assets/image/Product_img/Gruppe 324@2x.png" class="img-fluid col-7 col-md-5" alt="">
              <p class="fig fs-14 lh-19 fw-regular">Nutrient<br>Complete</p>
            </div>
            <div class="col-2 col-md-2 d-flex gap-2 flex-column align-items-center text-center fw-light">
              <img src="../assets/image/Product_img/Gruppe 233@2x.png" class="img-fluid col-7 col-md-5" alt="">
              <p class="fig fs-14 lh-19 fw-regular">Keto<br>Mahlzeit</p>
            </div>
            <div class="col-2 col-md-2 d-flex gap-2 flex-column align-items-center text-center fw-light">
              <img src="../assets/image/Product_img/Gruppe 234@2x.png" class="img-fluid col-7 col-md-5" alt="">
              <p class="fig fs-14 lh-19 fw-regular">Allergen<br>Frei ***</p>
            </div>
            <div class="col-2 col-md-2 d-flex gap-2 flex-column align-items-center text-center fw-light">
              <img src="../assets/image/Product_img/Gruppe 235@2x.png" class="img-fluid col-7 col-md-5" alt="">
              <p class="fig fs-14 lh-19 fw-regular">Rein<br>Pflanzlich</p>
            </div>

          </div>
        </div>
      </div>





      <div class="col-11 col-lg-5">
        <div class="imageScale"> </div>
        <div class="col-12">
          <h1 class="mt-0 mt-md-5 mt-lg-0 fs-35 md-fs-30 fw-medium">SUN MINIMEAL ORIGINAL</h1>
          <p class="text-muted rate mb-3 d-flex gap-2 fs-13 md-fs-13 fw-regular"><u> Bewertung 492</u> <span
              class="text-success"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                class="fa fa-star"></i><i class="fa-solid fa-star-half"></i> 4.9</span></p>
          <h6 class="mb-3 fs-18 md-fs-18 fw-medium">NATÜRLICH ALLES DRIN.</h6>
          <ul class="list-unstyled border1 gap-3 fig fs-15 md-fs-15 md-lh-18">
            <li class="fw-regular mt-2 d-flex gap-3 align-items-center"><i
                class="fa-regular fa-circle-check text-green"></i> Einfach vollwertig ernährt,
              in nur 800 kcal/Tag</li>
            <li class="fw-regular mt-2 d-flex gap-3 align-items-center"><i
                class="fa-regular fa-circle-check text-green"></i> 100% Nährstoffabdeckung –
              ohne Zusatzstoffe</li>
            <li class="fw-regular mt-2 d-flex gap-3 mb-4 align-items-center"><i
                class="fa-regular fa-circle-check text-green"></i> Bis zu 90% weniger
              Ressourcen, Müll und Food Waste</li>
          </ul>
          <hr class="hr">
          <div class="d-flex justify-content-between list-price fig">
            <p class="mb-2 gap-3 d-flex fs-15 md-fs-11 fw-regular"><strong class="md-fs-15 fw-bold">40
                Portionen</strong> (1,54 €/Portion)</p>
            <p class="fs-11 md-fs-11 fw-medium"><del class="fs-15 md-fs-15 text-muted">€77,00</del> <strong
                class="fs-15 md-fs-15 fw-bold">€61,60</strong> <br> inkl. MwSt. zzgl. Versand</p>
          </div>

          <!-- Abo Option -->
          <div id="orderOptions">

            <div class="border ado rounded px-4 py-3 mb-3">
              <div class="d-flex ado-head justify-content-between align-items-center">
                <p class="mb-1 aboOpt fw-medium gap-2 d-flex fs-15 md-fs-15">
                  <input class="form-check-input" data-bs-toggle="collapse" data-bs-target="#card1" type="radio"
                    name="orderOption" id="singleOrder1" checked>
                  Dein MINIMEAL Abo
                </p>
                <p class="badge text-green-600 m-0 fw-medium fig fs-10" style="background-color: #FAED9E;">Dauerhaft
                  20% sparen</p>
              </div>
              <ul class="list-unstyled small collapse show px-4 fig fs-14 md-fs-13 fw-regular" id="card1"
                data-bs-parent="#orderOptions">
                <li class="mt-1"><i class="fa-regular fa-circle-check text-green"></i> Keine Mindestlaufzeit</li>
                <li class="mt-1"><i class="fa-regular fa-circle-check text-green"></i> Jederzeit pausieren oder
                  beenden</li>
                <li class="mt-1"><i class="fa-regular fa-circle-check text-green"></i> Flexibel anpassbar</li>
                <li class="mt-1"><i class="fa-regular fa-circle-check text-green"></i> Lieferung alle 28 Tage</li>
              </ul>
            </div>
            <div class="border ado rounded py-3 px-4 mb-3">
              <div class="d-flex ado-head align-items-center justify-content-between">
                <p class="mb-1 aboOpt gap-2 d-flex fs-15 md-fs-15 fw-medium">
                  <input class="form-check-input" data-bs-toggle="collapse" data-bs-target="#card2" type="radio"
                    name="orderOption" id="singleOrder2">
                  Einmalig bestellen
                </p>
              </div>
              <ul class="list-unstyled small collapse px-4 fig fs-14 md-fs-13 fw-regular" id="card2"
                data-bs-parent="#orderOptions">
                <li class="mt-1"><i class="fa-regular fa-circle-check text-green"></i> Keine Mindestlaufzeit</li>
                <li class="mt-1"><i class="fa-regular fa-circle-check text-green"></i> Jederzeit pausieren oder
                  beenden</li>
                <li class="mt-1"><i class="fa-regular fa-circle-check text-green"></i> Flexibel anpassbar</li>
                <li class="mt-1"><i class="fa-regular fa-circle-check text-green"></i> Lieferung alle 28 Tage</li>
              </ul>
            </div>

          </div>

          <button class="btn btn-secondary col-12 mb-4 fig fs-14 md-fs-14 fw-semibold">Jetzt bestellen</button>

          <!-- Accordion Section -->
          <div class="accordion mt-4 fig" id="productAccordion" style="text-align:justify;">
            <!-- <hr> -->
            <div class="accordion-item border-0">
              <h2 class="accordion-header" id="headingOne">
                <hr class="hr-toggle">
                <button class="accordion-button collapsed fs-18 md-fs-18 fw-regular py-1 py-md-2" type="button"
                  data-bs-toggle="collapse" data-bs-target="#collapseOne">
                  Innovation
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                <div class="accordion-body">
                  <p class="mt-4 fw-regular text-green" style="font-size:14px">Das Besondere an MINIMEAL ist, dass
                    es
                    sich um das erste Lebensmittel handelt, in welchem alle Nährstoffe von Natur aus im richtigen
                    Verhältnis in einer 100 kcal Portion enthalten sind. Im Gegensatz zu einer herkömmlichen
                    Ernährung, auf Basis von 2000-3000 kcal am Tag, sind mit MINIMEALS nur 800 kcal (8 Stück)
                    notwendig, um den Tagesbedarf an allen essenziellen Nährstoffen zu decken. Damit lassen sich bis
                    zu 70% der Kalorien einsparen, ohne dass dabei auf die Zufuhr von Nährstoffen verzichtet werden
                    muss.</p>
                </div>
              </div>
              <hr class="hr-toggle">
            </div>
            <!-- <hr> -->
            <div class="accordion-item border-0">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed fs-18 md-fs-18 fw-regular py-1 py-md-2" type="button"
                  data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                  Nachhaltigkeit
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                <div class="accordion-body ">
                  <p class="mt-4 fw-regular text-green" style="font-size:14px">Das Besondere an MINIMEAL ist, dass
                    es
                    sich um das erste Lebensmittel handelt, in welchem alle Nährstoffe von Natur aus im richtigen
                    Verhältnis in einer 100 kcal Portion enthalten sind. Im Gegensatz zu einer herkömmlichen
                    Ernährung, auf Basis von 2000-3000 kcal am Tag, sind mit MINIMEALS nur 800 kcal (8 Stück)
                    notwendig, um den Tagesbedarf an allen essenziellen Nährstoffen zu decken. Damit lassen sich bis
                    zu 70% der Kalorien einsparen, ohne dass dabei auf die Zufuhr von Nährstoffen verzichtet werden
                    muss.</p>
                </div>
              </div>
              <hr class="hr-toggle">
            </div>
            <div class="accordion-item border-0">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed fs-18 md-fs-18 fw-regular py-1 py-md-2" type="button"
                  data-bs-toggle="collapse" data-bs-target="#collapseThree">
                  Anwendungen
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                <div class="accordion-body ">
                  <p class="mt-4 fw-regular text-green" style="font-size:14px">Das Besondere an MINIMEAL ist, dass
                    es
                    sich um das erste Lebensmittel handelt, in welchem alle Nährstoffe von Natur aus im richtigen
                    Verhältnis in einer 100 kcal Portion enthalten sind. Im Gegensatz zu einer herkömmlichen
                    Ernährung, auf Basis von 2000-3000 kcal am Tag, sind mit MINIMEALS nur 800 kcal (8 Stück)
                    notwendig, um den Tagesbedarf an allen essenziellen Nährstoffen zu decken. Damit lassen sich bis
                    zu 70% der Kalorien einsparen, ohne dass dabei auf die Zufuhr von Nährstoffen verzichtet werden
                    muss.</p>
                </div>
              </div>
              <hr class="hr-toggle">
            </div>
            <div class="accordion-item border-0">
              <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed fs-18 md-fs-18 fw-regular py-1 py-md-2" type="button"
                  data-bs-toggle="collapse" data-bs-target="#collapseFour">
                  Wichtige Hinweise
                </button>
              </h2>
              <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                <div class="accordion-body ">
                  <p class="mt-4 fw-regular text-green" style="font-size:14px">Das Besondere an MINIMEAL ist, dass
                    es
                    sich um das erste Lebensmittel handelt, in welchem alle Nährstoffe von Natur aus im richtigen
                    Verhältnis in einer 100 kcal Portion enthalten sind. Im Gegensatz zu einer herkömmlichen
                    Ernährung, auf Basis von 2000-3000 kcal am Tag, sind mit MINIMEALS nur 800 kcal (8 Stück)
                    notwendig, um den Tagesbedarf an allen essenziellen Nährstoffen zu decken. Damit lassen sich bis
                    zu 70% der Kalorien einsparen, ohne dass dabei auf die Zufuhr von Nährstoffen verzichtet werden
                    muss.</p>
                </div>
              </div>
              <hr class="hr-toggle">
            </div>
            <div class="accordion-item border-0 mb-5">
              <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed fs-18 md-fs-18 fw-regular py-1 py-md-2" type="button"
                  data-bs-toggle="collapse" data-bs-target="#collapseFive">
                  Nährwerte
                </button>
              </h2>
              <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                <div class="accordion-body">
                  <p class="mt-4 fw-regular text-green" style="font-size:14px">Das Besondere an MINIMEAL ist, dass
                    es
                    sich um das erste Lebensmittel handelt, in welchem alle Nährstoffe von Natur aus im richtigen
                    Verhältnis in einer 100 kcal Portion enthalten sind. Im Gegensatz zu einer herkömmlichen
                    Ernährung, auf Basis von 2000-3000 kcal am Tag, sind mit MINIMEALS nur 800 kcal (8 Stück)
                    notwendig, um den Tagesbedarf an allen essenziellen Nährstoffen zu decken. Damit lassen sich bis
                    zu 70% der Kalorien einsparen, ohne dass dabei auf die Zufuhr von Nährstoffen verzichtet werden
                    muss.</p>
                </div>
              </div>
              <hr class="hr-toggle">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="pro_sec02 countTrigger">
  <div class="container">
    <div class="row d-flex justify-content-center align-items-center">
      <h2 class="text-center col-8 col-md-5 col-lg-7 mt-5 mb-5 fs-40 lh-48 md-fs-30 md-lh-38 fw-medium">Die weltweit
        einfachste Lösung für eine vollwertige Ernährung*</h2>
    </div>
    <div class="row d-flex justify-content-center align-items-lg-center mt-2 fig">
      <div
        class="col-7 col-md-6 col-lg-3 d-flex justify-content-center align-items-center flex-column mb-0 mb-md-5 text-center">
        <p class="fw-medium col-lg-7 text-center fs-60 md-fs-60 m-0 count" targetValue="90">'90 %</p>
        <p class="col-lg-7 fs-14 fig md-fs-14 fw-regular">der Tester spüren mehr Energie und Sättigung</p>
      </div>
      <div
        class="col-7 col-md-6 col-lg-3 d-flex justify-content-center align-items-center flex-column mb-0 mb-md-5 text-center">
        <p class="fw-medium col-lg-7 text-center fs-60 md-fs-60 m-0 count" targetValue="82">82 %</p>
        <p class="col-lg-7 fs-14 fig md-fs-14 fw-regular">haben weniger Heißhunger trotz Kalorienreduktion.</p>
      </div>
      <div
        class="col-7 col-md-6 col-lg-3 d-flex justify-content-center align-items-center flex-column mb-0 mb-md-5 text-center">
        <p class="fw-medium col-lg-7 text-center fs-60 md-fs-60 m-0 count" targetValue="91">91 %</p>
        <p class="col-lg-8 fs-14 fig md-fs-14 fw-regular">gewinnen mehr Zeit im Alltag fühlen keinen Verzicht.</p>
      </div>
      <div
        class="col-7 col-md-6 col-lg-3 d-flex justify-content-center align-items-center flex-column mb-0 mb-md-5 text-center">
        <p class="fw-medium col-lg-7 text-center fs-60 md-fs-60 m-0 count" targetValue="89">89 %</p>
        <p class="col-lg-8 fs-14 mb-5 mb-md-0 fig md-fs-14 fw-regular">berichten von mehr Leistung und besserem
          Fokus.</p>
      </div>

    </div>

  </div>
</section>
<section class="pro_sec03">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-8 mt-5 text-center fs-15 md-fs-15 fw-regular">NULL AUFWAND.</div>
      <div class="col-7 md-fs-25 md-lh-33 fw-medium mt-3 mb-5 fs-35 sec05-title text-center">
        Alle Nährstoffe in nur 800 Kalorien.
      </div>
    </div>


    <div class="row d-flex justify-content-center align-items-center" id="pro04_collap">
      <div class=" col-lg-4 col-md-4 col-11 order-1 order-md-0 d-flex flex-column gap-md-5 gap-0">
        <div class="pro_sec03_circle mt-3 mt-md-5 col-lg-11 col-md-12  col-12  p-3">
          <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
            data-bs-target="#card1">
            <p class="m-0 fs-15 md-fs-15 fw-medium">Einfach abnehmen und Keto-geeignet </p>
            <img src="../assets/image/Product_img/plus-solid.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 fw-regular" id="card1" data-bs-parent="#pro04_collap">Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Ab, similique!</p>
        </div>

        <div class="pro_sec03_circle mt-3 mt-md-5 col-lg-6  col-md-12 col-12 p-3">
          <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
            data-bs-target="#card2">
            <p class="m-0 fs-15 md-fs-15 fw-medium">Natürlich und rein</p>
            <img src="../assets/image/Product_img/plus-solid.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 fw-regular" id="card2" data-bs-parent="#pro04_collap">Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Nesciunt, culpa?</p>
        </div>

        <div class="pro_sec03_circle mt-3 mt-md-5 mb-0 mb-md-5 md-lg-0 col-lg-10 col-md-12  col-12 p-3">
          <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
            data-bs-target="#card3">
            <p class="m-0 fs-15 md-fs-15 fw-medium">Gut für dich UND für die Umwelt</p>
            <img src="../assets/image/Product_img/plus-solid.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 fw-regular" id="card3" data-bs-parent="#pro04_collap">Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Dolores, laboriosam!</p>
        </div>
      </div>



      <div class="col-lg-4 col-11 col-md-4 order-0 order-md-1 d-flex justify-content-center align-items-center">
        <img src="../assets/image/Product_img/Gruppe 463@2x.png" alt=""
          class="img-fluid pro_sec03_img col-12 col-md-12" />
      </div>
      <div class="order-2 order-md-2 col-lg-4 col-md-4 col-11 d-flex align-items-end flex-column gap-0 gap-md-5">
        <div class="pro_sec03_circle mt-3 mt-md-5 col-lg-11 col-md-12  col-12  p-3">
          <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
            data-bs-target="#card4">
            <p class="m-0 fs-15 md-fs-15 fw-medium">Einfach abnehmen und Keto-geeignet </p>
            <img src="../assets/image/Product_img/plus-solid.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 fw-regular" id="card4" data-bs-parent="#pro04_collap">Lorem ipsum dolor, sit amet
            consectetur adipisicing elit. Mollitia, quibusdam!</p>
        </div>
        <div class="pro_sec03_circle mt-3 mt-md-5 col-lg-6  col-md-12 col-12 p-3">
          <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
            data-bs-target="#card5">
            <p class="m-0 fs-15 md-fs-15 fw-medium">Natürlich und rein</p>
            <img src="../assets/image/Product_img/plus-solid.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 fw-regular" id="card5" data-bs-parent="#pro04_collap">Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Ex, minus?</p>
        </div>
        <div class="pro_sec03_circle mt-3 mt-md-5 mb-5 mb-md-5 mb-lg-5 col-lg-10 col-md-12  col-12 p-3">
          <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
            data-bs-target="#card6">
            <p class="m-0 fs-15 md-fs-15 fw-medium">Gut für dich UND für die Umwelt</p>
            <img src="../assets/image/Product_img/plus-solid.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 fw-regular" id="card6" data-bs-parent="#pro04_collap">Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Laudantium, doloribus.</p>
        </div>
      </div>

    </div>



  </div>
</section>
<section class="pro_sec04">
  <div class="container">
    <div class="row d-flex justify-content-center align-items-center">
      <div class="col-lg-12 mt-5 mb-4 text-center fs-35 md-fs-30 fw-medium">
        Klar. Rein. Verträglich.
      </div>
      <p class="col-lg-5 col-11 text-center mb-5 fig fs-14 lh-17 fw-regular md-fs-14 md-lh-17">SUN MINIMEAL ist frei
        von allem, was du nicht brauchst und voll von dem, was zählt.Keine Allergene, kein zugesetzter Zucker, keine
        leeren Kalorien. <span class="fw-bold"> Stattdessen: Echte Zutaten, echte Wirkung.</span> </p>
      <div class="row text-center d-flex justify-content-center align-items-center gap-5 fig">
        <div class="col-3 col-md-1 d-flex gap-3 flex-column justify-content-center align-items-center">
          <img src="../assets/image/Product_img/Gruppe 293@2x.png" class="img-fluid col-md-8 col-7" alt="">
          <p class="mb-5 fw-regular fs-14 lh-19 md-fs-14 md-lh-19">Ausgewogene<br>Ernährung</p>
        </div>
        <div class="col-3 col-md-1 d-flex gap-3 flex-column justify-content-center align-items-center">
          <img src="../assets/image/Product_img/Gruppe 294@2x.png" class="img-fluid col-md-8 col-7" alt="">
          <p class="mb-5 fw-regular fs-14 lh-19 md-fs-14 md-lh-19">Vollkost<br>Qualität</p>
        </div>
        <div class="col-3 col-md-1 d-flex gap-3 flex-column justify-content-center align-items-center">
          <img src="../assets/image/Product_img/Gruppe 295@2x.png" class="img-fluid col-md-8 col-7" alt="">
          <p class="mb-5 fw-regular fs-14 lh-19 md-fs-14 md-lh-19">Präbiotische<br>Ballaststoffeg</p>
        </div>
        <div class="col-3 col-md-1 d-flex gap-3 flex-column justify-content-center align-items-center">
          <img src="../assets/image/Product_img/Gruppe 296@2x.png" class="img-fluid col-md-8 col-7" alt="">
          <p class="mb-5 fw-regular fs-14 lh-19 md-fs-14 md-lh-19">Keto<br>Mahlzeit</p>
        </div>
        <div class="col-3 col-md-1 d-flex gap-3 flex-column justify-content-center align-items-center">
          <img src="../assets/image/Product_img/Gruppe 297@2x.png" class="img-fluid col-md-8 col-7" alt="">
          <p class="mb-5 fw-regular fs-14 lh-19 md-fs-14 md-lh-19">Allergen<br>Frei ***</p>
        </div>
        <div class="col-3 col-md-1 d-flex gap-3 flex-column justify-content-center align-items-center">
          <img src="../assets/image/Product_img/Gruppe 298@2x.png" class="img-fluid col-md-8 col-7" alt="">
          <p class="mb-5 fw-regular fs-14 lh-19 md-fs-14 md-lh-19">Rein<br>Pflanzlich</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?= view('layout/home_sec04') ?>
<section class="pro_sec06">
  <div class="container">
    <div class="row d-flex justify-content-center align-items-center">
      <div
        class="col-lg-6 col-11 d-flex align-items-start align-items-md-center flex-column justify-content-center mt-5">
        <h3 class=" col-md-7 fs-18 md-fs-18 fw-medium">UNTER DER SONNE GEREIFT</h3>
        <p class="col-md-7 mt-4 fig fw-regular fs-14 lh-19 md-fs-14 md-lh-19">Alle Zutaten wachsen auf den seltenen
          <span class="fw-bold"> Schwarzerde-Böden,</span> dem „schwarzen Gold“ der Landwirtschaft.Das
          Ergebnis:<span class="fw-bold">kraftvolle, nährstoffreiche Pflanzen,</span> direkt aus Europa, 100 %
          rückverfolgbar.
        </p>
      </div>
      <div class="col-lg-6 col-11 d-flex justify-content-center align-items-center mt-5">
        <img src="../assets/image/Product_img/AdobeStock_1246516924@2x.png" class="w-100 h-100" alt="">
      </div>
    </div>
    <div class="row d-flex justify-content-center align-items-center">
      <div
        class="col-lg-6 col-11 d-flex justify-content-center align-items-center mb-5 mt-0 mt-md-5 order-md-0 order-1">
        <img src="../assets/image/Product_img/sun-minimeal-original-szene@2x.png" class="w-100 h-100" alt="">
      </div>
      <div
        class="col-lg-6 col-11 d-flex align-items-md-center align-items-start flex-column justify-content-center mb-5 mt-5 order-md-1 order-0">
        <h3 class=" col-md-7 fs-18 md-fs-18 fw-medium">ENTWICKELT UND GEPRÜFT VON EXPERTEN</h3>
        <p class="col-md-7 mt-4 fig fs-14 lh-19 fw-regular md-fs-14 md-lh-19">Nach über 10 Jahren Forschung und
          15.000 verglichenen Lebensmittelkombinationen entwickelten wir mit SUN MINIMEAL den leistungsfähigsten
          Mahlzeitenersatz. 100% Nährstoffkomplett, vollwertig und natürlich.</p>
        <div class="d-flex mt-3 justify-content-md-center justify-content-start align-items-center gap-4">
          <img src="../assets/image/Product_img/download@2x.png" class="img-fluid col-lg-2 col-2" alt="">
          <p class="fig fs-14 lh-19 fw-regular md-fs-14 md-lh-19">– Prof. Dr. Roland Hennes,<br>
            Ernährungsmediziner, Universität Heidelberg</p>
        </div>
      </div>
    </div>


  </div>
</section>

<?= view('layout/profile_card') ?>
<section class="pro_sec08 sectino14 text-yellow-50 bg-green-600">
  <div class="container">
    <div class="row  ">
      <p class="fs-15 fw-regular text-center mt-sm-5 mt-5 md-fs-14">SUN MINIMEAL ÜBERZEUGT</p>
      <h1 class="fs-30 md-fs-25 fw-medium text-center mb-sm-5 sec14-text mb-5 mb-md-0">
        Tausende Kunden – eine Meinung.
      </h1>
    </div>
    <?= view('layout/msg_carousel') ?>
  </div>
</section>



<section class="section19">
  <div class="container">
    <h1 class="text-center mt-5 mb-5 md-fs-40 fw-medium sec19-text d-block d-md-none">FAQ</h1>
    <p class="text-center col-11 col-lg-12 fs-15 mt-5 d-none d-md-block fw-regular">DU HAST FRAGEN?</p>
    <h1 class="text-center mt-3 mb-5 md-fs-40 fw-medium sec19-text fs-35 d-none d-md-block">Wir haben Antworten.
    </h1>
    <?= view('layout/faqBottom') ?>
  </div>
</section>

<?= view('layout/footer') ?>
