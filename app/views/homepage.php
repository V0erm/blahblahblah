<!DOCTYPE html>
<html>
<head>
  <title>StopGame</title>
  <link rel="stylesheet" href="/styles/homestyle.css">
  <body>

    <?php
      $routes = $routes ?? [];
      $currentPath = $currentPath ?? '/';

    ?>

    <header class="header">
      <div class="header-inner">
        <p>
          <img src="/pictures/text.png" alt="Logo" class="header-logo">
          <a href="#AskWomen.com">AskWomen.com</a> |
          <a href="#RottenTomatoes">Rotten Tomatoes</a> |
          <a href="#Game Spy">Game Spy</a>
          <a href="#FilePlanet">FilePlanet</a> |
          <a href="#TeamXbox">TeamXbox</a> |
          <a href="#CheatsCOdesGuides">CheatsCOdesGuides</a>
          <a href="#GameStats">Game Stats</a> |
          <a href="#Direct2Drive">Direct2Drive</a> |
          <a href="#BluePixels">BluePixels</a> |
          <a href="#Battlefieldloserst">Battlefield losers</a>
        </p>
      </div>
    </header>
    
    <div class="container">
      <table class="layout">
        <div class = "nav2">
          <img src="/pictures/logo.png" alt="Floating Logo" class="floating-logo">
          <ul>
            <li><a class="active" href="#home">Home</a></li>
            <li><a href="#games">Games</a></li>
            <li><a href="#moviesntv">Movies & TV</a></li>
            <li><a href="#entertainment">Entertainment</a></li>
            <li><a href="#community">Community</a></li>
            <li><a href="#video">Video</a></li>
          </ul>
        </div>

        <div class = "nav1">
          <ul>
            <li><a class="active" href="#home">StartGame.com</a></li>
            <li><a href="#news">Latest Updates</a></li>
            <li><a href="#contact">Reviews</a></li>
            <li><a href="#about">Previews</a></li>
            <li><a href="#about">News</a></li>
            <li><a href="#about">Videos</a></li>
            <li><a href="#about">Cheats and Codes</a></li>
            <li><a href="#about">Game Guides</a></li>
            <li><a href="#about">Walkthroughs</a></li>
          </ul>
        </div>

        <tr>
          <td class="main-content">

            <!-- SLIDESHOW PART -->
            <div class="section-frame latest-news">
              <h3>Latest news</h3>
              <div class="slideshow-container">

                <div class="slide">
                  <img src="https://i.redd.it/zq7w9xu8h7ea1.jpg" alt="Slide 3">
                  <div class="slide-text">
                    <h1>RESIDENT EVIL 2 REMAKE REMAKE</h1>
                    2019's greatest classic is getting a remake in March 2026.
                  </div>
                </div>
              
                <div class="slide">
                  <img src="https://i.playground.ru/e/7t99KsZEv-5H5DLxW56D5A.jpeg" alt="Slide 1">
                  <div class="slide-text">
                    <h1>HALF LIFE 3 IS UPCOMING</h1>
                    Has Gaben won again?
                  </div>
                </div>
              
                <div class="slide">
                  <img src="https://media.wired.com/photos/68435cab554c00630cfd8fb6/4:3/w_1976,h_1482,c_limit/Hideo-Kojima-photo.jpg" alt="Slide 2">
                  <div class="slide-text">
                    <h1>"HE SIMPLY FORGOT THE KEYS"</h1>
                    Konami security guard tells the shocking truth abouth Kojima's "departure"
                  </div>
                </div>

                <div class="slide">
                  <img src="https://assetsio.gnwcdn.com/Mario_Kart_World_header.jpg?width=1200&height=600&fit=crop&enable=upscale&auto=webp" alt="Slide 4">
                  <div class="slide-text">
                    <h1>PHIL SPENCER DECLARED WAR</h1>
                    After purchasing Nintendo, Xbox will realease Mario as a PS5 exclusive.
                  </div>
                </div>

                <div class="slide">
                  <img src="https://static0.gamerantimages.com/wordpress/wp-content/uploads/2025/01/diablo-4-season-7-key-art-1.jpg" alt="Slide 5">
                  <div class="slide-text">
                    <h1>BLIZZARD ANNOUNCED DIABLO VII</h1>
                    Launched tomorrow, with beta testing starting one month after launch.
                  </div>
                </div>

                <div class="slide">
                  <img src="https://www.evilresource.com/images/games/re4remake.jpg" alt="Slide 6">
                  <div class="slide-text">
                    <h1>CAPCOM ANNOUNCED A REMAKE OF RESIDENT EVIL 4</h1>
                    "We heard fans want games"
                  </div>
                </div>

                <div class="slide">
                  <img src="https://static0.gamerantimages.com/wordpress/wp-content/uploads/2023/08/cyberpunk-2077-corpo-path.jpg" alt="Slide 7">
                  <div class="slide-text">
                    <h1>CD POJECT RED HAS REALEASED PATCH 2.1 FOR CYBERPUNK 2077</h1>
                    Now your V can work in the office and pay off the mortage! 
                  </div>
                </div>
              
              <!-- NAV BUTTONS -->
                <span class="prev">&#10094;</span>
                <span class="next">&#10095;</span>
              </div>
              
              <!-- THUMBNAILS -->
              <div class="thumbnail-container">
                <img class="thumbnail" src="https://i.redd.it/zq7w9xu8h7ea1.jpg" onclick="showSlide(1)">
                <img class="thumbnail" src="https://i.playground.ru/e/7t99KsZEv-5H5DLxW56D5A.jpeg" onclick="showSlide(2)">
                <img class="thumbnail" src="https://media.wired.com/photos/68435cab554c00630cfd8fb6/4:3/w_1976,h_1482,c_limit/Hideo-Kojima-photo.jpg" onclick="showSlide(3)">
                <img class="thumbnail" src="https://assetsio.gnwcdn.com/Mario_Kart_World_header.jpg?width=1200&height=600&fit=crop&enable=upscale&auto=webp" onclick="showSlide(4)">
                <img class="thumbnail" src="https://static0.gamerantimages.com/wordpress/wp-content/uploads/2025/01/diablo-4-season-7-key-art-1.jpg" onclick="showSlide(5)">
                <img class="thumbnail" src="https://www.evilresource.com/images/games/re4remake.jpg" onclick="showSlide(6)">
                <img class="thumbnail" src="https://static0.gamerantimages.com/wordpress/wp-content/uploads/2023/08/cyberpunk-2077-corpo-path.jpg" onclick="showSlide(7)">
              </div>
          
            </div>
            <!-- SLIDESHOW PART ENDS -->
            
          <div class="section-frame poke-frame">
              <h3>Who's that pokemon???</h3>
              <div id="poke-container" class="poke-row"></div>
          </div>

          </td>

          <!-- RIGHT SIDEBAR -->

          <td class="sidebar-right">

          <!-- ACCOUNT PIECE -->
            <div class="section-frame">
              <h3>Hi there,</h3>

              <div class="profile-bar">
                <div class="avatar">
                  <img src="https://preview.redd.it/5hbfm5bp8f661.png?width=140&format=png&auto=webp&s=90d91815d79b4e5143d441fdfcfaeb12c53e4812">
                </div>
              
                <div class="profile-info">
                  <div class="greeting">Log in to chat & add articles</div>
              
                  <div class="quick-links">
                    <a href="/loginpage">LOG IN</a>
                    <br>
                    <a href="/aboutme">ABOUT ME</a>
                  </div>

                </div>
              </div>
              
            </div>
          <!-- ACCOUNT PIECE ENDS -->

          <!-- THREE NEWS BLOCKS -->
            <div class="section-frame">
              <h3>Upcoming Events</h3>

              <div class ="floodlight">
                <div class ="first-pic">
                  <img class="floodimg" src="https://upload.wikimedia.org/wikipedia/en/9/9e/F1_25_cover_art.jpg" alt="pic" >
                  <div class="floodtext">
                    <b> No F26? </b>
                    <br>
                    At least we're getting a DLC with catboy Leclerc! ...Right?
                  </div>
                </div>
              </div>

              <div class="spotlights">
                <div class="spotlight">
                  <img class="spotimg" src="https://www.gameshub.com/wp-content/uploads/sites/5/2025/08/Screenshot-2025-08-14-at-16.20.11.jpg" alt="pic">
                  <div class="spottext"> 
                    <b>Dragon Age: Origins</b>
                    <br>
                    Romance for each beast!
                  </div>
                </div>
              
                <div class="spotlight">
                  <img class="spotimg" src="https://assets.nintendo.com/image/upload/q_auto/f_auto/store/software/switch2/70010000105851/8787627be7f26ae7984456ffd9af17bea845032cebbf59fe6eeb596dea6bb20e" alt="pic">
                  <div class="spottext"> 
                    <b>Hollow Knight: Silksong</b>
                    <br>
                    Insectophiles favorite
                  </div>
                </div>
              </div>       

            </div>
          <!-- THREE NEWS BLOCKS ENDS-->
          </td>
          <!-- RIGHT SIDEBAR ENDS -->
        </tr>
      </table>
    </div>
    
    <footer class="footer">
    <div class="footer-inner">
      <p>© 2005–2025 StartGame. All Rights Reserved.</p>
      <p>
        <a href="#privacy">Privacy Policy</a> |
        <a href="#terms">Terms of Service</a> |
        <a href="#contact">Contact</a>
      </p>
    </div>
    </footer>

    <script src="/scripts/slideshow.js"></script>
    <script src="/scripts/api.js"></script>
    <script src="/scripts/script.js"></script>

</body>
</html>
