
<?= view('layout/header') ?>

<section class="Hero text-center text-yellow-50">

  <div class="container">
    <div class="row text-yellow-50 d-flex justify-content-center align-items-center">

      <h1 class="md-fs-50 md-lh-58 fw-medium fs-60 lh-88 fs-lg-80 col-md-12 col-8 md-mt-170 mt-200">
        <!-- Natürlich alles drin. -->
        <?= $home_title['title'] ?? "Natürlich alles drin."; ?>
    
      </h1>
       
      <p class="md-fs-14 md-lh-19 fw-regular fs-14 col-8 col-lg-12 mt-lg-3 fig">
        Die erste vollwertige Ernährung, die dir echte Freiheit gibt.
      </p>

      <div
        class="custom_pri_btn col-lg-2 col-6 p-4 md-mt-70 mb-sm-3 mt-lg-3 position-relative overflow-hidden btn btn-primary md-fs-14 mb-lg-3">
        <div class="custom_pri_div1 position-absolute w-100 h-100"></div>
        <div class="custom_pri_div2 position-absolute w-100 h-100"></div>
        <p class="position-absolute w-100 h-100 priBtn-p fw-semibold fig">Jetzt testen </p>
      </div>


      <div class="row mt-170 d-flex justify-content-center">
        <div class="position-absolute heroImg d-sm-none d-none d-md-inline">
          <img src="./assets/image/Home_img/Gruppe maskieren 23@2x.png" alt="" class="img-fluid" />
        </div>
        <div class="position-absolute heroMobImg d-sm-inline d-inline d-md-none">
          <img src="./assets/image/Home_img/Gruppe maskieren 24@2x.png" alt="" class="img-fluid" />
        </div>
      </div>
    </div>
  </div>

</section>
<section class="section-02">
  <div class="container sm-pt-100 pt-150 pt-100 sm-pt-150">
    <div class="row   d-flex justify-content-center align-items-center text-center">
      <p class="md-fs-12 col-10 fw-regular fs-15">
        SO EINFACH WAR VOLLWERTIGE ERNÄHRUNG NOCH NIE:
      </p>
      <p class="md-fs-25 md-lh-33 col-9 fw-medium fs-35 home_sec02_title">
        Immer bereit. Immer dabei. Immer gesund.
      </p>

      <div class="row   md-p-0 d-flex justify-content-center align-items-center">
        <div class="col-11 col-md-12 col-lg-4 mt-5 home_sec02_card">
          <div class="info-box">
            <div class="info-icon col d-flex justify-content-center align-items-center">
              <img src="./assets/image/Home_img/001-nutrient@2x.png" class="img-fluid" alt="" />
            </div>
            <div class="md-fs-18 fs-18 lh-24 fw-medium mb-3 text-yellow-50 md-lh-24">
              Klare Ernährung statt<br />
              Meinungschaos.
            </div>
            <div class="md-fs-14 fs-14 lh-19 fw-regular text-yellow-50 md-lh-19 home_sec02_card-p fig">
              Viele Lebensmittel liefern heute kaum noch, was der Körper
              wirklich braucht. SUN MINIMEAL bietet dir die volle
              Nährstoffabdeckung, auf die du dich verlassen.
            </div>
          </div>
        </div>
        <div class="col-11 col-md-12 col-lg-4 mt-5 home_sec02_card">
          <div class="info-box">
            <div class="info-icon d-flex justify-content-center align-items-center">
              <img src="./assets/image/Home_img/003-badge@2x.png" class="img-fluid" alt="" />
            </div>
            <div class="md-fs-18 fs-18 lh-24 fw-medium mb-3 text-yellow-50 md-lh-24">
              Klare Ernährung statt<br />
              Meinungschaos.
            </div>
            <div class="md-fs-14 fs-14 lh-19 fw-regular text-yellow-50 md-lh-19 home_sec02_card-p fig">
              Trends, Studien, Theorien, Ernährung wird zur
              Wissenschaftsdebatte.SUN MINIMEAL bringt zurück, was
              wirklich zählt: Eine Lösung, die im Alltag funktioniert.
            </div>
          </div>
        </div>
        <div class="col-11 col-md-12 col-lg-4 mt-5 home_sec02_card">
          <div class="info-box">
            <div class="info-icon d-flex justify-content-center align-items-center">
              <img src="./assets/image/Home_img/award@2x.png" alt="" class="img-fluid" />
            </div>
            <div class="md-fs-18 fs-18 lh-24 fw-medium mb-3 text-yellow-50 md-lh-24">
              Beste Qualität. <br />Bester Preis.
            </div>
            <div class="md-fs-14 fs-14 lh-19 fw-regular fig p text-yellow-50 md-lh-19 home_sec02_card-p">
              Lebensmittel werden teurer, doch ihre Qualität sinkt. SUN
              MINIMEAL liefert pure Nährstoffenergie und maximale
              Effizienz in jeder Portion.
            </div>
          </div>
        </div>
      </div>

      <div class="row   d-flex gap-lg-5 gap-md-5 mt-5 mb-5 justify-content-center align-items-center">
        <div class="text-center col-4 col-md-1">
          <img src="./assets/image/Home_img/ausgewogene-ernährung.svg" alt="" />
          <p class="md-fs-14 fs-14 lh-19 mt-3 fw-regular md-lh-19 sec02-bottom-text fig">
            Ausgewogene <br />Ernährung
          </p>
        </div>
        <div class="text-center col-4 col-md-1">
          <img src="./assets/image/Home_img/vollkost-qualität.svg" alt="" />
          <p class="md-fs-14 fs-14 lh-19 mt-3 fw-regular md-lh-19 sec02-bottom-text fig">
            Vollkost <br />Qualität
          </p>
        </div>
        <div class="text-center col-4 col-md-1">
          <img src="./assets/image/Home_img/praebiotische-ballaststoffe.svg" alt="" />
          <p class="md-fs-14 fs-14 lh-19 mt-3 fw-regular md-lh-19 sec02-bottom-text fig">
            Präbiotische <br />Ballaststoffe
          </p>
        </div>
        <div class="text-center col-4 col-md-1">
          <img src="./assets/image/Home_img/keto-mahlzeit.svg" alt="" />
          <p class="md-fs-14 fs-14 lh-19 mt-3 fw-regular md-lh-19 sec02-bottom-text fig">
            Keto <br />Mahlzeit
          </p>
        </div>
        <div class="text-center col-4 col-md-1">
          <img src="./assets/image/Home_img/allergen-frei.svg" alt="" />
          <p class="md-fs-14 fs-14 lh-19 mt-3 fw-regular md-lh-19 sec02-bottom-text fig">
            Allergen<br />
            Frei ***
          </p>
        </div>
        <div class="text-center col-4 col-md-1">
          <img src="./assets/image/Home_img/rein-pflanzlich.svg" alt="" />
          <p class="md-fs-14 fs-14 lh-19 mt-3 fw-regular md-lh-19 sec02-bottom-text fig">
            Rein<br />
            Pflanzlich
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="section03 d-flex justify-content-center align-items-center text-yellow-50">
  <div class="container">
    <div class="row   d-flex justify-content-center align-items-center">
      <div class="col-10 text-center">
        <p class="md-fs-30  md-lh-38 fw-medium fs-40 mt-5 sec03-title">
          Zeit für eine Revolution in der Ernährung.
        </p>
      </div>
      <div class="col-8 mt-5 mb-5 sec03-img text-center">
        <img src="./assets/image/Home_img/a5_halved_original_choc_0000_gradient_bg.png" alt=""
          class="img-fluid chocImgScale" />
      </div>
      <div class="col-9 text-center">
        <p class="md-fs-15 md-lh-20 fw-regular fs-20 lh-25 mb-5">
          3 × so effizient wie eine normale Ernährung:<br />
          Erstmals alle Nährstoffe in 800 statt 2.400 kcal.
        </p>
      </div>
    </div>
  </div>
</section>
<?= view('layout/home_sec04') ?>

<section class=" section05 text-yellow-50">
  <div class="container">
    <div class="row justify-content-center mb-5 align-items-center">
      <div class="col-12 md-fs-30 md-lh-38 fw-medium mt-5 mb-5 fs-35 sec05-title text-center">
        Natürlich alles drin
      </div>
    </div>

    <div class="row d-flex justify-content-center align-items-center" id="homeSec_05">
      <div class=" col-lg-4 col-md-4 mb-0 mb-md-5 col-11 order-1 order-md-0 d-flex flex-column gap-md-5 gap-0">
        <div class="home_sec05_circle mt-3 mt-md-5 col-lg-11 col-md-12  col-12  p-3">
          <div class="d-flex justify-content-between align-items-center">
            <p data-bs-toggle="collapse" class="m-0 fw-medium" data-bs-target="#card1">Einfach abnehmen und
              Keto-geeignet </p>
            <img src="../assets/image/Home_img/add-line.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 text-start" id="card1" data-bs-parent="#homeSec_05">Protein, Fett, Kohlenhydrate,
            Vitamine, Mineralstoffe. Alles drin, in perfekter Balance. Mit SUN MINIMEAL erreichst du deine komplette
            tägliche Nährstoffversorgung.</p>
        </div>

        <div class="home_sec05_circle mt-3 mt-md-5 col-lg-6  col-md-12 col-12 p-3">
          <div class="d-flex justify-content-between align-items-center">
            <p data-bs-toggle="collapse" class="m-0 fw-medium" data-bs-target="#card2">Natürlich und rein</p>
            <img src="../assets/image/Home_img/add-line.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 text-start" id="card2" data-bs-parent="#homeSec_05">Lorem ipsum dolor sit amet
            consectetur, adipisicing elit.
            Itaque illo sequi ullam id est beatae dolore, repellat ex hic suscipit neque deserunt
            aliquam? Ratione quisquam quis, odit alias exercitationem.</p>
        </div>

        <div class="home_sec05_circle mt-3 mt-md-5 mb-0 mb-md-5 md-lg-0 col-lg-10 col-md-12  col-12 p-3">
          <div class="d-flex justify-content-between align-items-center">
            <p data-bs-toggle="collapse" class="m-0 fw-medium" data-bs-target="#card3">Gut für dich UND für die
              Umwelt</p>
            <img src="../assets/image/Home_img/add-line.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 text-start" id="card3" data-bs-parent="#homeSec_05">Lorem ipsum dolor sit amet
            consectetur, adipisicing elit.
            Itaque illo sequi ullam id est beatae dolore, repellat ex hic suscipit neque deserunt
            aliquam? Ratione quisquam quis, odit alias exercitationem.</p>
        </div>
      </div>
      <div class="col-lg-4 col-11 mb-0 mb-md-5 col-md-4 col-md-4 order-0 order-md-1  d-flex justify-content-center">
        <img src="./assets/image/Home_img/aussenverpackung-1.png" alt="" class="img-fluid col-12 col-md-12 col-lg-12" />
      </div>
      <div
        class="order-2 order-md-2 mb-0 mb-md-5 col-lg-4 col-md-4 col-11 d-flex align-items-end flex-column gap-0 gap-md-5">
        <div class="home_sec05_circle mt-3 mt-md-5 col-lg-11 col-md-12  col-12  p-3">
          <div class="d-flex justify-content-between align-items-center">
            <p data-bs-toggle="collapse" class="m-0 fw-medium" data-bs-target="#card4">Einfach abnehmen und
              Keto-geeignet </p>
            <img src="../assets/image/Home_img/add-line.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 text-start" id="card4" data-bs-parent="#homeSec_05">Lorem ipsum dolor sit amet
            consectetur, adipisicing elit.
            Itaque illo sequi ullam id est beatae dolore, repellat ex hic suscipit neque deserunt
            aliquam? Ratione quisquam quis, odit alias exercitationem.</p>
        </div>
        <div class="home_sec05_circle mt-3 mt-md-5 col-lg-6  col-md-12 col-12 p-3">
          <div class="d-flex justify-content-between align-items-center">
            <p data-bs-toggle="collapse" class="m-0 fw-medium" data-bs-target="#card5">Natürlich und rein</p>
            <img src="../assets/image/Home_img/add-line.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 text-start" id="card5" data-bs-parent="#homeSec_05">Lorem ipsum dolor sit amet
            consectetur, adipisicing elit.
            Itaque illo sequi ullam id est beatae dolore, repellat ex hic suscipit neque deserunt
            aliquam? Ratione quisquam quis.</p>
        </div>
        <div class="home_sec05_circle mt-3 mt-md-5 mb-5 mb-md-5 mb-lg-5 col-lg-10 col-md-12  col-12 p-3">
          <div class="d-flex justify-content-between align-items-center">
            <p data-bs-toggle="collapse" class="m-0 fw-medium" data-bs-target="#card6">Gut für dich UND für die
              Umwelt</p>
            <img src="../assets/image/Home_img/add-line.svg" class="img-fluid" width="20px" alt="">
          </div>
          <p class="collapse mt-3 text-start" id="card6" data-bs-parent="#homeSec_05">Lorem ipsum dolor sit amet
            consectetur, adipisicing elit.
            Itaque illo sequi ullam id est beatae dolore, repellat ex hic suscipit neque deserunt
            aliquam? Ratione quisquam quis.</p>
        </div>
      </div>

    </div>



  </div>
</section>
<div class="sectino06 container">
  <div class="row   py-5">
    <div class="col-lg-4 col-md-4 col-12 text-center" style="padding: 40px 60px">
      <img src="./assets/image/Home_img/Gruppe 366.svg" alt="" />
      <p class="mt-4 md-fs-14 md-lh-19 sec06_p fir fw-regular fs-14 lh-19">
        180+ Health Claims geprüft <br />und anerkannt
      </p>
    </div>
    <div class="col-lg-4 col-md-4 col-12 text-center" style="padding: 40px 60px">
      <img src="./assets/image/Home_img/Gruppe 366.svg" alt="" />
      <p class="mt-4 md-fs-14 md-lh-19 sec06_p fig fw-regular fs-14 lh-19">
        EU-zertifizierte Zutaten & <br />Formeln
      </p>
    </div>
    <div class="col-lg-4 col-md-4 col-12 text-center" style="padding: 40px 60px">
      <img src="./assets/image/Home_img/Gruppe 366.svg" alt="" />
      <p class="mt-4 md-fs-14 md-lh-19 sec06_p fig fw-regular fs-14 lh-19">
        Langzeitverträglichkeit <br />durch Studien abgesichert
      </p>
    </div>
    <div class="row d-flex justify-content-center align-items-center sec06_btn">
      <div class="custom_sec_btn col-md-8 col-lg-4 col-10 p-4 position-relative overflow-hidden btn-secondary md-fs-14">
        <div class="custom_sec_div1 position-absolute w-100 h-100"></div>
        <div class="custom_sec_div2 position-absolute w-100 h-100"></div>
        <p class="position-absolute w-100 h-100 secBtn-p m-0 fig fw-semibold fs-14">Alles zu unserer Forschung &
          Entwicklung</p>
      </div>
    </div>
  </div>
</div>
<section class="section07 text-yellow-50">
  <div class="container py-5">
    <div class="row d-flex justify-content-center align-items-center py-5">
      <div class="col-lg-12 col-11 text-start p-5 md-p-0">
        <div class="col-lg-7 col-11 fs-40 lh-48 fw-medium md-fs-25 md-lh-33">
          „Mit SUN Minimeal hab’ ich <br />immer dabei, was mein<br />
          Körper braucht.“
        </div>
        <div class="col-lg-7 col-6 fs-18 mt-4 fw-light md-fs-14 fig fw-regular">
          – Hansi Hinterseer, Sänger, Schauspieler, Moderator
        </div>
        <div class="col-lg-4 col-12 md-content-center jc-start sec07_btn">
          <div
            class="custom_pri_btn p-4 mt-5 position-relative overflow-hidden btn btn-primary md-fs-14 col-lg-10 col-8">
            <div class="custom_pri_div1 position-absolute w-100 h-100"></div>
            <div class="custom_pri_div2 position-absolute w-100 h-100"></div>
            <p class="position-absolute w-100 h-100 priBtn-p fw-semibold fig fs-14">SUN MINIMEAL Starter-Set sichern
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="section08">
  <div class="container">
    <div class="row d-flex justify-content-center align-items-center sec08_top">
      <div
        class="col-lg-6 col-11 d-flex align-items-start align-items-md-center justify-content-center flex-column mt-5">
        <div class="col-lg-8 col-11 d-flex text-center gap-3 align-items-center ">
          <p class="fs-60 fw-medium md-fs-60 fig fw-medium">100 %</p>
          <p class="fs-18 lh-24 fw-medium md-fs-18 md-lh-24">
            NÄHRSTOFF-<br />
            KOMPLETT:
          </p>
        </div>
        <p class="col-lg-8 col-11 md-fs-14 fs-14 lh-19 fw-regular fig md-lh-19 mb-sm-4">
          SUN MINIMEAL ist es erstmals gelungen, den gesamten
          Nährstoffbedarf mit nur 800 kcal pro Tag vollständig und rein
          natürlich zu decken. Ohne Zusätze und ohne Kompromisse.
        </p>
      </div>
      <div class="col-lg-6 col-11 d-flex justify-content-center align-items-center mt-5">
        <img src="./assets/image/Home_img/Gruppe 395@2x.png" class="w-100 h-100" alt="">
      </div>
    </div>
    <div class="row d-flex justify-content-center align-items-center sec08_bottom">
      <div
        class="col-lg-6 col-11 d-flex justify-content-center align-items-center mb-5 mt-0 mt-md-5 order-md-0 order-1">
        <img src="./assets/image/Home_img/Gruppe 466@2x.png" class="w-100 h-100" alt="">
      </div>
      <div
        class="col-lg-6 col-11 d-flex align-items-md-center align-items-start flex-column justify-content-center mb-5 mt-5 order-md-1 order-0">
        <div class="col-lg-8 d-flex text-center gap-3 align-items-center mt-sm-5">
          <p class="fs-60 fw-medium md-fs-60 fig">90 %</p>
          <p class="fs-18 lh-24 fw-medium md-fs-18 md-lh-24">
            WENIGER<br />
            AUFWAND:
          </p>
        </div>
        <p class="col-lg-8 col-12 md-fs-14 fw-regular md-lh-19 mb-sm-5 fs-14 lh-19">
          Spart dir Zeit, Kosten und komplizierte Essenpläne. SUN MINIMEAL
          vereinfacht deine Ernährung radikal. Vollwertig, flexibel,
          effizient.
        </p>
      </div>
    </div>
  </div>
</section>
<div class="section09">
  <div class="container">
    <div class="row d-flex justify-content-center align-items-center">
      <h1 class="text-center mt-5 fs-35 lh-48 md-fs-25 md-lh-33 col-11 text-center mb-5 sec09-title fw-medium">
        Hol dir dein SUN MINIMEAL Probier-Set
      </h1>
    </div>
    <div class="row   d-flex justify-content-center align-items-center">
      <div class="col-lg-6 col-11 order-md-0 order-1">
        <div class="col-lg-12">
          <p class="fs-20 md-fs-16 fw-bold fig md-fs-16 mb-1 sec09-head01">
            SUN MINIMEAL Probier-Set
          </p>
          <p class="fs-14 md-fs-13 fig fw-regular md-fs-13 sec09-p01">
            2,17€ statt 7,69 pro Mahlzeit**
          </p>
        </div>
        <div class="col-lg-12 mt-4 mt-sm-3 d-flex justify-content-between align-items">
          <div class="">
            <p class="fs-18 md-fs-16 fw-bold fig md-fs-16 mb-1 sec09-head02">
              2 × Probepackung MINIMEAL ORIGINAL
            </p>
            <p class="fs-14 md-fs-13 fw-regular fig md-fs-13 sec09-p02">
              2 × 10 MINIMEALS ORIGINAL
            </p>
          </div>
          <div class="col-lg-4 fs-18 md-fs-16 fig fw-bold md-fs-16 sec09-head02">XX,XX €</div>
        </div>
        <div class="col-lg-12 mt-4 mt-sm-3 d-flex justify-content-between align-items">
          <div class="">
            <p class="fs-18 md-fs-16 fw-bold fig md-fs-16 mb-1 sec09-head03">
              2 × Probepackung MINIMEAL CHOC
            </p>
            <p class="fs-14 md-fs-13 fw-regular fig md-fs-13 sec09-p03">2 × 10 MINIMEALS CHOC</p>
          </div>
          <div class="col-lg-4 fs-18 md-fs-16 fw-bold fig md-fs-13 sec09-head03">XX,XX €</div>
        </div>
        <div class="col-lg-12">
          <p class="fs-18 fw-bold fig md-fs-16 sec09-head04 mb-1">-50 % Probier-Rabatt</p>
          <p class="fs-14 md-fs-13 fw-regular fig md-fs-13 sec09-p04">
            jeweils 1 × 10er Packung gratis
          </p>
        </div>
        <hr />
        <div class="col-lg-12 mt-4 mt-sm-3 d-flex justify-content-between align-items">
          <div class="">
            <p class="fs-20 md-fs-16 fw-bold fig md-fs-16 sec09-head05">GESAMT</p>
          </div>
          <div class="col-lg-4 fs-18 md-fs-16 fw-bold fig md-fs-16 sec09-head05">66,50 €</div>
        </div>
        <div class="row sec09-btn">
          <div
            class="custom_sec_btn p-4 position-relative overflow-hidden btn-secondary col-lg-12 mt-4 mb-3 mt-sm-3 fs-14 fw-light text-center col-12">
            <div class="custom_sec_div1 position-absolute w-100 h-100"></div>
            <div class="custom_sec_div2 position-absolute w-100 h-100"></div>
            <p class="position-absolute w-100 h-100 secBtn-p m-0 fw-semibold fig fs-14 md-fs-14">Jetzt SUN
              Starter-Set sichern!</p>
          </div>
        </div>
        <div class="d-flex mb-sm-5 mt-sm-4 mt-md-1 justify-content-between md-fd-column md-fd-row align-items-center">
          <div class="fs-11 fig fw-medium sec09-muteText">
            <img src="./assets/image/Home_img/Icon core-check-circle.svg" alt="" />
            Jederzeit Abo pausieren oder beenden
          </div>
          <div class="fs-11 md-fs-11 fig fw-medium sec09-muteText mb-5 mb-md-0">
            <img src="./assets/image/Home_img/Icon core-truck.svg" alt="" />
            Inklusive Versand in Deutschland und Österreich
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-11 md-fs-11 order-md-1 order-0 md-mb-30">
        <img src="./assets/image/Home_img/Gruppe maskieren 19@2x.png" class="img-fluid" alt="" />
      </div>
    </div>
  </div>
</div>
<section class="section10 text-yellow-50">
  <div class="row   p-0 md-p-0 g-0">
    <div
      class="col-lg-7 col-11 align-items-lg-start section10-div text-start d-flex flex-column justify-content-center align-items-center">
      <p class="fs-15 md-fs-15 fw-regular col-12 col-lg-12 mt-4">FOOD EMPOWERMENT BEGINNT HIER</p>
      <h1 class="fs-40 lh-48 md-fs-25 md-lh-33 fw-medium col-lg-12 col-12">
        SUN gibt dir zurück, was Ernährung verloren hat: Klarheit.
        Sicherheit. Selbstbestimmung.
      </h1>
      <p class="fs-14 lh-17 md-fs-14 md-lh-17 fw-regular fig col-lg-9 mt-4 col-12 sec10-p">
        Kein Rätselraten mehr. Keine Abhängigkeit von Trends oder
        Meinungen. Nur du und die volle Freiheit über dein Wohlbefinden.
      </p>
      <div
        class="custom_pri_btn p-4 position-relative overflow-hidden mt-4 mb-4 btn-primary md-fs-14 col-lg-5 col-11 sec10-btn">
        <div class="custom_pri_div1 position-absolute w-100 h-100"></div>
        <div class="custom_pri_div2 position-absolute w-100 h-100"></div>
        <p class="position-absolute w-100 h-100 priBtn-p fs-14 md-fs-14">Mach Ernährung zu deiner Entscheidung</p>
      </div>
    </div>
    <div class="col-lg-5 col-12 sec10-img">
      <img src="./assets/image/Home_img/Hansi Hinterseer Minimeal__1.15.1 2@2x.png" class="img-fluid" alt="" />
    </div>
  </div>
</section>
<section class="section11 text-center d-flex justify-content-center align-items-center text-yellow-50">
  <div class="container position-relative">
    <div class="row   d-flex justify-content-center align-items-center py-5">
      <p class="fs-15 fw-regular md-fs-15 md-fw-400">
        KLARHEIT STATT VERMUTUNG.
      </p>
      <div class="col-lg-7 col-9 fs-40 lh-48 fw-medium md-fs-30 md-lh-38">
        Erlebe, wie vollständig Ernährung wirklich sein kann.
      </div>
      <div class="div position-absolute top-left">
        <img src="./assets/image/Home_img/sunChoc.png" class="img-fluid routed" alt="" />
      </div>
      <div class="div position-absolute top-right">
        <img src="./assets/image/Home_img/sunOriginal.png" class="img-fluid routed" alt="" />
      </div>
      <div class="div position-absolute bottom-right">
        <img src="./assets/image/Home_img/sunOriginal.png" class="img-fluid routed" alt="" />
      </div>
      <div class="div position-absolute bottom-left">
        <img src="./assets/image/Home_img/sunChoc.png" class="img-fluid routed" alt="" />
      </div>

    </div>
  </div>
</section>
<section class="section12">
  <div class="container">
    <div class="row   d-flex justify-content-center align-items-center">
      <div class="col-lg-5 col-11 md-p-0 mt-5 mt-lg-0 d-flex flex-column justify-content-center align-items-center"
        style="padding: 0 100px">
        <div class="col-lg-8 col-12 fs-30 lh-38 fw-medium md-fs-25 md-lh-33 mt-sm-5 sec12-text">
          +10 Jahre Forschung und wissenschaftlich belegt
        </div>
        <div class="col-lg-8 col-12 fs-14 lh-19 fw-medium mt-4 mb-4 md-fs-14 md-lh-19 sec12-text">
          SUN basiert auf über 10 Jahren Forschung und auf mehr als 180
          offiziell bestätigten Gesundheitsversprechen.
        </div>
        <div class="col-lg-8 col-12 fs-14 lh-19 fig fw-regular md-fs-14 md-lh-19 sec12-text">
          Jede Zutat ist sorgfältig gewählt, geprüft und so kombiniert,
          dass dein Körper genau das bekommt, was er wirklich braucht.
        </div>
      </div>
      <div class="col-lg-5 col-12 md-mt-30 mb-sm-5 sec12-img d-flex justify-content-center align-items-center">




        <div id="carouselExampleControls2" class="carousel slide col-md-8 col-10" data-bs-ride="carousel">
          <div class="carousel-inner overflow-hidden d-flex justify-content-center align-items-center">
            <div class="carousel-inner-1 col-11 overflow-visible">
              <div class="carousel-item active">
                <div class="position-relative col-lg-12">
                  <img src="../assets/image/Home_img/minimeal-slide-1.png" class="img-fluid" alt="Minimeal Chart" />
                  <img src="../assets/image/Home_img/VERPACKUNG-MM_original.png.png"
                    class="img-fluid position-absolute col-4 slideMiniImg" alt="">
                </div>
              </div>
              <div class="carousel-item">
                <div class="position-relative col-lg-12">
                  <img src="../assets/image/Home_img/minimeal-slide-2.png" class="img-fluid" alt="Minimeal Chart" />
                  <img src="../assets/image/Home_img/gem�semischung.png"
                    class="img-fluid position-absolute col-4 slideMiniImg" alt="VERPACKUNG-MM_original">
                </div>
              </div>
              <div class="carousel-item">
                <div class="position-relative col-lg-12">
                  <img src="../assets/image/Home_img/minimeal-slide-3.png" class="img-fluid" alt="Minimeal Chart" />
                  <img src="../assets/image/Home_img/ai-fruitsMix.png"
                    class="img-fluid position-absolute col-4 slideMiniImg" alt="VERPACKUNG-MM_original">
                </div>
              </div>
              <div class="carousel-item">
                <div class="position-relative col-lg-12">
                  <img src="../assets/image/Home_img/minimeal-slide-4.png" class="img-fluid" alt="Minimeal Chart" />
                  <img src="../assets/image/Home_img/ai-apples.png"
                    class="img-fluid position-absolute col-4 slideMiniImg" alt="VERPACKUNG-MM_original">
                </div>
              </div>
              <div class="carousel-item">
                <div class="position-relative col-lg-12">
                  <img src="../assets/image/Home_img/minimeal-slide-5.png" class="img-fluid" alt="Minimeal Chart" />
                  <img src="../assets/image/Home_img/ai-bananas.png"
                    class="img-fluid position-absolute col-4 slideMiniImg" alt="VERPACKUNG-MM_original">
                </div>
              </div>
              <div class="carousel-item">
                <div class="position-relative col-lg-12">
                  <img src="../assets/image/Home_img/minimeal-slide-6.png" class="img-fluid" alt="Minimeal Chart" />
                  <img src="../assets/image/Home_img/ai-cucumber.png"
                    class="img-fluid position-absolute col-4 slideMiniImg" alt="VERPACKUNG-MM_original">
                </div>
              </div>
            </div>

          </div>
          <button class="carousel-control-prev" type="button" style="left: -50px;"
            data-bs-target="#carouselExampleControls2" data-bs-slide="prev">
            <img src="../assets/image/Home_img/arrow-left-s-line.svg" class="img" alt="">
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" style="right: -50px;"
            data-bs-target="#carouselExampleControls2" data-bs-slide="next">
            <img src="../assets/image/Home_img/arrow-right-s-line.svg" class="img" alt="">
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>

    </div>
  </div>
</section>
<section class="section13  text-yellow-50">
  <div class="container">
    <div class="row   d-flex justify-content-center align-items-center mb-sm-5">
      <div
        class="col-lg-8 mb-5 col-11 bg-green-600 text-yellow-50 d-flex gap-5 justify-content-center md-fd-column md-fd-row align-items-center align-items-md-start"
        style="padding: 60px 0 60px 0">
        <div class="col-lg-2 text-center col-2">
          <img src="./assets/image/Home_img/dr-hennes@2x.png" class="img-fluid col-lg-8 col-10" alt="" />
        </div>
        <div class="col-lg-7 col-8">
          <div class="col-lg-12 col-12 fs-25 lh-33 fw-regular md-fs-20 md-lh-28 sec13-text">
            „SUN MINIMEAL ist die erste nährstoffkomplette
            Ernährungslösung, die Wissenschaft, Natürlichkeit und
            Alltagstauglichkeit vereint.“
          </div>
          <div class="col-lg-12 col-12 mt-3 fs-14 md-fs-14 fw-regular fig sec13-text">
            – Prof. Dr. Roland Hennes, Ernährungsmediziner, Universität
            Heidelberg
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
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

     

<?= view('layout/profile_card') ?>
<section class="sectino16">
  <div class="container">
    <div class=" row d-flex justify-content-center align-items-center md-p-0 section16-contentDiv">
      <div class="col-lg-12 col-11 md-fs-13 fw-regular fs-15 md-lh-15 mt-5 ">
        ERNÄHRUNG IST HEUTE EINER DER GRÖßTEN HEBEL FÜR GLOBALEN WANDEL.
      </div>
      <div class="col-lg-12 col-11 mt-4 md-fs-30 fs-40 lh-48 md-lh-38 fw-medium col-md-12 col-7 sec16-head">
        Impact beginnt mit dem, was du isst.
      </div>
    </div>
    <div class="row d-flex justify-content-center align-items-center md-p-0">
      <div class="col-lg-6 col-11 section16-contentDiv sec16-text">
        <p class="fs-14 lh-17 fw-regular fig md-fs-14 md-lh-17 mt-4">
          SUN MINIMEAL ist 100% nährstoffkomplett, senkt deinen
          ökologischen Fußabdruck und rettet gleichzeitig Ackerflächen.
          Über 90 % Reduktion von Ressourcen, Verpackung und
          Verschwendung.
        </p>
        <p class="fs-14 fw-regular fig md-fs-14 md-lh-17 mt-sm-4 mb-sm-5 mb-5 mt-5">
          Mehr Impact:<br />Für dich. Für andere. Für morgen.
        </p>
      </div>
      <div class="col-lg-6 col-11 sec16-text countTrigger">
        <div class="col-lg-12 col-12 d-flex">
          <div class="col-lg-5 col-6">
            <p class="fs-60 fw-medium fig md-fs-60 md-fw-500 m-0 count" targetValue="90">90 %</p>
            <p class="fs-14 fw-regular fig md-fs-14 md-lh-17 col-7">
              weniger Ressourcenverbrauch
            </p>
          </div>
          <div class="col-lg-5 col-6">
            <p class="fs-60 fw-medium fig md-fs-60 md-fw-500 m-0 count" targetValue="100">100 %</p>
            <p class="fs-14 fw-regular fig md-fs-14 md-lh-17 col-7">
              100% pflanzenbasiert und ethisch produziert
            </p>
          </div>
        </div>



        <div class="col-lg-12 col-12 d-flex">
          <div class="col-lg-5 col-6">
            <p class="fs-60 fw-medium fig md-fs-60 md-fw-500 m-0 count" targetValue="0">0 %</p>
            <p class="fs-14 fw-regular fig md-fs-14 md-lh-17 col-7">
              Food Waste, keine Überproduktion
            </p>
          </div>
          <div class="col-lg-5 col-6 mb-5">
            <p class="fs-60 fw-medium fig md-fs-60 md-fw-500 m-0 count" targetValue="100">100 %</p>
            <p class="fs-14 fw-regular fig md-fs-14 md-lh-17 col-7">
              Kompakt und haltbar, designed für echten Impact
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="section17 bg-green-600 text-yellow-50">
  <div class="container position-relative">
    <div class="row   d-flex justify-content-center align-items-center p-5">
      <div class="col-lg-3 col-12 mt-5 text-center sec17-img">
        <img src="./assets/image/Home_img/Gruppe 324.svg" class="" alt="" />
      </div>

      <div class="col-lg-12 fs-15 text-center fw-regular mb-4 mt-4 md-fs-14">
        SUN MINIMEAL BEDEUTET:
      </div>

      <div class="col-lg-12 text-center fs-40 fw-medium mb-5 md-fs-30 md-lh-38 sec17-text">
        Einfach Essen<br />mit Verantwortung.
      </div>
    </div>
    <img src="./assets/image/Home_img/VERPACKUNG-MM_original.png.png" class="img-fluid sec17_img" alt="">
  </div>
</section>
<section class="section18 text-center text-green-600">
  <div class="container">
    <div class="row d-flex justify-content-center align-items-center p-5">
      <div class="col-lg-9 fs-15 fw-regular mt-5 md-fs-13">
        DIE STILLE KRISE, VON DER KEINER SPRICHT:
      </div>
      <div class="col-lg-6 col-10 fs-35 fw-medium mt-3 md-fs-25 md-lh-30 lh-40 sec18-text">
        Wusstest du, dass uns weltweit weniger als 50 Ernten bleiben, wenn
        wir nicht grundlegend etwas ändern?
      </div>
    </div>
    <div class="row d-flex justify-content-center align-items-center sec18-btn">
      <div
        class="custom_sec_btn p-4 position-relative overflow-hidden btn-secondary col-lg-4 col-9 fs-14 fw-light mb-5 md-fs-15 md-fw-400">
        <div class="custom_sec_div1 position-absolute w-100 h-100"></div>
        <div class="custom_sec_div2 position-absolute w-100 h-100"></div>
        <p class="position-absolute fig fw-semibold w-100 h-100 secBtn-p m-0 fs-14 md-fs-14">Wir gehen das Problem
          mit #raceforsoil an.</p>
      </div>
    </div>
  </div>
</section>
<section class="section19">
  <div class="container">
    <h1 class="text-center mt-5 mb-5 md-fs-40 md-fw-500 sec19-text fw-medium">FAQ</h1>
    <?= view('layout/faqBottom') ?>
  </div>
</section>
<?= view('layout/footer') ?>