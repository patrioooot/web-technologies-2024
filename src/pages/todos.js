import Auth from "../services/auth.js";
import location from "../services/location.js";
import loading from "../services/loading.js";
import TodosService from "../services/todos.js";

let todos = [];

const todoList = document.getElementById("todo-list");
const addButton = document.getElementById("todo-submit");
const input = document.getElementById("todo-input");

function createTodoElement(todo) {

    const li = document.createElement("li");

    li.dataset.id = todo.id;

    li.innerHTML = `
        <label>
            <input
                type="checkbox"
                class="todo-checkbox"
                ${todo.completed ? "checked" : ""}
            >
            <span>${todo.description}</span>
        </label>

        <button class="todo-delete">
            Удалить
        </button>
    `;

    return li;
}

function render() {

    todoList.innerHTML = "";

    if (!todos.length) {

        const empty = document.createElement("li");
        empty.textContent = "Список задач пуст";

        todoList.append(empty);

        return;
    }

    todos.forEach(todo => {
        todoList.append(createTodoElement(todo));
    });
}

async function loadTodos() {

    loading.start();

    try {

        todos = await TodosService.getAll();
        render();

    } catch (error) {

        alert("Не удалось загрузить список задач");

    } finally {

        loading.stop();
    }
}

async function addTodo() {

    const description = input.value.trim();

    if (!description) {
        return;
    }

    try {

        const createdTodo =
            await TodosService.create(description);

        todos.push(createdTodo);

        input.value = "";

        render();

    } catch (error) {

        alert("Ошибка создания задачи");
    }
}

async function toggleTodo(id, checkbox) {

    const currentTodo =
        todos.find(todo => String(todo.id) === String(id));

    if (!currentTodo) {
        return;
    }

    const newValue = checkbox.checked;

    try {

        await TodosService.update(
            currentTodo.id,
            newValue
        );

        currentTodo.completed = newValue;

    } catch (error) {

        checkbox.checked = !newValue;

        alert("Не удалось изменить статус");
    }
}

async function deleteTodo(id) {

    try {

        await TodosService.delete(id);

        todos = todos.filter(
            todo => String(todo.id) !== String(id)
        );

        render();

    } catch (error) {

        alert("Не удалось удалить задачу");
    }
}

const init = async () => {

    const { ok } = await Auth.me();

    if (!ok) {
        return location.login();
    }

    await loadTodos();

    addButton.addEventListener("click", addTodo);

    todoList.addEventListener("change", async event => {

        if (
            !event.target.classList.contains(
                "todo-checkbox"
            )
        ) {
            return;
        }

        const id =
            event.target.closest("li").dataset.id;
        await toggleTodo(id, event.target);
    });

    todoList.addEventListener("click", async event => {

        if (
            !event.target.classList.contains(
                "todo-delete"
            )
        ) {
            return;
        }

        const id =
            event.target.closest("li").dataset.id;

        await deleteTodo(id);
    });
};

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        init
    );
} else {
    init();
}
