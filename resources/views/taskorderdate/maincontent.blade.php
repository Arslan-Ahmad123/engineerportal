<!--<div class="modal" role="dialog" id="orderdetail_modal" aria-labelledby="myModalLabel" aria-hidden="true">-->
<!--    <div class="modal-dialog" role="document">-->
<!--        <div class="modal-content">-->
<!--            <div class="modal-header">-->
<!--                <h5 class="modal-title">Book Order Modal</h5>-->
<!--                <button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
<!--                    <span aria-hidden="true">&times;</span>-->
<!--                </button>-->
<!--            </div>-->
<style> 
.pac-container {
    margin-top:-50px;
}
</style>
            <div class="container form my-5" style="padding-top:100px">
            <form action="{{ route('place_order') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="selectdateorder">Task</label>
                            @php
                            $tasks=\App\Models\task::all();
                            @endphp
                        <select class="form-control" name="order_task" id="order_task" required="true">
                            <option value="">Select Task</option>
                            @if(count($tasks)>0)
                                @foreach($tasks as $task)
                                    <option value="{{$task->id}}">{{$task->taskname}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="selectdateorder">Select Date</label>
                        <input class="form-control" type="date" name="order_date" id="order_date"
                            min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required="true">
                        <!--<input class="form-control" type="text" value="" name="engr_id" hidden>-->

                    </div>
                    <div class="form-group">
                        <label for="selectdateorder">Select Time</label>
                        <input class="form-control" type="time" name="order_time" id="selectdateorder" value="" required>
                    </div>
                    <div class="form-group">
                        <label for="order_location">Select Location</label>
                        <input class="form-control block w-full" type="text" onblur="getcordinataddress()" name="order_location" id="address" value="" placeholder="Search location" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Place Order</button>
                    {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> --}}
                </div>
            </form>
</div>
        </div>
<!--    </div>-->
<!--</div>-->
@push('childscript')
   <script src="{{ asset('inteltelphone/js/intlTelInput.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    {{-- <script type="text/javascript" src="/js/bootstrap.js"></script> --}}
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAiMIYi9c1Yo8KSpzngUpHO537u0VkZwvY&callback=initMap&v=weekly&channel=2&libraries=geometry,places"
        async></script> 
           <script>
        var input = document.querySelector("#mobile");
        intlTelInput(input, {
            initialCountry: "pk",
            geoIpLookup: function(success, failure) {
                $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "";
                    success(countryCode);
                });
            },
            utilsScript: "{{ asset('inteltelphone/js/utils.js') }}",
        });

        function showbtn(id) {
            if (id == 'loginbtn') {
                $('#engrbtn').hide('slow');
                $('#clientbtn').hide('slow');
                $('#loginbtn').toggle('slow');
            } else if (id == 'engrbtn') {
                $('#engrbtn').toggle('slow');
                $('#clientbtn').hide('slow');
                $('#loginbtn').hide('slow');
            } else {
                $('#engrbtn').hide('slow');
                $('#clientbtn').toggle('slow');
                $('#loginbtn').hide('slow');
            }
        }
        $(document).on("click", "#mobile_btn", function() {
            console.log("Arfan");
            $(".main-wrapper").toggleClass("slide-nav");
            $(".sidebar-overlay").toggleClass("opened");
            $("html").addClass("menu-opened");
            return false;
        });
        $(document).on("click", "#menu_close", function() {
            $("html").removeClass("menu-opened");
            $(".sidebar-overlay").removeClass("opened");
            $("main-wrapper").removeClass("slide-nav");
        });

        const success = (position) => {
            latd = position.coords.latitude;
            lond = position.coords.longitude;
            $('#latitude').val(latd);
            $('#longitude').val(lond);

            $('#addressdiv').hide();
            document.getElementById('address').removeAttribute('required');
            const geocoder = new google.maps.Geocoder();
                geocodeLatLng(geocoder,latd,lond);
                document.getElementById('registerbtn').disabled = false;


        }
        const error = () => {
            $('#addressdiv').show();

        }
        navigator.geolocation.getCurrentPosition(success, error);
        navigator.permissions.query({
            name: 'geolocation'
        }).then(function(result) {
            // Will return ['granted', 'prompt', 'denied']
            if (result.state == 'denied') {

                
               
            }
            if (result.state == 'granted') {
                
               
                

            }

        });

        $(function() {
            var $sections = $('.form-section');

            function navigateTo(index) {
                $sections.removeClass('current').eq(index).addClass('current');
                $('.form-navigation .previous').toggle(index > 0);
                var atTheEnd = index >= $sections.length - 1;
                $('.form-navigation .next').toggle(!atTheEnd);
                $('.form-navigation [type=submit]').toggle(atTheEnd);
            }

            function curIndex() {
                return $sections.index($sections.filter('.current'));
            }

            $('.form-navigation .previous').click(function() {
                navigateTo(curIndex() - 1);
            });

            $('.form-navigation .next').click(function() {
                $('.contact-form').parsley().whenValidate({
                    group: 'block-' + curIndex()
                }).done(function() {
                    navigateTo(curIndex() + 1);
                });
            });

            $sections.each(function(index, section) {
                $(section).find(':input').attr('data-parsley-group', 'block-' + index);
            });

            navigateTo(0);
        });

        function initMap() {
          
            var input = document.getElementById('address');

const options = {
    fields: ["address_components", "geometry", "icon", "name"],
    strictBounds: false,

};
new google.maps.places.Autocomplete(input, options);


 const autocompleteContainer = document.querySelector('.pac-container');
    autocompleteContainer.classList.add('pac-container');
        };

        function getcordinataddress() {
            setTimeout(() => {
                var value_city = $('#address').val();
                if (value_city != "") {
                    var geocoder = new google.maps.Geocoder();
                    geocoder.geocode({
                        'address': value_city
                    }, function(results, status) {
                        if (status == google.maps.GeocoderStatus.OK) {
                            var Lat = results[0].geometry.location.lat();
                            var Lng = results[0].geometry.location.lng();
                            $('#latitude').val(Lat);
                            $('#longitude').val(Lng);
                            const geocoder = new google.maps.Geocoder();
                           geocodeLatLng(geocoder,Lat,Lng);
                            document.getElementById('registerbtn').disabled = false;

                        } else {
                            alert("Something got wrong " + status);
                        }
                    });
                } else {
                    $('#latitude').val('');
                    $('#latitude').val('');
                   
                }
            }, 500);

        }

        function geocodeLatLng(geocoder,lat,lon) {
           
            const latlng = {
                lat: parseFloat(lat),
                lng: parseFloat(lon),
            };

            geocoder
                .geocode({
                    location: latlng
                })
                .then((response) => {
                    if (response.results[0]) {




                        $('#addres').val(response.results[0].formatted_address)
                        for (var i = 0; i < response.results[0].address_components.length; i++) {
                            if (response.results[0].address_components[i].types[0] == "locality") {
                                //this is the object you are looking for City
                                city = response.results[0].address_components[i];

                                $('#locality').val(city.long_name)
                            }
                            if (response.results[0].address_components[i].types[0] == "administrative_area_level_1") {
                                //this is the object you are looking for State
                                region = response.results[0].address_components[i];

                                $('#state').val(region.long_name);
                            }
                            if (response.results[0].address_components[i].types[0] == "administrative_area_level_2") {
                                //this is the object you are looking for State
                                region2 = response.results[0].address_components[i];

                                $('#city').val(region2.long_name);
                            }
                            if (response.results[0].address_components[i].types[0] == "country") {
                                //this is the object you are looking for
                                country = response.results[0].address_components[i];

                                $('#country').val(country.long_name);
                                $('#shortcountry').val(country.short_name.toLowerCase());
                            }
                        }

                    } else {
                        window.alert("No results found");
                    }
                })

        }
        function role_select(){
            var role_value = $('#role').val();
            if(role_value == 'user'){
                $('#show_all_id').hide('slow');
            }else{
                $('#show_all_id').show('slow');
            }
        }
    document.getElementById('card_number').addEventListener('input', function (e) {
        e.target.value = e.target.value.replace(/[^\dA-Z]/g, '').replace(/(.{4})/g, '$1 ').trim();
    });
    </script>
@endpush
