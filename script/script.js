$(document).ready(function(){

    // Toggle mobile menu
    $('.mobile-toggle').click(function(){
        $('.mobile-menu').toggleClass('show');
    });

    // Close mobile menu on window resize > 768px
    $(window).resize(function(){
        if($(window).width() > 768){
            $('.mobile-menu').removeClass('show');
        }
    });

});