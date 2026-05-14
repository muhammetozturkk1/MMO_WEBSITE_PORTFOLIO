const appRoot = document.body.dataset.appRoot || '';
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const buildUrl = (path) => `${appRoot}${path.startsWith('/') ? path : `/${path}`}`;

const escapeHtml = (value = '') =>
    String(value).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    }[char]));

const showNotification = (message, type = 'info') => {
    const stack = document.getElementById('notificationStack');

    if (!stack) {
        return;
    }

    const toast = document.createElement('div');
    toast.className = `notification ${type}`;
    toast.textContent = message;
    stack.appendChild(toast);

    window.setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        window.setTimeout(() => toast.remove(), 250);
    }, 3800);
};

window.showNotification = showNotification;
window.buildUrl = buildUrl;
window.escapeHtml = escapeHtml;

const hideLoadingScreen = () => {
    const loadingScreen = document.getElementById('loadingScreen');
    if (loadingScreen) {
        loadingScreen.classList.add('hidden');
    }
};

const initNavbar = () => {
    const navToggle = document.getElementById('navToggle');
    const siteHeader = document.getElementById('siteHeader');

    if (navToggle) {
        navToggle.addEventListener('click', () => {
            document.body.classList.toggle('nav-open');
            const expanded = document.body.classList.contains('nav-open');
            navToggle.setAttribute('aria-expanded', String(expanded));
        });
    }

    document.querySelectorAll('.nav-links a').forEach((link) => {
        link.addEventListener('click', () => {
            document.body.classList.remove('nav-open');
            navToggle?.setAttribute('aria-expanded', 'false');
        });
    });

    document.addEventListener('click', (event) => {
        if (!document.body.classList.contains('nav-open')) {
            return;
        }

        if (event.target.closest('.navbar')) {
            return;
        }

        document.body.classList.remove('nav-open');
        navToggle?.setAttribute('aria-expanded', 'false');
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.body.classList.remove('nav-open');
            navToggle?.setAttribute('aria-expanded', 'false');
        }
    });

    const updateHeader = () => {
        siteHeader?.classList.toggle('scrolled', window.scrollY > 18);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
};

const initScrollTop = () => {
    const scrollTop = document.getElementById('scrollTop');

    if (!scrollTop) {
        return;
    }

    const updateVisibility = () => {
        scrollTop.classList.toggle('visible', window.scrollY > 420);
    };

    scrollTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    updateVisibility();
    window.addEventListener('scroll', updateVisibility, { passive: true });
};

const initReveal = () => {
    const elements = document.querySelectorAll('[data-reveal]');

    if (!elements.length) {
        return;
    }

    if (prefersReducedMotion) {
        elements.forEach((element) => element.classList.add('revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    elements.forEach((element, index) => {
        element.style.transitionDelay = `${Math.min(index * 50, 220)}ms`;
        observer.observe(element);
    });
};

const initTyping = () => {
    const typedNode = document.getElementById('typedText');
    if (!typedNode) {
        return;
    }

    const phrases = (typedNode.dataset.phrases || '')
        .split(',')
        .map((phrase) => phrase.trim())
        .filter(Boolean);

    if (!phrases.length) {
        return;
    }

    if (prefersReducedMotion) {
        [typedNode.textContent] = phrases;
        return;
    }

    let phraseIndex = 0;
    let charIndex = 0;
    let deleting = false;

    const tick = () => {
        const phrase = phrases[phraseIndex];

        typedNode.textContent = deleting
            ? phrase.slice(0, Math.max(charIndex - 1, 0))
            : phrase.slice(0, Math.min(charIndex + 1, phrase.length));

        charIndex = typedNode.textContent.length;

        let timeout = deleting ? 42 : 78;

        if (!deleting && charIndex === phrase.length) {
            deleting = true;
            timeout = 1100;
        } else if (deleting && charIndex === 0) {
            deleting = false;
            phraseIndex = (phraseIndex + 1) % phrases.length;
            timeout = 260;
        }

        window.setTimeout(tick, timeout);
    };

    tick();
};

const initCounters = () => {
    const counters = document.querySelectorAll('[data-counter]');

    if (!counters.length) {
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const element = entry.target;
            const target = Number(element.dataset.counter || 0);
            let current = 0;
            const increment = Math.max(1, Math.ceil(target / 28));

            const frame = () => {
                current = Math.min(target, current + increment);
                element.textContent = String(current);
                if (current < target) {
                    requestAnimationFrame(frame);
                }
            };

            frame();
            observer.unobserve(element);
        });
    }, { threshold: 0.35 });

    counters.forEach((counter) => observer.observe(counter));
};

const initParticles = () => {
    const canvas = document.getElementById('particlesCanvas');
    if (!canvas) {
        return;
    }

    if (prefersReducedMotion || window.innerWidth < 480) {
        canvas.style.display = 'none';
        return;
    }

    const context = canvas.getContext('2d');
    if (!context) {
        return;
    }

    const particles = [];
    const totalParticles = window.innerWidth < 720 ? 32 : 60;

    const resize = () => {
        const { clientWidth, clientHeight } = canvas;
        canvas.width = clientWidth * window.devicePixelRatio;
        canvas.height = clientHeight * window.devicePixelRatio;
        context.setTransform(window.devicePixelRatio, 0, 0, window.devicePixelRatio, 0, 0);
    };

    const spawnParticles = () => {
        particles.length = 0;
        for (let index = 0; index < totalParticles; index += 1) {
            particles.push({
                x: Math.random() * canvas.clientWidth,
                y: Math.random() * canvas.clientHeight,
                vx: (Math.random() - 0.5) * 0.35,
                vy: (Math.random() - 0.5) * 0.35,
                radius: Math.random() * 2.2 + 0.6,
            });
        }
    };

    const draw = () => {
        context.clearRect(0, 0, canvas.clientWidth, canvas.clientHeight);

        particles.forEach((particle, index) => {
            particle.x += particle.vx;
            particle.y += particle.vy;

            if (particle.x <= 0 || particle.x >= canvas.clientWidth) {
                particle.vx *= -1;
            }

            if (particle.y <= 0 || particle.y >= canvas.clientHeight) {
                particle.vy *= -1;
            }

            context.beginPath();
            context.fillStyle = 'rgba(120, 243, 255, 0.65)';
            context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
            context.fill();

            particles.slice(index + 1).forEach((otherParticle) => {
                const dx = particle.x - otherParticle.x;
                const dy = particle.y - otherParticle.y;
                const distance = Math.sqrt(dx * dx + dy * dy);
                if (distance < 110) {
                    context.beginPath();
                    context.strokeStyle = `rgba(61, 169, 252, ${0.14 - distance / 1000})`;
                    context.lineWidth = 1;
                    context.moveTo(particle.x, particle.y);
                    context.lineTo(otherParticle.x, otherParticle.y);
                    context.stroke();
                }
            });
        });

        requestAnimationFrame(draw);
    };

    resize();
    spawnParticles();
    draw();
    window.addEventListener('resize', () => {
        resize();
        spawnParticles();
    });
};

const renderProjectCard = (project) => {
    const technologies = Array.isArray(project.technologies)
        ? project.technologies
        : String(project.technologies || '').split(',').map((item) => item.trim()).filter(Boolean);

    const tagIndex = `|${technologies.map((tech) => tech.toLowerCase()).join('|')}|`;
    const githubMarkup = project.github_link && project.github_link !== '#'
        ? `<a class="project-link" href="${escapeHtml(project.github_link)}" target="_blank" rel="noopener noreferrer">GitHub</a>`
        : '<span class="project-link-muted">Private Repository</span>';
    const demoMarkup = project.demo_link && project.demo_link !== '#'
        ? `<a class="project-link" href="${escapeHtml(project.demo_link)}" target="_blank" rel="noopener noreferrer">Live Demo</a>`
        : '<span class="project-link-muted">Demo Pending</span>';

    return `
        <article class="project-card glass-card" data-tags="${escapeHtml(tagIndex)}">
            <div class="project-card-media">
                <img src="${escapeHtml(project.image)}" alt="${escapeHtml(project.title)} project image" loading="lazy">
            </div>
            <div class="project-card-body">
                <div class="project-card-meta">${escapeHtml(new Date(project.created_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }))}</div>
                <h3>${escapeHtml(project.title)}</h3>
                <p>${escapeHtml(project.description)}</p>
                <div class="project-card-tech">
                    ${technologies.map((tech) => `<span class="tech-chip">${escapeHtml(tech)}</span>`).join('')}
                </div>
                <div class="project-card-footer">
                    <span class="project-card-meta">${escapeHtml(`${technologies.length} technologies`)}</span>
                    <div class="project-links">
                        ${githubMarkup}
                        ${demoMarkup}
                    </div>
                </div>
            </div>
        </article>
    `;
};

const initProjects = async () => {
    const featuredProjects = document.getElementById('featuredProjects');
    const projectsGrid = document.getElementById('projectsGrid');

    if (!featuredProjects && !projectsGrid) {
        return;
    }

    try {
        if (featuredProjects) {
            const limit = Number(featuredProjects.dataset.limit || 3);
            const response = await fetch(buildUrl(`/ajax/get_projects.php?limit=${limit}`));
            const data = await response.json();
            featuredProjects.innerHTML = data.projects.map(renderProjectCard).join('');
        }

        if (projectsGrid) {
            const response = await fetch(buildUrl('/ajax/get_projects.php'));
            const data = await response.json();
            const projects = data.projects || [];
            const filtersContainer = document.getElementById('projectFilters');
            const countLabel = document.getElementById('projectCountLabel');
            const emptyState = document.getElementById('projectsEmptyState');
            const techSet = new Set(['all']);

            projects.forEach((project) => {
                (project.technologies || []).forEach((tech) => techSet.add(tech));
            });

            projectsGrid.innerHTML = projects.map(renderProjectCard).join('');

            if (filtersContainer) {
                filtersContainer.innerHTML = Array.from(techSet).map((tech, index) => `
                    <button class="filter-chip ${index === 0 ? 'active' : ''}" data-filter="${escapeHtml(tech.toLowerCase())}">
                        ${escapeHtml(tech)}
                    </button>
                `).join('');
            }

            const applyFilter = (filter) => {
                const cards = Array.from(projectsGrid.querySelectorAll('.project-card'));
                let visibleCount = 0;

                cards.forEach((card) => {
                    const tags = card.dataset.tags || '';
                    const matches = filter === 'all' || tags.includes(`|${filter}|`);
                    card.classList.toggle('hidden', !matches);
                    if (matches) {
                        visibleCount += 1;
                    }
                });

                if (countLabel) {
                    countLabel.textContent = `${visibleCount} project${visibleCount === 1 ? '' : 's'} visible`;
                }

                emptyState?.classList.toggle('hidden', visibleCount > 0);
            };

            applyFilter('all');

            filtersContainer?.addEventListener('click', (event) => {
                const button = event.target.closest('.filter-chip');
                if (!button) {
                    return;
                }

                filtersContainer.querySelectorAll('.filter-chip').forEach((chip) => chip.classList.remove('active'));
                button.classList.add('active');
                applyFilter(button.dataset.filter || 'all');
            });

            if (!data.database) {
                showNotification('Projects are currently using fallback sample data until the MySQL database is connected.', 'info');
            }
        }
    } catch (error) {
        showNotification('Project data could not be loaded.', 'error');
    }
};

const validateContactForm = (form) => {
    const values = {
        name: form.name.value.trim(),
        email: form.email.value.trim(),
        subject: form.subject.value.trim(),
        message: form.message.value.trim(),
    };

    const errors = {};

    if (!values.name) {
        errors.name = 'Name is required.';
    }

    if (!values.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email)) {
        errors.email = 'Enter a valid email address.';
    }

    if (!values.subject) {
        errors.subject = 'Subject is required.';
    }

    if (!values.message) {
        errors.message = 'Message is required.';
    }

    return { values, errors };
};

const renderFormErrors = (form, errors = {}) => {
    form.querySelectorAll('[data-error-for]').forEach((node) => {
        const field = node.dataset.errorFor || '';
        node.textContent = errors[field] || '';
    });
};

const initContactForm = () => {
    const form = document.getElementById('contactForm');

    if (!form) {
        return;
    }

    const status = document.getElementById('contactFormStatus');
    const submitButton = document.getElementById('contactSubmitButton');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const { errors } = validateContactForm(form);
        renderFormErrors(form, errors);

        if (Object.keys(errors).length > 0) {
            status.textContent = 'Please fix the highlighted fields.';
            showNotification('Please correct the contact form fields.', 'error');
            return;
        }

        status.textContent = 'Sending message...';
        submitButton.disabled = true;

        try {
            const response = await fetch(buildUrl('/ajax/contact_submit.php'), {
                method: 'POST',
                body: new FormData(form),
            });

            const data = await response.json();
            renderFormErrors(form, data.errors || {});

            if (!response.ok || !data.success) {
                status.textContent = data.message || 'Message could not be sent.';
                showNotification(status.textContent, 'error');
                return;
            }

            form.reset();
            status.textContent = data.message;
            showNotification(data.message, 'success');
        } catch (error) {
            status.textContent = 'A network error occurred.';
            showNotification('A network error occurred while sending your message.', 'error');
        } finally {
            submitButton.disabled = false;
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initScrollTop();
    initReveal();
    initTyping();
    initCounters();
    initParticles();
    initProjects();
    initContactForm();
});

window.addEventListener('load', hideLoadingScreen);
window.setTimeout(hideLoadingScreen, prefersReducedMotion ? 0 : 1800);
