
$(document).on('submit', '.database_operation_from', function(e) {

    e.preventDefault();

    const url = $(this).attr('data-url');
    const data = $(this).serialize();

    console.log("URL:", url);
    console.log("DATA:", data);

    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        dataType: 'json',

        success: function(fb) {

            console.log("PHP RESPONSE:", fb);

            if (fb.status == 'true') {
                alert("Data Successfully Inserted");
                window.location.href();
            } else {
                alert("Please Try Again");
            }
        },

        error: function(xhr, status, error) {

            console.log("AJAX STATUS:", status);
            console.log("ERROR:", error);
            console.log("PHP RESPONSE:", xhr.responseText);

            alert("PHP cevabında hata var. F12 Console bölümünü kontrol et.");
        }
    });

});
