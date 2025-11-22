import $ from 'jquery';

$('.toggle-password').on('click', function () {
    var type = $('.password').attr('type');
    if (type == 'password') {
        $('.password').attr('type', 'text');
    } else {
        $('.password').attr('type', 'password');
    }
});

$('.toggle-confirm-password').on('click', function () {
    var type = $('.confirm-password').attr('type');
    if (type == 'password') {
        $('.confirm-password').attr('type', 'text');
    } else {
        $('.confirm-password').attr('type', 'password');
    }
});
