jQuery(document).ready(function ($) {
    var page = 1;
    jQuery('.loadmorebtn-cust').on('click',function (e) {
        e.preventDefault();
        page++;
        var category_name = jQuery(this).data('category_name');
        var post_no = jQuery(this).data('post_no');
        var orderby = jQuery(this).data('orderby');

        jQuery.ajax({
            url:  gridcolumnmore.ajaxurl,
            type: "GET",
            async: true,
            cache: false,
            data: {
                action: 'newsmag_context_blog_grid_column_more',
                category_name: category_name,
                post_no: post_no,
                orderby: orderby,
                paged:page,
            },                    
            success: function (data) {
                jQuery('#support_more-gridColumn').append(data.html);
      
                // Get the modal
                var modal = document.getElementById("Showmore_post_modal");
            
                // Get the <span> element that closes the modal
                var span = document.getElementsByClassName("close")[0];
            
                // When the user clicks on the button, modal auto open due to append above
            
                // When the user clicks on <span> (x), close the modal
                span.onclick = function() {
                    jQuery('#Showmore_post_modal').remove();
                    jQuery('#myBtns').focus();
                }
            
                // // When the user clicks anywhere outside of the modal, close it
                window.onclick = function(event) {
                    if (event.target == modal) {
                        jQuery('#Showmore_post_modal').remove(); 

                    }
                }
                // below fix for tab and shift tab toggle inside modal of grid show more post

                function trapFocus(modalSelector) {
                    const $modal = jQuery(modalSelector);
                  
                    $modal.on('keydown.focusTrap', function (e) {
                      if (e.key !== 'Tab') return;
                  
                      const focusableElements = $modal.find(
                        'a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
                      ).filter(':visible');
                  
                      if (!focusableElements.length) return;
                  
                      const first = focusableElements[0];
                      const last = focusableElements[focusableElements.length - 1];
                  
                      if (e.shiftKey) {
                        // Shift + Tab
                        if (document.activeElement === first) {
                          e.preventDefault();
                          last.focus();
                        }
                      } else {
                        // Tab
                        if (document.activeElement === last) {
                          e.preventDefault();
                          first.focus();
                        }
                      }
                    });
                  }
                  
                  jQuery('#Showmore_post_modal').addClass('open_modal').show();
                  trapFocus('#Showmore_post_modal');
                  
            }
        }); 
    });
});