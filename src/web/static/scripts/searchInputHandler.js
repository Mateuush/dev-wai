function searchInputHandler() {
    const searchResultsContainer = document.querySelector('#search-results-container');
    const searchInput = document.querySelector('#search-input');
    const loadingMessage = document.querySelector('#loading');
    if (!searchResultsContainer || !searchInput || !loadingMessage) return;

    loadingMessage.style.display = 'none';

    const xhr = new XMLHttpRequest();
    xhr.onreadystatechange = async function() {
        if (this.readyState !== 4 || this.status !== 200) return;

        loadingMessage.style.display = 'none';
        searchResultsContainer.innerHTML = this.response || 'Brak rezultatów';
    }

    searchInput.onkeyup = () => {
        if (!searchInput.value.trim()) {
            searchResultsContainer.innerHTML = '';
            return;
        }
        loadingMessage.style.display = 'block';
        searchResultsContainer.innerHTML = '';

        xhr.open('GET', `/search-api?pattern=${searchInput.value}`);
        xhr.send();
    };
}
searchInputHandler();
