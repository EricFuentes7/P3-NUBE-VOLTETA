$(document).ready(function() {
    $('#taulaIncidencies').DataTable({
        "language": {
            // Enlace directo al JSON de DataTables en catalán
            "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/ca.json"
        },
        "pageLength": 10,
        "order": [[ 0, "desc" ]]
    });
});