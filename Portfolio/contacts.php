<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Портфолио - Контакти</title>

    <?php include "elements/links.php" ?>
</head>


<body class="img-bgr-body">
    <?php include "elements/navbar.php" ?>
    
    <!-- Decorative falling triangles -->
    <div class="triangle-left"></div>
    <div class="triangle-wrapper">
        <div class="triangle-left" style="animation-delay: 1s; left: 70px;"></div>
    </div>
    <div class="triangle-left" style="animation-delay: 2s; left: 300px;"></div>

    <div class="triangle-right"></div>
    <div class="triangle-right" style="animation-delay: 3s; right: 70px;"></div>
        
    <div class="triangle-wrapper">
        <div class="triangle-right" style="animation-delay: 2s; right: 300px;"></div>
    </div>


    
    <div class="center-content">

        <div class="contact-div contact-info">
            <form action="send.php" method="POST" class="contact-form">
                <h2>Свържете се с мен</h2>

                <label for="name">Име:</label>
                <input class="form-input" type="text" id="name" name="name" placeholder="Въвеждане.." required>

                <label for="email">Имейл:</label>
                <input class="form-input" type="email" id="email" name="email" placeholder="Въвеждане.." required>

                <label for="subject">Тема:</label>
                <input class="form-input" type="text" id="subject" name="subject" placeholder="Въвеждане.." required>

                <label for="message">Съобщение:</label>
                <textarea class="form-input" id="message" name="message" rows="5" placeholder="Въвеждане.." required></textarea><br>

                <label>
                <input type="checkbox" name="terms" required>
                    Съгласен съм с <span class="terms"><i><a target="_blank" href="https://example.com/">условията</a></i></span>
                </label>

                <button type="submit" class="submit-btn" >
                    Изпрати
                </button>
            </form>
        </div>


        <section class="map-section contact-info">
            <h2>Моята локация</h2>
            <div class="map-wrapper">
                <iframe <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d23385.06761575559!2d23.900906846151447!3d42.891131045682734!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40aa4fe45b37beab%3A0xf29418a82b4be35f!2s2161%20Pravets!5e0!3m2!1sen!2sbg!4v1758989196409!5m2!1sen!2sbg" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </section>

    </div>

    <?php include "elements/footer.php" ?>

</body>
</html>