//DATATABLE
function loadDataTable({ tableId = '#basic_tables', isData = false, dataSource = null, ajaxUrl, filters = [], sorts = [], isSort = false, columns = [], guid, isFilter = false, searchID = null, overFlow=false }) {

    //LIST FILTER
    if (isFilter) {
        if (filters.length > 0) {
            let listFilter = [];

            filters.forEach(id => {
                const val = $(`#${id}_filter`).val();

                if ($(`#${id}_filter`).val() && !Array.isArray(val)) {
                    listFilter.push($(`#${id}_filter option:selected`).text());
                }
            });

            if (listFilter.length > 0) {
                $("#listFilterBtnWrapper").html(`
                            <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center ">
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
        data: isData ? dataSource : null,
        ajax: !isData  ? {
            url: ajaxUrl,
            type: 'GET',
            data: function (d) {
                const filterData = {};
                const sortData = {};

                filters.forEach(id => {
                    filterData[id] = isFilter ? $(`#${id}_filter`).val() : null;
                });

                sorts.forEach(id => {
                    sortData[id] = isSort ? $(`#${id}_sort`).val() : null;
                });

                return Object.assign({}, d, filterData, sortData, {
                    search: searchID != null ? $(`#${searchID}`).val() : $('#customSearch').val(),
                    guid: guid,
                    draw: d.draw,
                    start: d.start,
                    length: d.length,
                });
            },
            dataSrc: function (json) {
                let rows = json.data || [];
                // Custom sort for Inventory Data Filter by Status table
                if (tableId === '#inventory_status_table') {
                    const priorityMap = {
                        'active': 0,
                        'maintenance': 1,
                        'maintanance': 1, // fallback for typo in source
                        'damage': 2,
                        'damaged': 2,
                        'deleted': 3
                    };
                    const getPriority = (row) => {
                        const label = (row && row.status && row.status.value1 ? String(row.status.value1) : '').toLowerCase();
                        return priorityMap.hasOwnProperty(label) ? priorityMap[label] : 999;
                    };
                    rows = rows.slice().sort((a, b) => {
                        const pa = getPriority(a);
                        const pb = getPriority(b);
                        if (pa !== pb) return pa - pb;
                        // Secondary sort by name to keep consistency within same status
                        const na = (a && a.inventories_name ? a.inventories_name : '').toString().toLowerCase();
                        const nb = (b && b.inventories_name ? b.inventories_name : '').toString().toLowerCase();
                        return na.localeCompare(nb);
                    });
                    
                    // Update DT_RowIndex to be sequential after sorting
                    rows.forEach((row, index) => {
                        row.DT_RowIndex = index + 1;
                    });
                }
                return rows;
            }
        } : null,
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

function loadDataTableWithButton({ tableId = '#basic_tables', ajaxUrl, filters = [], columns = [], guid = null, isFilter = false, button = []}) {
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
                                <div id="listFilterContainer" class="max-h-[350px] flex flex-wrap gap-2 items-center ml-3">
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
             if (Array.isArray(selectedData)) {
                selectedData.forEach(val => choicesInstance.setChoiceByValue(val));
            } else {
                choicesInstance.setChoiceByValue(selectedData.toString());
            }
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

// Export to window scope
window.hideShowCard = hideShowCard;

//PIE CHART
function pieChart(id, seriesData, labels, heightChart, widthChart, denomination, colors = null) {
    let validatedColors = null;

    if(colors != null){
        const generated = generateLightColor(colors.length);

        validatedColors = colors.map((color, index) => {
            return color || generated[index];
        });

        validatedColors = colors;
    }
    else
    {
        validatedColors = replaceWhiteColor(generateLightColor(seriesData.length));
    }
    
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
            enabled: false, // Remove default number display, show only on hover
            formatter: function (val, opts) {
                const value = opts.w.config.series[opts.seriesIndex];
                return `${value}`;
            },
            style: {
                fontSize: '10px',
                fontWeight: 'bold',
            }
        },
        colors: validatedColors,
        fill: {
            type: 'solid',
            opacity: 1,
            gradient: {
                shade: 'light',
                shadeIntensity: 0,
                inverseColors: false,
                opacityFrom: 1,
                opacityTo: 1,
                stops: [0, 100]
            }
        },
        states: {
             normal: {
                filter: {
                    type: 'none', // hilangkan efek normal shading
                }
            },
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
                                ${w.globals.labels[seriesIndex]}: ${w.globals.series[seriesIndex]} ${denomination ? denomination : ''}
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
        legendContainer.innerHTML = labels.map((label, i) => `
        <div class="flex items-center text-sm">
            <div style="
            width: 10px;
            height: 10px;
            background: ${validatedColors[i]};
            border-radius: 9999px; /* BULAT */
            margin-right: 8px;
            "></div>
            <span>${label}</span>
        </div>
        `).join('');
    });
}

function barChart(id, seriesData, labelData, heightChart, colors) {
    
    let validatedColors = null;

    if(colors != null){
        const generated = generateLightColor(colors.length);

        validatedColors = colors.map((color, index) => {
            return color || generated[index];
        });
    }
    else
    {
        validatedColors = replaceWhiteColor(generateLightColor(seriesData.length));
    }
    
    validatedColors = replaceWhiteColor(validatedColors);
    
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
        colors: validatedColors,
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

// DONUT CHART FUNCTION
function donutChart(id, seriesData, labelData, heightChart, statusColors, denomination = '') {
    const colors = replaceWhiteColor(statusColors || getColor(seriesData.length));
    
    var options = {
        series: seriesData,
        labels: labelData,
        chart: {
            height: heightChart,
            type: 'donut',
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '75%'
                }
            }
        },
        dataLabels: {
            enabled: false
        },
        fill: {
            type: 'gradient',
        },
        colors: colors,
        legend: {
            formatter: function (val, opts) {
                return val;
            },
            position: 'bottom'
        },
        tooltip: {
            theme: 'dark',
            y: {
                formatter: function (val) {
                    return val + ' ' + denomination;
                }
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }]
    };

    const chartElement = document.querySelector(`#${id}`);
    if (!chartElement) {
        return null;
    }

    if (chartElement._chart) {
        chartElement._chart.destroy();
        chartElement._chart = null;
    }

    var chart = new ApexCharts(chartElement, options);
    chart.render();

    chartElement._chart = chart;
}

// VERTICAL BAR CHART FUNCTION
function verticalBarChart(id, seriesData, labelData, heightChart, statusColors) {
    const colors = replaceWhiteColor(statusColors || getColor(seriesData.length));
    
    var options = {
        series: [{
            name: 'Tasks Assigned',
            data: seriesData
        }],
        chart: {
            type: 'bar',
            height: heightChart,
            toolbar: {
                show: false
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: false,
                columnWidth: '60%',
            }
        },
        dataLabels: {
            enabled: false
        },
        colors: colors,
        xaxis: {
            categories: labelData,
            labels: {
                style: {
                    fontSize: '12px'
                },
                rotate: -45
            }
        },
        yaxis: {
            title: {
                text: 'Number of Tasks'
            }
        },
        grid: {
            show: true,
            borderColor: '#e2e8f0',
            strokeDashArray: 0,
            position: 'back',
            xaxis: {
                lines: {
                    show: false
                }
            },
            yaxis: {
                lines: {
                    show: true
                }
            }
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " tasks"
                }
            }
        }
    };

    const chartElement = document.querySelector(`#${id}`);
    if (!chartElement) {
        return null;
    }

    if (chartElement._chart) {
        chartElement._chart.destroy();
        chartElement._chart = null;
    }

    var chart = new ApexCharts(chartElement, options);
    chart.render();

    chartElement._chart = chart;
}

// TREEMAP CHART FUNCTION
function treemapChart(id, seriesData, labelData, heightChart, statusColors, denomination = '') {
    const colors = replaceWhiteColor(statusColors || generateLightColor(seriesData.length));
    
    let formattedData = [];
    if (Array.isArray(seriesData) && Array.isArray(labelData)) {
        formattedData = seriesData.map((value, index) => ({
            x: labelData[index] || `Item ${index + 1}`,
            y: value
        }));
    } else if (Array.isArray(seriesData)) {
        formattedData = seriesData;
    }
    
    formattedData.sort((a, b) => b.y - a.y);
    
    var options = {
        series: [{
            data: formattedData
        }],
        legend: {
            show: false
        },
        chart: {
            height: heightChart,
            type: 'treemap',
            toolbar: {
                show: false,
            }
        },
        grid: {
            show: false,
            padding: {
                top: -15,
                bottom: 0,
                right: -20
            },
        },
        colors: colors,
        dataLabels: {
            enabled: true,
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#fff']
            }
        },
        plotOptions: {
            treemap: {
                enableShades: true,
                shadeIntensity: 0.5,
                distributed: true,
                reverseNegativeShade: true,
                colorScale: {
                    ranges: []
                }
            }
        },
    };

    const chartElement = document.querySelector(`#${id}`);
    if (!chartElement) {
        return null;
    }

    if (chartElement._chart) {
        chartElement._chart.destroy();
        chartElement._chart = null;
    }
    
    var chart = new ApexCharts(chartElement, options);
    chart.render().then(() => {
    }).catch((error) => {
    });
    
    chartElement._chart = chart;
    
    return chart;
}

// DOUBLE LINE CHART FUNCTION
function doubleLineChart(id, seriesData1, seriesData2, labelData, heightChart, statusColors, series1Name = 'Series 1', series2Name = 'Series 2') {
    const colors = replaceWhiteColor(statusColors || getColor(2));
    
    var options = {
        series: [{
            name: series1Name,
            data: seriesData1
        }, {
            name: series2Name,
            data: seriesData2
        }],
        chart: {
            height: heightChart,
            type: 'line',
            dropShadow: {
                enabled: true,
                color: '#000',
                top: 18,
                left: 7,
                blur: 10,
                opacity: 0.2
            },
            toolbar: {
                show: false
            }
        },
        colors: colors,
        dataLabels: {
            enabled: true,
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        grid: {
            xaxis: {
                lines: {
                    show: false
                }
            },
            yaxis: {
                lines: {
                    show: false
                }
            },
            padding: {
                top: -25,
            }
        },
        xaxis: {
            categories: labelData,
            title: {
                text: 'Month'
            }
        },
        yaxis: {
            title: {
                text: 'Count'
            }
        },
        legend: {
            position: 'bottom'
        },
    };

    const chartElement = document.querySelector(`#${id}`);
    if (!chartElement) {
        return null;
    }

    if (chartElement._chart) {
        chartElement._chart.destroy();
        chartElement._chart = null;
    }

    var chart = new ApexCharts(chartElement, options);
    chart.render().then(() => {
    }).catch((error) => {
    });
    
    chartElement._chart = chart;
    
    return chart;
}

// STACKED BAR CHART FUNCTION
function stackedBarChart(id, seriesData, categoryData, heightChart, statusColors, isHorizontal = true, xAxisTitle = null, yAxisTitle = null) {
    // const colors = replaceWhiteColor(statusColors || getColor(seriesData.length));

    let validatedColors = null;

    if(statusColors != null){
        const generated = generateLightColor(statusColors.length);

        validatedColors = statusColors.map((color, index) => {
            return color || generated[index];
        });
    } else {
        validatedColors = replaceWhiteColor(generateLightColor(seriesData.length));
    }
    
    let hoverColors = validatedColors.map(c => validateHoverColor(c));
    
    const defaultXTitle = isHorizontal ? 'Number of Tasks' : 'Categories';
    const defaultYTitle = isHorizontal ? 'Categories' : 'Number of Tasks';
    
    var options = {
        series: seriesData,
        chart: {
            type: 'bar',
            height: heightChart,
            stacked: true,
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        colors: validatedColors,
        plotOptions: {
            bar: {
                horizontal: isHorizontal,
                columnWidth: isHorizontal ? '55%' : '60%',
                endingShape: 'rounded',
                borderRadius: 4
            },
        },
        states: {
            hover: {
                filter: {
                    type: 'none' // matikan efek hover
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return val > 0 ? val : '';
            },
            style: {
                fontSize: '11px',
                fontWeight: 'normal',
                colors: ['#64748b']
            }
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: categoryData,
            labels: {
                style: {
                    colors: '#64748b',
                    fontSize: '12px'
                },
                rotate: isHorizontal ? 0 : -45
            },
            title: {
                text: xAxisTitle || defaultXTitle,
                style: {
                    color: '#64748b',
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            title: {
                text: yAxisTitle || defaultYTitle,
                style: {
                    color: '#64748b',
                    fontSize: '12px'
                }
            },
            labels: {
                style: {
                    colors: '#64748b',
                    fontSize: '12px'
                }
            }
        },
        fill: {
            opacity: 1
        },
        grid: {
            show: true,
            borderColor: '#e2e8f0',
            strokeDashArray: 3
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            floating: false,
            fontSize: '12px',
            fontFamily: 'Inter, sans-serif',
            markers: {
                width: 12,
                height: 12,
                radius: 3
            }
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function (val) {
                    return val + ' tasks';
                }
            }
        }
    };

    const chartElement = document.querySelector(`#${id}`);
    if (!chartElement) {
        return null;
    }

    if (chartElement._chart) {
        chartElement._chart.destroy();
        chartElement._chart = null;
    }

    var chart = new ApexCharts(chartElement, options);
    chart.render();
    
    chartElement._chart = chart;
    
    return chart;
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
                    textAlign: 'center'
                }
            },
            style: {
                textAlign: 'center'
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
            if (typeof editData === 'function') {
                editData(guid);
            } else {
                console.error('editData function not available');
            }
        }
        else if (type == "view") {
            if (typeof viewData === 'function') {
                viewData(guid);
            } else {
                console.error('viewData function not available');
            }
        }
        else if (type == "delete") {
            swal(route, guid);
        }
    });
}

// Export to window scope
window.actionButtonDatatableClick = actionButtonDatatableClick;

//HIDE DROPDOWN ACTION AFTER CLICK
$(document).on('click', '.dropdown-menu-action', function (e) {
    $(this).addClass('hidden');
});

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
        const loadingAdd = document.getElementById('loadingAdd');
        const buttonAdd = $('#buttonAdd');
        if (loadingAdd) loadingAdd.classList.remove('hidden');
        if (buttonAdd.length) {
            buttonAdd.prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');
        }
    }
    else if (type == 'edit') {
        const loadingUpdate = document.getElementById('loadingUpdate');
        const buttonEdit = $('#buttonEdit');
        const saveButton = $('#save-inventory-edit');
        
        if (loadingUpdate) loadingUpdate.classList.remove('hidden');
        if (buttonEdit.length) {
            buttonEdit.hide();
        }
        if (saveButton.length) {
            saveButton.prop('disabled', true).removeClass('bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600').addClass('bg-custom-400 border-custom-400');
        }
    }

    setTimeout(function () {
        e.target.submit();
    }, 500);
});

//GENERATE BADGE
function generateBadge(){
    $('.badge').each(function() {
        const icon = $(this).data('icon');
        const value1 = $(this).data('value1');
        const value2 = $(this).data('value2');
        const value3 = $(this).data('value3');

        if (!value3 && icon) {
            // Ada icon, tapi gak ada warna (value3)
            $(this).html('<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status"><i data-lucide="' + icon + '" class="size-3 mr-1.5"></i>' + value1 + '</span>');
        } else if (!value3 && !icon) {
            // Gak ada icon, gak ada warna
            $(this).html('<span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 border-transparent text-slate-500 dark:bg-green-500/20 dark:border-transparent inline-flex items-center status">' + value1 + '</span>');
        } else if (value3 && icon) {
            // Ada icon + ada warna
            $(this).html('<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent inline-flex items-center status" style="background-color:' + value3 + '; color:' + value2 + '"><i data-lucide="' + icon + '" class="size-3 mr-1.5"></i>' + value1 + '</span>');
        } else if (value3 && !icon) {
            // Ada warna tapi gak ada icon
            $(this).html('<span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent inline-flex items-center status" style="background-color:' + value3 + '; color:' + value2 + '">' + value1 + '</span>');
        } else {
            $(this).html('');
        }
    });

    lucide.createIcons();
}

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

function generateLightColor(count) {

    const result = [];
    if (count <= 0) return result;

    const listColor = [
        "#fecaca", "#fed7d7", "#fed7aa", "#fde68a", "#fef08a",
        "#d9f99d", "#bbf7d0", "#a7f3d0", "#a5f3fc",
        "#bae6fd", "#bfdbfe", "#c7d2fe", "#ddd6fe", "#e9d5ff",
        "#f5d0fe", "#fbcfe8", "#fbcfe8", "#e5e7eb", "#e5e7eb",
        "#e4e4e7", "#e5e7eb", "#e7e5e4", "#f5f5f4", "#ccfbf1",
        "#bae6fd", "#fef3c7", "#fecdd3", "#e9d5ff", "#ede9fe",
        "#e0f2fe", "#fde68a", "#fed7aa", "#fecdd3", "#dbeafe",
        "#ddd6fe", "#f5d0fe", "#fee2e2", "#fecaca", "#fde2e2",
        "#fef3c7", "#dcfce7", "#bbf7d0", "#a7f3d0", "#99f6e4",
        "#a5f3fc", "#bae6fd", "#bfdbfe", "#c7d2fe", "#ddd6fe",
        "#e9d5ff", "#f5d0fe", "#fbcfe8", "#fbcfe8", "#e5e7eb",
        "#e5e7eb", "#e4e4e7", "#e5e7eb", "#e7e5e4", "#f5f5f4",
        "#d9f99d", "#fde68a", "#fecaca", "#fed7d7", "#fed7aa",
        "#fde68a", "#fef08a", "#d9f99d", "#bbf7d0", "#a7f3d0",
        "#a5f3fc", "#bae6fd", "#bfdbfe", "#c7d2fe",
        "#ddd6fe", "#e9d5ff", "#f5d0fe", "#fbcfe8", "#fbcfe8",
        "#e5e7eb", "#e5e7eb", "#e4e4e7", "#e5e7eb", "#e7e5e4",
        "#f5f5f4", "#fde68a", "#fecaca", "#fed7d7",
        "#fed7aa", "#fde68a", "#fef08a", "#bbf7d0",
        "#a7f3d0", "#99f6e4", "#a5f3fc", "#bae6fd", "#bfdbfe"
    ];

     const pool = [...new Set(listColor)];

    for (let i = 0; i < count; i++) {
        if (pool.length === 0) pool.push(...listColor);
        const index = Math.floor(Math.random() * pool.length);
        result.push(pool[index]);
        pool.splice(index, 1);
    }

    return result;
}

// VALIDATE AND REPLACE WHITE COLORS
function replaceWhiteColor(colors) {
    if (!colors || !Array.isArray(colors)) {
        return colors;
    }
    
    const replacementColor = ['#06b6d4', '#10b981', '#3b82f6', '#ef4444',  '#f59e0b', '#8b5cf6', '#ec4899', '#84cc16'];
    let colorIndex = 0;
    
    return colors.map(color => {
        const normalizedColor = color?.toString().toLowerCase().trim();
        const isWhite = normalizedColor === '#ffffff' || 
                       normalizedColor === '#fff' || 
                       normalizedColor === 'white' || 
                       normalizedColor === 'rgb(255,255,255)' || 
                       normalizedColor === 'rgba(255,255,255,1)' ||
                       normalizedColor === 'hsl(0,0%,100%)';
        
        if (isWhite) {
            const newColor = replacementColor[colorIndex % replacementColor.length];
            colorIndex++;
            return newColor;
        }
        
        return color;
    });
}

function lightenColor(hex, percent) {
    const num = parseInt(hex.replace('#',''),16),
          amt = Math.round(2.55 * percent),
          R = (num >> 16) + amt,
          G = (num >> 8 & 0x00FF) + amt,
          B = (num & 0x0000FF) + amt;
          
    const newR = Math.min(255, Math.max(0, R));
    const newG = Math.min(255, Math.max(0, G));
    const newB = Math.min(255, Math.max(0, B));
    return "#" + (0x1000000 + (newR<<16) + (newG<<8) + newB).toString(16).slice(1);
}

function validateHoverColor(hex) {
    const lightened = lightenColor(hex, 30);
    return lightened.toUpperCase() === '#FFFFFF' ? '#F0F0F0' : lightened;
}

// MULTIPLE LINE CHART FUNCTION
function multipleLineChart(id, seriesData, categories, heightChart = 350, colors = ['#3B82F6', '#10B981', '#EF4444'], overrides) {
    // Compute y-axis scale in steps of 20 and add a '>' on last tick label
    const allValues = (seriesData || []).flatMap(s => Array.isArray(s.data) ? s.data : []);
    const rawMax = allValues.length ? Math.max(...allValues) : 0;
    const baseStep = 20;
    // Round up to nearest multiple of 20; ensure a minimum visual range
    let maxRounded = Math.ceil(rawMax / baseStep) * baseStep;
    if (maxRounded < 120) maxRounded = 120; // ensure enough spacing when data is small
    const tickCount = Math.max(1, Math.floor(maxRounded / baseStep));
    var options = {
        series: seriesData,
        chart: {
            height: heightChart,
            type: 'line',
            zoom: {
                enabled: false
            },
            toolbar: {
                show: false
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        title: {
            align: 'left',
            style: {
                fontSize: '16px',
                fontWeight: 'bold',
                color: '#374151'
            }
        },
        grid: {
            row: {
                colors: ['#f3f3f3', 'transparent'],
                opacity: 0.5
            },
            borderColor: '#e5e7eb',
            strokeDashArray: 3
        },
        xaxis: {
            categories: categories,
            labels: {
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            title: {
                text: 'Number of Reimbursements',
                style: {
                    color: '#6b7280',
                    fontSize: '12px'
                }
            },
            min: 0,
            max: maxRounded,
            tickAmount: tickCount,
            labels: {
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                },
                formatter: function (val, index) {
                    // Append '>' to the last tick to indicate values may exceed the top range
                    if (index === tickCount) {
                        return '>' + maxRounded;
                    }
                    return Math.round(val);
                }
            }
        },
        colors: colors,
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            fontSize: '12px',
            fontFamily: 'Inter, sans-serif',
            markers: {
                width: 12,
                height: 12,
                radius: 3
            }
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function (val) {
                    return val + ' reimbursements';
                }
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }]
    };

    // Apply overrides (e.g., for amount mode)
    if (overrides && typeof overrides === 'object') {
        if (overrides.yaxis) {
            if (overrides.yaxis.title) {
                options.yaxis.title = Object.assign({}, options.yaxis.title, overrides.yaxis.title);
            }
            if (typeof overrides.yaxis.min === 'number') {
                options.yaxis.min = overrides.yaxis.min;
            }
            if (typeof overrides.yaxis.max === 'number') {
                options.yaxis.max = overrides.yaxis.max;
            }
            if (typeof overrides.yaxis.tickAmount === 'number') {
                options.yaxis.tickAmount = overrides.yaxis.tickAmount;
            }
            if (overrides.yaxis.labels && typeof overrides.yaxis.labels.formatter === 'function') {
                options.yaxis.labels.formatter = overrides.yaxis.labels.formatter;
            }
        }
        if (overrides.tooltip && overrides.tooltip.y && typeof overrides.tooltip.y.formatter === 'function') {
            options.tooltip.y.formatter = overrides.tooltip.y.formatter;
        }
    }

    const chartElement = document.querySelector(`#${id}`);
    if (!chartElement) {
        return null;
    }

    if (chartElement._chart) {
        chartElement._chart.destroy();
        chartElement._chart = null;
    }

    var chart = new ApexCharts(chartElement, options);
    chart.render();
    
    chartElement._chart = chart;
    
    return chart;
}

function dualAxisBarChart(id, series1Data, series2Data, categories, heightChart = 320, series1Name = 'Count', series2Name = 'Value') {
    // Format currency for Indonesian Rupiah
    function formatCurrency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(value).replace('Rp', 'Rp ');
    }
    
    // Sanitize and align arrays to categories length (pad missing with 0)
    categories = Array.isArray(categories) ? categories.slice() : [];
    const targetLen = categories.length;
    const s1 = Array.isArray(series1Data) ? series1Data.slice(0, targetLen) : [];
    const s2 = Array.isArray(series2Data) ? series2Data.slice(0, targetLen) : [];
    const padWithZeros = (arr, len) => {
        const out = new Array(len);
        for (let i = 0; i < len; i++) {
            const v = arr[i];
            out[i] = (v == null || isNaN(v)) ? 0 : Number(v);
        }
        return out;
    };
    series1Data = padWithZeros(s1, targetLen);
    series2Data = padWithZeros(s2, targetLen);

    // Calculate max values for proper scaling
    const maxCount = series1Data.length ? Math.max(...series1Data) : 0;
    const maxValue = series2Data.length ? Math.max(...series2Data) : 0;
    
    // Create proper scale for inventory count (multiples of 20: 0,20,40,60,80,100,120,140,140+)
    let countAxisMax = 140; // Default maximum
    if (maxCount > 140) {
        countAxisMax = Math.ceil(maxCount / 20) * 20;
    }
    
    // Generate tick values for multiples of 20
    const tickValues = [];
    for (let i = 0; i <= countAxisMax; i += 20) {
        tickValues.push(i);
    }
    if (maxCount > 140) {
        tickValues.push(maxCount);
    }

    // Compute right axis nice max in 10,000,000 steps
    const valueStep = 10000000;
    let valueAxisMax = Math.ceil(maxValue / valueStep) * valueStep;
    if (valueAxisMax === 0) valueAxisMax = valueStep;
    
    // Debug: Log the data being passed to the chart
    console.log('Office Asset Chart:', { series1Data, series2Data, categories });
    
    var options = {
        series: [
            {
                name: series1Name,
                type: 'column',
                data: series1Data
            },
            {
                name: series2Name,
                type: 'column',
                data: series2Data
            }
        ],
        chart: {
            height: heightChart,
            type: 'bar',
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            },
            stacked: false
        },
        stroke: {
            show: false,
            width: 0,
            colors: ['transparent']
        },
        fill: {
            type: 'solid',
            opacity: 1
        },
        dataLabels: {
            enabled: false
        },
        xaxis: {
            type: 'category',
            categories: categories,
            labels: {
                style: {
                    fontSize: '12px'
                },
                rotate: -45,
                rotateAlways: true
            }
        },
        yaxis: [
            {
                seriesName: series1Name,
                title: {
                    text: 'Total Item',
                    style: {
                        color: '#3B82F6'
                    }
                },
                min: 0,
                max: countAxisMax,
                tickAmount: tickValues.length - 1,
                labels: {
                    formatter: function (val) {
                        return parseInt(val);
                    },
                    style: {
                        colors: '#3B82F6'
                    }
                }
            },
            {
                seriesName: series2Name,
                opposite: true,
                title: {
                    text: 'Asset Value (Rp)',
                    style: {
                        color: '#10B981'
                    }
                },
                min: 0,
                max: valueAxisMax,
                decimalsInFloat: 0,
                labels: {
                    formatter: (function(step){
                        return function(val){
                            // Show clean steps in millions to avoid overly long labels
                            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(val);
                        };
                    })(valueStep),
                    style: {
                        colors: '#10B981'
                    }
                }
            }
        ],
        colors: ['#3B82F6', '#10B981'],
        tooltip: {
            shared: true,
            intersect: false,
            y: [
                {
                    formatter: function (val) {
                        return val + ' items';
                    }
                },
                {
                    formatter: function (val) {
                        return formatCurrency(val);
                    }
                }
            ],
            x: {
                formatter: function (val, opts) {
                    var idx = opts && opts.dataPointIndex != null ? opts.dataPointIndex : 0;
                    return categories[idx] || '';
                }
            },
            style: {
                fontSize: '12px'
            }
        },
        legend: {
            show: true,
            position: 'top',
            horizontalAlign: 'center',
            fontSize: '12px',
            fontFamily: 'Inter, sans-serif',
            fontWeight: 400,
            markers: {
                width: 12,
                height: 12,
                strokeWidth: 0,
                strokeColor: '#fff',
                fillColors: undefined,
                radius: 3,
                customHTML: undefined,
                onClick: undefined,
                offsetX: 0,
                offsetY: 0
            }
        },
        grid: {
            borderColor: '#e7e7e7',
            strokeDashArray: 3,
            show: true
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '40%',
                endingShape: 'rounded',
                distributed: false,
                dataLabels: { position: 'top' }
            }
        },
        responsive: [{
            breakpoint: 768,
            options: {
                chart: {
                    width: '100%'
                },
                legend: {
                    position: 'bottom'
                },
                plotOptions: {
                    bar: {
                        columnWidth: '50%'
                    }
                }
            }
        }],
        noData: {
            text: 'No data available',
            align: 'center',
            verticalAlign: 'middle',
            offsetX: 0,
            offsetY: 0,
            style: {
                color: '#999',
                fontSize: '14px',
                fontFamily: 'Helvetica, Arial, sans-serif'
            }
        }
    };

    var chart = new ApexCharts(document.querySelector(`#${id}`), options);
    chart.render();
}