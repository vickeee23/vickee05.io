
<?php include('config/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portfolio</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
html{scroll-behavior:smooth}

nav{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 20px;
  background:#111;
  color:#fff;
  position:sticky;
  top:0;
  z-index:1000;
}

nav a{
  color:#fff;
  text-decoration:none;
  margin:10px;
  position:relative;
}

/* Hover underline effect */
nav a::after{
  content:"";
  position:absolute;
  width:0;
  height:2px;
  background:#fff;
  left:0;
  bottom:-4px;
  transition:0.3s;
}

nav a:hover::after{
  width:100%;
}

nav a{color:#fff;text-decoration:none;margin:10px}

.menu{
  display:flex;
}

.hamburger{
  display:none;
  font-size:22px;
  cursor:pointer;
}


/* Mobile style */
@media(max-width:768px){
  .menu{
    position:absolute;
    top:60px;
    right:0;
    background:#111;
    flex-direction:column;
    width:200px;
    display:none;
  }

  .menu a{
    border-top:1px solid #333;
    padding:12px;
  }

  .menu.active{
    display:flex;
  }

  .hamburger{
    display:block;
  }
}

section{padding:60px 20px;max-width:1000px;margin:auto}

#intro{text-align:center}

.social a{margin:0 10px;font-size:20px;color:#333}
.social a:hover{color:#00d4ff}
.ft a{margin:0 10px;font-size:20px;color: white;}
.ft a:hover{color:#00d300;;}


.about{display:flex;gap:20px;align-items:center}
.about img{width:150px;border-radius:15%;border-style: groove;}
.about h2{row-gap: 3rem; text-align: center;}

.card{
  text-align:center;
  padding:15px;
  border-radius:10px;
  transition:0.3s;
}

.card:hover{
  transform:scale(1.05);
}

input,textarea{width:100%;padding:10px;margin:8px 0}
button{padding:10px 20px;background:#ba0808;color:#fff;border:none}
button:hover{ background-color: #111414;}

footer{text-align:center;padding:20px;background:#111;color:#fff}

/* Animation */
.section{opacity:0;transform:translateY(40px);transition:0.6s}
.section.show{opacity:1;transform:translateY(0)}

@media(max-width:768px){
  .about{flex-direction:column;text-align:center}
}

.skills{
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 15px;
}

/* Tablet */
@media(max-width:768px){
  .skills{
    grid-template-columns: repeat(2, 1fr);
  }
}

/* Mobile */
@media(max-width:480px){
  .skills{
    grid-template-columns: 1fr;
  }
}

.cert-grid{
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 15px;
}

@media(max-width:768px){
  .cert-grid{
    grid-template-columns: repeat(1,1fr);
  }
}

@media(max-width:480px){
  .cert-grid{
    grid-template-columns: 1fr;
  }
}
#h1{
  background-color: #d41010;
  color: #fff;
}
#h2{
    background-color: #00d4ff;
    color: #fff;
}
#h3,#h6{
    background-color: #f0db4f;
    color: #000;
}
#h4{
    background-color: #00758f;
    color: #fff;
}
#h5{
    background-color: violet;  
}
#h7{
    background-color:#000;
    color: #fff;
}
#h9{
    background-color: blue;
    color: #fff;
}
#h8{
    background-color:lavender;
    color: #000;
}
/* Contact Form */
.contact-form {
    max-width: 500px;
    margin: 20px auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.contact-form input,
.contact-form textarea {
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #334155;
    color: white;
}

.contact-form button {
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #22c55e;
    color: white;
    cursor: pointer;
    font-weight: bold;
}

.contact-form button:hover {
    background: #16a34a;
}


/* Active link */
nav a.active{
  color:#00d4ff;
}
nav a.active::after{
  width:100%;
  background:#00d4ff;
}
</style>
</head>

<body>

<nav>
  <b>Vignesh </b>

  <div class="menu" id="menu">
    <a href="#intro">Home</a>
    <a href="#about">About</a>
    <a href="#skills">Skills</a>
    <a href="#projects">Projects</a>
    <a href="#internship">Internship</a>
    <a href="#certifications">Certifications</a>
    <a href="#contact">Contact</a>
  </div>

  <div class="hamburger" onclick="toggleMenu()">☰</div>
</nav>

<section id="intro" class="section">
  <h1 style="color:blue;">Hello! I'm Vignesh</h1>
  <p>Fresher/BCA</p>
  <div style="margin:15px 0;">
    <a href="resume/resume.jpeg" target="_blank"><button>View Resume</button></a>
    <a href="resume/Resume.pdf" download><button>Download Resume</button></a>
  </div>

  <div class="social">
    <a href="https://www.linkedin.com/in/vignesh-m-5b2b15262/"><i class="fab fa-linkedin"></i></a>
    <a href="mailto:vickeee2319@gmail.com"><i class="fas fa-envelope"></i></a>
    <a href="https://github.com/Vickey005"><i class="fab fa-github"></i></a>
  </div>
</section>

<section id="about" class="section">
  <h2 style=" text-decoration: underline; text-align: center; color:blue;">About Me</h2><br>
  <div class="about">
    <img src="assets/photos/vickee.jpeg" alt="Vignesh">
    <div>
      <p>I'm Vignesh</p><br>
      <p>Motivated and detail-oriented Computer Application graduate with a keen interest in developing
secure and efficient software solutions. Known for adaptability, problem-solving abilities, and
effective collaboration, I am eager to apply my knowledge and skills to contribute to innovative
projects and dynamic teams in the tech industry</p>
    </div>
  </div>
</section>


<section id="skills" class="section">
  <h2 style=" text-decoration: underline; text-align: center; color:blue;">Skills</h2><br>
  <div class="skills">
    <div class="card" id="h1"><i class="fab fa-html5"></i> HTML</div>
    <div class="card" id="h2"><i class="fab fa-css3-alt"></i> CSS</div>
    <div class="card" id="h3"><i class="fab fa-js"></i> JavaScript</div>
    <div class="card" id="h4"><i class="fas fa-database"></i> SQL</div>
    <div class="card" id="h5"><i class="fab fa-php"></i> PHP</div>
    <div class="card" id="h6"><i class="fab fa-python"></i> Python</div>
    <div class="card" id="h7"><i class="fab fa-github"></i> GitHub</div>
    <div class="card" id="h8"><i class="fab fa-java"></i> Java</div>
    <div class="card" id="h9"><i class="fas fa-code"></i> .NET</div>
  </div>
</section>

  <!-- PROJECTS (DYNAMIC) -->
<section id="projects" class="section">
  <h2 style=" text-decoration: underline; text-align: center; color:blue;">Projects</h2>

  <div class="skills"> <!-- reuse grid -->

  <?php
  $query = "SELECT * FROM projects";
  $result = mysqli_query($conn, $query);

  while($row = mysqli_fetch_assoc($result)){
  ?>
    <div class="card">
      <h3><?php echo $row['title']; ?></h3>
      <p><?php echo $row['description']; ?></p>
      <small><?php echo $row['tech_stack']; ?></small><br>
      <a href="<?php echo $row['image']; ?>" target="_blank"><button>View Project</button></a>
      
    </div>
  <?php } ?>

  </div>
</section>

<section id="internship" class="section">
  <h2 style=" text-decoration: underline; text-align: center; color:blue;">Internship</h2>

  <div class="cert-grid">
    <div class="card">
      <img src="assets/internship/web.jpg" style="width:100%;border-radius:6px;">
      <p>Web Development Internship at Codesoft</p>
      <a href="assets/internship/web.jpg" target="_blank"><button>View Certificate</button></a>
    </div>

    <div class="card">
      <img src="assets/internship/python.jpg" style="width:100%;border-radius:6px;">
      <p>Python Programming Internship at Codesoft</p>
      <a href="assets/internship/python.jpg" target="_blank"><button>View Certificate</button></a>
    </div>

    <div class="card">
      <img src="assets/internship/Grennsoft.jpg" style="width:100%;border-radius:6px;">
      <p> Web Development Internship at Greensoft </p>
      <a href="assets/internship/Grennsoft.jpg" target="_blank"><button>View Certificate</button></a>
    </div>
  </div>

</section>

<section id="certifications" class="section">
    
  <h2 style=" text-decoration: underline; text-align: center; color:blue;">Certifications</h2>
  <div class="cert-grid">
  <div class="card">
    <img src="assets/certificate/Techforge.jpg" style="width:100%;max-width:300px;border-radius:6px;">
    <p>Web Development</p>
    <a href="assets/certificate/WEB DEVELOPMENT.pdf" target="_blank"><button>View PDF</button> </a>
  </div>
    <div class="card">
    <img src="assets/certificate/Php.jpg" style="width:100%;max-width:300px;border-radius:6px;">
    <p>PHP Development</p>
    <a href="assets/certificate/Php.jpg" target="_blank"><button>View PDF</button></a>
  </div>
    <div class="card">
    <img src="assets/certificate/deep learning.png" style="width:100%;max-width:300px;border-radius:6px;">
    <p>Deep Learning</p>
    <a href="assets/certificate/deep learning.png" target="_blank"><button>View PDF</button></a>
  </div>
  <div class="card">
    <img src="assets/certificate/UiUx.jpg" style="width:100%;max-width:300px;border-radius:6px;">
    <p>UI/UX Design</p>
    <a href="assets/certificate/UI-UX.pdf" target="_blank"><button>View PDF</button></a>
  </div>
  <div class="card">
    <img src="assets/certificate/Chatbot.jpg" style="width:100%;max-width:300px;border-radius:6px;">
    <p>Chatbot Development</p>
    <a href="assets/certificate/chatbot certificate .pdf" target="_blank"><button>View PDF</button></a>
  </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="section">
    <h2 style=" text-decoration: underline; text-align: center; color:blue;">Contact Me</h2>

    <form onsubmit="sendToWhatsApp(); return false;" class="contact-form">
        <input type="text" id="name" placeholder="Your Name" required>
        <input type="email" id="email" placeholder="Your Email" required>
        <textarea id="message" placeholder="Your Message" required></textarea>

        <button type="submit">Send Message</button>
    </form>
</section>



<footer>© 2026 Vickey<br><br>
<div class="ft">
    <a href="https://www.linkedin.com/in/vignesh-m-5b2b15262/" ><i class="fab fa-linkedin"></i></a>
    <a href="mailto:vickeee2319@gmail.com"><i class="fas fa-envelope"></i></a>
    <a href="https://github.com/Vickey005"><i class="fab fa-github"></i></a>
  </div>

</footer>


<script src="assets/js/script.js"></script>

</body>
</html>
