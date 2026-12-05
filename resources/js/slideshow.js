import { createLiquidTransition } from './liquid-transition';

const slideshow = document.querySelector('.project-slideshow');

if (slideshow) {
    const frame = slideshow.querySelector('.slideshow-frame');
    const image = slideshow.querySelector('#slideshow-image');
    const choices = [...slideshow.querySelectorAll('.slide-selectors button')];
    const play = slideshow.querySelector('.slideshow-play');
    const caption = slideshow.querySelector('.slide-caption');
    const error = slideshow.querySelector('.slideshow-error');
    const motion = slideshow.querySelector('.slideshow-motion');
    try {
        motion.checked = localStorage.getItem('arkato-reduce-motion') === 'true';
    } catch {}
    let current = 0;
    let target = 0;
    let pending = null;
    let busy = false;
    let playing = true;
    let resumed = false;
    let timer;
    let animations = [];
    let liquid;

    function schedule() {
        clearTimeout(timer);
        play.classList.toggle('is-playing', playing);
        play.setAttribute('aria-label', playing ? 'Jeda slideshow' : 'Lanjutkan slideshow');
        play.querySelector('.slideshow-play-label').textContent = playing ? 'Jeda' : 'Lanjutkan';
        const running = playing && !document.hidden && (resumed || !slideshow.contains(document.activeElement));
        caption.setAttribute('aria-live', running ? 'off' : 'polite');

        if (running && !busy) {
            timer = setTimeout(() => show(current + 1), 4000);
        }
    }

    async function show(index, direction = 1) {
        index = (index + choices.length) % choices.length;

        if (busy) {
            pending = { index, direction };
            return;
        }

        if (index === current) return;
        busy = true;
        target = index;
        clearTimeout(timer);
        error.hidden = true;
        const next = new Image();
        next.src = choices[index].dataset.image;

        try {
            await next.decode();

            if (!motion.checked) {
                if (liquid === undefined) liquid = createLiquidTransition(frame);
                const transition = liquid?.(image, next, direction);
                if (transition) {
                    animations = [transition];
                }
            }

            if (animations.length === 0 && frame.animate) {
                const photo = next.cloneNode();
                photo.className = 'slide-fallback';
                photo.alt = '';
                photo.setAttribute('aria-hidden', 'true');
                frame.append(photo);
                const frames = motion.checked
                    ? [{ opacity: 0 }, { opacity: 1 }]
                    : [{ opacity: 0, transform: 'scale(1.06)' }, { opacity: 1, transform: 'scale(1)' }];
                animations = [photo.animate(frames, { duration: motion.checked ? 180 : 700, easing: 'cubic-bezier(0.22, 1, 0.36, 1)', fill: 'both' })];
            }
            await Promise.allSettled(animations.map(animation => animation.finished));

            image.src = next.src;
            image.alt = `${choices[index].dataset.title}, foto diperjelas dengan AI`;
            slideshow.querySelector('#slide-title').textContent = choices[index].dataset.title;
            slideshow.querySelector('#slide-caption').textContent = choices[index].dataset.caption;
            slideshow.querySelector('#slide-number').textContent = String(index + 1).padStart(2, '0');
            choices.forEach((choice, position) => choice.setAttribute('aria-pressed', String(position === index)));
            current = index;
        } catch {
            error.hidden = false;
            playing = false;
            target = current;
        } finally {
            animations.forEach(animation => animation.cancel());
            animations = [];
            frame.querySelectorAll('.slide-fallback').forEach(photo => photo.remove());
            busy = false;
            schedule();

            if (pending !== null) {
                const requested = pending;
                pending = null;
                show(requested.index, requested.direction);
            }
        }
    }

    choices.forEach((choice, index) => choice.addEventListener('click', () => {
        resumed = false;
        show(index, index < current ? -1 : 1);
    }));
    slideshow.querySelector('.slide-previous').addEventListener('click', () => {
        resumed = false;
        show((pending?.index ?? target) - 1, -1);
    });
    slideshow.querySelector('.slide-next').addEventListener('click', () => {
        resumed = false;
        show((pending?.index ?? target) + 1);
    });
    play.addEventListener('click', () => {
        playing = !playing;
        resumed = playing;
        schedule();
        if (playing) show((pending?.index ?? target) + 1);
    });
    slideshow.addEventListener('focusin', () => { resumed = false; schedule(); });
    slideshow.addEventListener('focusout', () => setTimeout(schedule, 0));
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) animations.forEach(animation => animation.cancel());
        schedule();
    });
    motion.addEventListener('change', () => {
        try {
            localStorage.setItem('arkato-reduce-motion', String(motion.checked));
        } catch {}
        animations.forEach(animation => animation.cancel());
        schedule();
    });
    slideshow.querySelector('.slideshow-controls').hidden = false;
    slideshow.querySelector('.slide-selectors').hidden = false;
    slideshow.querySelector('.slideshow-preferences').hidden = false;
    schedule();
}
