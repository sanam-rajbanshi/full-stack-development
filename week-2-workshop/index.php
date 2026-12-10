<?php
require_once __DIR__ . '/functions.php';

// Task 2: One consistent data structure for every featured learning resource.
// The nested category values are used by the workshop's filter and duration tasks.
$featuredCourses = [
    [
        "title" => "Seeing the Logic Behind Algebra",
        "description" => "Move beyond memorising steps and recognise the patterns that make equations work.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=900&q=85",
        "alt" => "Mathematical formulas and geometric shapes on a dark background",
        "category" => ["Subject" => "Mathematics", "Level" => "Beginner", "Length" => "4 weeks"],
        "url" => "https://www.khanacademy.org/math/algebra",
        "link_text" => "Start learning algebra"
    ],
    [
        "title" => "Build Your Scientific Thinking",
        "description" => "Explore experiments and interactive models that connect classroom science to daily life.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=900&q=85",
        "alt" => "Scientific glassware and laboratory equipment",
        "category" => ["Subject" => "Science", "Level" => "Intermediate", "Length" => "5 weeks"],
        "url" => "https://phet.colorado.edu/",
        "link_text" => "Explore PhET simulations"
    ],
    [
        "title" => "Your First Steps Into the Web",
        "description" => "Understand how HTML structures a page and how CSS gives it shape, rhythm and character.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=85",
        "alt" => "Laptop showing a web development workspace",
        "category" => ["Subject" => "Computing", "Level" => "Beginner", "Length" => "6 weeks"],
        "url" => "https://developer.mozilla.org/en-US/docs/Learn",
        "link_text" => "Visit MDN Learn"
    ],
    [
        "title" => "Python: Think Like a Programmer",
        "description" => "Practise problem-solving with a friendly introduction to Python syntax and small programs.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=900&q=85",
        "alt" => "Code displayed on a computer screen",
        "category" => ["Subject" => "Programming", "Level" => "Beginner", "Length" => "4 weeks"],
        "url" => "https://docs.python.org/3/tutorial/",
        "link_text" => "Read the Python tutorial"
    ]
];

// Task 3: Use the reusable functions instead of repeating array logic here.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Fieldnotes — a thoughtful space for curious students to learn, explore and make progress.">
  <title>Fieldnotes — Learning, with room to think</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <a class="brand" href="#home" aria-label="Fieldnotes home">
      <span class="brand-mark">f.</span>
      <span class="brand-name">fieldnotes<span class="brand-period">.</span></span>
    </a>
    <nav class="main-nav" aria-label="Main navigation">
      <a class="active" href="#explore">Explore</a>
      <a href="#library">Library</a>
      <a href="#course-tools">Course tools</a>
      <a href="#watch-listen">Watch & listen</a>
      <a href="#community">Community</a>
    </nav>
    <a class="header-cta" href="#weekly-plan">Your study plan <span aria-hidden="true">↗</span></a>
  </header>

  <main id="main">
    <section class="hero page-wrap" id="home">
      <div class="hero-copy">
        <p class="eyebrow"><span class="eyebrow-line"></span> 05 / BETTER, TOGETHER</p>
        <h1>Ideas grow<br><em>when shared.</em></h1>
        <p class="hero-intro">Learning doesn’t have to be a solo project. Compare notes, share useful resources and celebrate the small wins.</p>
        <div class="hero-actions">
          <a class="button button-dark" href="#explore">Find your next lesson <span>↗</span></a>
          <a class="text-link" href="#weekly-plan">See this week's plan <span>→</span></a>
        </div>
        <div class="hero-note">
          <span class="note-star">✳</span>
          <span><strong>Made for curious minds.</strong><br>Pick a topic. Follow a thread. Keep going.</span>
        </div>
      </div>
      <figure class="hero-visual">
        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1800&q=90" alt="University students learning and collaborating together">
        <figcaption><span>FIELD STUDY / 001</span><span>Make space to wonder.</span></figcaption>
        <div class="hero-stamp" aria-hidden="true">STAY<br>CURIOUS<br><span>✳</span></div>
      </figure>
    </section>

    <section class="ticker" aria-label="Platform values">
      <div class="ticker-track"><span>READ DEEPLY</span><b>✳</b><span>ASK BETTER QUESTIONS</span><b>✳</b><span>MAKE CONNECTIONS</span><b>✳</b><span>KEEP EXPLORING</span><b>✳</b><span>READ DEEPLY</span><b>✳</b><span>ASK BETTER QUESTIONS</span><b>✳</b></div>
    </section>

    <section class="section page-wrap" id="explore">
      <div class="section-heading">
        <div><p class="eyebrow">01 / START SOMEWHERE</p><h2>Choose a <em>direction.</em></h2></div>
        <p class="section-aside">A good place to begin is anywhere<br>that makes you curious.</p>
      </div>
      <div class="topic-grid">
        <a class="topic-card topic-large" href="#library">
          <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=900&q=85" alt="Colorful scientific glassware in a laboratory">
          <span class="topic-number">01 — SCIENCE</span><span class="topic-title">Understand<br>the world.</span><span class="topic-arrow">↗</span>
        </a>
        <a class="topic-card topic-blue" href="#library">
          <img src="https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=900&q=85" alt="Mathematical equations written on a chalkboard">
          <span class="topic-number">02 — MATHEMATICS</span><span class="topic-title">Find the<br>pattern.</span><span class="topic-arrow">↗</span>
        </a>
        <a class="topic-card topic-sand" href="#library">
          <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=900&q=85" alt="Rows of books on a library shelf">
          <span class="topic-number">03 — HUMANITIES</span><span class="topic-title">Read between<br>the lines.</span><span class="topic-arrow">↗</span>
        </a>
        <a class="topic-card topic-green" href="#library">
          <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=85" alt="Laptop displaying a programming workspace">
          <span class="topic-number">04 — TECHNOLOGY</span><span class="topic-title">Build what<br>comes next.</span><span class="topic-arrow">↗</span>
        </a>
      </div>
    </section>

    <section class="library-section" id="library">
      <div class="page-wrap">
        <div class="section-heading">
          <div><p class="eyebrow">02 / THE RESOURCE SHELF</p><h2>Good things to <em>get into.</em></h2></div>
          <a class="text-link" href="#weekly-plan">Browse the study plan <span>→</span></a>
        </div>
        <div class="resource-layout">
          <div class="resource-list">
            <?php foreach ($featuredCourses as $index => $course): ?>
              <article class="resource-item">
                <div class="resource-thumb">
                  <img src="<?= htmlspecialchars($course["image"], ENT_QUOTES, 'UTF-8') ?>"
                       alt="<?= htmlspecialchars($course["alt"], ENT_QUOTES, 'UTF-8') ?>"
                       loading="lazy">
                </div>
                <div class="resource-info">
                  <p class="resource-meta">
                    <?= htmlspecialchars(strtoupper($course["category"]["Subject"]), ENT_QUOTES, 'UTF-8') ?>
                    <span>·</span>
                    <?= htmlspecialchars($course["category"]["Level"], ENT_QUOTES, 'UTF-8') ?>
                  </p>
                  <h3><?= htmlspecialchars($course["title"], ENT_QUOTES, 'UTF-8') ?></h3>
                  <p><?= htmlspecialchars($course["description"], ENT_QUOTES, 'UTF-8') ?></p>
                  <div class="resource-details">
                    <span><?= htmlspecialchars(formatDuration((int) $course["category"]["Length"]), ENT_QUOTES, 'UTF-8') ?></span>
                    <a href="<?= htmlspecialchars($course["url"], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                      <?= htmlspecialchars($course["link_text"], ENT_QUOTES, 'UTF-8') ?> ↗
                    </a>
                  </div>
                </div>
                <span class="resource-index"><?= sprintf('%02d', $index + 1) ?></span>
              </article>
            <?php endforeach; ?>
          </div>
          <aside class="quote-card">
            <span class="quote-mark">“</span>
            <blockquote>The beautiful thing about learning is that nobody can take it away from you.</blockquote>
            <p>— B. B. King</p>
            <div class="quote-doodle" aria-hidden="true">✳</div>
          </aside>
        </div>
      </div>
    </section>

    <section class="workshop-insights page-wrap" id="course-tools">
      <div class="section-heading">
        <div><p class="eyebrow">WORKSHOP / PHP ARRAY PRACTICE</p><h2>A clearer view of <em>your learning.</em></h2></div>
        <p class="section-aside">The same resource data can answer<br>different questions.</p>
      </div>

      <div class="insight-grid">
        <article class="insight-panel beginner-panel">
          <div class="insight-topline"><span>01 / FILTER</span><span><?= count($beginnerCourses) ?> RESOURCES</span></div>
          <h3>Beginner-friendly starts</h3>
          <p class="insight-description">A shorter list for anyone building confidence with the basics.</p>
          <div class="mini-resource-list">
            <?php foreach ($beginnerCourses as $course): ?>
              <div class="mini-resource">
                <span><?= htmlspecialchars($course["category"]["Subject"], ENT_QUOTES, 'UTF-8') ?></span>
                <strong><?= htmlspecialchars($course["title"], ENT_QUOTES, 'UTF-8') ?></strong>
                <small><?= htmlspecialchars(formatDuration((int) $course["category"]["Length"]), ENT_QUOTES, 'UTF-8') ?></small>
              </div>
            <?php endforeach; ?>
          </div>
        </article>

        <article class="insight-panel glance-panel">
          <div class="insight-topline"><span>02 / MAP</span><span>AT A GLANCE</span></div>
          <h3>The learning list</h3>
          <p class="insight-description">Every title paired with its estimated study time.</p>
          <ol class="summary-list">
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= htmlspecialchars($summary, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ol>
        </article>

        <article class="insight-panel total-panel">
          <div class="insight-topline"><span>03 / REDUCE</span><span>STUDY ESTIMATE</span></div>
          <h3>Time to make room for</h3>
          <p class="total-number"><?= $totalWeeks ?><span>weeks</span></p>
          <p class="insight-description">Combined study time across all featured resources. Take it one session at a time.</p>
          <div class="total-rule"><span style="width:100%"></span></div>
          <small><?= count($featuredCourses) ?> resources · <?= count($beginnerCourses) ?> beginner level</small>
        </article>
      </div>
    </section>

    <section class="media-section page-wrap" id="watch-listen">
      <div class="section-heading">
        <div><p class="eyebrow">03 / A CHANGE OF PACE</p><h2>Press play. <em>Stay awhile.</em></h2></div>
        <p class="section-aside">Sometimes a different format<br>makes an idea click.</p>
      </div>
      <div class="media-grid">
        <article class="video-card">
          <div class="media-label"><span>WATCH / 01</span><span>VISUAL BREAK</span></div>
          <video controls playsinline preload="metadata" poster="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=85">
            <source src="https://videos.pexels.com/video-files/5939926/5939926-hd_1920_1080_25fps.mp4" type="video/mp4">
            Your browser does not support HTML5 video. Please open this page in a modern browser.
          </video>
          <h3>Notice the little things</h3>
          <p>A real student study session filmed in a modern library. Watch classmates focus and work through their tasks. <a href="https://www.pexels.com/video/man-using-a-laptop-in-a-library-5939926/" target="_blank" rel="noopener noreferrer">Video source ↗</a></p>
        </article>
        <article class="audio-card">
          <div class="audio-art">
            <div class="sound-orbit orbit-one"></div><div class="sound-orbit orbit-two"></div><div class="sound-core">♫</div>
            <span class="audio-caption">FOCUS<br>FREQUENCY / 001</span>
          </div>
          <div class="audio-content">
            <div class="media-label"><span>LISTEN / 01</span><span>STUDY SOUNDTRACK</span></div>
            <h3>Find your focus.</h3>
            <p>A calm ambient recording for quiet study sessions, reading and focused work. <a href="https://archive.org/details/CalmPills" target="_blank" rel="noopener noreferrer">Audio source ↗</a></p>
            <iframe class="audio-player" title="Calm Pills ambient study music" src="https://archive.org/embed/CalmPills" width="100%" height="80" frameborder="0" allow="autoplay" loading="lazy"></iframe>
            <span class="audio-footnote">Ambient music · Internet Archive player · CC0 source listing</span>
          </div>
        </article>
      </div>
    </section>

    <section class="weekly-section" id="weekly-plan">
      <div class="page-wrap weekly-layout">
        <div class="weekly-intro">
          <p class="eyebrow">04 / A LITTLE STRUCTURE</p>
          <h2>This week's<br><em>field notes.</em></h2>
          <p>Small, achievable steps beat a perfect plan that never gets started. Try this five-day rhythm.</p>
          <a class="button button-light" href="#community">Make it your own <span>↗</span></a>
        </div>
        <div class="week-list">
          <article><span class="day">MON</span><div><h3>Choose one question</h3><p>Write down something you genuinely want to understand.</p></div><span class="day-symbol">○</span></article>
          <article><span class="day">TUE</span><div><h3>Read for 20 minutes</h3><p>Find one reliable source and make three useful notes.</p></div><span class="day-symbol">○</span></article>
          <article><span class="day">WED</span><div><h3>Learn by doing</h3><p>Try a problem, experiment or small practical exercise.</p></div><span class="day-symbol">○</span></article>
          <article><span class="day">THU</span><div><h3>Explain it simply</h3><p>Teach the idea to a friend — or to a blank page.</p></div><span class="day-symbol">○</span></article>
          <article><span class="day">FRI</span><div><h3>Look back, then forward</h3><p>Notice your progress and choose the next question.</p></div><span class="day-symbol">✳</span></article>
        </div>
      </div>
    </section>

    <section class="community-section page-wrap" id="community">
      <div class="community-image"><img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1500&q=90" alt="Students sitting together and sharing ideas"></div>
      <div class="community-copy">
        <p class="eyebrow">05 / BETTER, TOGETHER</p>
        <h2>Ideas grow<br><em>when shared.</em></h2>
        <p>Learning doesn't have to be a solo project. Compare notes, ask for another perspective and celebrate the small wins.</p>
        <ul><li>Start a study group with classmates</li><li>Share a resource that helped you</li><li>Ask one question you have been holding back</li></ul>
        <a class="text-link" href="https://www.open.edu/openlearn/" target="_blank" rel="noopener noreferrer">Explore free learning with OpenLearn ↗</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-top">
      <a class="brand footer-brand" href="#home"><span class="brand-mark">f.</span><span class="brand-name">fieldnotes<span class="brand-period">.</span></span></a>
      <p>A little more curious.<br>A little more capable. Every day.</p>
      <a class="back-top" href="#home">BACK TO TOP ↑</a>
    </div>
    <div class="footer-bottom"><span>© 2026 FIELDNOTES STUDENT RESOURCE PLATFORM</span><span>BUILT FOR THE LOVE OF LEARNING <b>✳</b></span></div>
  </footer>
</body>
</html>
