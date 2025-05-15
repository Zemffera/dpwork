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



document.addEventListener("DOMContentLoaded", () => {
    const elements = document.querySelectorAll(".animate-on-scroll");

    const onScroll = () => {
        elements.forEach((el) => {
            const rect = el.getBoundingClientRect();
            // Елемент входить у видиму область
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                el.classList.add("visible");
            } else {
                // Скидаємо анімацію, коли елемент виходить із видимої області
                el.classList.remove("visible");
            }
        });
    };

    // Викликаємо подію при прокрутці
    window.addEventListener("scroll", onScroll);
    onScroll(); // Перевіряємо видимість елементів одразу після завантаження
});



// Функція для перевірки, чи елемент у вікні перегляду
function isElementInViewport(el) {
    const rect = el.getBoundingClientRect();
    return rect.top >= 0 && rect.bottom <= (window.innerHeight || document.documentElement.clientHeight);
}

// Обробник скролу
document.addEventListener("scroll", function () {
    const elements = document.querySelectorAll(".animate-on-scroll-right");

    elements.forEach((element) => {
        if (isElementInViewport(element)) {
            element.classList.add("visible"); // Додаємо клас видимості
        } else {
            element.classList.remove("visible"); // Прибираємо клас, якщо елемент не у вікні перегляду
        }
    });
});
