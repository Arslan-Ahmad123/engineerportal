<link rel="stylesheet" href="{{ asset('inteltelphone/css/intlTelInput.min.css') }}">
<style>
    @media only screen and (max-width: 575.98px) {
        .navbrand_logo {
            position: relative;
            left: 25%;
        }
    }
</style>
<!-- Page Content -->
<div class="content topsection">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-8 offset-md-2">

                <!-- Register Content -->
                <div class="account-content">
                    <div class="row align-items-center justify-content-center">
                        @php
                            $currentURL = Route::current()->getName();
                            $previousURL = URL()->previous();
                            
                        @endphp
                        @if ($currentURL == 'user_register')
                            <input type="text" name="cityname" value="{{ $city_name }}" hidden>
                            <input type="text" name="engtype" value="{{ $eng_type }}" hidden>
                        @endif
                        <!--   <div class="col-md-7 col-lg-6 login-left">
                            <img src="{{ asset('newpanel/assets/img/login-banner.jpg') }}" class="img-fluid"
                                alt="Doccure Register">-->
                    </div>
                    <div class="col-md-10 col-lg-8 col-sm-12 login-right mx-auto py-5"
                        style="box-shadow: 0px 0px 15px rgb(17 76 183 / 42%); margin-bottom: 100px;margin-top: 40px;">
                        <div class="login-header" style="text-align:center;font-size:25px;font-weight:500">
                            @if($currentURL=='userbankdetail')
                            <h2>User Bank Detail</h2>
                            @else 
                            <h2>Engineer Bank Detail</h2>
                            @endif

                        </div>
                        <x-guest-layout>
                            <!-- Validation Errors -->
                            <x-auth-validation-errors class="mb-4" :errors="$errors" />
                            <!-- Register Form -->
                            <form method="POST" action="{{ $currentURL=='userbankdetail'?route('userbankdetail'):route('engrbankdetail') }}" enctype="multipart/form-data"
                                class="contact-form">
                                @csrf
                                <div class="">
                                    <div class="mt-4">
                                        <x-label style="font-weight: 600;color: black !important;" for="card_number" :value="__('Card Number')" />
                                        
                                        <x-input name="card_number" id="card_number" type="tel" inputmode="numeric" maxlength="19" placeholder="xxxx xxxx xxxx xxxx" class="block w-full" :required="__('required')" value='{{Auth::user()->card_number}}'/>
                                    </div>
                                    <div class="mt-4">
                                        <x-label style="font-weight: 600;color: black !important;" for="expiry_date" :value="__('Expiry Date')" /> 
                                        <x-input  name="expiry_date" id="expiry_date" type="date" placeholder="Expiry Date" class="block w-full" :required="__('required')" value='{{Auth::user()->card_exp_date}}'/>
                                        
                                    </div>
                                    <div class="mt-4">
                                        <x-label style="font-weight: 600;color: black !important;" for="security_code" :value="__('Security Code')" />
                                        <x-input name="security_code" id="security_code" type="text" placeholder="Security Code" class="block w-full" :required="__('required')" value='{{Auth::user()->security_code}}'/>
                                    </div>
                                    <div class="mt-4">
                                        <x-label style="font-weight: 600;color: black !important;" for="card_pin" :value="__('Card Pin')" />
                                        <x-input name="card_pin" id="card_pin" type="number" placeholder="Card Pin" class="block w-full" :required="__('required')" value='{{Auth::user()->card_pin}}'/>
                                        
                                    </div>
                                    <div class="form-navigation mb-4">
                                        @if($previousURL!='https://engineerportal.obuy.pk/user_regis')
                                        @if(Auth::user()->card_number)
                                            <button type="submit" style="background-color: #15558d !important;color:white;"
                                            class="btn bg-success float-right mt-3" id="registerbtn">Update</button>
                                        @else
                                            <button type="submit" style="background-color: #15558d !important;color:white;"
                                            class="btn bg-success float-right mt-3" id="registerbtn">Save</button>
                                        <a href="{{route('indexpage')}}">
                                            </a>
                                        @endif
                                        @else
                                        @if(Auth::user()->card_number)
                                            <button type="submit" style="background-color: #15558d !important;color:white;"
                                            class="btn bg-success float-right mt-3" id="registerbtn">Update</button>
                                        @else
                                            <button type="submit" style="background-color: #15558d !important;color:white;"
                                            class="btn bg-success float-right mt-3" id="registerbtn">Register</button>
                                        <a href="{{route('indexpage')}}"><button type="button" style="background-color: #15558d !important;color:white;"
                                            class="btn bg-success float-right  mt-3 mr-2" id="registerbtn">Skip</button>
                                            </a>
                                        @endif
                                        @endif
                                    </div>
                                    <input type="hidden" name="city" id="city">
                                    <input type="hidden" name="state" id="state">
                                    <input type="hidden" name="country" id="country">
                                    <input type="hidden" name="short_country" id="shortcountry">
                                    <input type="hidden" name="addres" id="addres">
                                    <input type="hidden" name="subcity" id="locality">
                                    <div>
                                        {{-- <x-label for="longitude" style="margin-bottom:5px" :value="__('Longitude')" /> --}}
                                        <x-input style="margin-bottom:10px" class="block  w-full" type="number"
                                            step="any" name="longitude" id="longitude" :value="old('longitude')"
                                            required  hidden/>
                                    </div>
                                    {{-- <input type="text" name="longitude" id="longitude"  readonly> 
                                            <input type="text" name="latitude" id="latitude"  readonly> --}}
                                </div>
                                {{-- @if ($currentURL == 'engregister')
                                        {{-- <div class="form-section">
                                            <!-- Engineer category -->
                                            <div>
                                                <x-label for="engrcategory" style="margin-bottom:5px"
                                                    :value="__('Engineer Category')" />
                                                <select class="rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 block mt-1 w-full" name="engrcategory" id="engrcategory">
                                                    <option value="">Select Engineer category</option>
                                                    @php
                                                        $category = App\Models\engCategory::get();
                                                    @endphp
                                                    @foreach ($category as $category)
                                                        <option value="{{ $category->id }}">
                                                            {{ $category->engrcategory }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- Education -->
                                            <div class="mt-1">
                                                <x-label for="education" style="margin-bottom:5px" :value="__('Degree')" />
                                                <x-input id="education" style="margin-bottom:10px" class="block  w-full"
                                                    type="text" name="education" :value="old('education')" required
                                                    autofocus />
                                            </div>
                                            <!-- University -->
                                            <div>
                                                <x-label for="university" :value="__('Univertsity')" />
                                                <x-input id="university" class="block mt-2 w-full" type="text"
                                                    name="university" :value="old('specialize')" required autofocus />
                                            </div>
                                            <!-- University -->
                                            <div>
                                                <x-label for="degreestartend" :value="__('Degree Date')" />
                                                <span>Start Date</span><input id="degreestart" class="mt-2 ml-2 w-25 "
                                                    style="border-radius: 5px" type="number" name="degreestart"
                                                    :value="old('degreestart')" required autofocus />
                                                <span class="ml-3">End Date </span><input id="degreeend"
                                                    class="mt-2 ml-2 w-25" style="border-radius: 5px" type="number"
                                                    name="degreeend" :value="old('degreeend')" required autofocus />
                                            </div>
                                            <!-- specialize -->
                                            <div>
                                                <x-label for="specialize" :value="__('Specialize Field')" />
                                                <x-input id="specialize" class="block mt-2 w-full" type="text"
                                                    name="specialize" :value="old('specialize')" required autofocus />
                                            </div>
                                        </div> --}}
                                {{-- <div class="form-section">
                                            <div class="mt-4">
                                                <x-label for="aboutme" :value="__('About Me')" />
                                                <textarea id="aboutme" row="4" class="block mt-1 form-control w-full" type="text" name="aboutme"
                                                    required></textarea>
                                            </div>
                                            <!-- Experience -->
                                            <div class="mt-1">
                                                <x-label for="experience" :value="__('Experience')" />
                                                <x-input id="experience" class="block mt-1 w-full" type="number"
                                                    name="experience" :value="old('experience')" required />
                                            </div>

                                            <!-- current company -->
                                            <div class="mt-1">
                                                <x-label for="currentcomp" :value="__('Current Company')" />
                                                <x-input id="currentcomp" class="block mt-1 w-full" type="text"
                                                    name="currentcomp" required />
                                            </div>
                                            <!-- charge par hour -->
                                            <div class="mt-1">
                                                <x-label for="chargeperhour" :value="__('Charge Per Hour')" />
                                                <x-input id="chargeperhour" class="block mt-1 w-full" type="number"
                                                    name="chargeperhour" required />
                                            </div>
                                        </div> 
                                    @endif --}}
                                {{-- <div class="form-section">

                                        <!-- Email Address -->
                                        <div class="mt-4">
                                            <x-label for="email" :value="__('Email')" />
                                            <x-input id="email" class="block mt-1 w-full" type="email"
                                                name="email" :value="old('email')" required />
                                        </div>
                                        <!-- Password -->
                                        <div class="mt-4">
                                            <x-label for="password" :value="__('Password')" />
                                            <x-input id="password" class="block mt-1 w-full" type="password"
                                                name="password" required autocomplete="new-password" />
                                        </div>
                                        <!-- Confirm Password -->
                                        <div class="mt-4">
                                            <x-label for="password_confirmation" :value="__('Confirm Password')" />

                                            <x-input id="password_confirmation" class="block mt-1 w-full"
                                                type="password" name="password_confirmation" required />
                                        </div>

                                        {{-- <div class="flex items-center justify-end mt-4">
                                                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                                                        {{ __('Already registered?') }}
                                                </a>
                                                <x-button class="ml-4">
                                                        {{ __('Register') }}
                                                </x-button>
                                            </div>  --
                                    </div> --}}





                            </form>
                            <div id="map"></div>

                        </x-guest-layout>
                        <!-- /Register Form -->

                    </div>
                </div>
            </div>
            <!-- /Register Content -->

        </div>
    </div>

</div>

</div>
<!-- /Page Content -->
@push('customscript')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput-jquery.js" integrity="sha512-/acYLNZxNREFFLiu9TPezQUnMP/n9JTKYJJ/nC5JbW1Cpw8wT2hfV0+StgBnut/dCFxYHitlYdQjKRfkNMj+og==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js"
        integrity="sha512-eyHL1atYNycXNXZMDndxrDhNAegH2BDWt1TmkXJPoGf1WLlNYt08CSjkqF5lnCRmdm3IrkHid8s2jOUY4NIZVQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('inteltelphone/js/intlTelInput.js') }}"></script>
    <script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAiMIYi9c1Yo8KSpzngUpHO537u0VkZwvY&callback=initMap&v=weekly&channel=2&libraries=geometry,places"
    async></script>
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js" integrity="sha512-+gShyB8GWoOiXNwOlBaYXdLTiZt10Iy6xjACGadpqMs20aJOoh+PJt3bwUVA6Cefe7yF7vblX6QwyXZiVwTWGg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
    <script>
        document.getElementById('card_number').addEventListener('input', function (e) {
        e.target.value = e.target.value.replace(/[^\dA-Z]/g, '').replace(/(.{4})/g, '$1 ').trim();
        });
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
    
    </script>
@endpush
