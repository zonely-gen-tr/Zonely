"use strict";

// Class definition
var KTDatatablesButtons = function () {
    // Shared variables
    var table;
    var table2;
    var datatable;
    var datatable2;

    // Private functions
    var initDatatable = function () {
        // Set date data order
        const tableRows = table.querySelectorAll('tbody tr');

        tableRows.forEach(row => {
            const dateRow = row.querySelectorAll('td');
            const realDate = moment(dateRow[3].innerHTML, "DD MMM YYYY, LT").format(); // select date from 4th column in table
            dateRow[3].setAttribute('data-order', realDate);
        });

        datatable = $(table).DataTable({
            "info": true,
            'order': [],
            'pageLength': 10,
        });
    }
    var initDatatable2 = function () {
        // Set date data order
        const tableRows = table2.querySelectorAll('tbody tr');

        tableRows.forEach(row => {
            const dateRow = row.querySelectorAll('td');
            const realDate = moment(dateRow[3].innerHTML, "DD MMM YYYY, LT").format(); // select date from 4th column in table
            dateRow[3].setAttribute('data-order', realDate);
        });

        datatable2 = $(table2).DataTable({
            "info": true,
            'order': [],
            'pageLength': 10,
        });
    }
    var handleSearchDatatable = () => {
        const filterSearch = document.querySelector('[data-zonely-filter="search"]');
        filterSearch.addEventListener('keyup', function (e) {
            datatable.search(e.target.value).draw();
        });
    }
    var handleSearchDatatable2 = () => {
        const filterSearch2 = document.querySelector('[data-zonely-filter2="search"]');
        filterSearch2.addEventListener('keyup', function (e) {
            datatable2.search(e.target.value).draw();
        });
    }
    // Public methods
    return {
        init: function () {
            table = document.querySelector('#zonely_datatable_example_1');
            table2 = document.querySelector('#zonely_datatable_example_2');
            if ( !table ) {
                return;
            }
            if ( !table2 ) {
                return;
            }
            initDatatable();
            handleSearchDatatable();
            initDatatable2();
            handleSearchDatatable2(); 
        }
    };
}();

// On document ready
KTUtil.onDOMContentLoaded(function () {
    KTDatatablesButtons.init();
});
