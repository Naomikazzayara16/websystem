//DATATABLE
function loadDataTable({ tableId = '#basic_tables', ajaxUrl, filters = [], columns = [], guid, isFilter = false, searchID = null, overFlow=false }) {

    //LIST FILTER
    if (isFilter) {
        if (filters.length > 0) {
            let listFilter = [];

            filters.forEach(id => {
                if ($(`#${id}_filter`).val()) {
                    listFilter.push($(`#${id}_filter option:selected`).text());
                }
            })

            if (listFilter.length > 0) {
                $("#listFilterBtnWrapper").html(`
                            <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center ml-2 p-2 border border-purple-200 dark:border-purple-500/20 rounded-md">
                            </div>
                        `);

                listFilter.forEach(function (item) {
                    $("#listFilterContainer").append(`
                                <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">
                                    ${item}
                                </span>
                            `);
                });
                $('#listFilterBtnWrapper').addClass('mb-2');
            } else {
                $("#listFilterBtnWrapper").html('');
                $('#listFilterBtnWrapper').removeClass('mb-2');
            }
        }
    }
    //END

    $(tableId).DataTable({
        destroy: true,
        processing: true,
        serverSide: false,
        paging: true,
        order: [],
        autoWidth: false,
        ajax: {
            url: ajaxUrl,
            type: 'GET',
            data: function (d) {
                const filterData = {};
                filters.forEach(id => {
                    filterData[id] = isFilter ? $(`#${id}_filter`).val() : null;
                });
                return Object.assign({}, d, filterData, {
                    search: searchID != null ? $(`#${searchID}`).val() : $('#customSearch').val(),
                    guid: guid,
                    draw: d.draw,
                    start: d.start,
                    length: d.length,
                });
            },
            dataSrc: function (json) {
                console.log(json.data);
                return json.data;
            }
        },
        columns: columns,
        drawCallback: function () {
            lucide.createIcons();
        },
        dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start" <"#filterBtnWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper">>>t<"flex justify-between items-center"ip>>',
        initComplete: function () {
            $(`${tableId} thead th`).removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');

            if(overFlow){
                let wrapper = $('<div id="warpper-scrollbar" class="overflow-x-auto"></div>');
                $('.table-data').wrap(wrapper);
            }
        },
        displayLength: 10,
        lengthChange: false
    });
}

function loadDataTableWithButton({ tableId = '#basic_tables', ajaxUrl, filters = [], columns = [], guid, isFilter = false, button = []}) {
    //LIST FILTER
    let listFilter = [];

    if (isFilter) {
        if (filters.length > 0) {
            filters.forEach(id => {
                if ($(`#${id}_filter`).val()) {
                    listFilter.push($(`#${id}_filter option:selected`).text());
                }
            });
        }
    }
    //END

     $(tableId).DataTable({
        destroy: true,
        processing: true,
        serverSide: true,
        paging: true,
        order: [],
        autoWidth: false,
        ajax: {
            url: ajaxUrl,
            type: 'GET',
            data: function (d) {
                const filterData = {};
                filters.forEach(id => {
                    filterData[id] = isFilter ? $(`#${id}_filter`).val() : null;
                });
                return Object.assign({}, d, filterData, {
                    search: d.search.value,
                    id: guid,
                    draw: d.draw,
                    start: d.start,
                    length: d.length,
                });
            },
            dataSrc: function (json) {
                return json.data;
            }
        },
        columns: columns,
        drawCallback: function () {
            lucide.createIcons();
        },
        dom: '<<"flex flex-col md:flex-row justify-between"l<"flex justify-start"f <"#filterButtonWrapper"> <"#listFilterBtnWrapper">><"flex justify-end" <"#excelWrapper"> B>>t<"flex justify-between items-center"ip>>',
        buttons:button,
        initComplete: function () {
            $(tableId + 'thead th').removeClass('p-3 px-3 py-4 text-slate-900').addClass('px-3 py-2.5 text-slate-500');
            $('.dataTables_filter label').contents().filter(function () {
                return this.nodeType === 3;
            }).remove();
            $('.dataTables_filter input')
                .wrap('<div class="relative xl:w-3/6"></div>')
                .attr('placeholder', 'Search')
                .addClass('pl-12 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500')
                .before(`
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="size-5 text-slate-500 dark:text-zink-200">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.3-4.3"></path>
                                    </svg>
                                </div>
                            `);

            if(isFilter){
                $('#filterButtonWrapper').html('<button id="filterBtnWrapper" class="btn-filter ml-3 transition-all duration-200 ease-linear btn bg-white text-slate-500 border-slate-200 hover:text-slate-6 hover:bg-slate-300 hover:border-slate-300"><i class="align-bottom ri-filter-line me-1"></i> <span class="d-none d-sm-inline-block">Filter</span></button>');

                $('#filterBtnWrapper').on('click', function () {
                    openModalFilter();
                });

                if (listFilter.length > 0) {
                    $("#listFilterBtnWrapper").html(`
                                <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center ml-3 p-2 border border-purple-200 bg-white rounded-md">
                                </div>
                            `);

                    listFilter.forEach(function (item) {
                        $("#listFilterContainer").append(`
                                    <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-purple-100 border-purple-200 text-purple-500 dark:bg-purple-500/20 dark:border-purple-500/20">
                                        ${item}
                                    </span>
                                `);
                    });
                    $('#listFilterBtnWrapper').addClass('mb-2');
                } else {
                    $("#listFilterBtnWrapper").html('');
                    $('#listFilterBtnWrapper').removeClass('mb-2');
                }
            }

            $('#excelWrapper').addClass('relative dropdown')
            $(".btn-excel").appendTo("#excelWrapper");
        },
        displayLength: 10,
        lengthChange: false
    });

    $('.dataTables_filter input').css({
        'display': 'flex',
        'align-items': 'center',
        'margin-left': '0rem',
        'margin-right': '0rem',
        'margin-bottom': '1rem',
        'padding-left': '2.5rem',
        'padding-right': '2.5rem',
    });

}

//CHOICES
function initialChoices(id, removeButton, route, placeholder, selectedData, atribut) {
    $(`#${id}`).empty();

    $.ajax({
        url: route,
        method: 'GET',
        success: function (response) {
            if (removeButton) {
                $(`#${id}`).append(new Option('- No Selected -', '', false, false));
            }
            response.data.forEach(function (item) {
                if (atribut[0] == 'client_name') {
                    const option = new Option(item[atribut[0]] + ' (' + item.company.company_name + ')', item[atribut[1]], false, false);
                    $(`#${id}`).append(option);
                }
                else {
                    const option = new Option(item[atribut[0]], item[atribut[1]], false, false);
                    $(`#${id}`).append(option);
                }
            });

            // Inisialisasi ulang Choices
            const $element = $(document.getElementById(id));
            const choicesInstance = $element.data('choices');
            if (choicesInstance) {
                choicesInstance.destroy();

                $(`#${id}`).removeData('choices');
            }

            const newChoicesInstance = new Choices($(`#${id}`)[0], {
                searchEnabled: true,
                placeholderValue: placeholder,
                removeItemButton: removeButton,
                shouldSort: false
            });
            $(`#${id}`).data('choices', newChoicesInstance);

            if (selectedData) {
                const choicesInstance = $(`#${id}`).data('choices');
                if (choicesInstance) {
                    choicesInstance.setChoiceByValue(selectedData.toString());
                }
            }
        },
        error: function (xhr) {
            alert('Failed to fetch data. Please try again.');
        }
    });
}

function renderChoices(id, placeholder, removeButton, selectedData) {
    const elementData = document.getElementById(id);
    const $element = $(elementData);

    const choicesInstance = $element.data('choices');

    if (choicesInstance) {
        choicesInstance.destroy();

        $(`#${id}`).removeData('choices');
    }

    const newChoicesInstance = new Choices(elementData, {
        searchEnabled: true,
        placeholderValue: placeholder,
        removeItemButton: removeButton,
        shouldSort: false
    });
    $element.data('choices', newChoicesInstance);
    if (selectedData) {
        const choicesInstance = $(`#${id}`).data('choices');
        if (choicesInstance) {
            choicesInstance.setChoiceByValue(selectedData.toString());
        }
    }
    else {
        const choicesInstance = $(`#${id}`).data('choices');
        if (choicesInstance) {
            const selectedItems = choicesInstance.getValue(true);

            if (selectedItems && selectedItems.length > 0) {
                choicesInstance.removeActiveItems();
                elementData.value = '';
                $element.trigger('change');
            }
        }
    }
}

//FOR DRAWER AND MODAL
function toggleElementState(elementId, show, delay) {
    const bodyElement = document.body;

    if (document.getElementById("backDropDiv")) {
        var backDropOverlay = document.getElementById("backDropDiv");
    } else {
        var backDropOverlay = document.createElement('div');
        backDropOverlay.className = 'fixed inset-0 bg-slate-900/40 dark:bg-zink-800/70 z-[1003] backdrop-overlay hidden';
        backDropOverlay.id = 'backDropDiv';
    }
    const element = document.getElementById(elementId);
    if (element) {
        if (!show) {
            element.classList.add('show');
            backDropOverlay.classList.add('hidden');
            setTimeout(() => {
                element.classList.add("hidden");
            }, 350);
        } else {
            element.classList.remove("hidden");
            setTimeout(() => {
                element.classList.remove('show');
                backDropOverlay.classList.remove('hidden');
            }, delay);
        }
        bodyElement.classList.toggle('overflow-hidden', show);
        if (show) {
            openDrawerId = elementId;
            openModalId = elementId;
        } else {
            openDrawerId = null;
            openModalId = null;
        }
    }

    backDropOverlay?.addEventListener('click', function () {
        if (openDrawerId) {
            toggleElementState(openDrawerId, false, 0);
        }
        if (openModalId) {
            toggleElementState(openModalId, false, 200);
        }
    });
}

//FUNCTION TOASTIFY
function showToast(type, message) {

    Toastify({
        text: message,
        duration: 4000,
        gravity: "bottom",
        position: "right",
        close: true,
        escapeMarkup: false,
        style: {
            background: type === 'success' ? "green" : "red",
            width: "300px",
            maxWidth: "90%",
            borderRadius: "8px",
            padding: "10px",
            fontSize: "14px",
            display: "flex",
            alignItems: "center",
            justifyContent: "space-between",
        }
    }).showToast();
}

function hideShowCard(header, type) {

    $('#header').removeClass('hidden');
    $('#header').text(header);
    $('#div-back').removeClass('hidden');

    if (type == "add") {
        if (!$('#div-dashboard').hasClass('hidden')) {
            $('#div-dashboard').addClass('hidden');
        }

        if (!$('#div-edit').hasClass('hidden')) {
            $('#div-edit').addClass('hidden');
        }

        if (!$('#div-view').hasClass('hidden')) {
            $('#div-view').addClass('hidden');
        }

        $('#div-add').removeClass('hidden');
    }
    else if (type == "edit") {
        if (!$('#div-dashboard').hasClass('hidden')) {
            $('#div-dashboard').addClass('hidden');
        }

        if (!$('#div-add').hasClass('hidden')) {
            $('#div-add').addClass('hidden');
        }

        if (!$('#div-view').hasClass('hidden')) {
            $('#div-view').addClass('hidden');
        }

        $('#div-edit').removeClass('hidden');
    }
    else if (type == "view") {
        if (!$('#div-dashboard').hasClass('hidden')) {
            $('#div-dashboard').addClass('hidden');
        }

        if (!$('#div-add').hasClass('hidden')) {
            $('#div-add').addClass('hidden');
        }

        if (!$('#div-edit').hasClass('hidden')) {
            $('#div-edit').addClass('hidden');
        }

        $('#div-view').removeClass('hidden');
    }

    $('.dropdown-menu-action').addClass('hidden');
}

//PIE CHART
function pieChart(id, seriesData, labels, heightChart, widthChart, satuan, colors = null) {
    var options = {
        series: seriesData,
        labels: labels,
        chart: {
            height: heightChart,
            type: 'pie',
            offsetY: -10,
            width: widthChart
        },
        plotOptions: {
            pie: {
                customScale: 1,
                expandOnClick: false
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function (val, opts) {
                const value = opts.w.config.series[opts.seriesIndex];
                return `${value}`;
            },
            style: {
                fontSize: '10px',
                fontWeight: 'bold',
            }
        },
        colors: colors ?? getColor(seriesData.length),
        fill: {
            opacity: 1
        },
        states: {
            hover: {
                filter: {
                    type: 'none'
                }
            }
        },
        tooltip: {
            theme: "custom",
            fillSeriesColor: false,
            custom: function ({
                seriesIndex,
                w
            }) {
                return `
                            <div style="
                                background: #f1f5f9; 
                                color: #64748b; 
                                padding: 5px 10px; 
                                border-radius: 5px; 
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                            ">
                                ${w.globals.labels[seriesIndex]}: ${w.globals.series[seriesIndex]} ${satuan ? satuan : ''}
                            </div>
                        `;
            }
        },
        legend: {
            show: false
        },
    };

    var chart = new ApexCharts(document.querySelector(`#${id}`), options);

    chart.render().then(() => {
        const legendContainer = document.querySelector(`#${id}Legend`);
        const chartColors = Array.isArray(colors) && colors.length === seriesData.length ? colors : getColor(seriesData.length);;
        legendContainer.innerHTML = labels.map((label, i) => `
        <div class="flex items-center text-sm">
            <div style="
            width: 10px;
            height: 10px;
            background: ${chartColors[i]};
            border-radius: 9999px; /* BULAT */
            margin-right: 8px;
            "></div>
            <span>${label}</span>
        </div>
        `).join('');
    });
}

function barChart(id, seriesData, labelData, heightChart, statusColors) {
    var options = {
        series: [{
            data: seriesData
        }],
        chart: {
            type: 'bar',
            height: heightChart
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: true,
                distributed: true
            }
        },
        colors: statusColors,
        dataLabels: {
            enabled: false
        },
        xaxis: {
            categories: labelData,
            tickAmount: Math.max(...seriesData.map(v => Math.round(v))),
            labels: {
                formatter: function (val) {
                    return parseInt(val);
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector(`#${id}`), options);
    chart.render();
}

function treeMapChart(id, seriesData, heightChart, titleText = '', colors = []) {
    var options = {
        series: seriesData,
        legend: { show: false },
        chart: {
            height: heightChart,
            type: 'treemap'
        },
        title: {
            text: titleText || 'Treemap Chart',
            align: 'left'
        },
        colors: colors.length ? colors : getColor(seriesData.length)
    };

    var chart = new ApexCharts(document.querySelector(`#${id}`), options);
    chart.render();
}

function rotatedLabelBarChart(id, seriesName, seriesData, labelData, heightChart = 250, barColor = '#FF4560') {
    var options = {
        series: [{
            name: seriesName,
            data: seriesData
        }],
        chart: {
            height: heightChart,
            type: 'bar',
             toolbar: {
                show: false
            }
        },
        colors: [barColor],
        plotOptions: {
            bar: {
                borderRadius: 10,
                columnWidth: '50%',
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            width: 2
        },
        xaxis: {
            labels: {
                rotate: -45,
            },
            categories: labelData,
            tickPlacement: 'on'
        },
        yaxis: {
            title: {
                text: seriesName,
            },
            tickAmount: Math.max(...seriesData.map(v => Math.round(v))),
            labels: {
                formatter: function(val) { return val; }
            },
            forceNiceScale: true,
            min: 0
        },
       tooltip: {
            enabled: true,
            shared: false,
            y: {
                formatter: function (val) {
                    return val; 
                },
                style: {
                    textAlign: 'center' // ini membuat teks rata tengah
                }
            },
            style: {
                textAlign: 'center' // ini membuat teks rata tengah
            }
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'light',
                type: "horizontal",
                shadeIntensity: 0.25,
                gradientToColors: undefined,
                inverseColors: true,
                opacityFrom: 0.85,
                opacityTo: 0.85,
                stops: [50, 0, 100]
            },
        },
        legend: {
            show: false
        },
    };

    var chart = new ApexCharts(document.querySelector(`#${id}`), options);
    chart.render();
}


//FORMAT RUPIAH
function inputDecimal(id) {
    const priceInput = document.getElementById(id);

    priceInput.addEventListener('input', function (e) {
        let value = this.value;

        value = value.replace(/[^0-9]/g, '');

        let parts = value.split(',');

        let integer = parts[0];
        let decimal = parts[1] || '';

        integer = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        this.value = decimal ? `${integer},${decimal}` : integer;
    });

    priceInput.addEventListener('blur', function () {
        if (this.value && !this.value.includes(',')) {
            this.value += ',00';
        }
    });
}

//RENDER IMAGE
$(document).on('change', '[data-change-image]', function (event) {
    const type = $(this).data('change-image');
    let className = '.user-profile-image';

    if (type == 'edit') {
        className = '.user-profile-image-edit';
        $(className).removeClass('hidden');
        $('.div-inisial-edit').addClass('hidden');
    }

    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.querySelector(className).src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

//DROPDOWN BUTTON MENU ACTION
$(document).on('click', '.dropdown-toggle-action', function (e) {
    e.preventDefault();
    const menu = $(this).siblings('.dropdown-menu-action');

    $('.dropdown-menu-action').not(menu).addClass('hidden');

    menu.toggleClass('hidden');
});

$(document).on('click', function (e) {
    if (!$(e.target).closest('.dropdown').length) {
        $('.dropdown-menu-action').addClass('hidden');
    }
});

//ACTION BUTTON FILTER
$(document).on('click', '#filterBtnWrapper', function (e) {
    e.preventDefault();

    openModalFilter();
});

//ACTION TEXT INPUT PENCARIAN
$(document).on('change', '#customSearch', function (e) {
    e.preventDefault();

    initialDataTable(true);
});

//ACTION BUTTON IN DATATABLE
function actionButtonDatatableClick(id, className, type, route) {
    $(`#${id}`).on("click", `.${className}`, function (e) {
        e.preventDefault();
        const guid = $(this).data('guid');

        if (type == "edit") {
            editData(guid);
        }
        else if (type == "view") {
            viewData(guid);
        }
        else if (type == "delete") {
            swal(route, guid);
        }

        $('.dropdown-menu-action').addClass('hidden');
    });
}

//ACTION BUTTON
$(document).on('click', '[data-action-class]', function (e) {
    e.preventDefault();
    const type = $(this).data('action-class');

    if (type === 'add') {
        openDrawerAdd();
    } else if (type === 'cancel') {
        $('#tab-menu').addClass('hidden');
        $('#header').removeClass('hidden');
        $('#header').text('Analytics');

        $('#div-back').addClass('hidden');

        if (!$('#div-add').hasClass('hidden')) {
            $('#div-add').addClass('hidden');
        }

        if (!$('#div-edit').hasClass('hidden')) {
            $('#div-edit').addClass('hidden');
        }

        if (!$('#div-view').hasClass('hidden')) {
            $('#div-view').addClass('hidden');
        }

        $('#div-dashboard').removeClass('hidden');
    }
});

$(document).on('click', '[data-cancel-tab-class]', function (e) {
    e.preventDefault();
    const type = $(this).data('cancel-tab-class');
    $(`#tabel-${type}`).removeClass('hidden');
    $(`#edit-${type}`).addClass('hidden');
    $(`#add-${type}`).addClass('hidden');
    $(`#view-${type}`).addClass('hidden');
    $(`#main-${type}`).removeClass('hidden');
    $(`#btn-add-${type}`).removeClass('hidden');
});

//ACTION FORM FOR DISABLED BUTTON
$(document).on('submit', '[data-action-form-class]', function (e) {
    e.preventDefault();

    const type = $(this).data('action-form-class');

    if (type == 'add') {
        document.getElementById('loadingAdd').classList.remove('hidden');
        $('#buttonAdd').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');
    }
    else if (type == 'edit') {
        document.getElementById('loadingUpdate').classList.remove('hidden');
        $('#buttonEdit').prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');
    }

    setTimeout(function () {
        e.target.submit();
    }, 500);
});

//SWAL
function swal(route, guid) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, cancel!',
        customClass: {
            confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
            cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20',
        },
        buttonsStyling: false,
        showCloseButton: true,
        willClose: () => { }
    }).then(function (result) {
        if (result.value) {
            Swal.fire({
                title: "Deleting...",
                text: "Please wait while we delete the data.",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            fetch(route + '/' + guid, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => {
                    console.log(response.json());
                })
                .then(data => {
                    window.location.href = route;
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error!',
                        text: 'There was a problem deleting your file.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                        },
                    });
                });
        }
    });
}

function swalV2(routeDelete, redirectRoute) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, cancel!',
        customClass: {
            confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20 ltr:mr-1 rtl:ml-1',
            cancelButton: 'text-white bg-red-500 border-red-500 btn hover:text-white hover:bg-red-600 hover:border-red-600 focus:text-white focus:bg-red-600 focus:border-red-600 focus:ring focus:ring-red-100 active:text-white active:bg-red-600 active:border-red-600 active:ring active:ring-red-100 dark:ring-custom-400/20',
        },
        buttonsStyling: false,
        showCloseButton: true,
        willClose: () => { }
    }).then(function (result) {
        if (result.value) {
            Swal.fire({
                title: "Deleting...",
                text: "Please wait while we delete the data.",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            fetch(routeDelete, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => {
                    console.log(response.json());
                })
                .then(data => {
                    Swal.close();
                    window.location.href = redirectRoute;
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error!',
                        text: 'There was a problem deleting your file.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20',
                        },
                    });
                });
        }
    });
}

//INISIAL NAME
function inisial(name) {
    let fullName = name.trim().split(/\s+/);
    var inisial = "";

    for (i = 0; i < Math.min(2, fullName.length); i++) {
        inisial += fullName[i][0].toUpperCase();
    }

    return inisial;
}

//GENERATE RANDOM COLOR
function getColor(count) {
    const colors = [];
    const hueStep = 360 / count;

    for (let i = 0; i < count; i++) {
        const hue = Math.round(i * hueStep);
        colors.push(`hsl(${hue}, 65%, 60%)`);
    }

    return colors;
}


//GENERATE RANDOM LIGHT COLOR
function generateLightColor(count, saturation = 90, lightness = 96) {
    const colors = [];
    if (count <= 0) return colors;

    // We calculate the step between each hue in the 360-degree color wheel.
    const hueStep = 360 / count;

    for (let i = 0; i < count; i++) {
        const hue = Math.round(i * hueStep);
        colors.push(`hsl(${hue}, ${saturation}%, ${lightness}%)`);
    }

    return colors;
}