// Switch tabs
const tabs = document.querySelectorAll('.tab-btn');
const contents = document.querySelectorAll('.tab-content');

tabs.forEach(btn=>{
    btn.addEventListener('click', ()=>{
        tabs.forEach(b=>b.classList.remove('active'));
        btn.classList.add('active');
        contents.forEach(c=>c.style.display='none');
        document.getElementById(btn.dataset.tab).style.display='block';
    });
});

// Vul filmform bij Update
document.querySelectorAll('.btn-update-film').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        document.getElementById('film_id').value   = btn.dataset.id;
        document.getElementById('film_naam').value = btn.dataset.naam;
        document.getElementById('film_locatie').value = btn.dataset.locatie;
        document.getElementById('film_genre').value = btn.dataset.genre;
        document.getElementById('film_datum').value = btn.dataset.datum;
        document.getElementById('film_zaal').value = btn.dataset.zaal;

        const submitBtn = document.getElementById('film_submit_btn');
        submitBtn.name = 'update_film';
        submitBtn.textContent = 'Update film';

        document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
        document.querySelector('[data-tab="films"]').classList.add('active');
        contents.forEach(c=>c.style.display='none');
        document.getElementById('films').style.display='block';
        window.scrollTo({top:0, behavior:'smooth'});
    });
});