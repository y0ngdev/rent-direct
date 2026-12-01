import './maps';

const revealElements = document.querySelectorAll('[data-reveal]');

if (revealElements.length && 'IntersectionObserver' in window) {
    document.documentElement.classList.add('has-motion');
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    revealElements.forEach((element) => revealObserver.observe(element));
}

const photoScenes = [...document.querySelectorAll('[data-scene-image]')];
const photoCaption = document.querySelector('[data-photo-caption]');

if (photoScenes.length && 'IntersectionObserver' in window) {
    const captions = {
        'futa-sign': 'FUTA campus, Akure',
        'futa-campus': 'The FUTA entrance',
        continuing: 'Centre for Continuing Education',
        library: 'Albert Ilemobade Library',
    };

    const sceneObserver = new IntersectionObserver((entries) => {
        const activeEntry = entries
            .filter((entry) => entry.isIntersecting)
            .sort((first, second) => second.intersectionRatio - first.intersectionRatio)[0];

        if (!activeEntry) {
            return;
        }

        const activeScene = activeEntry.target.dataset.picture;
        photoScenes.forEach((image) => {
            const isActive = image.dataset.sceneImage === activeScene;

            image.classList.toggle('is-active', isActive);
            image.setAttribute('aria-hidden', String(!isActive));
        });

        if (photoCaption) {
            photoCaption.textContent = captions[activeScene] ?? 'FUTA campus, Akure';
        }
    }, { rootMargin: '-35% 0px -35% 0px', threshold: 0 });

    document.querySelectorAll('[data-picture]').forEach((section) => sceneObserver.observe(section));
}