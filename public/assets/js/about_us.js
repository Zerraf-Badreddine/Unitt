    function scrollToFrame() {
        const frame2 = document.querySelector('#standfor-id');
        const frame2Rect = frame2.getBoundingClientRect();
        const offset = 50;
        const frame2ScrollPosition = frame2Rect.top + window.scrollY - (window.innerHeight / 2) + (frame2Rect.height / 2) + 250;
        
        window.scrollTo({
            top: frame2ScrollPosition,
            behavior: 'smooth'
        });
    }
    