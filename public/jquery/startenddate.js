$(document).ready(function() {
    //start date & end date , startDate != endDate;
    $('#checkindate').on('change', function() {
        let startDate = new Date($(this).val());
        let nextDay = new Date(startDate);
        nextDay.setDate(startDate.getDate() + 1);
        $('form,#checkoutdate').attr('min', nextDay.toISOString().split('T')[0]);
    })

    $('#checkoutdate').on('change', function() {
        let endDate = new Date($(this).val());
        let previousDay = new Date(endDate);
        previousDay.setDate(endDate.getDate() - 1);
        $('#checkindate').attr('max', previousDay.toISOString().split('T')[0]);
    })
})