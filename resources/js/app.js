const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');

menuToggle?.addEventListener('click', () => {
    const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isExpanded));
    menuToggle.setAttribute('aria-label', isExpanded ? 'Buka menu navigasi' : 'Tutup menu navigasi');
    navLinks?.classList.toggle('is-open', !isExpanded);
});

navLinks?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.setAttribute('aria-label', 'Buka menu navigasi');
        navLinks.classList.remove('is-open');
    });
});

document.querySelector('#current-year')?.replaceChildren(String(new Date().getFullYear()));

const portraitFrame = document.querySelector('[data-tilt-card]');
const heroVisual = portraitFrame?.closest('.hero-visual');

if (portraitFrame && heroVisual && window.matchMedia('(pointer: fine)').matches) {
    heroVisual.addEventListener('pointermove', (event) => {
        const bounds = heroVisual.getBoundingClientRect();
        const horizontalPosition = (event.clientX - bounds.left) / bounds.width;
        const verticalPosition = (event.clientY - bounds.top) / bounds.height;

        portraitFrame.style.setProperty('--tilt-y', `${(horizontalPosition - 0.5) * 12}deg`);
        portraitFrame.style.setProperty('--tilt-x', `${(0.5 - verticalPosition) * 10}deg`);
    });

    heroVisual.addEventListener('pointerleave', () => {
        portraitFrame.style.setProperty('--tilt-y', '-7deg');
        portraitFrame.style.setProperty('--tilt-x', '5deg');
    });
}

const revealItems = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealItems.forEach((item) => revealObserver.observe(item));
} else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
}

const githubUsername = 'kkeeyysshhaa02-sudo';
const githubReposUrl = `https://api.github.com/users/${githubUsername}/repos`;
const githubStatus = document.querySelector('#github-status');
const portfolioCount = document.querySelector('#portfolio-count');
const projectGrid = document.querySelector('#project-grid');
const projectToggle = document.querySelector('#project-toggle');
const githubProfileLink = document.querySelector('#github-profile-link');
const githubRefreshInterval = 300_000;
const visibleRepositoryLimit = 6;
let lastSuccessfulGithubRefresh = 0;
let isRefreshingGithub = false;
let showAllRepositories = false;

function updateRepositoryVisibility() {
    if (!projectGrid || !projectToggle) {
        return;
    }

    const repositories = Array.from(projectGrid.children);
    repositories.forEach((repository, index) => {
        repository.hidden = !showAllRepositories && index >= visibleRepositoryLimit;
    });

    const hasMoreRepositories = repositories.length > visibleRepositoryLimit;
    projectToggle.hidden = !hasMoreRepositories;
    projectToggle.setAttribute('aria-expanded', String(showAllRepositories));
    projectToggle.innerHTML = `${showAllRepositories ? projectToggle.dataset.lessLabel : projectToggle.dataset.moreLabel} <span aria-hidden="true">${showAllRepositories ? '↑' : '↓'}</span>`;
}

projectToggle?.addEventListener('click', () => {
    showAllRepositories = !showAllRepositories;
    updateRepositoryVisibility();
});

async function loadGithubRepositories() {
    if (isRefreshingGithub || !githubStatus || !portfolioCount || !projectGrid) {
        return;
    }

    isRefreshingGithub = true;
    githubStatus.dataset.state = 'loading';

    try {
        const repositories = [];
        let currentPage = 1;
        let response;
        let pageRepositories;

        do {
            const controller = new AbortController();
            const timeout = window.setTimeout(() => controller.abort(), 12_000);

            try {
                response = await fetch(`${githubReposUrl}?sort=updated&per_page=100&page=${currentPage}&type=owner`, {
                    headers: { Accept: 'application/vnd.github+json' },
                    signal: controller.signal,
                });
            } finally {
                window.clearTimeout(timeout);
            }

            if (!response.ok) {
                throw new Error(response.status === 403 || response.status === 429
                    ? 'Batas permintaan GitHub tercapai. Hitungan terakhir tetap ditampilkan.'
                    : `Repositori GitHub tidak dapat dimuat (HTTP ${response.status}). Hitungan terakhir tetap ditampilkan.`);
            }

            pageRepositories = await response.json();

            if (!Array.isArray(pageRepositories)) {
                throw new Error('GitHub mengirimkan data repositori dengan format yang tidak sesuai.');
            }

            repositories.push(...pageRepositories);
            currentPage += 1;
        } while (pageRepositories.length === 100);

        const ownedRepositories = repositories.filter((repository) => !repository.fork);
        const fragment = document.createDocumentFragment();
        ownedRepositories.forEach((repository) => fragment.append(createRepositoryCard(repository)));
        projectGrid.replaceChildren(fragment);
        updateRepositoryVisibility();
        portfolioCount.textContent = new Intl.NumberFormat('id-ID').format(ownedRepositories.length);
        githubStatus.dataset.state = 'success';
        githubStatus.textContent = `${ownedRepositories.length === 0 ? 'Belum ada' : `Diperbarui ${new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}`} · otomatis diperbarui setiap 5 menit.`;
        lastSuccessfulGithubRefresh = Date.now();
    } catch (error) {
        githubStatus.dataset.state = 'error';
        githubStatus.textContent = error instanceof Error && error.name === 'AbortError'
            ? 'GitHub belum merespons. Hitungan terakhir tetap ditampilkan.'
            : error instanceof Error
                ? error.message
                : 'Repositori tidak dapat dimuat. Coba lagi nanti.';
    } finally {
        isRefreshingGithub = false;
    }
}

function createRepositoryCard(repository) {
    const card = document.createElement('article');
    card.className = 'project-card';

    const top = document.createElement('div');
    top.className = 'project-card-top';
    const language = document.createElement('span');
    language.className = 'project-language';
    language.textContent = repository.language || 'Eksperimen';
    top.append(language);

    const title = document.createElement('h3');
    title.textContent = repository.name;

    const description = document.createElement('p');
    description.textContent = repository.description || 'Satu langkah kecil dalam perjalanan belajarku.';

    const link = document.createElement('a');
    link.className = 'project-link';
    link.href = `https://github.com/${githubUsername}/${encodeURIComponent(repository.name)}`;
    link.target = '_blank';
    link.rel = 'noopener noreferrer';
    link.textContent = 'Lihat di GitHub ↗';
    link.setAttribute('aria-label', `Lihat repositori ${repository.name} di akun GitHub Wyanet`);

    card.append(top, title, description, link);

    return card;
}

if (githubStatus) {
    githubProfileLink.href = `https://github.com/${githubUsername}`;
    void loadGithubRepositories();

    window.setInterval(() => {
        if (!document.hidden) {
            void loadGithubRepositories();
        }
    }, githubRefreshInterval);

    const refreshGithubWhenStale = () => {
        if (!document.hidden && Date.now() - lastSuccessfulGithubRefresh >= githubRefreshInterval) {
            void loadGithubRepositories();
        }
    };

    document.addEventListener('visibilitychange', refreshGithubWhenStale);
    window.addEventListener('focus', refreshGithubWhenStale);
}

const contactForm = document.querySelector('#contact-form');
const contactStatus = document.querySelector('#contact-status');

contactForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    const whatsapp = contactForm.dataset.contactWhatsapp.trim();

    if (!whatsapp) {
        contactStatus.textContent = 'Nomor WhatsApp tujuan belum diatur.';
        return;
    }

    const name = new FormData(contactForm).get('name');
    const message = new FormData(contactForm).get('message');
    const body = encodeURIComponent(`${message}\n\n— ${name}`);

    window.open(`https://wa.me/${whatsapp}?text=${body}`, '_blank', 'noopener,noreferrer');
    contactStatus.textContent = 'WhatsApp dibuka dengan pesanmu. Tinjau lalu kirim pesannya.';
});

const floatingCat = document.querySelector('#floating-cat');

if (floatingCat) {
    let inactivityTimeout;
    let happinessTimeout;

    const wakeCat = () => {
        floatingCat.classList.remove('is-sleeping');
        window.clearTimeout(inactivityTimeout);
        inactivityTimeout = window.setTimeout(() => {
            floatingCat.classList.remove('is-happy');
            floatingCat.classList.add('is-sleeping');
        }, 15_000);
    };

    const makeCatHappy = () => {
        wakeCat();
        floatingCat.classList.add('is-happy');
        window.clearTimeout(happinessTimeout);
        happinessTimeout = window.setTimeout(() => {
            floatingCat.classList.remove('is-happy');
        }, 2_500);
    };

    floatingCat.addEventListener('click', () => {
        makeCatHappy();
        floatingCat.classList.remove('is-jumping');
        void floatingCat.offsetWidth;
        floatingCat.classList.add('is-jumping');
    });
    floatingCat.addEventListener('animationend', (event) => {
        if (event.animationName === 'floating-cat-jump') {
            floatingCat.classList.remove('is-jumping');
        }
    });
    window.addEventListener('scroll', makeCatHappy, { passive: true });
    window.addEventListener('pointermove', wakeCat, { passive: true });
    window.addEventListener('keydown', wakeCat);
    window.addEventListener('touchstart', wakeCat, { passive: true });

    wakeCat();
}
