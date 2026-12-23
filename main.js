gsap.registerPlugin(ScrollTrigger);

const canvas = document.getElementById('hero-canvas');
if (canvas) {
    const ctx = canvas.getContext('2d');
    const themeUri = canvas.dataset.themeUri;

    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        renderFrame();
    }

    // Agar plugin se custom ZIP upload hai toh wo frames use honge, warna default 48 theme frames
    const dynamicFrames = (typeof LW_3D_DATA !== 'undefined' && Array.isArray(LW_3D_DATA.frames) && LW_3D_DATA.frames.length > 0)
        ? LW_3D_DATA.frames
        : Array.from({ length: 48 }, (_, i) =>
            `${themeUri}/images/frames/ezgif-frame-${String(i + 1).padStart(3, '0')}.png`
        );

    const frameCount = dynamicFrames.length;
    const images = [];
    const seq = { frame: 0 };

    for (let i = 0; i < frameCount; i++) {
        const img = new Image();
        img.src = dynamicFrames[i];
        images.push(img);
    }

    function renderFrame() {
        const img = images[seq.frame];
        if (!img || !img.complete || img.naturalWidth === 0) return;

        // Character ko center mein fit karein (crop hue bina)
        const scale = Math.min(canvas.width / img.width, canvas.height / img.height);
        const x = (canvas.width - img.width * scale) / 2;
        const y = (canvas.height - img.height * scale) / 2;

        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, x, y, img.width * scale, img.height * scale);
    }

    if (images[0]) {
        images[0].onload = renderFrame;
    }

    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    // Scroll ke saath poori website par 3D frames play karein
    gsap.to(seq, {
        frame: frameCount - 1,
        snap: 'frame',
        ease: 'none',
        scrollTrigger: {
            trigger: document.body,
            start: 'top top',
            end: 'bottom bottom',
            scrub: 0.6
        },
        onUpdate: renderFrame
    });
}

// Asymmetric Split sections ke liye fade-up reveal animation
gsap.utils.toArray('.reveal').forEach((el) => {
    gsap.to(el, {
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: el,
            start: 'top 82%',
            toggleActions: 'play none none reverse'
        }
    });
});
