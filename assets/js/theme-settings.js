// Theme Settings page (Appearance > Theme Settings): image pickers and color pickers
jQuery(document).ready(function($) {
    // Color fields use the WordPress color picker
    $('.nrds-color-field').wpColorPicker();

    // Image fields open the media library and store the chosen attachment ID
    $('.nrds-image-field').each(function() {
        var field = $(this);
        var input = field.find('.nrds-image-id');
        var preview = field.find('.nrds-image-preview');
        var removeButton = field.find('.nrds-image-remove');
        var frame;

        field.on('click', '.nrds-image-choose', function(e) {
            e.preventDefault();
            if (!frame) {
                frame = wp.media({
                    title: 'Choose image',
                    button: { text: 'Use this image' },
                    library: { type: 'image' },
                    multiple: false
                });
                frame.on('select', function() {
                    var image = frame.state().get('selection').first().toJSON();
                    var url = image.sizes && image.sizes.medium ? image.sizes.medium.url : image.url;
                    input.val(image.id);
                    preview.find('img').attr('src', url);
                    preview.show();
                    removeButton.show();
                });
            }
            frame.open();
        });

        removeButton.on('click', function(e) {
            e.preventDefault();
            input.val('');
            preview.hide().find('img').attr('src', '');
            removeButton.hide();
        });
    });
});
