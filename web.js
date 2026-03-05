export class AdminUI {
    constructor() {
        this.tabs = document.querySelectorAll('.admin-tab-btn');
        this.contents = document.querySelectorAll('.admin-tab-content');
        this.addListeners();
    }

    addListeners() {
        this.tabs.forEach(btn => {
            btn.addEventListener('click', () => {
                this.tabs.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                this.contents.forEach(c => c.style.display = 'none');
                const id = btn.dataset.tab;
                const el = document.getElementById(id);
                if (el) el.style.display = 'block';
            });
        });

    
        document.querySelectorAll('.btn-update-film').forEach(btn => {
            btn.addEventListener('click', () => this.fillFilmForm(btn.dataset));
        });
    }

    fillFilmForm(data) {
        const get = id => document.getElementById(id);
        if (get('film_id')) get('film_id').value = data.id || '';
        if (get('film_naam')) get('film_naam').value = data.naam || '';
        if (get('film_locatie')) get('film_locatie').value = data.locatie || '';
        if (get('film_genre')) get('film_genre').value = data.genre || '';
        if (get('film_datum')) get('film_datum').value = data.datum || '';
        if (get('film_zaal')) get('film_zaal').value = data.zaal || '';

        const submitBtn = get('film_submit_btn');
        if (submitBtn) {
            submitBtn.name = 'update_film';
            submitBtn.textContent = 'Update film';
        }

    
        this.tabs.forEach(b => b.classList.remove('active'));
        const filmsTab = document.querySelector('#admin-panel [data-tab="films"]');
        if (filmsTab) filmsTab.classList.add('active');
        this.contents.forEach(c => c.style.display = 'none');
        const filmsContent = document.getElementById('films');
        if (filmsContent) filmsContent.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}


document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.admin-tab-btn')) {
        new AdminUI();
    }
});

export default AdminUI;