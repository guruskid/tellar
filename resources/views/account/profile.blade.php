<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">
    <link href="{{URL('/images/favicon.png')}}" rel="icon" />
    <title>Profile - Recharge & Bill Payment</title>
    <meta name="description" content="Tellar - Recharge & Bill Payment">

    <!-- Web Fonts
============================================= -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Stylesheet
============================================= -->
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{URL('vendor/owl.carousel/assets/owl.carousel.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/daterangepicker/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div id="status">
            <div class="spinner-chase">
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
            </div>
        </div>
      </div>
    <!-- Preloader End -->

    <!-- Document Wrapper   
============================================= -->
    <div id="main-wrapper">

        <!-- Header
  ============================================= -->
        <header id="header">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">

                        <!-- Logo
          ============================================= -->
                        <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="{{URL('images/logo.png')}}"
                                    alt="Tellar" width="120" /></a></div>
                        <!-- Logo end -->

                    </div>
                    <div class="header-column justify-content-end">

                        <!-- Primary Navigation
          ============================================= -->
                        <nav class="primary-menu navbar navbar-expand-lg">
                            <div id="header-nav" class="collapse navbar-collapse">
                                <ul class="navbar-nav">
                                    <li><a href="{{URL('/')}}">Home</a></li>
                                    <li><a href="{{URL('/status')}}">Status</a></li>
                                    <li><a href="{{URL('/faq')}}">FAQs</a></li>
                                    <li><a href="{{URL('/support')}}">Support</a></li>
                                </ul>
                            </div>
                        </nav>
                        <!-- Primary Navigation end -->

                        <!-- Collapse Button
		  =============================== -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#header-nav">
                            <span></span> <span></span> <span></span> </button>
                        <div class="vr mx-2 h-25 my-auto"></div>
                        <!-- Login Signup
		  =============================== -->
                        <nav class="login-signup navbar navbar-expand">
                            <ul class="navbar-nav">
                                <li class="profile dropdown active"><a class="pe-0 dropdown-toggle" href="#"
                                        title="My Profile"><span class="d-none d-sm-inline-block">My Profile</span>
                                        <span class="user-icon ms-sm-2"><i class="fas fa-user"></i></span></a>
                                    <ul class="dropdown-menu">
                                        <li class="text-center text-3 py-2">Hi, {{ucfirst($LogUserInfo['fName'])}} {{ucfirst($LogUserInfo['lName'])}}</li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{URL('profile')}}"><i
                                                    class="fas fa-user"></i>Personal Information</a>
                                        </li>
                                        <li><a class="dropdown-item" href="{{URL('favourites')}}"><i
                                                    class="fas fa-bookmark"></i>Favourites</a></li>
                                        <li><a class="dropdown-item" href="{{URL('history')}}"><i
                                                    class="fas fa-history"></i>Orders
                                                History</a></li>
                                        <li class="dropdown-divider mx-n3"></li>
                                        <li><a class="dropdown-item" href="{{URL('/help')}}"><i
                                                    class="fas fa-life-ring"></i>Need Help?</a></li>
                                        <li><a class="dropdown-item" href="{{ route('logout')}}"><i class="fas fa-sign-out-alt"></i>Log
                                                Out</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header end -->

        <!-- Content
  ============================================= -->
        <div id="content">
            <div class="container mt-4">
                <div class="row">
                    <div class="col-lg-3">
                        <!-- Nav Link
          ============================================= -->
                        <ul class="nav nav-pills alternate flex-lg-column mb-3 mb-lg-0 sticky-top">
                            <li class="nav-item"><a class="nav-link" href="{{URL('account')}}"><span
                                        class="me-2"><i class="fa fa-tachometer"
                                            aria-hidden="true"></i></span>DashBoard</a></li>
                            <li class="nav-item"><a class="nav-link active" href="{{URL('profile')}}"><span class="me-2"><i
                                            class="fas fa-user"></i></span>Personal Information</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('favourites')}}"><span class="me-2"><i
                                            class="fas fa-bookmark"></i></span>Favourites</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('history')}}"><span class="me-2"><i
                                            class="fas fa-history"></i></span>Orders History</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{URL('logout')}}"><span
                                                class="me-2"><i class="fas fa-sign-out-alt"></i></span>Logout</a></li>
                        </ul>
                        <!-- Nav Link end -->
                    </div>
                    <div class="col-lg-9">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item"> <a class="nav-link active" id="profile-info-tab" data-bs-toggle="tab"
                                    href="#profile-info" role="tab" aria-controls="profile-info"
                                    aria-selected="true">Profile</a> </li>
                            <li class="nav-item"> <a class="nav-link" id="card-info-tab" data-bs-toggle="tab"
                                    href="#card-info" role="tab" aria-controls="card-info" aria-selected="true">Card
                                    Info</a> </li>
                            <li class="nav-item"> <a class="nav-link" id="changepass-tab" data-bs-toggle="tab"
                                    href="#changepass" role="tab" aria-controls="changepass"
                                    aria-selected="false">Change Password</a> </li>
                            <li class="nav-item"> <a class="nav-link" id="noti-tab" data-bs-toggle="tab" href="#noti"
                                    role="tab" aria-controls="noti" aria-selected="false">Notifications</a> </li>
                        </ul>
                        <div class="tab-content my-3" id="myTabContent">
                            <div class="tab-pane fade show active" id="profile-info" role="tabpanel"
                                aria-labelledby="profile-info-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <!-- Personal Information
              ============================================= -->
                                    <h4 class="mb-4">Personal Information</h4>
                                    <hr class="mx-n4 mb-4">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <form id="personalInformation" method="post">
                                                <div class="mb-3">
                                                    <div class="form-check form-check-inline">
                                                        <input id="male" name="profile" class="form-check-input"
                                                            checked="" required type="radio">
                                                        <label class="form-check-label" for="male">Male</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input id="female" name="profile" class="form-check-input"
                                                            required type="radio">
                                                        <label class="form-check-label" for="female">Female</label>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="fullName">Full Name</label>
                                                    <input type="text" value="Johne Cary" class="form-control"
                                                        data-bv-field="fullName" id="fullName" required
                                                        placeholder="Full Name">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="mobileNumber">Mobile Number</label>
                                                    <input type="text" value="9898989898" class="form-control"
                                                        data-bv-field="mobilenumber" id="mobileNumber" required
                                                        placeholder="Mobile Number">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="emailID">Email ID</label>
                                                    <input type="text" value="jhonecary2018@gmail.com"
                                                        class="form-control" data-bv-field="emailid" id="emailID"
                                                        required placeholder="Email ID">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="birthDate">Date of Birth</label>
                                                    <input id="birthDate" value="06-09-2002" type="text"
                                                        class="form-control" required placeholder="Date of Birth">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="inputCountry">Country</label>
                                                    <select class="form-select" id="inputCountry" name="country_id">
                                                        <option value=""> --- Please Select --- </option>
                                                        <option value="244">Aaland Islands</option>
                                                        <option value="1">Afghanistan</option>
                                                        <option value="2">Albania</option>
                                                        <option value="3">Algeria</option>
                                                        <option value="4">American Samoa</option>
                                                        <option value="5">Andorra</option>
                                                        <option value="6">Angola</option>
                                                        <option value="7">Anguilla</option>
                                                        <option value="8">Antarctica</option>
                                                        <option value="9">Antigua and Barbuda</option>
                                                        <option value="10">Argentina</option>
                                                        <option value="11">Armenia</option>
                                                        <option value="12">Aruba</option>
                                                        <option value="252">Ascension Island (British)</option>
                                                        <option value="13">Australia</option>
                                                        <option value="14">Austria</option>
                                                        <option value="15">Azerbaijan</option>
                                                        <option value="16">Bahamas</option>
                                                        <option value="17">Bahrain</option>
                                                        <option value="18">Bangladesh</option>
                                                        <option value="19">Barbados</option>
                                                        <option value="20">Belarus</option>
                                                        <option value="21">Belgium</option>
                                                        <option value="22">Belize</option>
                                                        <option value="23">Benin</option>
                                                        <option value="24">Bermuda</option>
                                                        <option value="25">Bhutan</option>
                                                        <option value="26">Bolivia</option>
                                                        <option value="245">Bonaire, Sint Eustatius and Saba</option>
                                                        <option value="27">Bosnia and Herzegovina</option>
                                                        <option value="28">Botswana</option>
                                                        <option value="29">Bouvet Island</option>
                                                        <option value="30">Brazil</option>
                                                        <option value="31">British Indian Ocean Territory</option>
                                                        <option value="32">Brunei Darussalam</option>
                                                        <option value="33">Bulgaria</option>
                                                        <option value="34">Burkina Faso</option>
                                                        <option value="35">Burundi</option>
                                                        <option value="36">Cambodia</option>
                                                        <option value="37">Cameroon</option>
                                                        <option value="38">Canada</option>
                                                        <option value="251">Canary Islands</option>
                                                        <option value="39">Cape Verde</option>
                                                        <option value="40">Cayman Islands</option>
                                                        <option value="41">Central African Republic</option>
                                                        <option value="42">Chad</option>
                                                        <option value="43">Chile</option>
                                                        <option value="44">China</option>
                                                        <option value="45">Christmas Island</option>
                                                        <option value="46">Cocos (Keeling) Islands</option>
                                                        <option value="47">Colombia</option>
                                                        <option value="48">Comoros</option>
                                                        <option value="49">Congo</option>
                                                        <option value="50">Cook Islands</option>
                                                        <option value="51">Costa Rica</option>
                                                        <option value="52">Cote D'Ivoire</option>
                                                        <option value="53">Croatia</option>
                                                        <option value="54">Cuba</option>
                                                        <option value="246">Curacao</option>
                                                        <option value="55">Cyprus</option>
                                                        <option value="56">Czech Republic</option>
                                                        <option value="237">Democratic Republic of Congo</option>
                                                        <option value="57">Denmark</option>
                                                        <option value="58">Djibouti</option>
                                                        <option value="59">Dominica</option>
                                                        <option value="60">Dominican Republic</option>
                                                        <option value="61">East Timor</option>
                                                        <option value="62">Ecuador</option>
                                                        <option value="63">Egypt</option>
                                                        <option value="64">El Salvador</option>
                                                        <option value="65">Equatorial Guinea</option>
                                                        <option value="66">Eritrea</option>
                                                        <option value="67">Estonia</option>
                                                        <option value="68">Ethiopia</option>
                                                        <option value="69">Falkland Islands (Malvinas)</option>
                                                        <option value="70">Faroe Islands</option>
                                                        <option value="71">Fiji</option>
                                                        <option value="72">Finland</option>
                                                        <option value="74">France, Metropolitan</option>
                                                        <option value="75">French Guiana</option>
                                                        <option value="76">French Polynesia</option>
                                                        <option value="77">French Southern Territories</option>
                                                        <option value="126">FYROM</option>
                                                        <option value="78">Gabon</option>
                                                        <option value="79">Gambia</option>
                                                        <option value="80">Georgia</option>
                                                        <option value="81">Germany</option>
                                                        <option value="82">Ghana</option>
                                                        <option value="83">Gibraltar</option>
                                                        <option value="84">Greece</option>
                                                        <option value="85">Greenland</option>
                                                        <option value="86">Grenada</option>
                                                        <option value="87">Guadeloupe</option>
                                                        <option value="88">Guam</option>
                                                        <option value="89">Guatemala</option>
                                                        <option value="256">Guernsey</option>
                                                        <option value="90">Guinea</option>
                                                        <option value="91">Guinea-Bissau</option>
                                                        <option value="92">Guyana</option>
                                                        <option value="93">Haiti</option>
                                                        <option value="94">Heard and Mc Donald Islands</option>
                                                        <option value="95">Honduras</option>
                                                        <option value="96">Hong Kong</option>
                                                        <option value="97">Hungary</option>
                                                        <option value="98">Iceland</option>
                                                        <option value="99">India</option>
                                                        <option value="100">Indonesia</option>
                                                        <option value="101">Iran (Islamic Republic of)</option>
                                                        <option value="102">Iraq</option>
                                                        <option value="103">Ireland</option>
                                                        <option value="254">Isle of Man</option>
                                                        <option value="104">Israel</option>
                                                        <option value="105">Italy</option>
                                                        <option value="106">Jamaica</option>
                                                        <option value="107">Japan</option>
                                                        <option value="257">Jersey</option>
                                                        <option value="108">Jordan</option>
                                                        <option value="109">Kazakhstan</option>
                                                        <option value="110">Kenya</option>
                                                        <option value="111">Kiribati</option>
                                                        <option value="113">Korea, Republic of</option>
                                                        <option value="253">Kosovo, Republic of</option>
                                                        <option value="114">Kuwait</option>
                                                        <option value="115">Kyrgyzstan</option>
                                                        <option value="116">Lao People's Democratic Republic</option>
                                                        <option value="117">Latvia</option>
                                                        <option value="118">Lebanon</option>
                                                        <option value="119">Lesotho</option>
                                                        <option value="120">Liberia</option>
                                                        <option value="121">Libyan Arab Jamahiriya</option>
                                                        <option value="122">Liechtenstein</option>
                                                        <option value="123">Lithuania</option>
                                                        <option value="124">Luxembourg</option>
                                                        <option value="125">Macau</option>
                                                        <option value="127">Madagascar</option>
                                                        <option value="128">Malawi</option>
                                                        <option value="129">Malaysia</option>
                                                        <option value="130">Maldives</option>
                                                        <option value="131">Mali</option>
                                                        <option value="132">Malta</option>
                                                        <option value="133">Marshall Islands</option>
                                                        <option value="134">Martinique</option>
                                                        <option value="135">Mauritania</option>
                                                        <option value="136">Mauritius</option>
                                                        <option value="137">Mayotte</option>
                                                        <option value="138">Mexico</option>
                                                        <option value="139">Micronesia, Federated States of</option>
                                                        <option value="140">Moldova, Republic of</option>
                                                        <option value="141">Monaco</option>
                                                        <option value="142">Mongolia</option>
                                                        <option value="242">Montenegro</option>
                                                        <option value="143">Montserrat</option>
                                                        <option value="144">Morocco</option>
                                                        <option value="145">Mozambique</option>
                                                        <option value="146">Myanmar</option>
                                                        <option value="147">Namibia</option>
                                                        <option value="148">Nauru</option>
                                                        <option value="149">Nepal</option>
                                                        <option value="150">Netherlands</option>
                                                        <option value="151">Netherlands Antilles</option>
                                                        <option value="152">New Caledonia</option>
                                                        <option value="153">New Zealand</option>
                                                        <option value="154">Nicaragua</option>
                                                        <option value="155">Niger</option>
                                                        <option value="156">Nigeria</option>
                                                        <option value="157">Niue</option>
                                                        <option value="158">Norfolk Island</option>
                                                        <option value="112">North Korea</option>
                                                        <option value="159">Northern Mariana Islands</option>
                                                        <option value="160">Norway</option>
                                                        <option value="161">Oman</option>
                                                        <option value="162">Pakistan</option>
                                                        <option value="163">Palau</option>
                                                        <option value="247">Palestinian Territory, Occupied</option>
                                                        <option value="164">Panama</option>
                                                        <option value="165">Papua New Guinea</option>
                                                        <option value="166">Paraguay</option>
                                                        <option value="167">Peru</option>
                                                        <option value="168">Philippines</option>
                                                        <option value="169">Pitcairn</option>
                                                        <option value="170">Poland</option>
                                                        <option value="171">Portugal</option>
                                                        <option value="172">Puerto Rico</option>
                                                        <option value="173">Qatar</option>
                                                        <option value="174">Reunion</option>
                                                        <option value="175">Romania</option>
                                                        <option value="176">Russian Federation</option>
                                                        <option value="177">Rwanda</option>
                                                        <option value="178">Saint Kitts and Nevis</option>
                                                        <option value="179">Saint Lucia</option>
                                                        <option value="180">Saint Vincent and the Grenadines</option>
                                                        <option value="181">Samoa</option>
                                                        <option value="182">San Marino</option>
                                                        <option value="183">Sao Tome and Principe</option>
                                                        <option value="184">Saudi Arabia</option>
                                                        <option value="185">Senegal</option>
                                                        <option value="243">Serbia</option>
                                                        <option value="186">Seychelles</option>
                                                        <option value="187">Sierra Leone</option>
                                                        <option value="188">Singapore</option>
                                                        <option value="189">Slovak Republic</option>
                                                        <option value="190">Slovenia</option>
                                                        <option value="191">Solomon Islands</option>
                                                        <option value="192">Somalia</option>
                                                        <option value="193">South Africa</option>
                                                        <option value="194">South Georgia &amp; South Sandwich Islands
                                                        </option>
                                                        <option value="248">South Sudan</option>
                                                        <option value="195">Spain</option>
                                                        <option value="196">Sri Lanka</option>
                                                        <option value="249">St. Barthelemy</option>
                                                        <option value="197">St. Helena</option>
                                                        <option value="250">St. Martin (French part)</option>
                                                        <option value="198">St. Pierre and Miquelon</option>
                                                        <option value="199">Sudan</option>
                                                        <option value="200">Suriname</option>
                                                        <option value="201">Svalbard and Jan Mayen Islands</option>
                                                        <option value="202">Swaziland</option>
                                                        <option value="203">Sweden</option>
                                                        <option value="204">Switzerland</option>
                                                        <option value="205">Syrian Arab Republic</option>
                                                        <option value="206">Taiwan</option>
                                                        <option value="207">Tajikistan</option>
                                                        <option value="208">Tanzania, United Republic of</option>
                                                        <option value="209">Thailand</option>
                                                        <option value="210">Togo</option>
                                                        <option value="211">Tokelau</option>
                                                        <option value="212">Tonga</option>
                                                        <option value="213">Trinidad and Tobago</option>
                                                        <option value="255">Tristan da Cunha</option>
                                                        <option value="214">Tunisia</option>
                                                        <option value="215">Turkey</option>
                                                        <option value="216">Turkmenistan</option>
                                                        <option value="217">Turks and Caicos Islands</option>
                                                        <option value="218">Tuvalu</option>
                                                        <option value="219">Uganda</option>
                                                        <option value="220">Ukraine</option>
                                                        <option value="221">United Arab Emirates</option>
                                                        <option value="222">United Kingdom</option>
                                                        <option selected="selected" value="223">United States</option>
                                                        <option value="224">United States Minor Outlying Islands
                                                        </option>
                                                        <option value="225">Uruguay</option>
                                                        <option value="226">Uzbekistan</option>
                                                        <option value="227">Vanuatu</option>
                                                        <option value="228">Vatican City State (Holy See)</option>
                                                        <option value="229">Venezuela</option>
                                                        <option value="230">Viet Nam</option>
                                                        <option value="231">Virgin Islands (British)</option>
                                                        <option value="232">Virgin Islands (U.S.)</option>
                                                        <option value="233">Wallis and Futuna Islands</option>
                                                        <option value="234">Western Sahara</option>
                                                        <option value="235">Yemen</option>
                                                        <option value="238">Zambia</option>
                                                        <option value="239">Zimbabwe</option>
                                                    </select>
                                                </div>
                                                <button class="btn btn-primary" type="submit">Update Now</button>
                                            </form>
                                        </div>
                                        <div class="col-lg-4 mt-4 mt-lg-0 ">
                                            <!-- Privacy Information
          ============================================= -->
                                            <div class="bg-light-2 rounded p-4">
                                                <h3 class="text-4 mb-2">We value your Privacy</h3>
                                                <p class="mb-0">We will not sell or distribute your contact information.
                                                    Read our <a href="#">Privacy Policy</a>.</p>
                                                <hr class="mx-n4">
                                                <h3 class="text-4 mb-3">Billing Enquiries</h3>
                                                <p class="mb-0">Do not hesitate to reach our <a href="#">support
                                                        team</a> if you have any
                                                    queries.
                                                </p>
                                            </div>
                                            <!-- Privacy Information end -->
                                        </div>
                                    </div>
                                    <!-- Personal Information end -->
                                </div>
                            </div>
                            <div class="tab-pane fade" id="card-info" role="tabpanel" aria-labelledby="changepass-tab">
                                <div class="bg-white shadow-md rounded p-4">

                                    <!-- Credit or Debit Cards
                                  ============================================= -->
                                    <h4 class="mb-4">Credit or Debit Cards</h4>
                                    <hr class="mx-n4 mb-4">
                                    <div class="row g-4">
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="account-card account-card-primary text-white rounded p-3">
                                                <p class="text-4">XXXX-XXXX-XXXX-4151</p>
                                                <p class="d-flex align-items-center"> <span
                                                        class="account-card-expire text-uppercase d-inline-block opacity-6 me-2">Valid<br>
                                                        thru<br>
                                                    </span> <span class="text-4 opacity-9">07/24</span> <span
                                                        class="bg-white text-0 text-body fw-500 rounded-pill d-inline-block px-2 lh-base opacity-8 ms-auto">Primary</span>
                                                </p>
                                                <p class="d-flex align-items-center m-0"> <span
                                                        class="text-uppercase fw-500">Johne Cary</span> <img
                                                        class="ms-auto" src="images/payment/visa.png" alt="visa"
                                                        title=""> </p>
                                                <div class="account-card-overlay rounded"> <a href="#"
                                                        data-bs-target="#edit-card-details" data-bs-toggle="modal"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-edit"></i></span>Edit</a> <a href="#"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-minus-circle"></i></span>Remove</a> </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="account-card text-white rounded p-3">
                                                <p class="text-4">XXXX-XXXX-XXXX-6296</p>
                                                <p class="d-flex align-items-center"> <span
                                                        class="account-card-expire text-uppercase d-inline-block opacity-6 me-2">Valid<br>
                                                        thru<br>
                                                    </span> <span class="text-4 opacity-9">07/23</span> </p>
                                                <p class="d-flex align-items-center m-0"> <span
                                                        class="text-uppercase fw-500">Johne Cary</span> <img
                                                        class="ms-auto" src="images/payment/mastercard.png"
                                                        alt="mastercard" title=""> </p>
                                                <div class="account-card-overlay rounded"> <a href="#"
                                                        data-bs-target="#edit-card-details" data-bs-toggle="modal"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-edit"></i></span>Edit</a> <a href="#"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-minus-circle"></i></span>Remove</a> </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="account-card text-white rounded p-3">
                                                <p class="text-4">XXXX-XXXX-XXXX-6296</p>
                                                <p class="d-flex align-items-center"> <span
                                                        class="account-card-expire text-uppercase d-inline-block opacity-6 me-2">Valid<br>
                                                        thru<br>
                                                    </span> <span class="text-4 opacity-9">07/23</span> </p>
                                                <p class="d-flex align-items-center m-0"> <span
                                                        class="text-uppercase fw-500">Johne Cary</span> <img
                                                        class="ms-auto" src="images/payment/mastercard.png"
                                                        alt="mastercard" title=""> </p>
                                                <div class="account-card-overlay rounded"> <a href="#"
                                                        data-bs-target="#edit-card-details" data-bs-toggle="modal"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-edit"></i></span>Edit</a> <a href="#"
                                                        class="text-light btn-link mx-2"><span class="me-1"><i
                                                                class="fas fa-minus-circle"></i></span>Remove</a> </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-4"> <a href=""
                                                data-bs-target="#add-new-card-details" data-bs-toggle="modal"
                                                class="account-card-new d-flex align-items-center rounded h-100 p-3 mb-4 mb-lg-0">
                                                <p class="w-100 text-center lh-base py-3 my-4"> <span class="text-3"><i
                                                            class="fas fa-plus-circle"></i></span> <span
                                                        class="d-block text-body text-3">Add New
                                                        Card</span> </p>
                                            </a> </div>
                                    </div>
                                    <!-- Edit Card Details Modal
                                  ================================== -->
                                    <div id="edit-card-details" class="modal fade" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-400">Update Card</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <form id="updateCard" method="post">
                                                        <div class="row g-3">
                                                            <div class="col-12">
                                                                <label class="form-label" for="edircardNumber">Card
                                                                    Number</label>
                                                                <div class="input-group"> <span
                                                                        class="input-group-text"><img class="ms-auto"
                                                                            src="images/payment/visa.png" alt="visa"
                                                                            title=""></span>
                                                                    <input type="text" class="form-control"
                                                                        data-bv-field="edircardNumber"
                                                                        id="edircardNumber" disabled
                                                                        value="XXXXXXXXXXXX4151"
                                                                        placeholder="Card Number">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label class="form-label" for="editexpiryDate">Expiry
                                                                    Date</label>
                                                                <input id="editexpiryDate" type="text"
                                                                    class="form-control" data-bv-field="editexpiryDate"
                                                                    required value="07/24" placeholder="MM/YY">
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label class="form-label" for="editcvvNumber">CVV <span
                                                                        class="text-info ms-1" data-bs-toggle="tooltip"
                                                                        title="For Visa/Mastercard, the three-digit CVV number is printed on the signature panel on the back of the card immediately after the card's account number. For American Express, the four-digit CVV number is printed on the front of the card above the card account number."><i
                                                                            class="fas fa-question-circle"></i></span></label>
                                                                <input id="editcvvNumber" type="password"
                                                                    class="form-control" data-bv-field="editcvvNumber"
                                                                    required value="321" placeholder="CVV (3 digits)">
                                                            </div>
                                                            <div class="col-12">
                                                                <label class="form-label" for="editcardHolderName">Card
                                                                    Holder Name</label>
                                                                <input type="text" class="form-control"
                                                                    data-bv-field="editcardHolderName"
                                                                    id="editcardHolderName" required
                                                                    value="Smith Rhodes" placeholder="Card Holder Name">
                                                            </div>
                                                            <div class="col-12 d-grid mt-4">
                                                                <button class="btn btn-primary" type="submit">Update
                                                                    Card</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Add New Card Details Modal
                                ================================== -->
                                    <div id="add-new-card-details" class="modal fade" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-400">Add a Card</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <form id="addCard" method="post">
                                                        <div class="btn-group d-flex mb-3" role="group">
                                                            <input type="radio" class="btn-check" name="options"
                                                                id="option1" autocomplete="off" checked>
                                                            <label
                                                                class="btn btn-outline-secondary btn-sm shadow-none w-100"
                                                                for="option1">Debit</label>
                                                            <input type="radio" class="btn-check" name="options"
                                                                id="option2" autocomplete="off">
                                                            <label
                                                                class="btn btn-outline-secondary btn-sm shadow-none w-100"
                                                                for="option2">Credit</label>
                                                        </div>
                                                        <div class="row g-3">
                                                            <div class="col-12">
                                                                <div>
                                                                    <label for="cardType" class="form-label">Card
                                                                        Type</label>
                                                                    <select id="cardType" class="form-select"
                                                                        required="">
                                                                        <option value="">Card Type</option>
                                                                        <option>Visa</option>
                                                                        <option>MasterCard</option>
                                                                        <option>American Express</option>
                                                                        <option>Discover</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <label for="cardNumber" class="form-label">Card
                                                                    Number</label>
                                                                <input type="text" class="form-control"
                                                                    data-bv-field="cardnumber" id="cardNumber" required
                                                                    value="" placeholder="Card Number">
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="expiryDate" class="form-label">Expiry
                                                                    Date</label>
                                                                <input id="expiryDate" type="text" class="form-control"
                                                                    data-bv-field="expiryDate" required value=""
                                                                    placeholder="MM/YY">
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <label for="cvvNumber" class="form-label">CVV <span
                                                                        class="text-info ms-1" data-bs-toggle="tooltip"
                                                                        title="For Visa/Mastercard, the three-digit CVV number is printed on the signature panel on the back of the card immediately after the card's account number. For American Express, the four-digit CVV number is printed on the front of the card above the card account number."><i
                                                                            class="fas fa-question-circle"></i></span></label>
                                                                <input id="cvvNumber" type="password"
                                                                    class="form-control" data-bv-field="cvvnumber"
                                                                    required value="" placeholder="CVV (3 digits)">
                                                            </div>
                                                            <div class="col-12">
                                                                <label for="cardHolderName" class="form-label">Card
                                                                    Holder Name</label>
                                                                <input type="text" class="form-control"
                                                                    data-bv-field="cardholdername" id="cardHolderName"
                                                                    required value="" placeholder="Card Holder Name">
                                                            </div>
                                                            <div class="col-12 d-grid mt-4">
                                                                <button class="btn btn-primary" type="submit">Add
                                                                    Card</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Credit or Debit Cards End -->

                                </div>
                            </div>
                            <div class="tab-pane fade" id="changepass" role="tabpanel" aria-labelledby="changepass-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <!-- Change Password
              ============================================= -->
                                    <h4 class="mb-4">Change Password</h4>
                                    <hr class="mx-n4 mb-4">
                                    <div class="row g-4">
                                        <div class="col-lg-8">
                                            <form id="changePassword" method="post">
                                                <div class="mb-3">
                                                    <label class="form-label" for="existingPassword">Existing
                                                        Password</label>
                                                    <input type="text" class="form-control"
                                                        data-bv-field="existingpassword" id="existingPassword" required
                                                        placeholder="Existing Password">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="newPassword">New Password</label>
                                                    <input type="text" class="form-control" data-bv-field="newpassword"
                                                        id="newPassword" required placeholder="New Password">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="existingPassword">Confirm
                                                        Password</label>
                                                    <input type="text" class="form-control"
                                                        data-bv-field="confirmgpassword" id="confirmPassword" required
                                                        placeholder="Confirm Password">
                                                </div>
                                                <button class="btn btn-primary" type="submit">Update Password</button>
                                            </form>
                                        </div>
                                        <div class="col-lg-4">
                                            <!-- Privacy Information
          ============================================= -->
                                            <div class="bg-light-2 rounded p-4">
                                                <h3 class="text-4 mb-2">We value your Privacy</h3>
                                                <p class="mb-0">We will not sell or distribute your contact information.
                                                    Read our <a href="#">Privacy Policy</a>.</p>
                                                <hr class="mx-n4">
                                                <h3 class="text-4 mb-3">Billing Enquiries</h3>
                                                <p class="mb-0">Do not hesitate to reach our <a href="#">support
                                                        team</a> if you have any
                                                    queries.
                                                </p>
                                            </div>
                                            <!-- Privacy Information end -->
                                        </div>
                                    </div>
                                    <!-- Change Password end -->
                                </div>
                            </div>
                            <div class="tab-pane fade" id="noti" role="tabpanel" aria-labelledby="noti-tab">
                                <div class="bg-white shadow-md rounded p-4">
                                    <!-- Notifications
                  ============================================= -->
                                    <h4 class="mb-1">Notifications</h4>
                                    <p class="lead text-3 text-muted">Select subscriptions to be delivered to your
                                        register Email Id.</p>
                                    <hr class="mx-n4 mb-4">
                                    <form id="notifications" method="post">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="announcements" name="notifications" class="form-check-input"
                                                checked type="checkbox">
                                            <label class="form-check-label text-dark"
                                                for="announcements">Announcements</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Be the first to know about
                                                new features and other
                                                news.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="sendPayment" name="notifications" class="form-check-input"
                                                checked type="checkbox">
                                            <label class="form-check-label text-dark" for="sendPayment">Mobile
                                                Recharge</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Send an email when I send a
                                                topup.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="receiveApayment" name="notifications" class="form-check-input"
                                                type="checkbox">
                                            <label class="form-check-label text-dark" for="receiveApayment">Bill
                                                Payment</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Send me an email when our
                                                bill payment
                                                successfully.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="requestPayment" name="notifications" class="form-check-input"
                                                checked type="checkbox">
                                            <label class="form-check-label text-dark"
                                                for="requestPayment">Booking</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Send me an email when your
                                                booking confirmed.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="problemWithPayment" name="notifications" class="form-check-input"
                                                type="checkbox">
                                            <label class="form-check-label text-dark" for="problemWithPayment">Have a
                                                problem with a
                                                payment</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Send me an email when have a
                                                problem with a
                                                payment.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="specialOffers" name="notifications" class="form-check-input"
                                                type="checkbox">
                                            <label class="form-check-label text-dark" for="specialOffers">Special
                                                Offers</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Receive last-minute offers
                                                from us.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <div class="form-check form-switch form-check-inline text-4">
                                            <input id="reviewSurveys" name="notifications" class="form-check-input"
                                                type="checkbox">
                                            <label class="form-check-label text-dark" for="reviewSurveys">Review
                                                Surveys</label>
                                            <p class="text-2 text-muted lh-base mt-2 mb-0">Share your payment experience
                                                to better inform
                                                users.</p>
                                        </div>
                                        <hr class="mx-n4">
                                        <button class="btn btn-primary mt-1" type="submit">Save Changes</button>
                                    </form>
                                    <!-- Notifications end -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Content end -->

        <!-- Footer
  ============================================= -->
        <footer id="footer">
            <div class="container">
                <div class="row footer-copyright">
                    <div class="col-lg align-items-center">
                        <p class="copyright-text text-center text-lg-start mt-0 mb-2 mb-lg-0">Copyright ©
                            {{ now()->year }}. All Rights Reserved.</p>
                    </div>
                    <div class="col-lg d-flex align-items-center align-items-lg-end flex-column">
                        <ul class="social-icons social-icons-sm social-icons-colored">
                            <li class="social-icons-facebook"><a data-bs-toggle="tooltip"
                                    href="http://www.facebook.com/" target="_blank" title="Facebook"><i
                                        class="fab fa-facebook-f"></i></a></li>
                            <li class="social-icons-twitter"><a data-bs-toggle="tooltip" href="http://www.twitter.com/"
                                    target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                            <li class="social-icons-linkedin"><a data-bs-toggle="tooltip"
                                    href="http://www.linkedin.com/" target="_blank" title="Linkedin"><i
                                        class="fab fa-linkedin-in"></i></a></li>
                            <li class="social-icons-youtube"><a data-bs-toggle="tooltip" href="http://www.youtube.com/"
                                    target="_blank" title="Youtube"><i class="fab fa-youtube"></i></a></li>
                            <li class="social-icons-instagram"><a data-bs-toggle="tooltip"
                                    href="http://www.instagram.com/" target="_blank" title="Instagram"><i
                                        class="fab fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Footer end -->

    </div>
    <!-- Document Wrapper end -->

    <!-- Back to Top
============================================= -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{URL('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{URL('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{URL('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
    <script src="{{URL('vendor/daterangepicker/moment.min.js')}}"></script>
    <script src="{{URL('vendor/daterangepicker/daterangepicker.js')}}"></script>
    <script>
        $(function () {
            'use strict';
            // Birth Date
            $('#birthDate').daterangepicker({
                singleDatePicker: true,
                autoApply: true,
                showDropdowns: true,
                autoUpdateInput: false,
                maxDate: moment().add(0, 'days'),
            }, function (chosen_date) {
                $('#birthDate').val(chosen_date.format('MM-DD-YYYY'));
            });
        });
    </script>
    <script src="{{URL('js/theme.js')}}"></script>
</body>

</html>