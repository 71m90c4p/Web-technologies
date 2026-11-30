// JavaScript source code
let allTransactions = [];
let filteredTransactions = [];

let currentSortColumn = 'date';
let isSortAsc = false;

const tableBody = document.getElementById('table-body');
const filterType = document.getElementById('filter-type');
const filterCategory = document.getElementById('filter-category');
const filterDateFrom = document.getElementById('filter-date-from');
const filterDateTo = document.getElementById('filter-date-to');
const resetBtn = document.getElementById('reset-btn');

const sumIncomeEl = document.getElementById('sum-income');
const sumExpenseEl = document.getElementById('sum-expense');
const sumBalanceEl = document.getElementById('sum-balance');
const countOpsEl = document.getElementById('count-ops');

async function loadData() {
    try {
        const response = await fetch('data1.json');
        if (!response.ok) throw new Error('Ошибка загрузки JSON');

        allTransactions = await response.json();

        populateCategories();
        applyFilters();

    } catch (error) {
        console.error(error);
        tableBody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:red;">Ошибка загрузки данных. Убедитесь, что запущен сервер и файл data.json на месте.</td></tr>`;
    }
}

function populateCategories() {
    const categories = [...new Set(allTransactions.map(t => t.category))].sort();

    categories.forEach(cat => {
        const option = document.createElement('option');
        option.value = cat;
        option.textContent = cat;
        filterCategory.appendChild(option);
    });
}

function formatDate(dateString) {
    const [year, month, day] = dateString.split('-');
    return `${day}.${month}.${year}`;
}

function formatMoney(amount) {
    return amount.toLocaleString('ru-RU') + ' ₽';
}

function applyFilters() {
    const typeVal = filterType.value;
    const categoryVal = filterCategory.value;
    const dateFromVal = filterDateFrom.value;
    const dateToVal = filterDateTo.value;

    filteredTransactions = allTransactions.filter(t => {
        if (typeVal !== 'all' && t.type !== typeVal) return false;
        if (categoryVal !== 'all' && t.category !== categoryVal) return false;
        if (dateFromVal && t.date < dateFromVal) return false;
        if (dateToVal && t.date > dateToVal) return false;

        return true;
    });

    sortData();
    renderTable();
    updateSummary();
}

function sortData() {
    filteredTransactions.sort((a, b) => {
        let valA = a[currentSortColumn];
        let valB = b[currentSortColumn];

        if (currentSortColumn === 'date') {
            if (valA < valB) return isSortAsc ? -1 : 1;
            if (valA > valB) return isSortAsc ? 1 : -1;
        } else if (currentSortColumn === 'amount') {
            return isSortAsc ? valA - valB : valB - valA;
        }
        return 0;
    });
}
function renderTable() {
    tableBody.innerHTML = '';

    if (filteredTransactions.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="5" style="text-align:center; padding: 20px;">Нет данных по выбранным фильтрам</td></tr>`;
        return;
    }

    filteredTransactions.forEach(t => {
        const tr = document.createElement('tr');

        const typeText = t.type === 'income' ? 'Доход' : 'Расход';
        const amountClass = t.type === 'income' ? 'income' : 'expense';
        const amountPrefix = t.type === 'income' ? '+' : '−';

        tr.innerHTML = `
            <td>${formatDate(t.date)}</td>
            <td>${typeText}</td>
            <td>${t.category}</td>
            <td>${t.description}</td>
            <td class="amount ${amountClass}">${amountPrefix}${formatMoney(t.amount)}</td>
        `;
        tableBody.appendChild(tr);
    });
}

function updateSummary() {
    let totalIncome = 0;
    let totalExpense = 0;

    filteredTransactions.forEach(t => {
        if (t.type === 'income') {
            totalIncome += t.amount;
        } else {
            totalExpense += t.amount;
        }
    });

    const balance = totalIncome - totalExpense;

    sumIncomeEl.textContent = formatMoney(totalIncome);
    sumExpenseEl.textContent = formatMoney(totalExpense);

    sumBalanceEl.textContent = formatMoney(balance);
    sumBalanceEl.className = balance >= 0 ? 'balance income' : 'balance expense';

    countOpsEl.textContent = filteredTransactions.length;
}

filterType.addEventListener('change', applyFilters);
filterCategory.addEventListener('change', applyFilters);
filterDateFrom.addEventListener('change', applyFilters);
filterDateTo.addEventListener('change', applyFilters);

resetBtn.addEventListener('click', () => {
    filterType.value = 'all';
    filterCategory.value = 'all';
    filterDateFrom.value = '';
    filterDateTo.value = '';
    applyFilters();
});

document.querySelectorAll('th[data-sort]').forEach(th => {
    th.addEventListener('click', () => {
        const col = th.getAttribute('data-sort');

        if (currentSortColumn === col) {
            isSortAsc = !isSortAsc;
        } else {
            currentSortColumn = col;
            isSortAsc = true;
        }
        document.querySelectorAll('.sort-icon').forEach(icon => icon.textContent = '▼');
        th.querySelector('.sort-icon').textContent = isSortAsc ? '▲' : '▼';

        sortData();
        renderTable();
    });
});
loadData();