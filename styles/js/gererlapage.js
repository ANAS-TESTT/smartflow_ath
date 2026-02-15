// ============================================================================
// SMARTFLOW - Core Page Manager
// Modernized popup system, message handling, and UI interactions
// ============================================================================

var server = window.location.hostname;
var port = window.location.port ? ':' + window.location.port : '';
var URL_APP = window.location.protocol + '//' + server + port + '/smartflow_ath/';

$(function(){
    // ── Close popup on button click ──
    $('#box-button-close').click(function(){
        closePopup();
    });

    // ── Make popup draggable ──
    if ($.fn.draggable) {
        $("#box-display").draggable({ 
            handle: "div#box-titre",
            containment: "window"
        });
        $("div#box-titre").disableSelection();
    }

    // ── ESC key to close popup ──
    $(document).keyup(function(e){
        if(e.which === 27){
            var dp = $('#box-background').css('display');
            if(dp === 'none') return false;
            if ($.confirm) {
                $.confirm({
                    text: "Quitter la fenêtre ?",
                    confirm: function(button){
                        closePopup();
                    }
                });
            } else {
                closePopup();
            }
        }
    });

    // ── Add smooth transitions to page elements ──
    addPageEnhancements();
});

/**
 * Close the popup with animation
 */
function closePopup() {
    $('#box-background').stop().fadeOut(200);
}

/**
 * Loading indicator for table data
 */
function loadingTable(colspan, message, image, destination) {
    $(destination).empty().append(
        '<tr><td colspan="' + colspan + '" style="text-align:center; padding: 3rem;">' +
        '<div style="display:flex; flex-direction:column; align-items:center; gap:0.75rem; color:#9CA3AF;">' +
        '<img src="' + image + '" style="width:24px; height:24px; opacity:0.5;"> ' +
        '<span style="font-size:0.875rem;">' + message + '</span>' +
        '</div></td></tr>'
    );
}

/**
 * Show large popup (full-width)
 */
function afficher_pop(titre, page, type) {
    // Show loading state
    $("#pop-contenu").empty().append(
        '<div style="display:flex; align-items:center; justify-content:center; height:200px;">' +
        '<img src="' + URL_APP + 'images/loading-popup.gif" style="width:40px; opacity:0.5;">' +
        '</div>'
    );

    // Configure popup display using flexbox
    showPopupOverlay();

    // Set dimensions for large popup
    $("#pop-contenu").css({
        'height': '550px',
        'width': '100%',
        'overflow': 'auto'
    });
    $("#box-display").css({
        'height': '620px',
        'width': '92%',
        'max-width': '1200px'
    });

    // Set title
    $("#titre-box").empty().append(titre);

    // Load content
    if(type === 'photo'){
        $("#pop-contenu").empty().append(
            '<div id="imgcontainer" style="display:flex; align-items:center; justify-content:center; height:100%;">' +
            '<img src="' + page + '" style="max-width:100%; max-height:100%; object-fit:contain; border-radius:8px;">' +
            '</div>'
        );
    } else {
        $("#pop-contenu").load(page);
    }
}

/**
 * Show small popup (compact)
 */
function popup_small(titre, page, type) {
    // Show loading state
    $("#pop-contenu").empty().append(
        '<div style="display:flex; align-items:center; justify-content:center; height:150px;">' +
        '<img src="' + URL_APP + 'images/loading-popup.gif" style="width:32px; opacity:0.5;">' +
        '</div>'
    );

    // Configure popup display
    showPopupOverlay();

    // Set dimensions for small popup
    $("#pop-contenu").css({
        'height': 'auto',
        'width': '100%',
        'max-height': '400px',
        'overflow': 'auto'
    });
    $("#box-display").css({
        'height': 'auto',
        'width': 'auto',
        'min-width': '500px',
        'max-width': '700px'
    });

    // Set title
    $("#titre-box").empty().append(titre);

    // Load content
    if(type === 'photo'){
        $("#pop-contenu").empty().append(
            '<div id="imgcontainer" style="display:flex; align-items:center; justify-content:center; padding:1rem;">' +
            '<img src="' + page + '" style="max-width:350px; height:auto; border-radius:8px;">' +
            '</div>'
        );
    } else {
        $("#pop-contenu").load(page);
    }
}

/**
 * Show the popup overlay with modern flexbox centering
 */
function showPopupOverlay() {
    $('#box-background').css({
        'display': 'flex',
        'align-items': 'center',
        'justify-content': 'center'
    }).hide().fadeIn(200);
}

/**
 * Show a toast-style message notification
 */
function messageBox(message, image, typeMsg) {
    var $msg = $("#message");
    
    // Build message content
    var iconHtml = image ? '<img src="' + image + '" style="width:18px; height:18px; vertical-align:middle; margin-right:8px;"> ' : '';
    
    $msg.empty()
        .append(iconHtml + message)
        .attr('class', typeMsg)
        .hide()
        .fadeIn(300);

    // Auto-dismiss after 6 seconds
    clearTimeout(window._messageTimeout);
    window._messageTimeout = setTimeout(function(){
        $msg.fadeOut(400);
    }, 6000);
}

/**
 * Add modern UI enhancements to the page
 */
function addPageEnhancements() {
    // Add fade-in animation to content cards
    $('#corp').css('animation', 'sf-fade-in 0.3s ease-out');
    
    // Enhance table row interactions
    $(document).on('mouseenter', 'table#liste tbody tr', function() {
        $(this).css('transition', 'background-color 0.15s ease');
    });
}

/**
 * Global Select2 Handling
 * Fixes scrolling issues where dropdowns detach from inputs
 */
$(function() {
    // Close Select2 dropdowns when main window scrolls
    $(window).scroll(function() {
        if ($('.select2-container--open').length > 0) {
            $('select').select2('close');
        }
    });
    
    // Close when specific scrollable containers scroll
    // Includes standard containers and the table wrapper
    $('.table-scroll-wrapper, #content_page, #liste, .box-body').scroll(function() {
        if ($('.select2-container--open').length > 0) {
            $('select').select2('close');
        }
    });

    // ── Floating Pagination Logic ──
    // Detaches the pagination footer from the table and makes it fixed
    setupFloatingPagination();
});

function setupFloatingPagination() {
    var $footer = $('table#liste tfoot');
    if ($footer.length > 0) {
        // Create container if it doesn't exist
        if ($('#sf-floating-pagination').length === 0) {
            $('body').append('<div id="sf-floating-pagination"></div>');
        }
        
        var $container = $('#sf-floating-pagination');
        var $content = $footer.find('td').contents();
        
        // Move content to the floating container
        $container.empty().append($content);
        
        // Hide original footer but keep it for spacing if needed (or remove)
        $footer.hide();
        
        // Re-bind events if necessary (jQuery append usually preserves them, but let's be safe)
        // Note: pagination.js binds to .pg class, so as long as elements exist, it might work.
        // However, pagination.js uses live binding or bind on document ready.
        // If we moved them, we might need to ensure events are delegated.
        // pagination.js uses $(".pg").click(...). If we move them, click events preserved.
    }
}
