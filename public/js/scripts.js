document.addEventListener('DOMContentLoaded', () => {
  const books = [
    { title: 'Книга 1', description: 'Опис книги 1' },
    { title: 'Книга 2', description: 'Опис книги 2' },
    { title: 'Книга 3', description: 'Опис книги 3' },
    { title: 'Книга 4', description: 'Опис книги 4' },
    { title: 'Книга 5', description: 'Опис книги 5' }
  ];

  const booksContainer = document.getElementById('books-container');

  books.forEach(book => {
    const bookDiv = document.createElement('div');
    bookDiv.classList.add('book');

    const bookTitle = document.createElement('h3');
    bookTitle.textContent = book.title;

    const bookDescription = document.createElement('p');
    bookDescription.textContent = book.description;

    bookDiv.appendChild(bookTitle);
    bookDiv.appendChild(bookDescription);

    booksContainer.appendChild(bookDiv);
  });
});
