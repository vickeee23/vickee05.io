function sendToWhatsApp() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let message = document.getElementById("message").value;

    let phoneNumber = "918220658792";

    let text = `Name: ${name}%0AEmail: ${email}%0AMessage: ${message}`;
    let url = `https://wa.me/${phoneNumber}?text=${text}`;

    // Directly open WhatsApp
    window.open(url, "_blank");
}

//toggle menu
function toggleMenu(){
  document.getElementById('menu').classList.toggle('active')
}

const sections=document.querySelectorAll('.section')
window.addEventListener('scroll',()=>{
  sections.forEach(sec=>{
    let top=sec.getBoundingClientRect().top
    if(top<window.innerHeight-100){
      sec.classList.add('show')
    }
  })
})

// Active link highlight (improved scroll spy)
const navLinks = document.querySelectorAll('nav a');
const allSections = document.querySelectorAll('section');

window.addEventListener('scroll', () => {
  let scrollPos = window.scrollY + 100;

  allSections.forEach(section => {
    if (
      scrollPos >= section.offsetTop &&
      scrollPos < section.offsetTop + section.offsetHeight
    ) {
      let id = section.getAttribute('id');

      navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + id) {
          link.classList.add('active');
        }
      });
    }
  });

  // Fix for last section (contact)
  if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 5) {
    navLinks.forEach(link => link.classList.remove('active'));
    document.querySelector('nav a[href="#contact"]').classList.add('active');
  }
});