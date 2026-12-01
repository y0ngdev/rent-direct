const searchForm = document.querySelector('[data-listing-search]');

if (searchForm) {
    const listingRows = [...document.querySelectorAll('[data-listing]')];
    const resultCount = document.querySelector('#listing-count');
    const emptyMessage = document.querySelector('.empty-results');

    const updateListings = () => {
        const formData = new FormData(searchForm);
        const area = String(formData.get('area') ?? '');
        const type = String(formData.get('type') ?? '');
        const budgetValue = String(formData.get('budget') ?? '').trim();
        const budget = budgetValue === '' ? null : Number(budgetValue);
        let visibleCount = 0;

        listingRows.forEach((row) => {
            const matchesArea = area === '' || row.dataset.area === area;
            const matchesType = type === '' || row.dataset.type === type;
            const matchesBudget = budget === null || Number(row.dataset.price) <= budget;
            const isVisible = matchesArea && matchesType && matchesBudget;

            row.hidden = !isVisible;
            visibleCount += Number(isVisible);
        });

        resultCount.textContent = `${visibleCount} example ${visibleCount === 1 ? 'listing' : 'listings'}`;
        emptyMessage.hidden = visibleCount > 0;
    };

    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        updateListings();
        document.querySelector('#homes')?.scrollIntoView({ behavior: 'smooth' });
    });

    searchForm.addEventListener('reset', () => {
        window.setTimeout(updateListings);
    });
}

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