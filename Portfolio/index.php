<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Портфолио - Начало</title>

  <?php include "elements/links.php" ?>
</head>


<body class="img-bgr-body">

  <?php include "elements/navbar.php" ?>

  <div class="mask-bgr slide-down-container">
    <h1 class="image-mask-text">Добре дошли в моето портфолио</h1>
  </div>

  <main class="container">
    <aside class="profile">
      <img src="Images/self-photo.jpg" alt="Profile Photo" class="profile-img">
      <h2>Габриела Алън Рогът</h2>

      <p class="title"><i>ученик</i></p>
      <p class="title"><i>Специалност Системно Програмиране</i></p>

      <!-- Button for large screens -->
      <div class="download-wrapper desktop-only">
        <button class="download-cv">
          <a href="Files/EuropassCV_updated.pdf" download="Europass_CV">
            <i class="fa-solid fa-download"></i> Download CV
          </a>
        </button>
      </div>

    </aside>

    <!-- Button for small screens -->
    <div class="download-wrapper mobile-only">
      <button class="download-cv">
        <a href="Files/EuropassCV_updated.pdf" download="Europass_CV">
          <i class="fa-solid fa-download"></i> Download CV
        </a>
      </button>
    </div>

    <section class="about-short">
      <h2>Коя съм аз?</h2>
      <p>
        Моето име е Габриела и съм учeничка от 12 клас в НПГ по КТС, специалност системно програмиране.
        Имам засилен интерес в областта на дизайна - уеб дизайн, както и интериорен такъв.
      </p>

      <p>
        В това портфолио ще откриете подбрани проекти, по които съм работила, 
        както и информация за моето образование и опит в сферата.
      </p>
    </section>
  </main>


  <?php include "elements/footer.php" ?>

</body>
</html>
