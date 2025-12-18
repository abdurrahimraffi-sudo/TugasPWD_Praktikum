document.addEventListener("DOMContentLoaded", function() {
    const scrollToTopBtn = document.getElementById("scrollToTopBtn");
    const scrollThreshold = 300; 

    function toggleScrollToTopBtn() {
        if (window.scrollY > scrollThreshold) {
            scrollToTopBtn.classList.add("show");
        } else {
            scrollToTopBtn.classList.remove("show");
        }
    }

    window.addEventListener("scroll", toggleScrollToTopBtn);
    
    toggleScrollToTopBtn(); 

    scrollToTopBtn.addEventListener("click", function() {
        window.scrollTo({
            top: 0, 
            behavior: "smooth" 
        });
        
    });
});