// JavaScript source code
let tasks = [];
let currentFilter = 'all';

const form = document.getElementById('task-form');
const titleInput = document.getElementById('task-title');
const dateInput = document.getElementById('task-date');
const filterSelect = document.getElementById('filter-select');
const taskList = document.getElementById('task-list');
const errorMessage = document.getElementById('error-message');
const statsDiv = document.getElementById('stats');

function getTodayString() {
    const today = new Date();
    const y = today.getFullYear();
    const m = String(today.getMonth() + 1).padStart(2, '0');
    const d = String(today.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

function formatDate(dateString) {
    if (!dateString) return '';
    const [year, month, day] = dateString.split('-');
    return `${day}.${month}.${year}`;
}

function loadTasks() {
    const stored = localStorage.getItem('tasks');
    if (stored) {
        try {
            tasks = JSON.parse(stored);
        } catch (e) {
            console.error("Ошибка парсинга JSON из localStorage", e);
            tasks = [];
        }
    }
}

function saveTasks() {
    localStorage.setItem('tasks', JSON.stringify(tasks));
}

function renderTasks() {
    taskList.innerHTML = '';
    const todayStr = getTodayString();

    let filteredTasks = tasks.filter(task => {
        if (currentFilter === 'all') return true;
        return task.status === currentFilter;
    });

    filteredTasks.sort((a, b) => new Date(a.date) - new Date(b.date));

    filteredTasks.forEach(task => {
        const isOverdue = task.date < todayStr && task.status !== 'done';

        const li = document.createElement('li');
        li.className = `task-item ${isOverdue ? 'overdue' : ''}`;

        const infoDiv = document.createElement('div');
        infoDiv.className = 'task-info';

        const titleDiv = document.createElement('div');
        titleDiv.className = 'task-title';
        titleDiv.textContent = task.title;

        const dateDiv = document.createElement('div');
        dateDiv.className = 'task-date';
        dateDiv.textContent = `${formatDate(task.date)}`;

        infoDiv.appendChild(titleDiv);
        infoDiv.appendChild(dateDiv);

        const controlsDiv = document.createElement('div');
        controlsDiv.className = 'task-controls';

        const select = document.createElement('select');
        select.className = 'status-select';
        
        const statuses = [
            { value: 'todo', label: 'В работе' },
            { value: 'done', label: 'Выполнено' },
            { value: 'postponed', label: 'Отложено' }
        ];

        statuses.forEach(s => {
            const option = document.createElement('option');
            option.value = s.value;
            option.textContent = s.label;
            if (task.status === s.value) {
                option.selected = true;
            }
            select.appendChild(option);
        });

        select.addEventListener('change', (e) => {
            changeStatus(task.id, e.target.value);
        });

        const deleteBtn = document.createElement('button');
        deleteBtn.className = 'btn-delete';
        deleteBtn.textContent = 'Удалить';
        deleteBtn.addEventListener('click', () => {
            deleteTask(task.id, task.title);
        });

        controlsDiv.appendChild(select);
        controlsDiv.appendChild(deleteBtn);

        li.appendChild(infoDiv);
        li.appendChild(controlsDiv);
        
        taskList.appendChild(li);
    });

    updateStats();
}
function updateStats() {
    const total = tasks.length;
    const done = tasks.filter(t => t.status === 'done').length;
    const todayStr = getTodayString();
    const overdue = tasks.filter(t => t.date < todayStr && t.status !== 'done').length;

    statsDiv.textContent = `Всего: ${total} | Выполнено: ${done} | Просрочено: ${overdue}`;
}

form.addEventListener('submit', (e) => {
    e.preventDefault();
    errorMessage.textContent = '';

    const title = titleInput.value.trim();
    const date = dateInput.value;

    if (!title) {
        errorMessage.textContent = 'Введите название задачи.';
        return;
    }
    if (title.length > 100) {
        errorMessage.textContent = 'Название не должно превышать 100 символов.';
        return;
    }
    if (!date) {
        errorMessage.textContent = 'Выберите дату.';
        return;
    }

    const newTask = {
        id: Date.now(),
        title: title,
        date: date,
        status: 'todo'
    };

    tasks.push(newTask);
    saveTasks();
    renderTasks();

    form.reset();
});

function changeStatus(id, newStatus) {
    const task = tasks.find(t => t.id === id);
    if (task) {
        task.status = newStatus;
        saveTasks();
        renderTasks();
    }
}

function deleteTask(id, title) {
    if (confirm(`Вы уверены, что хотите удалить задачу "${title}"?`)) {
        tasks = tasks.filter(t => t.id !== id);
        saveTasks();
        renderTasks();
    }
}

filterSelect.addEventListener('change', (e) => {
    currentFilter = e.target.value;
    renderTasks();
});

function init() {
    loadTasks();
    renderTasks();
}
init();