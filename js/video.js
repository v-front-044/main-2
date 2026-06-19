$(document).ready(function() {
    var showPopup = false;
    var hidePopup = true;
    var showPlay = true;
    var offerDismissed = false;
    var videoInView = false;

    var observer = new IntersectionObserver(function(entries) {
        videoInView = entries[0].isIntersecting
        if (!videoInView) {
            $('#offer-btn').fadeOut('fast')
        }
    }, { threshold: 0.5 })
    observer.observe(document.getElementById('video-wrap'))

    var pageOpenedAt = Date.now()
    var OFFER_DELAY = 60000
    var OFFER_SHOW  = 5000
    var OFFER_CYCLE = 60000

    setInterval(function() {
        if (offerDismissed) return
        var elapsed = Date.now() - pageOpenedAt
        if (elapsed < OFFER_DELAY) return
        var sinceFirst = elapsed - OFFER_DELAY
        var posInCycle = sinceFirst % (OFFER_SHOW + OFFER_CYCLE)
        if (posInCycle < OFFER_SHOW) {
            if (videoInView && $('#offer-btn').css('display') === 'none') {
                $('#offer-btn').css('display', 'flex').hide().fadeIn('fast')
            }
        } else {
            if ($('#offer-btn').css('display') !== 'none') {
                $('#offer-btn').fadeOut('fast')
            }
        }
    }, 500)

    let start = 1818;
    let duration = 5;
    let ShowFlag = false
    const ShowForm = 600
    document.getElementById('play').addEventListener('click', () => {
        window.scrollTo(0, 0)
        $('#play').fadeOut('fast', function() {
            $('#video').prop('muted', false).prop('currentTime', 0).trigger('play')
            $('#container_video').addClass('fullscreen')
            document.documentElement.classList.add('is-locked')
            $('#close').fadeIn()
            showPlay = false
        })
    })
    $('#video').on('timeupdate', function() {
        var t = $(this).prop('currentTime')

        if(!ShowFlag && t >= ShowForm){
            $('#order').css('display', 'block').hide().fadeIn()
            ShowFlag = true
        }
        if (!showPlay && !showPopup && t > start) {
            $('#popup').fadeIn('fast')
            showPopup = true;
        }
        if (hidePopup && t > start + duration) {
            $('#popup').fadeOut('fast')
            hidePopup = false;
        }

    }).on('ended', showOrder)
    $('#popup').on('click', showOrder)
    $('#close').on('click', function() {
        $(this).hide()
        $('#container_video').removeClass('fullscreen')
        $('#offer-btn').fadeOut('fast')
        document.documentElement.classList.remove('is-locked')
    })

    $('#offer-btn').on('click', function(e) {
        e.preventDefault()
        offerDismissed = true
        $('#offer-btn').fadeOut('fast')
        $('#container_video').removeClass('fullscreen')
        document.documentElement.classList.remove('is-locked')
        start_timer();
        if ($('#order').css('display') === 'none') {
            $('#order').css('display', 'block').hide().fadeIn('fast')
        }
        $('html, body').animate({ scrollTop: $('#order').offset().top - 20 }, 300)
    })

    function showOrder() {
        $('#container_video').removeClass('fullscreen')
        $("#play").css("display", "none");
        $('#offer-btn').fadeOut('fast')
        start_timer();
        document.documentElement.classList.remove('is-locked')
        $('#popup').fadeOut()
        $('#close').fadeOut()
        $('#video').fadeOut('fast', function() {
            $(this).trigger('pause')
            $('#order').css('display', 'block').hide().fadeIn('fast', function() {
                $('html, body').animate({ scrollTop: $('#order').offset().top - 20 }, 200)
            })
        })
    }
})

var time = 600;
var intr;

function start_timer() {
    intr = setInterval(tick, 1000);
}

function tick() {
    time = time - 1;
    var mins = Math.floor(time / 60);
    var secs = time - mins * 60;
    if (mins == 0 && secs == 0) {
        clearInterval(intr);
    }
    secs = secs >= 10 ? secs : "0" + secs;
    mins = mins >= 10 ? mins : "0" + mins;
    $("#min").html(mins);
    $("#sec").html(secs);
}