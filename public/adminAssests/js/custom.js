$(document).on('submit', '.save-form-data', function (e) {
    e.preventDefault();

    let $form = $(this);
    let $btn = $form.find('button[type="submit"]');
    let originalText = $btn.html();

    let formData = new FormData(this);

    $btn.prop('disabled', true).html('Waiting...');

    $.ajax({
        url: $form.attr('action'),
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',

        success: function (res) {
            if (res.status === 'error') {
                showAjaxMessage('error', res.msg);
                $btn.prop('disabled', false).html(originalText);
            } else {
                showAjaxMessage('success', res.msg);
                setTimeout(() => location.reload(), 1000);
            }
        },

        error: function () {
            showAjaxMessage('error', 'Something went wrong');
            $btn.prop('disabled', false).html(originalText);
        }
    });
});


$(document).on('change', '#city_id', function (e) {
    e.preventDefault();
    var city_id = $(this).val();
    if (city_id != '') {
        $.ajax({
            url: base_url + '/get-centers/' + city_id,
            method: "GET",
            //dataType:'json',
            success: function (response) {
                $('#center_id').html(response);
                $('#center_id').selectpicker('refresh');
            },
            error: function (response) {
                console.log('error');
            },
            complete: function () {
                //console.log('complete');
            }
        });
    }
});

$(document).on('change', '#city_id_new', function (e) {
    e.preventDefault();
    var city_id = $(this).val();
    if (city_id != '') {
        $.ajax({
            url: base_url + '/get-centers-code/' + city_id,
            method: "GET",
            //dataType:'json',
            success: function (response) {
                $('#center_id').html(response);
                $('#center_id').selectpicker('refresh');
            },
            error: function (response) {
                console.log('error');
            },
            complete: function () {
                //console.log('complete');
            }
        });
    }
});

$(document).on('change', '#state_id', function (e) {
    e.preventDefault();
    var state_id = $(this).val();
    if (state_id != '') {
        $.ajax({
            url: base_url + '/get-cities/' + state_id,
            method: "GET",
            success: function (response) {
                $('#city_id').html(response);
                $('#city_id').selectpicker('refresh');

                $('#city_id_new').html(response);
                $('#city_id_new').selectpicker('refresh');
            },
            error: function (response) {
                console.log('error');
            },
            complete: function () {
                //console.log('complete');
            }
        });
    }
});

$(document).on('change', '#edit_state_id', function (e) {
    e.preventDefault();
    var state_id = $(this).val();
    if (state_id != '') {
        $.ajax({
            url: base_url + '/get-cities/' + state_id,
            method: "GET",
            success: function (response) {
                $('#edit_city_id').html(response);
                $('#edit_city_id').selectpicker('refresh');
            },
            error: function (response) {
                console.log('error');
            },
            complete: function () {
                //console.log('complete');
            }
        });
    }
});


function showAjaxMessage(type = 'success', message = '') {
    const cls = type === 'success' ? 'alert-success' : 'alert-danger';

    let $box = $('#ajax-message-box');

    // Create container once
    if (!$box.length) {
        $box = $(`
            <div id="ajax-message-box"
                 style="position:fixed;top:20px;right:20px;z-index:2000;min-width:280px;max-width:420px;">
            </div>
        `).appendTo('body');
    }

    const safeMessage = $('<div>').text(message).html();

    const $alert = $(`
        <div class="alert ${cls} alert-dismissible fade show shadow-sm mb-2" role="alert">
            ${safeMessage}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);

    $box.append($alert);

    // Auto close
    setTimeout(() => {
        $alert.alert('close');
    }, 2500);
}

function togglePreview(prefix, src = '') {
    $(`#${prefix}-preview`).attr('src', src).toggleClass('d-none', !src);
    $(`#${prefix}-placeholder`).toggleClass('d-none', !!src);

    if (!src) {
        $(`#${prefix}-input`).val('');
    }
}

function initImageUpload(prefix) {

    // IMAGE CHANGE
    $(document).on('change', `#${prefix}-input`, function () {

        let file = this.files?.[0];

        if (!file) return togglePreview(prefix);

        if (file.size > 5 * 1024 * 1024) {
            showAjaxMessage('error', 'Image must be less than 5MB');
            return togglePreview(prefix);
        }

        if (!file.type.startsWith('image/')) {
            showAjaxMessage('error', 'Invalid image file');
            return togglePreview(prefix);
        }

        // RESET REMOVE FLAG
        $(`#${prefix}-remove-image`).val(0);

        let reader = new FileReader();
        reader.onload = e => togglePreview(prefix, e.target.result);
        reader.readAsDataURL(file);
    });

    // REMOVE IMAGE
    $(document).on('click', `#${prefix}-remove-button`, function (e) {
        e.preventDefault();

        togglePreview(prefix);

        // SET REMOVE FLAG
        $(`#${prefix}-remove-image`).val(1);
    });
}


function formatTime(time) {
    if (!time || time === 'null') return '';

    let match = String(time).match(/(\d{1,2}):(\d{2})(?::\d{2})?\s*([AP]M)?/i);
    if (!match) return '';

    let [_, h, m, ampm] = match;
    h = parseInt(h, 10);

    if (ampm) {
        ampm = ampm.toUpperCase();
        if (ampm === 'PM' && h < 12) h += 12;
        if (ampm === 'AM' && h === 12) h = 0;
    }

    let val = h.toString().padStart(2, '0') + ':' + m;
    return val === '00:00' ? '' : val;
}

function confirmPopup(actionUrl) {
    if ($('#delete_modal').length) {
        $('#delete_modal form').first().attr('action', actionUrl || '');
        $('#delete_modal').modal('show');
    }
}

