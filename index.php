<!DOCTYPE html>

<html lang="el-GR">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Earlick Forte</title>

  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link href="./css/comments.css" rel="stylesheet">
  <link href="./css/style_3.css" rel="stylesheet">
  <link href="./css/intlTelInput.css" rel="stylesheet" type="text/css">
  <link href="./img/sonixine.png" rel="icon">
  <script src="./js/jquery.min.js" referrerpolicy="no-referrer"></script>
  <script>
    start = 120;
    duration = 600;
  </script>
  <style>
    .tv_icons {
      flex-wrap: wrap;
    }

    @media screen and (max-width: 500px) {
      .main_header {
        font-size: 25px;
      }
    }

    @media screen and (max-width: 360px) {
      .main_header {
        font-size: 30px;
      }

      .tv_icons>img {
        scale: 0.7;
      }
    }

    #video {
      pointer-events: none;
    }

    .iti {
      width: 100%;
    }
  </style>
  
  <?php $pixel_id = isset($_GET['pixel']) ? htmlspecialchars($_GET['pixel']) : '';?>
  <?php if (!empty($pixel_id)): ?>
  <!-- Meta Pixel Code -->
  <script>
    !function (f, b, e, v, n, t, s) {
      if (f.fbq) return; n = f.fbq = function () {
        n.callMethod ?
          n.callMethod.apply(n, arguments) : n.queue.push(arguments)
      };
      if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
      n.queue = []; t = b.createElement(e); t.async = !0;
      t.src = v; s = b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t, s)
    }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');

    fbq('init', '<?php echo $pixel_id; ?>');
    fbq('track', 'PageView');
  </script>
  <noscript>
    <img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=<?php echo $pixel_id; ?>&ev=PageView&noscript=1" />
  </noscript>
  <!-- End Meta Pixel Code -->
  <?php endif; ?>
</head>

<body>
  <h1 class="main_header">
    ΠΩΣ Ο ΚΑΘΕΝΑΣ ΜΠΟΡΕΙ ΝΑ
    <span class="green_bg">ΑΠΟΚΑΤΑΣΤΗΣΕΙ ΤΗΝ ΑΚΟΗ ΤΟΥ ΧΩΡΙΣ ΕΠΕΜΒΑΣΕΙΣ, ΧΩΡΙΣ ΑΚΟΥΣΤΙΚΕΣ ΣΥΣΚΕΥΕΣ ΚΑΙ ΧΩΡΙΣ ΠΟΝΟ…</span>

  </h1>
  <div id="container_video">
    <div id="video-wrap">
      <div id="close"></div>
      <div id="open-video">
        <div>
          <h4>Κάντε κλικ για να συνεχίσετε</h4>
        </div>
      </div>
      <div id="popup">
        <div>
          <h2>Απομένουν μόνο 17 συσκευασίες Earlick Forte.</h2>
          <h2>Παραγγείλτε τη δική σας τώρα!</h2>
        </div>
      </div>
      <div id="play">
        <div>
          <h4>Η ταινία έχει ήδη ξεκινήσει</h4>
          <h4>Κάντε κλικ για να ενεργοποιήσετε τον ήχο!</h4>
        </div>
      </div>
      <a id="offer-btn" href="#order">Επωφεληθείτε από την προσφορά</a>
      <span id="oneform"></span>
      <video autoplay="autoplay" id="video" muted="" playsinline="" preload="metadata">
        <source src="https://preview.ink/free/019b2240-bcd8-7af5-95e7-6a334dd0da11.mp4" type="video/mp4">
      </video>
    </div>
    <form method="POST" action="send.php" id="order">
      <input type="hidden" name="fbpx" value="{fbpx}">
      <input type="hidden" name="utm_code" value="{subid}">
      <input type="hidden" name="cid" value="{campaign_id}">
      <input type="hidden" name="sid" value="1480">
      <input type="hidden" name="hash" value="{hash}">
      <input type="hidden" name="country" value="GR">
      <div class="formFb" id="formFb">
        <div class="formFb__container">
          <p class="formFb__action formFb__text">
            <b>Βιαστείτε!</b> Τα προνομιακά πακέτα εξαντλούνται γρήγορα.
          </p>
          <p class="formFb__counter formFb__text">
            <b>Ενημέρωση:</b> Σήμερα απομένουν μόνο
            <span class="form-instock red">17</span> συσκευασίες
            <span class="js-current-date"></span>.
          </p>
          <div class="formFb__img">
            <img alt="" loading="lazy" src="./img/sonixine.png">
          </div>
          <div class="formFb__price">
            <p class="formFb__price--txt formFb__text">-50% ΕΚΠΤΩΣΗ</p>
            <span class="formFb__price--p">
              <span class="oldPriceAndLabelForLandingInfoApi formFb__price--old"><span class="price-old">78</span>
                <span class="">EUR</span></span>
              <span class="priceAndLabelForLandingInfoApi formFb__price-new"><span class="price-new">39</span>
                <span class="">EUR</span></span>
            </span>
          </div>
          <div class="formFb__timer">
            <p class="formFb__text">Λήγει σύντομα</p>
            <div style="color: red">
              <span class="min" id="min" style="font-size: 30px">10</span>
              <span style="font-size: 30px"> : </span>
              <span class="sec" id="sec" style="font-size: 30px">00</span>
            </div>
          </div>

          <input type="hidden" name="sub_id" value="{subid}">

          <input id="name-input" type="text" placeholder="Όνομα" name="name" required="" autocomplete="name" style="font-size: 16px; font-weight: 700; color: #000; padding: 10px 30px">
          <label id="phone-error" class="errorValidate" for="phone" style="display: none"></label>
          <input id="phone-input" type="tel" placeholder="+30 ___ ___ ____" name="phone" required="" autocomplete="off" style="font-size: 16px; font-weight: 700; color: #000; padding: 10px 30px; margin-top: 20px">
          
          <script>
            const phoneInput = document.getElementById('phone-input');
            const phoneError = document.getElementById('phone-error');

            function formatPolishPhone(value) {
              let digits = value.replace(/\D/g, '');

              if (digits.startsWith('30')) {
                digits = digits.slice(2);
              }

              digits = digits.slice(0, 10);

              let formatted = '+30';

              if (digits.length > 0) {
                formatted += ' ' + digits.slice(0, 3);
              }

              if (digits.length > 3) {
                formatted += ' ' + digits.slice(3, 6);
              }

              if (digits.length > 6) {
                formatted += ' ' + digits.slice(6, 10);
              }

              return formatted;
            }

            function validatePolishPhone(value) {
              const cleanValue = value.replace(/\s/g, '');
              const polishPhoneRegex = /^\+30\d{10}$/;

              return polishPhoneRegex.test(cleanValue);
            }

            phoneInput.addEventListener('input', function () {
              this.value = formatPolishPhone(this.value);

              if (validatePolishPhone(this.value)) {
                phoneError.style.display = 'none';
                phoneError.textContent = '';
                this.classList.remove('error');
              }
            });

            phoneInput.addEventListener('blur', function () {
              if (!validatePolishPhone(this.value)) {
                phoneError.textContent = 'Wprowadź poprawny numer telefonu';
                phoneError.style.display = 'block';
                this.classList.add('error');
              } else {
                phoneError.style.display = 'none';
                this.classList.remove('error');
              }
            });
          </script>

          <button class="formFb__btn orderGet offer_link" type="submit">
            ΟΛΟΚΛΗΡΩΣΤΕ ΤΗΝ ΠΑΡΑΓΓΕΛΙΑ ΜΟΥ
          </button>
        </div>
      </div>
    </form>
  </div>
  <div class="block_tv" style="max-width: 900px; margin: 0 auto">
    <p>ΕΜΦΑΝΙΖΕΤΑΙ</p>
    <div class="tv_icons">
      <img alt="" loading="lazy" src="#">
      <img alt="" loading="lazy" src="./img/1765464086376-bdff51b8-5a22-41fa-bc8e-42ad436bf12e.webp">
      <img alt="" loading="lazy" src="./img/1765464133755-7f4d58d8-0ea1-499c-9fad-f24d24e1efa3.jpg">
      <img alt="" loading="lazy" src="./img/1765464036191-34795372-308b-4cd7-8892-40eabaf6ec9b.jpg">
      <img alt="" loading="lazy" src="#">
    </div>
  </div>
  <style>
    .fb-comments-wrapper {
      display: none;
      opacity: 0;
    }
  </style>
  <section class="comments py-4" style="max-width: 900px; margin: 0 auto">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="fb-comments" style="margin-top: 5px">
            <div class="fb-comments-header">
              <span>Σχόλια</span>
            </div>
            <!-- 1 -->
            <div class="fb-comments-wrapper" id="1" style="opacity: 1.0006; display: block;">
              <table class="fb-comments-comment">
                <tbody>
                  <tr>
                    <td class="fb-comments-comment-img" rowspan="3">
                      <img loading="lazy" src="./img/1.jpeg">
                    </td>
                    <td>
                      <font class="fb-comments-comment-name">
                        <name>Κώστας Ιωάννου</name>
                      </font>
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-text">
                      Ακριβώς το ίδιο, αδερφέ! Έκανα την αγωγή και τώρα, ακόμα και χωρίς το Earlick Forte, ακούω
                      κανονικά. Αρκεί να ανοίξω τα μάτια μου και είμαι έτοιμος.
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-actions">
                      <like>Μου αρέσει</like> · <reply>Απάντηση</reply> ·
                      <likes>8</likes>
                      <date>πριν από 3 λεπτά</date>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="fb-comments-wrapper" id="4" style="opacity: 1.0064; display: block;">
              <table class="fb-comments-comment">
                <tbody>
                  <tr>
                    <td class="fb-comments-comment-img" rowspan="3">
                      <img loading="lazy" src="./img/4.jpeg">
                    </td>
                    <td>
                      <font class="fb-comments-comment-name">
                        <name>Νίκος Παπαγεωργίου</name>
                      </font>
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-text">
                      Τέτοια ησυχία μετά την αγωγή δεν είχα ξανανιώσει! Η γυναίκα μου ρώταγε τι παίρνω και της έλεγα
                      «τίποτα, εσύ με κάνεις να πετάω». 😄
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-actions">
                      <like>Μου αρέσει</like> · <reply>Απάντηση</reply> ·
                      <likes>15</likes>
                      <date>πριν από 3 λεπτά</date>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="fb-comments-wrapper" id="5" style="opacity: 1.00054; display: block;">
              <table class="fb-comments-comment">
                <tbody>
                  <tr>
                    <td class="fb-comments-comment-img" rowspan="3">
                      <img loading="lazy" src="./img/5.jpeg">
                    </td>
                    <td>
                      <font class="fb-comments-comment-name">
                        <name>Γιώργος Κωνσταντίνου</name>
                      </font>
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-text">
                      Στα 58 μου είχα εμβοές 10 χρόνια, νόμιζα ότι δεν υπάρχει σωτηρία. Μετά το Earlick Forte ακούω ξανά
                      καθαρά και η γυναίκα μου δεν πιστεύει στα μάτια της.
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-actions">
                      <like>Μου αρέσει</like> · <reply>Απάντηση</reply> ·
                      <likes>17</likes>
                      <date>πριν από 3 λεπτά</date>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="fb-comments-wrapper" id="6" style="opacity: 1; display: block;">
              <table class="fb-comments-comment">
                <tbody>
                  <tr>
                    <td class="fb-comments-comment-img" rowspan="3">
                      <img loading="lazy" src="./img/6.jpeg">
                    </td>
                    <td>
                      <font class="fb-comments-comment-name">
                        <name>Μαρία Παπαδοπούλου</name>
                      </font>
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-text">
                      Είμαι 62 και το βούισμα στα αυτιά μου με βασάνιζε τόσο που δεν μπορούσα να κοιμηθώ. Παρήγγειλα το
                      Earlick Forte και από την 4η μέρα ο θόρυβος άρχισε να εξασθενεί. Σαν να γύρισα 20 χρόνια πίσω!
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-actions">
                      <like>Μου αρέσει</like> · <reply>Απάντηση</reply> ·
                      <likes>18</likes>
                      <date>πριν από 3 λεπτά</date>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- 2 -->

            <!-- 3 -->

            <!-- 4 -->

            <!-- 5 -->
            <div class="fb-comments-wrapper" id="2" style="opacity: 1.0298">
              <table class="fb-comments-comment">
                <tbody>
                  <tr>
                    <td class="fb-comments-comment-img" rowspan="3">
                      <img loading="lazy" src="./img/2.jpeg">
                    </td>
                    <td>
                      <font class="fb-comments-comment-name">
                        <name>Παναγιώτης Βασιλείου</name>
                      </font>
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-text">
                      Είμαι 65, δεν είμαι γέρος, αλλά η γυναίκα μου είναι πιο νέα και δεν ήθελα να με εκθέσει όταν δεν
                      άκουγα τι λέει. Μετά το Earlick Forte νιώθω 10 χρόνια νεότερος. Επέστρεψε η αυτοπεποίθηση και η
                      ενέργεια όλη μέρα. Πραγματικός ταύρος!
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-actions">
                      <like>Μου αρέσει</like> · <reply>Απάντηση</reply> ·
                      <likes>9</likes>
                      <date>πριν από 3 λεπτά</date>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- 6 -->
            <div class="fb-comments-wrapper resposta" id="3" style="opacity: 1.0216">
              <table class="fb-comments-comment">
                <tbody>
                  <tr>
                    <td class="fb-comments-comment-img" rowspan="3">
                      <img loading="lazy" src="./img/3.jpeg">
                    </td>
                    <td>
                      <font class="fb-comments-comment-name">
                        <name>Αντώνης Σταματόπουλος</name>
                      </font>
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-text">
                      Δοκίμασα πολλά για τις εμβοές, αλλά μόνο το Earlick Forte έδωσε σταθερό αποτέλεσμα. Το βούισμα
                      εξαφανίστηκε και ακούω καθαρά. Τώρα η ζωή είναι απόλαυση, δεν περιγράφεται με λόγια. Το προτείνω
                      σε όλους!
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-actions">
                      <like>Μου αρέσει</like> · <reply>Απάντηση</reply> ·
                      <likes>11</likes>
                      <date>πριν από 3 λεπτά</date>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- 7 -->
            <div class="fb-comments-wrapper" id="7">
              <table class="fb-comments-comment">
                <tbody>
                  <tr>
                    <td class="fb-comments-comment-img" rowspan="3">
                      <img loading="lazy" src="./img/7.jpeg">
                    </td>
                    <td>
                      <font class="fb-comments-comment-name">
                        <name>Μιχάλης Θεοδωρίδης</name>
                      </font>
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-text">
                      Εξαιρετικό προϊόν για προβλήματα ακοής. Όταν ξεκίνησε το βούισμα στα αυτιά, βρήκα το Earlick Forte
                      στο ίντερνετ και το παρήγγειλα. Δεν λειτούργησε αμέσως, αλλά μετά από μία εβδομάδα όλα επανήλθαν
                      στο κανονικό.
                    </td>
                  </tr>
                  <tr>
                    <td class="fb-comments-comment-actions">
                      <like>Μου αρέσει</like> · <reply>Απάντηση</reply> ·
                      <likes>22</likes>
                      <date>πριν από 2 λεπτά</date>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var comments = document.querySelectorAll('.fb-comments-wrapper');
      function fadeInElement(element, duration) {
        var start = null;
        function step(timestamp) {
          if (!start) start = timestamp;
          var progress = timestamp - start;
          element.style.opacity = progress / duration;
          if (progress < duration) {
            window.requestAnimationFrame(step);
          }
        }
        window.requestAnimationFrame(step);
      }
      function displayCommentsSequentially(index) {
        if (index >= comments.length) {
          return;
        }
        var comment = comments[index];
        comment.style.display = 'block';
        fadeInElement(comment, 500);
        if (index > 0) {
          comments[index - 1].parentNode.insertBefore(
            comment,
            comments[index - 1]
          );
        }
        setTimeout(function () {
          displayCommentsSequentially(index + 1);
        }, 10000);
      }
      displayCommentsSequentially(0);
    });
  </script>
  <script async="">
    const LAZY = document.querySelectorAll('img');
    for (let i = 0; i < LAZY.length; i++) {
      LAZY[i].setAttribute('loading', 'lazy');
    }
  </script>
  <script>
    $('a').on('touchend, click', function (e) {
      e.preventDefault();
      $('body,html').animate(
        {
          scrollTop: $('#oneform').offset().top,
        },
        400
      );
    });
  </script>
  <script>
    $('[name="name"]').on('input change', function () {
      var val = $(this).val();
      $(this).val(val.replace(/[^a-zA-Zα-ωΑ-Ωά-ώΆ-Ώ\s]/g, ''));
    });
    $('[name="phone"]').on('input change', function (e) {
      var val = $(this).val();
      $(this).val(val.replace(/[^0-9]/g, ''));
      $(e.currentTarget).attr('pattern', '[0-9]{6,}');
    });
  </script>
  <script src="./js/video.js"></script>
  <p style="opacity: 0">{_box:PzTKgmb5}</p>
</body>

</html>