function calculateTotalPrice() {
    // Get the start and end dates
    var startDate = new Date($('#checkindate').val());
    var endDate = new Date($('#checkoutdate').val());

    // Check if both dates are valid
    if (!isNaN(startDate) && !isNaN(endDate)) {
        // Calculate the number of nights
        var timeDifference = endDate.getTime() - startDate.getTime();
        var nights = timeDifference / (1000 * 3600 * 24);

        // Get the price per night and discount
        var pricePerNight = parseFloat($('#pricepernight').val());
        var discount = parseFloat($('#discount').val());

        // Calculate the total price
        var totalPrice = nights * pricePerNight;
        totalPrice = totalPrice - (totalPrice * (discount / 100));

        // Set the total price in the input box
        $('#totalprice').val(totalPrice.toFixed(2));
    } else {
        // Clear the total price if dates are not valid
        $('#totalprice').val('');
    }
}

$(document).ready(function() {
    $('form,#checkindate,#checkoutdate').on('change', calculateTotalPrice);
});