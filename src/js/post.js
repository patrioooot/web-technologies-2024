const postContainer = document.getElementById("post");
const commentsContainer = document.getElementById("comments");

const params = new URLSearchParams(window.location.search);
const postId = params.get("id");

async function request(url) {
    const response = await fetch(url);

    if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
    }

    return response.json();
}

async function loadPost() {

    if (!postId) {
        postContainer.innerHTML =
            "<p>Не указан идентификатор поста</p>";
        return;
    }

    try {

        const [post, comments] = await Promise.all([
            request(
                `https://jsonplaceholder.typicode.com/posts/${postId}`
            ),
            request(
                `https://jsonplaceholder.typicode.com/posts/${postId}/comments`
            )
        ]);

        renderPost(post);
        renderComments(comments);

    } catch (error) {

        postContainer.innerHTML =
            `<p>Ошибка: ${error.message}</p>`;
    }
}

function renderPost(post) {

    postContainer.innerHTML = `
        <h1>${post.title}</h1>
        <p>${post.body}</p>
    `;
}

function renderComments(comments) {

    commentsContainer.innerHTML = "";

    comments.forEach(comment => {

        const div = document.createElement("div");

        div.innerHTML = `
            <h4>${comment.name}</h4>
            <small>${comment.email}</small>
            <p>${comment.body}</p>
        `;

        commentsContainer.append(div);
    });
}

loadPost();
