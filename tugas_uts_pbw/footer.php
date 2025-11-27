
</main>

<footer class="site-footer">
  <p>&copy; 2025 said umar almahdaly. All rights reserved.</p>
  <p>Website ini dibuat untuk keperluan tugas Desain Web | Kelas 1C</p>
</footer>

<!-- LIGHTBOX VIEWER -->
<div id="lightbox" class="lightbox">
  <span class="close">&times;</span>
  <img class="lightbox-img" id="lightbox-img">
</div>


<script>
// buat galeri
const galleryImages = document.querySelectorAll(".gallery img");
const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightbox-img");
const closeBtn = document.querySelector(".lightbox .close");

galleryImages.forEach(img => {
    img.addEventListener("click", () => {
        lightboxImg.src = img.src;
        lightbox.classList.add("show");
    });
});

closeBtn.addEventListener("click", () => {
    lightbox.classList.remove("show");
});

lightbox.addEventListener("click", (e) => {
    if (e.target === lightbox) {
        lightbox.classList.remove("show");
    }
});
</script>


<script>
// SCROLL ANIMATION
const observer = new IntersectionObserver((entries)=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){
      entry.target.classList.add('show');
    }
  });
});

document.querySelectorAll('.card-section')
        .forEach(el => observer.observe(el));
</script>


<script>
// ACTIVE NAV
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-card a");

const activeObserver = new IntersectionObserver((entries)=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){
      const id = entry.target.getAttribute("id");

      navLinks.forEach(link=>{
        link.classList.toggle("active", link.getAttribute("href") === "#" + id);
      });
    }
  });
},{
  threshold: 0.5
});

sections.forEach(sec => activeObserver.observe(sec));
</script>


<script>
// STICKY NAV SHADOW EFFECT
const navCard = document.querySelector('.nav-card');

window.addEventListener('scroll', () => {
  const rect = navCard.getBoundingClientRect();

  if(rect.top <= 70){
    navCard.classList.add('sticky-active');
  } else {
    navCard.classList.remove('sticky-active');
  }
});
</script>


</body>
</html>
