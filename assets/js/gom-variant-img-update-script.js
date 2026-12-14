jQuery( function( $ ) {
        var variationsData = <?php echo wp_json_encode( $product->get_available_variations() ); ?>;
// console.log(variationsData);

    // Map variation ID to its image URL
        var variationImages = {};
        variationsData.forEach(function(variation) {
            if (variation.image && variation.image.src) {
                variationImages[variation.variation_id] = {
                    src: variation.image.src,
                    full_src: variation.image.full_src, // optional: larger version
                    alt: variation.image.alt || '<?php echo esc_js( $product->get_name() ); ?>'
                };
            }
        });

    // console.log(variationImages);

        const imgElement = document.getElementById('main-variant-image');


        $( 'form.variations_form' ).on( 'show_variation', function( event, variation ) {
            console.log( 'show_variation' )
            console.log( variation.variation_id )
            var imgData = variationImages[variation.variation_id];

            updateImg(imgData);
// console.log(imgData.src);
                        
        } );

        function updateImg(param) {
            // console.log(param.src);
            // document.getElementById('main-variant-image').src = param.src;
            imgElement.src = param.src;
            imgElement.srcset = param.src;
            imgElement.dataset.src = param.src;
            imgElement.dataset.srcset = param.src;
            imgElement.alt = param.alt;
        }
} );
// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function () {
    // Prepare variations data for JS

    // Listen for changes on radio buttons inside .gom-variation-radios
    document.addEventListener('change', function (e) {
        if (e.target.matches('.gom-variation--radios input[type="radio"]')) {
            const radio = e.target;

            // console.log(e.target.id);
            // console.log(variationImages[e.target.id]);

            // Only proceed if this radio is checked
            if (radio.checked) {
                const radioName = radio.name;        // equivalent to .attr('name')
                const radioValue = radio.value;      // equivalent to .attr('value')

                // Find the corresponding <select> with the same name
                const select = document.querySelector(`select[name="${radioName}"]`);

                if (select) {
                    // Set the select value and trigger the change event
                    select.value = radioValue;
                    
                    // Dispatch a native change event so WooCommerce reacts to it
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        }
    });

    // Optional: Sync initial checked radios to selects on page load
    // (in case a radio is pre-checked, e.g. from browser back or default selection)
    document.querySelectorAll('.gom-variation-radios input[type="radio"]:checked').forEach(function (radio) {
        const radioName = radio.name;
        const radioValue = radio.value;
        const select = document.querySelector(`select[name="${radioName}"]`);

        if (select && select.value !== radioValue) {
            select.value = radioValue;
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

});
