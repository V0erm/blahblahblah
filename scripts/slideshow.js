document.addEventListener("DOMContentLoaded", function() {
    let slideIndex = 1;
    showSlide(slideIndex);

    function plusSlides(n) { 
        showSlide(slideIndex += n); 
    }

    function showSlide(n) {
        let slides = document.getElementsByClassName("slide");
        let thumbs = document.getElementsByClassName("thumbnail");
      
        if (n > slides.length) slideIndex = 1;
        if (n < 1) slideIndex = slides.length;
      
        for (let i = 0; i < slides.length; i++) slides[i].classList.remove("show");
        for (let i = 0; i < thumbs.length; i++) thumbs[i].classList.remove("active");
      
        slides[slideIndex-1].classList.add("show");
        thumbs[slideIndex-1].classList.add("active");
    }

    // Prev/Next buttons
    document.querySelector(".prev").addEventListener("click", () => plusSlides(-1));
    document.querySelector(".next").addEventListener("click", () => plusSlides(1));

    // Thumbnail clicks
    const thumbs = document.querySelectorAll(".thumbnail");
    thumbs.forEach((thumb, index) => {
        thumb.addEventListener("click", () => {
            slideIndex = index + 1;
            showSlide(slideIndex);
        });
    });

    // ---------- AUTO-PLAY ----------
    let autoPlayInterval = setInterval(() => {
        plusSlides(1); // go to next slide automatically
    }, 5000); // change every 5 seconds

    // Optional: pause on hover
    const container = document.querySelector(".slideshow-container");
    container.addEventListener("mouseenter", () => clearInterval(autoPlayInterval));
    container.addEventListener("mouseleave", () => {
        autoPlayInterval = setInterval(() => plusSlides(1), 5000);
    });
});
