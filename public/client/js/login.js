$(document).ready(function () {
    $(document).on("click", ".login-form-button", function (e) {
        e.preventDefault();
        let form = $(this).closest("form");
        let action = form.attr("action");
        let data = form.serialize();
        $(document).find(".error").html("");

        $.ajax({
            url: action,
            type: "post",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            data: data,
            dataType: "json",
            beforeSend: function () {
                $('.login-form-button').attr("disabled", "disabled");
            },
            success: function (response) {
                if (response.success) {
                    const currentUrl = window.location.href;
                    const lastSegment = currentUrl.split("/").pop();
                    if (lastSegment.toLowerCase() === "login") {
                        window.location.href = "/";
                        showSweetAlert("success", response.message);
                    } else {
                        window.location.reload();
                    }
                } else if (response.token) {
                    $("#login-form").addClass("d-none");
                    $("#otp-form").removeClass("d-none");
                    $("#otp-form")
                        .find('input[name="token"]')
                        .val(response.token);
                    showSweetAlert("info", response.message);
                } else if (response.info) {
                    showSweetAlert("info", response.message);
                }
            },
            error: function (xhr) {
                if(xhr.responseJSON.error == true) {
                    showSweetAlert("error", xhr.responseJSON.message);
                }
                if (xhr.status == 422) {
                    let errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach((key) => {
                        form.find(`#error-${key}`).text(errors[key]);
                    });

                    return true;
                }
                console.log(xhr);
            },
            complete: function() {
                $('.login-form-button').removeAttr("disabled", false);
            }
        });
    });

    $(document).on("click", ".register-form-button", function (e) {
        e.preventDefault();
        let form = $(this).closest("form");
        let action = form.attr("action");
        let data = form.serialize();
        $(document).find(".error").html("");
        $.ajax({
            url: action,
            type: "post",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            data: data,
            dataType: "json",
            beforeSend: function () {
                $('.register-form-button').attr("disabled", "disabled");
            },
            success: function (response) {
                if (response.token) {
                    $("#register-user").addClass("d-none");
                    showSweetAlert("success", response.message);
                    let otpForm = $("#otp-form");
                    otpForm.find('input[name="token"]').val(response.token);

                    otpForm.removeClass("d-none").addClass("show");
                } else if (response.error) {
                    console.log(response.error);
                }
            },
            error: function (xhr) {
                if(xhr.responseJSON.error == true) {
                    showSweetAlert("error", xhr.responseJSON.message);
                }
                if (xhr.status == 422) {
                    let errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach((key) => {
                        form.find(`#error-${key}`).text(errors[key]);
                    });

                    return true;
                }
                console.log(xhr);
            },
            complete: function() {
                $('.register-form-button').removeAttr("disabled", false);
            }
        });
    });
    
    $(document).on("click", ".otp-form-button", function (e) {
        e.preventDefault();
        let form = $(this).closest("form");
        let action = form.attr("action");
        let data = form.serialize();
        $(document).find(".error").html("");

        $.ajax({
            url: action,
            type: "post",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            data: data,
            dataType: "json",
            beforeSend: function () {
                $('.otp-form-button').attr("disabled", "disabled");
            },
            success: function (response) {
                if (response.success) {
                    window.history.replaceState(
                        {},
                        document.title,
                        window.location.pathname
                    );
                    window.location.reload();
                } else if (response.error) {
                    showSweetAlert("error", response.message);
                }
            },
            error: function (xhr) {
                if (xhr.status == 422) {
                    let errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach((key) => {
                        $(`#error-${key}`).text(errors[key]);
                    });

                    return true;
                }
                console.log(xhr);
            },
            complete: function() {
                $('.otp-form-button').removeAttr("disabled", false);
            }
        });
    });

   $(document).on("click", ".address-submitBtn", function () {
        var btn = $(this);
        var old_val = btn.val();
        var form = btn.closest('form');
        var formData = new FormData(form[0]);
        var submitUrl = btn.data('url') || saveUrl;

        $.ajax({
            url: submitUrl,
            type: 'POST',
            dataType: 'json',
            data: formData,
            contentType: false,
            cache: false,
            processData: false,

            beforeSend: function () {
                $('.address-submitBtn').attr("disabled", "disabled");
            },

            success: function (response) {
                btn.val(old_val);

                $('.btn').removeAttr("disabled");

                if (response.success) {
                    showSweetAlert("success", response.message);
                    $('#loadModal').modal('hide');
                    window.location.href = window.location.href.includes("/#address")
                        ? window.location.href
                        : window.location.href + "/#address";
                } else {
                    showSweetAlert("info", response.message);
                }
            },

            error: function (xhr) {
                btn.val(old_val);
                $('.btn').removeAttr("disabled");

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach((key) => {
                        $(`#error-${key}`).text(errors[key][0]);
                    });
                } else {
                    alert("Unexpected error: " + xhr.status);
                }
            },
            complete: function() {
                $('.address-submitBtn').removeAttr("disabled", false);
            }
        });
    });

    $(document).on("click", ".btn-delete-address", function () {
        let id = $(this).data("id");

        Swal.fire({
            title: "Are you sure?",
            text: "You will not be able to recover this address!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/${id}/user-address-delete`,
                    type: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                    beforeSend: function () {
                        $('.btn-delete-address').attr("disabled", "disabled");
                    },
                    success: function (response) {
                        if (response.success) {
                            let currentUrl = window.location.href;
                            let queryParam = "?type=address";
                            Swal.fire(
                                "Deleted!",
                                response.message,
                                "success"
                            ).then(() => {
                                if (!currentUrl.includes(queryParam)) {
                                    currentUrl += `${queryParam}`;
                                }
                                window.location.href = currentUrl;
                            });
                        } else {
                            Swal.fire("Error", response.message, "error");
                        }
                    },
                    error: function (xhr) {
                        console.error("Error:", xhr);
                        Swal.fire(
                            "Error",
                            "An error occurred while trying to delete the address.",
                            "error"
                        );
                    },
                    complete: function() {
                        $('.btn-delete-address').removeAttr("disabled", false);
                    }
                });
            }
        });
    });

    $('.loadModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget)
        var action = button.data('action')
        var url    = button.data('url');
        if (!url) {
            return false;
        }

        var modal = $(this)
        modal.find('.modal-title').text(action)
        $.ajax({
            type: "Get",
            url: url,
            beforeSend: function() {
                modal.find('.modal-body').html("<h4 class='text-center'>Loading...</h4>");
            },
            success: function(data) {
                modal.find('.modal-body').html(data);
                setTimeout(function () {
                    var input = modal.find('input[type=text], input[type=number], textarea').filter(':enabled:visible:first');
                    input.focus();
                
                    var val = input.val(); //store the value of the element
                    input.val(''); //clear the value of the element
                    input.val(val); //set that value back.
                }, 500);
            },
            error: function(xhr, status, result) {
                modal.find('.modal-body').html(result);
            }
        });

    });
});
