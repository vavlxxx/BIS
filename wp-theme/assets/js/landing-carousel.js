document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.wp-block-gallery.bis-landing-carousel').forEach(gallery => {
        const slides = Array.from(gallery.querySelectorAll(':scope > .wp-block-image'));
        if (slides.length < 2) return;

        gallery.setAttribute('role', 'region');
        gallery.setAttribute('aria-roledescription', 'карусель');
        gallery.setAttribute('aria-label', 'Галерея изображений');
        gallery.tabIndex = 0;

        const controls = document.createElement('div');
        controls.className = 'bis-landing-carousel__controls';
        const previous = document.createElement('button');
        previous.type = 'button';
        previous.className = 'btn btn-outline';
        previous.setAttribute('aria-label', 'Предыдущий слайд');
        previous.textContent = '←';
        const next = document.createElement('button');
        next.type = 'button';
        next.className = 'btn btn-outline';
        next.setAttribute('aria-label', 'Следующий слайд');
        next.textContent = '→';
        const counter = document.createElement('span');
        counter.setAttribute('role', 'status');
        const fullSize = document.createElement('a');
        fullSize.className = 'bis-landing-carousel__full-size';
        fullSize.textContent = 'Открыть изображение';
        fullSize.target = '_blank';
        fullSize.rel = 'noopener noreferrer';
        controls.append(previous, counter, next, fullSize);
        gallery.after(controls);

        const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let current = 0;
        let frame;
        const update = index => {
            current = index;
            counter.textContent = `${index + 1} / ${slides.length}`;
            previous.disabled = index === 0;
            next.disabled = index === slides.length - 1;
            const image = slides[index].querySelector('img');
            fullSize.hidden = !image;
            if (image) fullSize.href = image.getAttribute('src');
        };
        const slideOffset = slide => slide.offsetLeft - slides[0].offsetLeft;
        const navigate = index => {
            const target = Math.max(0, Math.min(slides.length - 1, index));
            gallery.scrollTo({ left: slideOffset(slides[target]), behavior: motion.matches ? 'auto' : 'smooth' });
        };
        previous.addEventListener('click', () => navigate(current - 1));
        next.addEventListener('click', () => navigate(current + 1));
        gallery.addEventListener('keydown', event => {
            if (event.target !== gallery || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            if (event.key === 'Home') navigate(0);
            else if (event.key === 'End') navigate(slides.length - 1);
            else navigate(current + (event.key === 'ArrowRight' ? 1 : -1));
        });
        gallery.addEventListener('scroll', () => {
            if (frame) return;
            frame = requestAnimationFrame(() => {
                frame = null;
                const nearest = slides.reduce((best, slide, index) =>
                    Math.abs(slideOffset(slide) - gallery.scrollLeft) < Math.abs(slideOffset(slides[best]) - gallery.scrollLeft) ? index : best, 0);
                if (nearest !== current) update(nearest);
            });
        }, { passive: true });
        update(0);
    });
});
