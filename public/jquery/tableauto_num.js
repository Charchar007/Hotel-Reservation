$(document).ready(function() {
    $("#table-body tr").each(function(index) {
        $(this).find("td:first").text(index + 1);
    });
});