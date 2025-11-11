<!DOCTYPE html>
<html lang="bg">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Портфолио - Проекти</title>

  <?php include "elements/links.php" ?>
</head>


<body>
  <?php include "elements/navbar.php" ?>

  <!-- background blobs -->
  <div class="blob blob1 blob1-projects"></div>
  <div class="blob blob2 blob2-projects"></div>


  <!-- Section 1 -->
  <section class="section-label">
    <h2 class="section-title">WEB DESIGN</h2>
    <div class="section-underline"></div>
  </section>


  <!-- Flip Cards -->
  <!-- Project 1 --> 
  <section class="projects-section">
    <div class="projects-grid">

      <div class="flip-card">
        <div class="flip-inner">
          <div class="flip-front">
            <div class="iframe-container">
              <iframe src="https://gochevphp.com/rusti/florist/" title="BloomExpress Preview" loading="lazy"></iframe>
            </div>
            <h3 class="project-title">BloomExpress</h3>
          </div>
          <div class="flip-back">
            <p>Уебсайт за продажба на цветя и доставки до дома.</p>
            <a href="https://gochevphp.com/rusti/florist/" class="project-link" target="_blank">Виж проекта</a>
          </div>
        </div>
      </div>


      <!-- Project 2 --> 
      <div class="flip-card">
        <div class="flip-inner"> 
          <div class="flip-front"> 
            <img src="Images\LitCrit-screenshot.png" alt="Проект 2" class="project-img" /> 
            <h3 class="project-title">ЛитКрит</h3> 
          </div> 
          <div class="flip-back"> 
            <p class="project-desc">Уеб платформа за литературна критика - оценка, коментар, преглед.</p> 
            <p class="project-desc">/екипна работа/</p> 
            <a href="https://example.com/" class="project-link" target="_blank">Виж проекта</a> 
          </div> 
        </div> 
      </div>


      <!-- Project 3 --> 
        <div class="flip-card">
          <div class="flip-inner"> 
          <div class="flip-front"> 
            <img src="Images\milev-screenshot.png" alt="Проект 3" class="project-img" /> 
            <h3 class="project-title">Иван Милев - проект</h3> 
          </div> 
          <div class="flip-back"> 
            <p class="project-desc">Онлайн продажба на билети за художествена изложба.</p>
            <p class="project-desc">/front-end only/</p> 
            <a href="https://example.com/" class="project-link" target="_blank">Виж проекта</a> 
          </div> 
        </div> 
      </div>

    </div>
  </section>



  <!-- Arrow Divider -->
  <div class="arrow-divider-wrapper">
    <div class="divider-toggle">
      <p class="section-title toggle-label">DEV DIARY</p>
      <div class="section-underline"></div>
      <div class="arrow-circle" id="toggleDevDiary">
        <span class="arrow-icon">&#x25BC;</span>
      </div>
    </div>
  </div>

  <br><br>

  <!-- Section 2 -->
  <section class="devdiary-section" id="devDiarySection" style="display: none;">
    <div class="diary-grid">

    <!-- Project 1 - text -->
     <div class="diary-item">
        <h3 class="diary-title">BloomExpress</h3>
        <div class="text-wrapper">
          <p class="diary-desc">
            <span>Как се роди идеята:</span>

            Харесвам идеи, които комбинират емоция с технология. Цветята са нещо красиво и лично, 
            а създаването на онлайн магазин за тях ми даде шанс да използвам кода, за да пресъздам това усещане дигитално.

            <span>Технологии:</span>

            HTML, CSS, Bootstrap, JavaScript + MySQL база данни. Връзката между front-end и базата се реализира чрез PHP.

            <span>Удобства:</span>

            Проследяване на статус на поръчката, генериране на промокод при създаване на акаунт, персонализиране на букет и други.

            <span>Какво бих добавила:</span>

            Категория "Любими" и персонализирани предложения за потребителя.
          </p>
          <button class="read-more-btn" aria-label="Прочети още">➤</button>
        </div>
      </div>

      <!-- Project 2 - text -->
      <div class="diary-item">
        <h3 class="diary-title">ЛитКрит</h3>
        <div class="text-wrapper">
          <p class="diary-desc">
          <span>Как се роди идеята:</span>

          Обичам книгите и винаги ми е било интересно какво мислят другите читатели. 
          ЛитКрит съчетава две мои страсти — четенето и програмирането. 
          Идеята беше да създам общност, в която всеки може да сподели мнение.

          <span>Технологии:</span>

          HTML, CSS, Bootstrap, JavaScript + MySQL база. Използвах PHP за свързването между клиентската и сървърната част.

          <span>Удобства:</span>

          Филтриране по жанр, търсене по заглавие и автор, редактиране и изтриване на отзиви, админ панел.

          <span>Какво бих добавила:</span>

          Опция за запазване на книга в секция "Следващо четиво".
          </p>
          <button class="read-more-btn" aria-label="Прочети още">➤</button>
        </div>
      </div>

    </div>
  </section>


  <?php include "elements/footer.php" ?>

  
  <!-- JS for the flip cards -->
  <script>
    document.querySelectorAll('.flip-card').forEach(card => {
      card.addEventListener('click', () => {
        card.classList.toggle('active');
      });
    });
  </script>


  <!-- JS for the arrow divided section -->
  <script>
    const toggleButton = document.getElementById('toggleDevDiary');
    const devDiarySection = document.getElementById('devDiarySection');

    toggleButton.addEventListener('click', () => {
      const isVisible = devDiarySection.style.display === 'block';
      
      // Toggle display
      devDiarySection.style.display = isVisible ? 'none' : 'block';
      
      // Rotate arrow
      toggleButton.classList.toggle('arrow-rotated', !isVisible);
    });
  </script>


  <!-- JS for the read more arrow -->
  <script>
    document.querySelectorAll('.read-more-btn').forEach(button => {
      button.addEventListener('click', () => {
        const wrapper = button.closest('.text-wrapper');
        wrapper.classList.toggle('expanded');

        button.textContent = wrapper.classList.contains('expanded') ? '⤺' : '➤';
      });
    });
  </script>

</body>
</html>
