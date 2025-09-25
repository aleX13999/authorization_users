$(document).ready(function() {
    $('#usersTable').DataTable({
        lengthMenu: [[5, 10, 50, -1], [5, 10, 50, "Все"]],
        paging: true,
        ordering: true,
        searching: false,
        columnDefs: [
            { orderable: false, targets: -1 } // off sorting for last column
        ],
        language: {
            lengthMenu: "Show _MENU_ rows",
            zeroRecords: "Empty list",
            info: "Showed _START_ from _END_ to _TOTAL_ rows",
            infoEmpty: "Empty list",
            paginate: {
                previous: "<",
                next: ">"
            }
        }
    });
});