<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Movie Search</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="search-container">
    <input type="text" id="keyword" placeholder="Search for movies...">
    <div id="results"></div>
</div>


</div>
 

    <script>
        const keywordInput = document.getElementById('keyword');
        const resultsDiv = document.getElementById('results');

        keywordInput.addEventListener('input', function() {
            const keyword = this.value;

            if (keyword.length === 0) {
                resultsDiv.innerHTML = '';
                return;
            }

            fetch(`verwerk.php?keyword=${encodeURIComponent(keyword)}`)
                .then(response => response.text())
                .then(data => {
                    resultsDiv.innerHTML = data;
                });
        });
    </script>
</body>
</html>
