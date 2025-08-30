class BannerSlider {
    constructor() {
        this.slides = document.querySelectorAll('.banner-slide');
        this.currentSlide = 0;
        this.slideInterval = null;
        this.intervalTime = 5000; // 5 seconds

        if (this.slides.length > 0) {
            this.init();
        }
    }

    init() {
        // Show first slide
        this.showSlide(0);
        
        // Start auto-sliding
        this.startAutoSlide();
        
        // Add event listeners for manual navigation
        this.addNavigationListeners();
    }

    showSlide(index) {
        // Hide all slides
        this.slides.forEach(slide => {
            slide.classList.remove('active');
        });

        // Show current slide
        this.slides[index].classList.add('active');
        this.currentSlide = index;
    }

    nextSlide() {
        let nextIndex = (this.currentSlide + 1) % this.slides.length;
        this.showSlide(nextIndex);
    }

    prevSlide() {
        let prevIndex = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
        this.showSlide(prevIndex);
    }

    startAutoSlide() {
        this.slideInterval = setInterval(() => {
            this.nextSlide();
        }, this.intervalTime);
    }

    stopAutoSlide() {
        if (this.slideInterval) {
            clearInterval(this.slideInterval);
        }
    }

    addNavigationListeners() {
        document.querySelector('.banner-prev').addEventListener('click', () => {
            this.stopAutoSlide();
            this.prevSlide();
            this.startAutoSlide();
        });

        document.querySelector('.banner-next').addEventListener('click', () => {
            this.stopAutoSlide();
            this.nextSlide();
            this.startAutoSlide();
        });
    }
}

// Initialize the banner when the DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new BannerSlider();
}); 