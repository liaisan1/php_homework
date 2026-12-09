import './styles/app.css';

const categoryFilter = document.getElementById('category-filter');
const recipeList = document.getElementById('recipe-list');

if (categoryFilter && recipeList) {
    const buttons = categoryFilter.querySelectorAll('.category-button');

    const images = {
        'Борщ': recipeList.dataset.borsch,
        'Овощной салат': recipeList.dataset.salad,
        'Сырники': recipeList.dataset.syrniki
    };

    let requestId = 0;

    buttons.forEach(button => {
        button.addEventListener('click', async () => {
            const currentRequest = ++requestId;
            const categoryId = button.dataset.category;
            const url = categoryFilter.dataset.url;

            buttons.forEach(item => {
                item.classList.remove('active');
            });

            button.classList.add('active');

            try {
                const response = await fetch(
                    `${url}?category=${categoryId}`
                );

                if (!response.ok) {
                    throw new Error('Ошибка запроса');
                }

                const recipes = await response.json();

                if (currentRequest !== requestId) {
                    return;
                }

                recipeList.replaceChildren();

                if (recipes.length === 0) {
                    recipeList.textContent = 'Рецептов пока нет';
                    return;
                }

                recipes.forEach(recipe => {
                    const card = document.createElement('article');
                    card.className = 'recipe-card';

                    const imageLink = document.createElement('a');
                    imageLink.href = `/recipe/${recipe.id}`;

                    const imageUrl = recipe.image ||
                        (Object.hasOwn(images, recipe.title)
                            ? images[recipe.title]
                            : null);

                    if (imageUrl) {
                        const image = document.createElement('img');
                        image.className = 'recipe-image';
                        image.src = imageUrl;
                        image.alt = recipe.title;

                        imageLink.appendChild(image);
                    } else {
                        const placeholder = document.createElement('div');
                        placeholder.className = 'recipe-placeholder';
                        placeholder.textContent = 'Мои рецепты';

                        imageLink.appendChild(placeholder);
                    }

                    const content = document.createElement('div');
                    content.className = 'recipe-content';

                    const category = document.createElement('span');
                    category.className = 'recipe-category';
                    category.textContent = recipe.category;

                    const title = document.createElement('h3');

                    const link = document.createElement('a');
                    link.href = `/recipe/${recipe.id}`;
                    link.textContent = recipe.title;

                    title.appendChild(link);

                    const description = document.createElement('p');
                    description.textContent = recipe.description;

                    const author = document.createElement('span');
                    author.className = 'recipe-author';
                    author.textContent = 'Автор: ' + recipe.author;

                    content.append(
                        category,
                        title,
                        description,
                        author
                    );

                    card.append(imageLink, content);

                    recipeList.appendChild(card);
                });
            } catch (error) {
                if (currentRequest === requestId) {
                    recipeList.textContent =
                        'Не удалось загрузить рецепты';
                }
            }
        });
    });
}

const deleteForms = document.querySelectorAll('[data-confirm-delete]');

deleteForms.forEach(form => {
    form.addEventListener('submit', event => {
        if (!confirm('Удалить этот рецепт?')) {
            event.preventDefault();
        }
    });
});