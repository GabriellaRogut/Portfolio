<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Портфолио - Образование и Опит</title>

  <?php include "elements/links.php" ?>
</head>


<body class="img-bgr-body">

  <?php include "elements/navbar.php" ?>

  <main class="container column-container">

    <section class="education-section">
      <h2 class="table-title">Образование</h2>

      <table class="edu-table">
        <thead>
          <tr>
            <th>Години</th>
            <th>Училище</th>
            <th>Специалност</th>
          </tr>
        </thead>
        
        <tbody>
          <tr>
            <td class="edu-year">2018 - 2019</td>
            <td>105 СОУ "Атанас Далчев"</td>
            <td>Информационни технологии</td>
          </tr>

          <tr>
            <td class="edu-year">2019 - 2021</td>
            <td>ОУ "Васил Левски"</td>
          </tr>

          <tr>
            <td class="edu-year">2021 - 2025</td>
            <td>НПГ по КТС</td>
            <td>Системно програмиране</td>
          </tr>

        </tbody>
      </table>
    </section>

    
    <section class="experience-section">
      <h2 class="table-title">Професионален / Учебен опит</h2>

      <article class="experience-article">
        <h3>Състезание "Аз мога - тук и сега" - 2025 г.</h3>
        <p>Състезание по уеб дизайн в следните технологии: 
        <i class="fab fa-html5"></i>, <i class="fa-brands fa-css3-alt"></i>, <i class="fa-brands fa-sass"></i>, <i class="fa-brands fa-square-js"></i></p>
      </article>

      <article class="experience-article">
        <h3>Стаж във фирма Palco Collective, Португалия - 2024 г.</h3>
        <p>Двуседмичен стаж в Брага, Португалия, по програма Еразъм+; Oпит с Wordpress, Canva и Photoshop.</p>
      </article>

      <article class="experience-article">
        <h3>Други..</h3>
        <p>Състезания и олимпиади, организирани от училищното ръководство.</p>
      </article>
    </section>

  </main>

  <?php include "elements/footer.php" ?>

</body>
</html>
