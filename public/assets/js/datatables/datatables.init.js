/*
Template Name: Tailwick - Admin & Dashboard Template
Author: Themesdesign
Version: 1.1.0
Website: https://themesdesign.in/
Contact: Themesdesign@gmail.com
File: Main Js File
*/

//basic example (disabled on app pages that manage their own DataTables)
// if (document.querySelector('#basic_tables')) {
//     new DataTable('#basic_tables');
// }

//row Borders example
if (document.querySelector('#rowBorder')) {
    new DataTable('#rowBorder');
}

//Hoverable example
if (document.querySelector('#hoverableTable')) {
    new DataTable('#hoverableTable');
}

//Hoverable example
if (document.querySelector('#borderedTable')) {
    new DataTable('#borderedTable');
}

//Alternative pagination
if (document.querySelector('#alternativePagination')) {
    new DataTable('#alternativePagination', { pagingType: 'full_numbers' });
}

//Hidden columns
if (document.querySelector('#hiddenColumns')) {
    new DataTable('#hiddenColumns', {
        columnDefs: [
            { target: 2, visible: false, searchable: false },
            { target: 3, visible: false }
        ]
    });
}

//add rows
function addNewRow() {
    if (!table) { return; }
    table.row
        .add([
            counter + '.1',
            counter + '.2',
            counter + '.3',
            counter + '.4',
            counter + '.5'
        ])
        .draw(false);

    counter++;
}

let counter = 1;
let table;
if (document.querySelector('#example')) {
    table = new DataTable('#example');
}

var addRowBtn = document.querySelector('#addRow');
if (addRowBtn) {
    addRowBtn.addEventListener('click', addNewRow);
}

// Automatically add a first row of data
if (table) { addNewRow(); }

//Show / hide columns dynamically

let tableDynamically;
if (document.querySelector('#tableDynamically')) {
    tableDynamically = new DataTable('#tableDynamically', { pageLength: 5 });
}

document.querySelectorAll('button.toggle-vis').forEach((el) => {
    el.addEventListener('click', function (e) {
        e.preventDefault();
        if (!tableDynamically) { return; }
        let columnIdx = e.target.getAttribute('data-column');
        let column = tableDynamically.column(columnIdx);
        column.visible(!column.visible());
    });
});

//Row selection and deletion (single row)

let rowSelectionDeletion;
if (document.querySelector('#rowSelectionDeletion')) {
    rowSelectionDeletion = new DataTable('#rowSelectionDeletion');
}

if (rowSelectionDeletion) rowSelectionDeletion.on('click', 'tbody tr', (e) => {
    let classList = e.currentTarget.classList;

    if (classList.contains('selected')) {
        classList.remove('selected');
    }
    else {
        rowSelectionDeletion.rows('.selected').nodes().each((row) => row.classList.remove('selected'));
        classList.add('selected');
    }
});

var deleteBtn = document.querySelector('#deleteButton');
if (deleteBtn && rowSelectionDeletion) {
    deleteBtn.addEventListener('click', function () {
        rowSelectionDeletion.row('.selected').remove().draw(false);
    });
}

//Custom filtering - range search
const minEl = document.querySelector('#min');
const maxEl = document.querySelector('#max');

// Custom range filtering function (guard when inputs are absent)
DataTable.ext.search.push(function (settings, data, dataIndex) {
    let min = minEl ? parseInt(minEl.value, 10) : NaN;
    let max = maxEl ? parseInt(maxEl.value, 10) : NaN;
    let age = parseFloat(data[3]) || 0; // use data for the age column

    if (
        (isNaN(min) && isNaN(max)) ||
        (isNaN(min) && age <= max) ||
        (min <= age && isNaN(max)) ||
        (min <= age && age <= max)
    ) {
        return true;
    }

    return false;
});

let customFiltering;
if (document.querySelector('#customFiltering')) {
    customFiltering = new DataTable('#customFiltering');
}

// Changes to the inputs will trigger a redraw to update the table
if (minEl && customFiltering) {
    minEl.addEventListener('input', function () { customFiltering.draw(); });
}
if (maxEl && customFiltering) {
    maxEl.addEventListener('input', function () { customFiltering.draw(); });
}