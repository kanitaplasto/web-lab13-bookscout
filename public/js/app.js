'use strict';

const form = document.getElementById('search-form');
const searchInput = document.getElementById('search-input');
const searchButton = form.querySelector('button');
const message = document.getElementById('message');
const bookGrid = document.getElementById('book-grid');
const resultsTitle = document.getElementById('results-title');
const resultCount = document.getElementById('result-count');

function showMessage(text, isError = false) {
    message.hidden = false;
    message.classList.toggle('error', isError);
    message.replaceChildren();
    const paragraph = document.createElement('p');
    paragraph.textContent = text;
    message.append(paragraph);
}

function createBookCard(book) {
    const card = document.createElement('article');
    card.className = 'book-card';

    const coverWrap = document.createElement('div');
    coverWrap.className = 'cover-wrap';

    if (book.cover_url) {
        const image = document.createElement('img');
        image.className = 'book-cover';
        image.src = book.cover_url;
        image.alt = `Cover of ${book.title}`;
        image.loading = 'lazy';
        image.onerror = () => {
            const placeholder = document.createElement('div');
            placeholder.className = 'cover-placeholder';
            placeholder.textContent = book.title;
            image.replaceWith(placeholder);
        };
        coverWrap.append(image);
    } else {
        const placeholder = document.createElement('div');
        placeholder.className = 'cover-placeholder';
        placeholder.textContent = book.title;
        coverWrap.append(placeholder);
    }

    const info = document.createElement('div');
    info.className = 'book-info';

    const title = document.createElement('h3');
    title.className = 'book-title';
    title.textContent = book.title;

    const author = document.createElement('p');
    author.className = 'book-author';
    author.textContent = book.author;

    const meta = document.createElement('div');
    meta.className = 'book-meta';

    if (book.first_publish_year) {
        const year = document.createElement('span');
        year.className = 'meta-pill';
        year.textContent = `First published ${book.first_publish_year}`;
        meta.append(year);
    }

    if (book.edition_count > 0) {
        const editions = document.createElement('span');
        editions.className = 'meta-pill';
        editions.textContent = `${book.edition_count} editions`;
        meta.append(editions);
    }

    info.append(title, author, meta);
    card.append(coverWrap, info);
    return card;
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const query = searchInput.value.trim();

    if (!query) {
        showMessage('Please enter a book title or an author.', true);
        return;
    }

    searchButton.disabled = true;
    searchButton.textContent = 'Searching...';
    bookGrid.replaceChildren();
    resultCount.textContent = '';
    resultsTitle.textContent = `Results for “${query}”`;
    showMessage('Searching the Open Library catalogue...');

    try {
        // The browser calls our PHP endpoint. The PHP endpoint calls Open Library.
        const response = await fetch(`api/books.php?q=${encodeURIComponent(query)}`);
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'The search could not be completed.');
        }

        message.hidden = true;
        resultCount.textContent = `${data.count} ${data.count === 1 ? 'book' : 'books'} found`;

        if (data.books.length === 0) {
            showMessage('No books were found. Try another title or author.');
            return;
        }

        const cards = data.books.map(createBookCard);
        bookGrid.append(...cards);
    } catch (error) {
        showMessage(error.message || 'Something went wrong. Please try again.', true);
    } finally {
        searchButton.disabled = false;
        searchButton.innerHTML = 'Search books <span aria-hidden="true">→</span>';
    }
});
