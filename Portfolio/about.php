<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Портфолио - За Мен</title>

  <?php include "elements/links.php" ?>
</head>


<body class="about-body">
  <?php include "elements/navbar.php" ?>


  <section class="about about-section">

    <!-- background blobs -->
    <div class="blob blob1"></div>
    <div class="blob blob2"></div>


    <div class="about-card">
      <img src="Images/self-photo.jpg" alt="profile photo" class="abt-img" />

      <h1 class="name-title">Габриела <span>Рогът</span></h1>
      <p class="tagline"> Уеб разработчик • Дизайнер • Творец</p>
      <br>

      <p class="bio-text">
        Казвам се Габриела и активно се занимавам с уеб дизайн, като участвам в различни състезания и проекти.
        <br><br>
        Обединявам страстта си към уеб дизайна и литературата в проекти, които не просто представят текст — те му вдъхват живот.
        Вярвам, че всяка дума има нужда от подходящо пространство, а дизайнът е онзи невидим глас, който подсилва посланието.
        За създаването на един въздействащ уебсайт, необходими са добре подбран типографски стил и цветова палитра. 
        Тяхната задача е не да разсейват, а да насочват вниманието.
        <br><br>
        За мен уеб дизайнът е перфектната комбинация между това да създадеш нещо и да разкажеш история.
      </p>


      <h3 class="interests-heading">💡 Моите интереси</h3>
      <ul class="interest-bubbles">
        <li><a href="projects.php"><i class="fa-brands fa-html5 interest-icon"></i> front-end</a></li>
        <li><a href="projects.php"><i class="fa-solid fa-code interest-icon"></i> back-end</a></li>
        <li><a href="projects.php"><i class="fa-brands fa-java interest-icon"></i> Java</a></li>
      </ul>

      <br><br>

      <h3 class="interests-heading">💡 Странични интереси /хобита/</h3>
      <ul class="interest-bubbles">
        <li><a href="projects.php"><i class="fa-solid fa-feather interest-icon"></i> Литература</a></li>
        <li><a href="projects.php"><i class="fa-solid fa-music interest-icon"></i> Музика</a></li>
      </ul>
    </div>
  </section>

  <section class="about video-section">
    <div  class="about-card">
      <h1 class="video-title">Как започна всичко?</h1>
      
      <p>
        Това беше първият видео урок, с който започнах да уча уеб дизайн. 
        За съжаление, не може да бъде вграден директно, но можете да го гледате 
        <a class="video-link" href="https://youtu.be/G3e-cpL7ofc" target="_blank">тук</a>.
      </p>

      <h6>Ето и едно подобно видео:</h6>

      <div class="video-wrapper">
        <iframe width="560" height="315" src="https://www.youtube.com/embed/HGTJBPNC-Gw?si=4SuRdV7vrBSQiTq5" title="YouTube video player"  frameborder="0" 
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
          allowfullscreen>
        </iframe>
      </div>
    </div>

  </section>


  <?php include "elements/footer.php" ?>

</body>
</html>
