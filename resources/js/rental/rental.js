$(document).ready(function () {

    let carData = [];

    // Set default values
    let today = new Date();
    let pickupDate = today.toISOString().split('T')[0];

    let dropDate = new Date();
    dropDate.setDate(dropDate.getDate() + 3);
    let dropOffDate = dropDate.toISOString().split('T')[0];

    $("input[name='pickUpDate']").val(pickupDate);
    $("input[name='dropOffDate']").val(dropOffDate);

    $("input[name='pickUpTime']").val("10:00");
    $("input[name='dropOffTime']").val("10:00");

    // Search button click
    // $("form").on("submit", function (e) {

    //     e.preventDefault();

    //     searchCars();

    // });


    // function searchCars()
    // {
    //     let pickUpId = $("#pickUpId").val();
    //     let pickUpDate = $("input[name='pickUpDate']").val();
    //     let pickUpTime = $("input[name='pickUpTime']").val();
    //     let dropOffDate = $("input[name='dropOffDate']").val();
    //     let dropOffTime = $("input[name='dropOffTime']").val();

    //     if (pickUpId == "") {

    //         Swal.fire({
    //             icon: "warning",
    //             title: "Pickup Location Required",
    //             text: "Please select a pickup location."
    //         });

    //         return;
    //     }

    //     startLoader();

    //     $.ajax({

    //         url: "/car-search",

    //         type: "POST",

    //         contentType: "application/json",

    //         headers: {
    //             "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    //             "Accept": "application/json"
    //         },

    //         data: JSON.stringify({

    //             pickUpId: pickUpId,
    //             pickUpDate: pickUpDate,
    //             pickUpTime: pickUpTime,
    //             dropOffDate: dropOffDate,
    //             dropOffTime: dropOffTime,

    //             dropOffId: "",
    //             sortBy: "recommended",
    //             driverAge: 30,
    //             carType: "",
    //             supplier: "",
    //             transmission: "",
    //             units: "metric",
    //             languageCode: "en-us",
    //             currencyCode: "USD",
    //             countryFlag: "us"

    //         }),

    //         success: function (res) {

    //             stopLoader();

    //             console.log("API Response", res);

    //             if (res.status) {

    //                 carData = res.data;

    //                 console.log(carData);

    //                 // renderCars();

    //             } else {

    //                 Swal.fire({
    //                     icon: "error",
    //                     title: "No Cars Found",
    //                     text: "No cars are available for the selected dates."
    //                 });

    //             }

    //         },

    //         error: function (xhr) {

    //             stopLoader();

    //             console.log(xhr.responseText);

    //             Swal.fire({
    //                 icon: "error",
    //                 title: "Error",
    //                 text: "Unable to fetch available cars."
    //             });

    //         }

    //     });

    // }


    let pickupTimer;

    $("#pickup_location").on("keyup", function () {

        clearTimeout(pickupTimer);

        let query = $(this).val().trim();

        if (query.length < 3) {
            $("#pickupSuggestions").hide().empty();
            return;
        }

        pickupTimer = setTimeout(function () {

            $.ajax({

                url: "/car/auto-complete",

                type: "GET",

                data: {
                    query: query
                },

                success: function (res) {

                    console.log(res);

                    let locations = res.data.data;

                    let html = "";

                    if (!locations.length) {

                        html = `
                            <div class="p-4 text-gray-500">
                                No locations found
                            </div>
                        `;

                    } else {

                        $.each(locations, function (i, item) {

                            let icon = item.type === "airport"
                                ? "fa-plane"
                                : "fa-city";

                            html += `

                                <div
                                    class="pickup-item flex items-start gap-4 p-4 hover:bg-gray-100 cursor-pointer border-b"
                                    data-id="${item.id}"
                                    data-name="${item.name}">

                                    <i class="fa-solid ${icon} mt-1 text-gray-500"></i>

                                    <div>

                                        <div class="font-semibold text-gray-900">
                                            ${item.title}
                                        </div>

                                        <div class="text-sm text-gray-500">
                                            ${item.subtitle}
                                        </div>

                                    </div>

                                </div>

                            `;

                        });

                    }

                    $("#pickupSuggestions")
                        .html(html)
                        .show();

                },

                error: function (xhr) {

                    console.log(xhr.responseText);

                }

            });

        }, 300);

    });

    $(document).on("click", ".pickup-item", function () {

        let id = $(this).data("id");

        let name = $(this).data("name");

        $("#pickup_location").val(name);

        $("#pickUpId").val(id);

        $("#pickupSuggestions").hide();

        console.log("Selected ID:", id);

    });

    $("#toggleDropOff").click(function () {

        $("#dropoffSection").slideToggle(200);

        $(this).toggleClass("bg-green-600 text-white");

    });

    let dropTimeout;

$("#dropoff_location").on("keyup", function () {

    clearTimeout(dropTimeout);

    let query = $(this).val();

    if (query.length < 3) {
        $("#dropoffSuggestions").hide().empty();
        return;
    }

    dropTimeout = setTimeout(function () {

        $.ajax({
            url: "/car/auto-complete",
            type: "GET",
            data: {
                query: query
            },
            success: function (res) {

                if (!res.status || !res.data.data.length) {
                    $("#dropoffSuggestions").hide();
                    return;
                }

                let html = "";

                $.each(res.data.data, function (i, item) {

                    let icon = item.type == "airport"
                        ? "fa-plane"
                        : "fa-city";

                    html += `
                        <div class="dropoff-item cursor-pointer hover:bg-gray-100 p-4 border-b"
                             data-id="${item.id}"
                             data-name="${item.name}">

                            <div class="flex items-start">

                                <i class="fa-solid ${icon} text-gray-500 mt-1 mr-4"></i>

                                <div>

                                    <div class="font-semibold">
                                        ${item.name}
                                    </div>

                                    <div class="text-sm text-gray-500">
                                        ${item.subtitle}
                                    </div>

                                </div>

                            </div>

                        </div>
                    `;
                });

                $("#dropoffSuggestions")
                    .html(html)
                    .show();
            }
        });

    }, 300);

});

$(document).on("click", ".dropoff-item", function () {

    $("#dropoff_location").val($(this).data("name"));

    $("#dropOffId").val($(this).data("id"));

    $("#dropoffSuggestions").hide();

});


$(document).click(function (e) {

    if (!$(e.target).closest("#dropoff_location,#dropoffSuggestions").length) {
        $("#dropoffSuggestions").hide();
    }

});

$("#toggleDropOff").click(function () {

    $(this).hide();

    $("#dropoffWrapper")
        .removeClass("hidden")
        .hide()
        .fadeIn(200);

    $("#dropoff_location").focus();

});

});

$(document).ready(function () {

    window.startLoader = function () {
        $("#topLoader").css({ width: "30%" });

        setTimeout(() => {
            $("#topLoader").css({ width: "70%" });
        }, 300);
    };

    window.stopLoader = function () {
        $("#topLoader").css({ width: "100%" });

        setTimeout(() => {
            $("#topLoader").css({ width: "0%" });
        }, 300);
    };

});