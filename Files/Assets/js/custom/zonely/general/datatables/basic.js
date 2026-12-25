"use strict";

// Class definition
var KTDatatablesBasic = function () {
    // Private functions

    var _initExample1 = function() {
        $("#zonely_datatable_example_1").DataTable();
    }

    var _initExample2 = function() {
        $("#zonely_datatable_example_2").DataTable({
            "scrollY":        "500px",
            "scrollCollapse": true,
            "paging":         false,
            "dom":   "<'table-responsive'tr>" 
        });
    }

    var _initExample3 = function() {
        $("#zonely_datatable_example_3").DataTable({
            "scrollX": true
        });
    }

    var _initExample4 = function() {
        $("#zonely_datatable_example_4").DataTable({
            "scrollY": 300,
            "scrollX": true
        });
    }  

    // Search Datatable --- official docs reference: https://datatables.net/reference/'/Files/Api/search()
    var handleSearchDatatable = () => {
        const filterSearch = document.querySelector('[data-zonely-filter="search"]');
        filterSearch.addEventListener('keyup', function (e) {
            datatable.search(e.target.value).draw();
        });
    }
    // Public methods
    return {
        init: function () {
            _initExample1();
            _initExample2();
            _initExample3();
            _initExample4();
            handleSearchDatatable();
        }
    }

}();

// On document ready
KTUtil.onDOMContentLoaded(function() {
    KTDatatablesBasic.init();
});