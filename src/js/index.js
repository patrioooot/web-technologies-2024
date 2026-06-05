const postsContainer = document.getElementById("posts");
const statusContainer = document.getElementById("status");

const prevButton = document.getElementById("prev");
const nextButton = document.getElementById("next");
const pageInfo = document.getElementById("page-info");

const PAGE_SIZE = 10;
const TOTAL_POSTS = 100;

let currentPage = 1;

async function request(url) {
    const response = await fetch(url);

    if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
    }

    return response.json();
}

async function loadPage(page) {
    try {
        statusContainer.textContent = "Загрузка...";

        const start = (page - 1) * PAGE_SIZE + 1;
        const end = start + PAGE_SIZE - 1;

        const posts = await request(
            "https://jsonplaceholder.typicode.com/posts"
        );

        const currentPosts = posts.filter(
            post => post.id >= start && post.id <= end
        );

        renderPosts(currentPosts);

        pageInfo.textContent = `${page} / ${TOTAL_POSTS / PAGE_SIZE}`;

        prevButton.disabled = page === 1;
        nextButton.disabled = page === TOTAL_POSTS / PAGE_SIZE;

        statusContainer.textContent = "";

    } catch (error) {
        statusContainer.textContent =
            `Ошибка загрузки: ${error.message}`;
    }
}

async function renderPosts(posts) {
    postsContainer.innerHTML = "";

    for (const post of posts) {

        let commentsCount = 0;

        try {
            const comments = await request(
                `https://jsonplaceholder.typicode.com/posts/${post.id}/comments`
            );

            commentsCount = comments.length;

        } catch (_) {}

        const article = document.createElement("article");

        article.innerHTML = `
            <h3>${post.title}</h3>
            <p>${post.body.substring(0, 80)}...</p>
            <p>Комментарии: ${commentsCount}</p>
            <a href="post.html?id=${post.id}">
                Открыть пост
            </a>
        `;

        postsContainer.append(article);
    }
}

prevButton.addEventListener("click", () => {
    currentPage--;
    loadPage(currentPage);
});

nextButton.addEventListener("click", () => {
    currentPage++;
    loadPage(currentPage);
});

loadPage(currentPage);
