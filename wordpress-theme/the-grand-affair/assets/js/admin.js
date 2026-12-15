(function ($) {
  'use strict';

  $(function () {
    // 1. WordPress Color Pickers
    if ($.fn.wpColorPicker) {
      $('.tga-color-picker').wpColorPicker();
    }

    // 2. Reusable WordPress Media Library Picker
    $(document).on('click', '.tga-upload-media', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var urlSelector = $btn.data('target');
      var idSelector = $btn.data('id-target');
      var previewSelector = $btn.data('preview');
      var mediaType = $btn.data('type') || 'image';
      var isMultiple = $btn.data('multiple') === true || $btn.data('multiple') === 'true';

      var frame = wp.media({
        title: mediaType === 'video' ? 'Select Video File' : 'Select or Upload Image',
        library: { type: mediaType },
        multiple: isMultiple,
      });

      if (isMultiple && idSelector) {
        frame.on('open', function () {
          var selection = frame.state().get('selection');
          var currentIds = ($(idSelector).val() || '').split(',').filter(Boolean);
          currentIds.forEach(function (id) {
            var attachment = wp.media.attachment(id);
            attachment.fetch();
            selection.add(attachment);
          });
        });
      }

      frame.on('select', function () {
        var selection = frame.state().get('selection');
        var attachments = selection.toJSON();
        var attachment = attachments[0];
        if (isMultiple) {
          if (idSelector) $(idSelector).val(attachments.map(function (item) { return item.id; }).join(','));
          if (previewSelector) {
            var $preview = $(previewSelector).empty().show();
            attachments.forEach(function (item) {
              $('<img>').attr('src', item.sizes && item.sizes.thumbnail ? item.sizes.thumbnail.url : item.url).attr('alt', '').appendTo($preview);
            });
          }
          return;
        }
        if (urlSelector) $(urlSelector).val(attachment.url).trigger('change');
        if (idSelector) $(idSelector).val(attachment.id);
        if (previewSelector) {
          $(previewSelector).attr('src', attachment.url).show();
        }
      });

      frame.open();
    });

    $(document).on('click', '.tga-clear-media', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var idSelector = $btn.data('id-target');
      var previewSelector = $btn.data('preview');
      if (idSelector) $(idSelector).val('');
      if (previewSelector) $(previewSelector).empty().attr('src', '').hide();
    });

    // 3. Homepage Section Reorder Controls
    $(document).on('click', '.tga-move-up', function () {
      var $item = $(this).closest('.tga-sortable-item');
      var $prev = $item.prev('.tga-sortable-item');
      if ($prev.length) {
        $item.insertBefore($prev);
      }
    });

    $(document).on('click', '.tga-move-down', function () {
      var $item = $(this).closest('.tga-sortable-item');
      var $next = $item.next('.tga-sortable-item');
      if ($next.length) {
        $item.insertAfter($next);
      }
    });

    // 4. 360° Hotspot Repeater & Clickable Coordinate Helper
    $(document).on('click', '.tga-add-hotspot', function () {
      var $list = $('#tga-hotspots-list');
      var nextIdx = Date.now();
      var html =
        '<div class="tga-hotspot-row" data-index="' + nextIdx + '">' +
          '<div class="tga-hotspot-row__head">' +
            '<label class="tga-hotspot-active-toggle">' +
              '<input type="radio" name="tga_active_hotspot_picker" value="' + nextIdx + '" checked /> ' +
              '<span>Target for Visual Coordinate Click</span>' +
            '</label>' +
            '<button type="button" class="button-link-delete tga-remove-row">Remove Marker</button>' +
          '</div>' +
          '<div class="tga-hotspot-row__fields">' +
            '<select name="tga_hotspots[' + nextIdx + '][type]">' +
              '<option value="Stage">Stage</option>' +
              '<option value="Entrance">Entrance</option>' +
              '<option value="Seating">Seating</option>' +
              '<option value="Lighting">Lighting</option>' +
              '<option value="Dining">Dining</option>' +
              '<option value="Decorations">Decorations</option>' +
            '</select>' +
            '<input type="text" name="tga_hotspots[' + nextIdx + '][label]" value="" placeholder="Hotspot Label" />' +
            '<input type="number" step="0.01" min="0" max="1" class="tga-uv-u" name="tga_hotspots[' + nextIdx + '][u]" value="0.50" />' +
            '<input type="number" step="0.01" min="0" max="1" class="tga-uv-v" name="tga_hotspots[' + nextIdx + '][v]" value="0.50" />' +
          '</div>' +
          '<textarea name="tga_hotspots[' + nextIdx + '][summary]" rows="2" placeholder="Describe the decor or lighting at this marker..."></textarea>' +
        '</div>';
      $list.append(html);
    });

    $(document).on('click', '.tga-remove-row', function () {
      $(this).closest('.tga-hotspot-row').remove();
    });

    $(document).on('click', '.tga-add-testimonial', function () {
      var nextIdx = Date.now();
      var html =
        '<div class="tga-hotspot-row tga-testimonial-row">' +
          '<div style="display:flex;justify-content:space-between;align-items:center;">' +
            '<strong>Testimonial</strong>' +
            '<button type="button" class="button-link-delete tga-remove-row">Remove</button>' +
          '</div>' +
          '<textarea name="tga[testimonials][' + nextIdx + '][quote]" rows="2" class="large-text" placeholder="Client quote..."></textarea>' +
          '<div style="display:flex;gap:8px;margin-top:6px;">' +
            '<input type="text" name="tga[testimonials][' + nextIdx + '][author]" value="" class="regular-text" placeholder="Client Name" />' +
            '<input type="text" name="tga[testimonials][' + nextIdx + '][event]" value="" class="regular-text" placeholder="Event · Destination" />' +
          '</div>' +
        '</div>';
      $('#tga-testimonials-list').append(html);
    });

    $(document).on('click', '.tga-add-about-metric', function () {
      var index = Date.now();
      var html =
        '<div class="tga-hotspot-row">' +
          '<button type="button" class="button-link-delete tga-remove-row">Remove Metric</button>' +
          '<input type="text" name="tga[about_metrics][' + index + '][value]" class="regular-text" placeholder="Metric value" />' +
          '<input type="text" name="tga[about_metrics][' + index + '][label]" class="regular-text" placeholder="Metric label" />' +
        '</div>';
      $('#tga-about-metrics-list').append(html);
    });

    $(document).on('click', '.tga-add-about-approach', function () {
      var index = Date.now();
      var html =
        '<div class="tga-hotspot-row">' +
          '<button type="button" class="button-link-delete tga-remove-row">Remove Step</button>' +
          '<input type="text" name="tga[planning_approach][' + index + '][phase]" class="regular-text" placeholder="Phase label" />' +
          '<input type="text" name="tga[planning_approach][' + index + '][title]" class="regular-text" placeholder="Step title" />' +
          '<textarea name="tga[planning_approach][' + index + '][detail]" rows="2" class="large-text" placeholder="Step description"></textarea>' +
        '</div>';
      $('#tga-about-approach-list').append(html);
    });

    $(document).on('click', '#tga_panorama_picker_preview', function (e) {
      var rect = this.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      var u = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
      var v = Math.max(0, Math.min(1, (e.clientY - rect.top) / rect.height));

      $('#tga_pano_picker_dot').css({
        left: (u * 100).toFixed(1) + '%',
        top: (v * 100).toFixed(1) + '%',
        display: 'block',
      });

      var $activeRadio = $('input[name="tga_active_hotspot_picker"]:checked');
      var $row = $activeRadio.length ? $activeRadio.closest('.tga-hotspot-row') : $('.tga-hotspot-row').first();
      if ($row.length) {
        $row.find('.tga-uv-u').val(u.toFixed(2));
        $row.find('.tga-uv-v').val(v.toFixed(2));
      }
    });
  });
})(jQuery);
