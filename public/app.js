const $ = (selector) => document.querySelector(selector);
let token = localStorage.getItem('token');

async function api(method, path, body) {
    const response = await fetch(`/api${path}`, {
        method,
        headers: {
            ...(token && { Authorization: `Bearer ${token}` }),
            ...(body && { 'Content-Type': 'application/json' }),
        },
        body: body && JSON.stringify(body),
    });
    const data = response.status === 204 ? null : await response.json();

    if (response.ok) {
        return data;
    }

    if (response.status === 401 && token) {
        signOut();
    }

    throw new Error(data.errors ? Object.values(data.errors).join('. ') : data.message);
}

async function run(action) {
    $('#error').hidden = true;

    try {
        await action();
    } catch (error) {
        $('#error').textContent = error.message;
        $('#error').hidden = false;
    }
}

function signOut() {
    token = null;
    localStorage.removeItem('token');
    $('#todos').hidden = true;
    $('#auth').hidden = false;
}

function row(todo) {
    const item = document.createElement('li');
    const box = document.createElement('input');
    const title = document.createElement('span');
    const due = document.createElement('small');
    const remove = document.createElement('button');

    item.classList.toggle('done', todo.done);
    box.type = 'checkbox';
    box.checked = todo.done;
    box.ariaLabel = `Done: ${todo.title}`;
    title.textContent = todo.title;
    due.textContent = todo.dueDate ?? '';
    remove.textContent = 'Delete';
    remove.className = 'secondary';

    box.addEventListener('change', () => run(async () => {
        await api('PATCH', `/todos/${todo.id}`, { done: box.checked });
        await refresh();
    }));
    remove.addEventListener('click', () => run(async () => {
        await api('DELETE', `/todos/${todo.id}`);
        await refresh();
    }));

    item.append(box, title, due, remove);

    return item;
}

async function refresh() {
    const [user, todos] = await Promise.all([api('GET', '/me'), api('GET', '/todos')]);

    $('#who').textContent = user.email;
    $('#list').replaceChildren(...todos.map(row));
    $('#empty').hidden = todos.length > 0;
    $('#auth').hidden = true;
    $('#todos').hidden = false;
}

$('#auth').addEventListener('submit', (event) => {
    event.preventDefault();
    const form = event.target;

    run(async () => {
        const session = await api('POST', `/${event.submitter.value}`, Object.fromEntries(new FormData(form)));
        token = session.token;
        localStorage.setItem('token', token);
        form.reset();
        await refresh();
    });
});

$('#new').addEventListener('submit', (event) => {
    event.preventDefault();
    const form = event.target;
    const { title, due_date } = Object.fromEntries(new FormData(form));

    run(async () => {
        await api('POST', '/todos', { title, ...(due_date && { due_date }) });
        form.reset();
        await refresh();
    });
});

$('#logout').addEventListener('click', () => run(async () => {
    await api('POST', '/logout');
    signOut();
}));

token ? run(refresh) : signOut();
