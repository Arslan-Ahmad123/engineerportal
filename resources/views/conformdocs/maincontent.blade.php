<style>
    @media only screen and (min-width: 992px) {
        #footer {
            position: static;
            bottom: 0%;
            transform: translateY(12px);
            width: 100%;
        }

        .topsection {
            margin-top: 0px;
            box-sizing: border-box;
            padding-top: 120px;
            padding-bottom: 15px;
        }
    }

    @media only screen and (max-width: 575.98px) {
        .navbrand_logo {
            position: relative;
            left: 25vw;
        }
    }

    #footer {
        transform: translateY(25px);
        padding: 40px !important;
    }

    #formstyle {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial,
            "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
    }

    #imgstyle {
        box-shadow: 0px 0px 15px rgb(17 76 183 / 42%) !important;
    }

    #submitstyle {
        background-color: #15558d !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial,
            "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
        font-weight: 500 !important;
        font-size: 15px !important;
        height: 42px !important;
    }
</style>
<script>
    // function myFunction1(event) {
    //     var type=getExtension(event.target.value);
    //     console.log(type);
    //     if(type!='pdf' && type!='docx' ) {
    //         console.log("please change your file type to pdf or docx");
    //         event.target.value='';
    //     }
    // }
    function getExtension(filename) {
        var parts = filename.split('.');
        return parts[parts.length - 1];
    }
</script>

<!-- Page Content -->
<div class="content topsection">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-8 offset-md-2">

                <!-- Login Tab Content -->
                <div class="account-content">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-md-7 col-lg-6 login-left">
                            <img id="imgstyle" src="{{ asset('newpanel/assets/img/login-banner.jpg') }}" class="img-fluid"
                                alt="Doccure Login">
                        </div>
                        <div class="col-md-12 col-lg-6 login-right">
                            <div class="login-header">
                                <h3>ENGINEER DOCUMENTATION</h3>
                            </div>
                            <x-guest-layout>
                                <!-- Session Status -->
                                <x-auth-session-status class="mb-4" :status="session('status')" />

                                <!-- Validation Errors -->
                                <x-auth-validation-errors class="mb-4" :errors="$errors" />
                                <div>
                                    <form id="formstyle" action="" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <!-- Email Address -->

                                        {{-- <!-- Password -->
                                        <div class="my-4">
                                            <x-label for="conformemail" :value="__('Conform Email')" />

                                            <x-input id="conformemail" class="block mt-1 w-full form-controller"
                                                            type="conformemail"
                                                            name="conformemail"
                                                            required autocomplete="current-password" />
                                        </div> --}}

                                        <div class="my-4">
                                            <x-label for="engr_cv" :value="__('CV Upload')"
                                                style="color:black;font-weight: bold;" />

                                            <x-input id="engr_cv" class="block mt-1 w-full" type="file"
                                                accept="image/*" name="engr_cv" :value="old('engr_cv')"
                                                autofocus  />
                                        </div>
                                        {{-- Certificates --}}
                                        <div class="my-4">
                                            <x-label for="engr_certif" :value="__('Certificates Upload')"
                                                style="color:black;font-weight: bold;" />

                                            <x-input id="engr_certif" class="block mt-1 w-full" type="file"
                                                accept="image/*" name="engr_certif[]" :value="old('engr_cv')"
                                                autofocus :multiple="__('multiple')" />
                                        </div>
                                        <div class="my-4">
                                            {{-- Experience --}}
                                            <x-label for="engr_exper" :value="__('Experience Letter Upload')"
                                                style="color:black;font-weight: bold;" />

                                            <x-input id="engr_exper" class="block mt-1 w-full" type="file"
                                                accept="image/*" name="engr_exper[]" :value="old('engr_cv')" required
                                                autofocus :multiple="__('multiple')"/>
                                        </div>
                                        <div class="mt-4">
                                            <x-label for="workplace" :value="__('Job Workplace Type')"
                                                style="color:black;font-weight: bold;" />
                                            <select
                                                class="rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 block mt-1 w-full"
                                                name="workplace" id="workplace" required>
                                                <option value="">Job Work Place</option>
                                                <option value="onsite">On Site</option>
                                                <option value="remote">Remote</option>
                                            </select>
                                        </div>
                                        <div class="mt-4">
                                            <x-label for="jobtype" :value="__('Job  Type')"
                                                style="color:black;font-weight: bold;" />
                                            <select
                                                class="rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 block mt-1 w-full"
                                                name="jobtype" id="jobtype" required>
                                                <option value="">Select Job Type</option>
                                                <option value="full">Full Time</option>
                                                <option value="part">Part Time</option>
                                                <option value="contract">Contrat Base</option>
                                            </select>
                                        </div>
                                        <div class="my-4">
                                            <x-label for="description" :value="__('About')"
                                                style="color:black;font-weight: bold;" />
                                            <textarea placeholder="Write Here About Your Self!! "
                                                class="rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 block mt-1 w-full"
                                                name="description" id="description" cols="30" rows="4"></textarea>
                                            {{-- <x-input id="conformemail" class="block mt-1 w-full form-controller"
                                                            type="conformemail"
                                                            name="conformemail"
                                                            required autocomplete="current-password" /> --}}
                                        </div>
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
                                        {{-- <div class="my-4">
                                            <x-label for="engr_ed" :value="__('Education')" />

                                            <x-input id="engr_ed" class="block mt-1 w-full" type="text" name="engr_ed" :value="old('engr_ed')" required autofocus />
                                        </div> --}}
                                        <!-- Remember Me -->
                                        {{-- <div class="block mt-4">
                                            <label for="resen" class="inline-flex items-center">
                                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="remember">
                                                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                                            </label>
                                        </div> --}}

                                        <div class="flex items-center justify-end ">
                                            {{-- @if (Route::has('password.request'))
                                                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                                                    {{ __('Forgot your password?') }}
                                                </a>
                                            @endif --}}

                                            <x-button id="submitstyle" class="ml-5 input mt-2" 
                                                formaction="{{ route('engrdocsmentation') }}">
                                                {{ __('Submit') }}
                                            </x-button>
                                        </div>
                                    </form>


                            </x-guest-layout>
                        </div>
                    </div>
                </div>
                <!-- /Login Tab Content -->

            </div>
        </div>

    </div>

</div>
<!-- /Page Content -->
