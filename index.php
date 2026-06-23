<!DOCTYPE html>
<html lang="nl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Ervaar de muzikale en spirituele transformatie van Lil Tony (Tekai Elijah Key). Ontdek zijn biografie, de drie hoofdthema's (Religie, Natuur, Beroepen) en een diepgaande analyse van zijn nummer 'Answer My Prayers'.">
  <title>Lil Tony | Artist Experience</title>

  <!-- FontAwesome for Social Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- Floating Ambient Background Blobs -->
  <div class="bg-blobs">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
  </div>

  <!-- Header & Navigation -->
  <header id="main-header">
    <a href="#intro" class="logo" id="header-logo">Lil Tony <span>Exp</span></a>
  </header>

  <!-- Navigation Dots (Side Navigation) -->
  <nav class="nav-dots" id="side-nav" aria-label="Pagina navigatie">
    <div class="nav-dot active" data-target="intro" data-tooltip="Introductie" id="nav-dot-intro"></div>
    <div class="nav-dot" data-target="biography" data-tooltip="Biografie" id="nav-dot-bio"></div>
    <div class="nav-dot" data-target="themes" data-tooltip="Thema's" id="nav-dot-themes"></div>
    <div class="nav-dot" data-target="music-analysis" data-tooltip="Answer My Prayers" id="nav-dot-music"></div>
    <div class="nav-dot" data-target="socials" data-tooltip="Socials & Connect" id="nav-dot-socials"></div>
  </nav>

  <!-- Main Scroll Container -->
  <main class="scroll-container" id="main-scroll-container">

    <!-- SECTION 1: INTRO -->
    <section id="intro">
      <div class="intro-content">
        <span class="tagline reveal reveal-slide-left">The Artist Experience</span>
        <div class="intro-title-wrap">
          <h1 class="intro-title reveal reveal-scale" id="main-title">
            <span class="red-text">Lil</span>
            <span class="purple-text">Tony</span>
          </h1>
        </div>
        <p class="intro-desc reveal reveal-slide-up delay-1">
          Stap in de wereld van Tekai Elijah Key, de visionaire rapper uit Atlanta bekend als Lil Tony. Deze
          interactieve experience neemt je mee door zijn turbulente leven, zijn artistieke transitie en de diepere
          betekenis achter zijn meest spirituele werk.
        </p>

        <div class="experience-badge reveal reveal-slide-up delay-2" id="live-badge">
          <span class="badge-dot"></span>
          <span>Nu Actief: Born Again Era</span>
        </div>
      </div>

      <div class="intro-image-container reveal reveal-scale delay-1">
        <div class="image-glow-back"></div>
        <div class="portrait-frame" id="intro-portrait-frame">
          <img src="assets/images/lil_tony_portrait.png" alt="Sfeervol neon-verlicht portret van Lil Tony"
            class="portrait-img" id="intro-portrait-img">
        </div>
      </div>

      <div class="scroll-indicator" id="scroll-to-bio" onclick="scrollToSection('biography')">
        <span>Ontdek Lil Tony</span>
        <div class="scroll-mouse">
          <div class="scroll-wheel"></div>
        </div>
      </div>
    </section>

    <!-- SECTION 2: BIOGRAPHY -->
    <section id="biography">
      <div class="section-header reveal reveal-slide-up">
        <span class="section-tag">Het Verhaal</span>
        <h2 class="section-title" id="bio-title">Tekai Elijah <span>Key</span></h2>
      </div>

      <div class="bio-container-centered">
        <!-- Bio text glass panel -->
        <div class="glass-panel bio-text-card reveal reveal-slide-up delay-1" id="bio-card">
          <h3>Van Straat tot Succes</h3>
          <div class="bio-two-columns">
            <p>
              Geboren in Atlanta, Georgia rond 2004, begon Tekai Elijah Key (beter bekend als Lil Tony) zijn muzikale
              carrière in een tijd van wereldwijde isolatie tijdens de COVID-19 lockdowns. Wat begon met het opnemen van
              raps op zijn telefoon groeide al snel uit tot een underground fenomeen in Atlanta. Met rauwe, energieke
              hits zoals <em>"Quagen"</em> en <em>"Blicky Blicky"</em> vestigde hij zijn naam in de Atlanta trap-scene
              en tekende in 2023 bij het prestigieuze Priority Records.
            </p>
            <p>
              Lil Tony's muziek onderging recentelijk een diepgaande verschuiving. Hij begon afstand te nemen van de
              rauwe "Tony"-persona en omhelsde zijn geboortenaam "Key". Deze verandering weerspiegelt zijn groei als
              vader, ondernemer en zijn hernieuwde geloof in het christendom. Zijn veelgeprezen project <em>Born
                Again</em> (2025) werd door Billboard benoemd tot een van de beste hiphopalbums van het jaar.
            </p>
          </div>

          <div class="bio-quote reveal reveal-scale delay-2">
            <i class="fa-solid fa-quote-left quote-icon"></i>
            <p>"Ik moest veranderen, niet alleen voor mezelf, maar voor mijn kinderen en de mensen die naar me
              opkijken."</p>
            <span class="bio-quote-author">- Tekai Key</span>
          </div>
        </div>
      </div>

      <div class="scroll-indicator" id="scroll-to-themes" onclick="scrollToSection('themes')">
        <span>Artistieke Thema's</span>
        <div class="scroll-mouse">
          <div class="scroll-wheel"></div>
        </div>
      </div>
    </section>

    <!-- SECTION 3: THEMES -->
    <section id="themes">
      <div class="section-header reveal reveal-slide-up">
        <span class="section-tag">Artistieke Pijlers</span>
        <h2 class="section-title" id="themes-title">De Drie <span>Thema's</span></h2>
      </div>

      <div class="themes-container-wide">
        <p class="themes-intro-text reveal reveal-slide-up delay-1">
          De artistieke en persoonlijke evolutie van Lil Tony is nauw verbonden met drie fundamentele thema's die zijn
          levensloop en zijn nieuwe muziek vormgeven:
        </p>

        <div class="theme-cards">
          <!-- Theme 1: Religie -->
          <div class="glass-panel theme-card religion reveal reveal-slide-left delay-1" id="theme-religion">
            <div class="theme-icon-box">
              <i class="fa-solid fa-cross"></i>
            </div>
            <h4>Religie</h4>
            <p>
              Geloof is Lil Tony's kompas geworden. Zijn transitie naar "Key" staat voor een spirituele wedergeboorte.
              Zijn muziek dient als een getuigenis van gebed, vergeving en het zoeken naar verlossing na een leven vol
              verleidingen op de straat. Hij zoekt nu de verbinding met het goddelijke in plaats van de straatcultuur.
            </p>
          </div>

          <!-- Theme 2: Natuur -->
          <div class="glass-panel theme-card nature reveal reveal-slide-up delay-2" id="theme-nature">
            <div class="theme-icon-box">
              <i class="fa-solid fa-seedling"></i>
            </div>
            <h4>Natuur</h4>
            <p>
              In zijn teksten fungeert de natuur als een krachtig symbool voor organische groei en genezing. Lil Tony
              beschrijft het doorstaan van "de stormen" van het leven en het ontsnappen aan de betonnen jungle om
              innerlijke rust, zonlicht en een nieuwe start te vinden. De natuur symboliseert zijn reiniging.
            </p>
          </div>

          <!-- Theme 3: Beroepen -->
          <div class="glass-panel theme-card profession reveal reveal-slide-right delay-3" id="theme-profession">
            <div class="theme-icon-box">
              <i class="fa-solid fa-briefcase"></i>
            </div>
            <h4>Beroepen</h4>
            <p>
              Lil Tony heeft de transformatie doorgemaakt van straatoverlever naar professioneel artiest en CEO. Hij
              benadert zijn muziek nu als een serieus beroep en legitieme onderneming. Hiermee toont hij zijn
              professionaliteit en functioneert hij als een positieve mentor en ondernemers-rolmodel voor de jeugd in
              Atlanta.
            </p>
          </div>
        </div>
      </div>

      <div class="scroll-indicator" id="scroll-to-music" onclick="scrollToSection('music-analysis')">
        <span>Beluister Zijn Gebed</span>
        <div class="scroll-mouse">
          <div class="scroll-wheel"></div>
        </div>
      </div>
    </section>

    <!-- SECTION 4: VIDEO & LYRIC ANALYSIS -->
    <section id="music-analysis">
      <!-- Video clip panel -->
      <div class="video-container reveal reveal-slide-left delay-1" id="video-clip-section">
        <div class="video-wrapper">
          <iframe src="https://www.youtube.com/embed/STA5eliqA2A" title="Lil Tony - Answer My Prayers (Official Video)"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen id="youtube-player">
          </iframe>
        </div>
        <div class="song-meta">
          <div class="song-title-info">
            <h4>Answer My Prayers</h4>
            <p>Lil Tony Official (Key)</p>
          </div>
          <span class="release-date">Juni 2025</span>
        </div>
      </div>

      <!-- Analysis Text panel -->
      <div class="analysis-container reveal reveal-slide-right delay-1">
        <div class="analysis-header">
          <span class="section-tag">Muzikale Analyse</span>
          <h2 class="section-title">De <span>Betekenis</span></h2>
        </div>

        <div class="glass-panel text-scroll-box" id="analysis-scroll-box">
          <p class="analysis-p">
            Met de release van <strong>"Answer My Prayers"</strong> in juni 2025 markeert Lil Tony een definitieve breuk
            met zijn vroegere muzikale stijl. Waar zijn eerdere werk gedomineerd werd door de agressieve, snelle beats
            van de Atlanta trap-scene, is dit nummer een introspectief meesterwerk. Het nummer is gebouwd op een
            melancholische melodie en een zwaar, maar kalm ritme dat de luisteraar dwingt om te luisteren naar de
            kwetsbaarheid in zijn stem.
          </p>

          <p class="analysis-p">
            Centraal in het nummer staat het conflict tussen zijn twee identiteiten: <strong>Tony</strong> en
            <strong>Key</strong>. Tony vertegenwoordigt het verleden — de overlevingsdrang op straat, de criminaliteit
            en de constante angst. Key staat voor de toekomst — een volwassen vader, een professionele ondernemer en een
            man van geloof. De lyrics fungeren als een direct en ongezouten gebed tot God, waarin hij smeekt om
            vergeving en om zijn onschuld terug te krijgen.
          </p>

          <div class="quote-block">
            "Lord, answer me when I call you / Oh God, declare me innocent / Have mercy on me, please hear my
            prayers..."
            <span class="quote-author">Lil Tony (Key) – Answer My Prayers</span>
          </div>

          <p class="analysis-p">
            Als we kijken naar de drie hoofdthema's, zien we hoe deze diep in het nummer verweven zijn:
          </p>

          <p class="analysis-p">
            <strong>1. Religie:</strong> Dit is de absolute kern van het nummer. De titel zelf is een directe referentie
            naar het christelijke gebed. Lil Tony zoekt geen materiële rijkdom of roem meer in zijn muziek; hij zoekt
            spirituele verlossing. Hij reflecteert op zijn zonden en vraagt God om hem te leiden. De song is een
            publieke bekentenis en een spirituele reiniging, waarmee hij laat zien dat verandering en vergeving mogelijk
            zijn, ongeacht hoe donker het verleden was.
          </p>

          <p class="analysis-p">
            <strong>2. Natuur:</strong> In de tekst en de bijbehorende videoclip zien we veel metaforen die verwijzen
            naar natuurlijke elementen. Hij zingt over "de stormen die over zijn hoofd trekken" en de "regen die zijn
            zonden wegspoelt". Dit staat symbool voor de natuurlijke cyclus van afsterven en wedergeboorte. De natuur is
            hier de plek waar hij rust vindt, weg van de hectiek en het geweld van de stedelijke betonnen jungle van
            Atlanta. Het is een organisch proces van heling.
          </p>

          <p class="analysis-p">
            <strong>3. Beroepen:</strong> "Answer My Prayers" laat ook de zakelijke en professionele kant van Tekai Key
            zien. Hij zingt over zijn verantwoordelijkheid als CEO van zijn platenlabel en zijn plicht om voor zijn
            kinderen en gemeenschap te zorgen. De muziek is niet langer een uitlaatklep van een straatjongen, maar het
            legitieme beroep waarmee hij zijn gezin onderhoudt. Hij neemt de rol van professioneel artiest en mentor
            uiterst serieus, waarbij hij zijn invloed gebruikt om jongeren te waarswen voor het pad dat hijzelf ooit
            bewandelde.
          </p>

          <p class="analysis-p">
            De videoclip versterkt deze thema's op visuele wijze. De duistere, sfeervolle belichting met dieprode en
            paarse tinten (die we ook in het kleurenschema van deze site gebruiken) weerspiegelt de innerlijke strijd.
            De scènes wisselen af tussen eenzame reflectie in een kerkachtige setting en beelden van zijn dagelijkse
            realiteit, wat het transformatieproces van Tony naar Key prachtig in beeld brengt.
          </p>
        </div>
      </div>

      <div class="scroll-indicator" id="scroll-to-socials" onclick="scrollToSection('socials')">
        <span>Connecties</span>
        <div class="scroll-mouse">
          <div class="scroll-wheel"></div>
        </div>
      </div>
    </section>

    <!-- SECTION 5: SOCIALS & CONNECT -->
    <section id="socials">
      <div class="socials-content">
        <div class="section-header reveal reveal-slide-up">
          <span class="section-tag">Volg de reis</span>
          <h2 class="section-title">Verbind met <span>Lil Tony</span></h2>
          <p class="intro-desc reveal reveal-slide-up delay-1" style="margin-top: 1rem; margin-bottom: 0;">
            Blijf op de hoogte van zijn nieuwste releases, video's en updates via de officiële kanalen.
          </p>
        </div>

        <div class="social-grid reveal reveal-scale delay-2">
          <!-- Instagram -->
          <a href="https://www.instagram.com/liltony.official" target="_blank" rel="noopener"
            class="glass-panel social-card card-instagram" id="social-instagram">
            <i class="fa-brands fa-instagram social-icon"></i>
            <span class="social-name">Instagram</span>
            <span class="social-handle">@liltony.official</span>
          </a>

          <!-- YouTube -->
          <a href="https://www.youtube.com/@LilTonyOfficial" target="_blank" rel="noopener"
            class="glass-panel social-card card-youtube" id="social-youtube">
            <i class="fa-brands fa-youtube social-icon"></i>
            <span class="social-name">YouTube</span>
            <span class="social-handle">Lil Tony Official</span>
          </a>

          <!-- Spotify -->
          <a href="https://open.spotify.com/artist/1p7n2eA4tHylZlq6BfDqH4" target="_blank" rel="noopener"
            class="glass-panel social-card card-spotify" id="social-spotify">
            <i class="fa-brands fa-spotify social-icon"></i>
            <span class="social-name">Spotify</span>
            <span class="social-handle">Lil Tony</span>
          </a>

          <!-- SoundCloud -->
          <a href="https://soundcloud.com/liltonyofficial" target="_blank" rel="noopener"
            class="glass-panel social-card card-soundcloud" id="social-soundcloud">
            <i class="fa-brands fa-soundcloud social-icon"></i>
            <span class="social-name">SoundCloud</span>
            <span class="social-handle">Lil Tony</span>
          </a>

          <!-- Apple Music -->
          <a href="https://music.apple.com/us/artist/lil-tony/1688647242" target="_blank" rel="noopener"
            class="glass-panel social-card card-applemusic" id="social-applemusic">
            <i class="fa-brands fa-apple social-icon"></i>
            <span class="social-name">Apple Music</span>
            <span class="social-handle">Lil Tony</span>
          </a>
        </div>
      </div>

      <!-- Footer -->
      <footer id="main-footer">
        <div class="footer-left">
          <a href="#intro">Home</a>
          <a href="#biography">Biografie</a>
          <a href="#themes">Thema's</a>
          <a href="#music-analysis">Muziek</a>
          <a href="#socials">Socials</a>
        </div>
        <div class="footer-right">
          <p>&copy; <?php echo date("Y"); ?> Lil Tony Experience. Alle rechten voorbehouden.</p>
        </div>
      </footer>
    </section>

  </main>

  <!-- Custom Javascript -->
  <script src="script.js"></script>
</body>

</html>