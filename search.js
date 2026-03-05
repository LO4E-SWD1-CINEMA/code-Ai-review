
export class SearchUI {
  constructor(options = {}) {
    this.keyword = document.querySelector(options.keyword || '#keyword');
    this.genre = document.querySelector(options.genre || '#filter-genre');
    this.min = document.querySelector(options.min || '#filter-duur-min');
    this.max = document.querySelector(options.max || '#filter-duur-max');
    this.results = document.querySelector(options.results || '#results');
    this.container = document.querySelector(options.container || '#search-container');

    this.lastKey = '';
    this.debouncedSearch = this.debounce(this.searchMovies.bind(this), 300);
    this.addListeners();
  }

  debounce(fn, wait) {
    let t;
    return function (...args) {
      clearTimeout(t);
      t = setTimeout(() => fn.apply(this, args), wait);
    };
  }

  addListeners() {
    if (this.keyword) this.keyword.addEventListener('input', this.debouncedSearch);
    if (this.genre) this.genre.addEventListener('change', this.debouncedSearch);
    if (this.min) this.min.addEventListener('input', this.debouncedSearch);
    if (this.max) this.max.addEventListener('input', this.debouncedSearch);

    document.addEventListener('click', (e) => {
      if (!this.container || !this.container.contains(e.target)) {
        if (this.results) this.results.innerHTML = '';
      }
    });
  }

  buildKey() {
    const keyword = this.keyword ? this.keyword.value.trim() : '';
    const genre = this.genre ? this.genre.value : '';
    const minDuration = this.min ? this.min.value : '';
    const maxDuration = this.max ? this.max.value : '';

    return new URLSearchParams({ keyword, genre, minDuration, maxDuration }).toString();
  }

  searchMovies() {
    if (!this.results) return;

    const key = this.buildKey();
    if (!key) {
      this.results.innerHTML = '';
      this.lastKey = '';
      return;
    }

    if (key === this.lastKey) return; 

    fetch(`classes/Search.php?${key}`)
      .then(response => response.text())
      .then(data => {
        this.results.innerHTML = data;
        this.lastKey = key;
      })
      .catch(err => console.error('Search error:', err));
  }
}


document.addEventListener('DOMContentLoaded', () => {

  if (document.querySelector('#search-container')) {
    new SearchUI();
  }
});

export default SearchUI;

