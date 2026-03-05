const keywordInput = document.getElementById("keyword");
const genreSelect = document.getElementById("filter-genre"); 
const minInput = document.getElementById("filter-duur-min");  
const maxInput = document.getElementById("filter-duur-max");  
const resultsDiv = document.getElementById("results");
const searchContainer = document.getElementById("search-container");

function searchMovies() {
  const keyword = keywordInput.value;
  const genre = genreSelect.value;
  const minDuration = minInput.value;
  const maxDuration = maxInput.value;

  if (!keyword && !genre && !minDuration && !maxDuration) {
    resultsDiv.innerHTML = "";
    return;
  }

  const params = new URLSearchParams({
    keyword,
    genre,
    minDuration,
    maxDuration
  });

  fetch(`classes/Search.php?${params.toString()}`)
    .then(response => response.text())
    .then(data => resultsDiv.innerHTML = data);
}


keywordInput.addEventListener("input", searchMovies);
genreSelect.addEventListener("change", searchMovies);
minInput.addEventListener("input", searchMovies);
maxInput.addEventListener("input", searchMovies);


document.addEventListener("click", (e) => {
  if (!searchContainer.contains(e.target)) {
    resultsDiv.innerHTML = "";
  }
});

