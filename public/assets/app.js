function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
}

function createOption(value, label) {
    const option = document.createElement('option');
    option.value = value;
    option.textContent = label;
    return option;
}

function buildTableHtml(rows, keys, labels, formatter = false, extraCell = null) {
    if (!rows.length) {
        return '<div class="empty-state">No data available.</div>';
    }
    let head = keys.map(key => `<th>${labels[key] || key}</th>`).join('');
    if (extraCell) {
        head += '<th>Actions</th>';
    }
    const body = rows.map(row => {
        const cells = keys.map(key => {
            const value = row[key];
            return `<td>${formatter ? formatter(value, key, row) : (value === null || value === undefined ? '' : String(value))}</td>`;
        }).join('');
        const extra = extraCell ? `<td>${extraCell(row) || ''}</td>` : '';
        return `<tr>${cells}${extra}</tr>`;
    }).join('');
    return `<table><thead><tr>${head}</tr></thead><tbody>${body}</tbody></table>`;
}

async function requestJson(url, options = {}) {
    try {
        if (!options.headers) {
            options.headers = {};
        }
        options.credentials = 'same-origin';
        const response = await fetch(url, options);
        if (response.headers.get('Content-Type')?.includes('application/json')) {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.error || 'Request failed');
            }
            return data;
        }
        if (!response.ok) {
            throw new Error('Unable to load data');
        }
        return {};
    } catch (error) {
        showToast(error.message || 'Request failed', 'danger');
        throw error;
    }
}

async function submitForm(form, {successMessage = 'Saved successfully.'} = {}) {
    try {
        const formData = new URLSearchParams(new FormData(form));
        const response = await fetch(form.action, {
            method: form.method || 'POST',
            body: formData,
            credentials: 'same-origin'
        });
        const data = await response.json();
        if (!response.ok) {
            const errorMessage = data.error || data.message || 'Request failed';
            throw new Error(errorMessage);
        }
        showToast(data.message || successMessage);
        return data;
    } catch (error) {
        showToast(error.message || 'Request failed', 'danger');
        throw error;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.ajax-form').forEach(form => {
        form.addEventListener('submit', async event => {
            event.preventDefault();
            try {
                const data = await submitForm(form, {
                    successMessage: form.dataset.successMessage || 'Saved successfully.'
                });
                const redirectUrl = data.redirect || form.dataset.redirect;
                if (redirectUrl) {
                    window.location.href = redirectUrl;
                }
            } catch (error) {
                // Error toast already shown
            }
        });
    });
    document.querySelectorAll('[data-logout-target]').forEach(button => {
        button.addEventListener('click', async () => {
            try {
                const target = button.dataset.logoutTarget;
                const formData = new URLSearchParams();
                formData.append('_csrf', window.NSC.csrfToken);
                await fetch(target, {method: 'POST', body: formData, credentials: 'same-origin'});
            } catch (error) {
                console.warn(error);
            }
            window.location.href = '/';
        });
    });

    // Mouse-Tracking Spotlight Event Delegation
    document.addEventListener('mousemove', (e) => {
        const target = e.target.closest('.card, .page-panel, .info-card, .court-card');
        if (target) {
            const rect = target.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            target.style.setProperty('--mouse-x', `${x}px`);
            target.style.setProperty('--mouse-y', `${y}px`);
        }
    });

    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!expanded));
            navLinks.classList.toggle('nav-active');
            menuToggle.textContent = expanded ? 'Menu' : 'X';
        });
    }

    // Scroll-linked Hero Parallax (Respects prefers-reduced-motion)
    const hero = document.querySelector('.home-panel');
    if (hero && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            const threshold = 400;
            const progress = Math.min(scrolled / threshold, 1);
            
            hero.style.opacity = String(1 - progress);
            hero.style.transform = `translateY(${progress * 60}px) scale(${1 - progress * 0.04})`;
        });
    }
});
