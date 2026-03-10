jQuery(document).ready(function($) {
    $('.booking-slot-item').on('click', function() {
        $('.booking-slot-item').removeClass('active-slot');
        $(this).addClass('active-slot');
        console.log("Slot selected: " + $(this).data('slot'));
    });
});