<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('images/favicon.png') }}" rel="icon" />
    <title>Campus Ambassador Program - Tellar</title>
    <meta name="description" content="Tellar Campus Ambassador - Empowering students through opportunities in airtime, data, and bill payment services">
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}

    <!-- Web Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
        rel="stylesheet">

    <!-- Stylesheet -->
    <link rel="stylesheet" type="text/css" href="{{ URL('vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="{{ URL('css/stylesheet.css') }}" />
    <style>
        /* Hide the registration form initially */
        #registration-form {
            display: none;
        }
    </style>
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

    <div id="main-wrapper" class="h-100">
        <!-- Header -->
        <header id="header" class="bg-transparent header-text-light border-0 py-4">
            <div class="container">
                <div class="header-row">
                    <div class="header-column justify-content-start">
                        <!-- Logo -->
                        <div class="logo me-2 me-lg-3"> <a href="{{ URL('/')}}"><img src="{{ URL('/images/logo.png')}}" alt="Tellar"
                                    width="120" /></a> </div>
                        <!-- Logo end -->
                    </div>
                    <div class="header-column justify-content-end">
                        <div class="d-flex flex-column">
                            <ul class="social-icons social-icons-colored justify-content-center">
                                <li class="social-icons-twitter"><a data-bs-toggle="tooltip" href="#" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                <li class="social-icons-facebook"><a data-bs-toggle="tooltip" href="#" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="social-icons-instagram"><a data-bs-toggle="tooltip" href="#" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header End -->

        <!-- Main Content -->
        <section class="d-flex flex-column min-vh-100 bg-white">
            <div class="container my-auto py-5">
                <div class="row g-4 mt-5">
                    <div class="col-lg-6">
                        <div class="hero-wrap section h-100 p-5 rounded">
                            <div class="hero-mask rounded opacity-7 bg-secondary"></div>
                            <div class="hero-bg rounded" style="background: url('{{ URL('images/campus.jpg') }}') no-repeat center center / cover;"></div>
                            <div class="hero-content">
                                <h2 class="text-6 text-white mb-3">Why Become a Tellar Campus Ambassador?</h2>
                                <p class="text-light mb-4">The Tellar Campus Ambassador program is your opportunity to develop leadership skills, earn extra income, and represent a leading fintech company offering airtime top-ups, data bundles, and bill payment services on your campus.</p>
                                <h2 class="text-6 text-white mb-3">What You’ll Do</h2>
                                <p class="text-light">As a Tellar Ambassador, you'll introduce your peers to the convenience of using Tellar for all their recharge and bill payment needs. You’ll also help organize events, distribute promotional materials, and grow the Tellar brand on your campus.</p>
                                <p class="text-light mb-0">Join our network of empowered students who are leading the way in digital financial services across campuses nationwide.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Benefits Section -->
                    <div class="col-lg-6">
                        <h2 class="text-8 mb-4">Benefits of Becoming a Tellar Ambassador</h2>
                        <div class="featured-box style-1">
                            <div class="featured-box-icon text-primary"> <i class="far fa-check-circle"></i> </div>
                            <h3>Develop Leadership Skills</h3>
                            <p>Build your leadership and communication skills while representing Tellar.</p>
                        </div>
                        <div class="featured-box style-1">
                            <div class="featured-box-icon text-primary"> <i class="far fa-check-circle"></i> </div>
                            <h3>Earn Commission</h3>
                            <p>Receive commission on each transaction performed by your referrals who use Tellar for airtime, data, or bill payments.</p>
                        </div>                        
                        <div class="featured-box style-1">
                            <div class="featured-box-icon text-primary"> <i class="far fa-check-circle"></i> </div>
                            <h3>Exclusive Tellar Merchandise</h3>
                            <p>Enjoy branded Tellar merchandise as a part of our ambassador rewards.</p>
                        </div>
                        <div class="featured-box style-1">
                            <div class="featured-box-icon text-primary"> <i class="far fa-check-circle"></i> </div>
                            <h3>Networking Opportunities</h3>
                            <p>Join a network of like-minded student ambassadors from different campuses across the country.</p>
                        </div>
                        <div class="featured-box style-1">
                            <div class="featured-box-icon text-primary"> <i class="far fa-check-circle"></i> </div>
                            <h3>Flexible Schedule</h3>
                            <p>Manage your ambassadorship responsibilities around your academic schedule.</p>
                        </div>
                        <div class="featured-box style-1">
                            <div class="featured-box-icon text-primary"> <i class="far fa-check-circle"></i> </div>
                            <h3>Internship Opportunity</h3>
                            <p>Get a chance to be considered for internship opportunities at Tellar, gaining real-world fintech experience.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Button -->
            <div class="container text-center mb-5">
                <button id="show-form" class="btn btn-success">I Want to Be a Tellar Campus Ambassador!</button>
            </div>

            <!-- Registration Form Section -->
            <div class="container py-5" id="registration-form">
                <h2 class="text-8 text-center mb-4">Register to Become a Tellar Campus Ambassador</h2>
                <form action="" method="POST" class="row g-3" enctype="multipart/form-data" id="campusForm">
                    @csrf
                    <div class="col-md-6">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name">
                        <span class="text-danger" id="first_name-error"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name">
                        <span class="text-danger" id="last_name-error"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email Address">
                        <span class="text-danger" id="email-error"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Whatsapp Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Whatsapp Number">
                        <span class="text-danger" id="phone-error"></span>
                    </div>
                    <div class="col-md-6 mb-5">
                        <label for="university" class="form-label">University/Polytechnic/College</label>
                        <select class="form-select" id="university" name="university">
                            <option value="">Select your institution</option>
                            <optgroup label="Universities">
                                <option value="Abia State University">Abia State University</option>
                                <option value="Abubakar Tafawa Balewa University">Abubakar Tafawa Balewa University</option>
                                <option value="Adamawa State University">Adamawa State University</option>
                                <option value="Ahmadu Bello University">Ahmadu Bello University</option>
                                <option value="Akwa Ibom State University">Akwa Ibom State University</option>
                                <option value="Ambrose Alli University">Ambrose Alli University</option>
                                <option value="Babcock University">Babcock University</option>
                                <option value="Bauchi State University">Bauchi State University</option>
                                <option value="Benue State University">Benue State University</option>
                                <option value="Benson Idahosa University">Benson Idahosa University</option>
                                <option value="Chukwuemeka Odumegwu Ojukwu University">Chukwuemeka Odumegwu Ojukwu University</option>
                                <option value="Covenant University">Covenant University</option>
                                <option value="Delta State University, Abraka">Delta State University, Abraka</option>
                                <option value="Delta State University of Science and Technology, Ozoro">Delta State University of Science and Technology, Ozoro</option>
                                <option value="Ebonyi State University">Ebonyi State University</option>
                                <option value="Edo State University">Edo State University</option>
                                <option value="Ekiti State University">Ekiti State University</option>
                                <option value="Enugu State University of Science and Technology">Enugu State University of Science and Technology</option>
                                <option value="Federal University of Agriculture, Abeokuta">Federal University of Agriculture, Abeokuta</option>
                                <option value="Federal University of Technology Akure">Federal University of Technology Akure</option>
                                <option value="Federal University of Technology Minna">Federal University of Technology Minna</option>
                                <option value="Federal University of Technology Owerri">Federal University of Technology Owerri</option>
                                <option value="Federal University Otuoke">Federal University Otuoke</option>
                                <option value="Federal University Oye-Ekiti">Federal University Oye-Ekiti</option>
                                <option value="Gombe State University">Gombe State University</option>
                                <option value="Ignatius Ajuru University of Education">Ignatius Ajuru University of Education</option>
                                <option value="Imo State University">Imo State University</option>
                                <option value="Kaduna State University">Kaduna State University</option>
                                <option value="Kebbi State University of Science and Technology">Kebbi State University of Science and Technology</option>
                                <option value="Lagos State University of Science and Technology">Lagos State University of Science and Technology</option>
                                <option value="Madonna University">Madonna University</option>
                                <option value="Michael Okpara University of Agriculture, Umudike">Michael Okpara University of Agriculture, Umudike</option>
                                <option value="Nasarawa State University">Nasarawa State University</option>
                                <option value="National Open University of Nigeria">National Open University of Nigeria</option>
                                <option value="Niger Delta University">Niger Delta University</option>
                                <option value="Nnamdi Azikiwe University">Nnamdi Azikiwe University</option>
                                <option value="Obafemi Awolowo University">Obafemi Awolowo University</option>
                                <option value="Osun State University">Osun State University</option>
                                <option value="PAMO University of Medical Sciences">PAMO University of Medical Sciences</option>
                                <option value="Plateau State University">Plateau State University</option>
                                <option value="Rivers State University">Rivers State University</option>
                                <option value="University of Abuja">University of Abuja</option>
                                <option value="University of Agriculture, Makurdi">University of Agriculture, Makurdi</option>
                                <option value="University of Benin">University of Benin</option>
                                <option value="University of Calabar">University of Calabar</option>
                                <option value="University of Cross River State">University of Cross River State</option>
                                <option value="University of Delta, Agbor">University of Delta, Agbor</option>
                                <option value="University of Ibadan">University of Ibadan</option>
                                <option value="University of Ilorin">University of Ilorin</option>
                                <option value="University of Jos">University of Jos</option>
                                <option value="University of Lagos">University of Lagos</option>
                                <option value="University of Maiduguri">University of Maiduguri</option>
                                <option value="University of Nigeria, Nsukka">University of Nigeria, Nsukka</option>
                                <option value="University of Port Harcourt">University of Port Harcourt</option>
                                <option value="University of Uyo">University of Uyo</option>
                            </optgroup>
                            
                            <optgroup label="Polytechnics">
                                <option value="Abia State Polytechnic">Abia State Polytechnic</option>
                                <option value="Adamawa State Polytechnic">Adamawa State Polytechnic</option>
                                <option value="Akanu Ibiam Federal Polytechnic">Akanu Ibiam Federal Polytechnic</option>
                                <option value="Akwa Ibom State Polytechnic">Akwa Ibom State Polytechnic</option>
                                <option value="Anambra State polytechnic, Mgbakwu">Anambra State polytechnic, Mgbakwu</option>
                                <option value="Auchi Polytechnic">Auchi Polytechnic</option>
                                <option value="Benue State Polytechnic">Benue State Polytechnic</option>
                                <option value="Captain Elechi Amadi Polytechnic">Captain Elechi Amadi Polytechnic</option>
                                <option value="Delta State Polytechnic">Delta State Polytechnic</option>
                                <option value="Eastern Polytechnic">Eastern Polytechnic</option>
                                <option value="Enugu State Polytechnic">Enugu State Polytechnic</option>
                                <option value="Federal Polytechnic, Ado-Ekiti">Federal Polytechnic, Ado-Ekiti</option>
                                <option value="Federal Polytechnic, Birnin-Kebbi">Federal Polytechnic, Birnin-Kebbi</option>
                                <option value="Federal Polytechnic, Nekede">Federal Polytechnic, Nekede</option>
                                <option value="Federal Polytechnic, Oko">Federal Polytechnic, Oko</option>
                                <option value="Heritage Polytechnic">Heritage Polytechnic</option>
                                <option value="Imo State Polytechnic">Imo State Polytechnic</option>
                                <option value="Institute of Management and Technology, Enugu">Institute of Management and Technology, Enugu</option>
                                <option value="Kaduna Polytechnic">Kaduna Polytechnic</option>
                                <option value="Kano State Polytechnic">Kano State Polytechnic</option>
                                <option value="Kebbi State Polytechnic">Kebbi State Polytechnic</option>
                                <option value="Kenule Beeson Saro-Wiwa Polytechnic">Kenule Beeson Saro-Wiwa Polytechnic</option>
                                <option value="Lagos State University of Science and Technology">Lagos State University of Science and Technology</option>
                                <option value="Yaba College of Technology">Yaba College of Technology</option>
                            </optgroup>
                            
                            <optgroup label="College of Education">
                                <option value="Akwa Ibom State College of Education">Akwa Ibom State College of Education</option>
                                <option value="Federal College of Education, Oyo">Federal College of Education, Oyo</option>
                                <option value="Federal College of Education, Iwo">Federal College of Education, Iwo</option>
                                <option value="Federal College of Education, Abeokuta">Federal College of Education, Abeokuta</option>
                                <option value="Federal College of Education, Omoku">Federal College of Education, Omoku</option>
                                <option value="Alvan Ikoku Federal College of Education">Alvan Ikoku Federal College of Education</option>
                                <option value="Federal College of Education, Yola">Federal College of Education, Yola</option>
                                <option value="Abia State College of Education">Abia State College of Education</option>
                                <option value="College of Education, Warri">College of Education, Warri</option>
                                <option value="Ebonyi State College of Education">Ebonyi State College of Education</option>
                                <option value="Imo State College of Education">Imo State College of Education</option>
                            </optgroup>
                        </select>
                        <span class="text-danger" id="university-error"></span>
                    </div>
                    <div class="col-md-6 mb-5">
                        <label for="year_of_study" class="form-label">Year of Study</label>
                        <select class="form-select" id="year_of_study" name="year_of_study">
                            <option value="">Select your year of study</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                            <option value="5th Year">5th Year</option>
                            <option value="6th Year">6th Year</option>
                        </select>
                        <span class="text-danger" id="year_of_study-error"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="matriculation_number" class="form-label">Matriculation Number</label>
                        <input type="text" class="form-control" id="matriculation_number" name="matriculation_number" placeholder=" Matriculation Number ">
                        <span class="text-danger" id="matriculation_number-error"></span>
                    </div>
                    <div class="col-md-6">
                        <label for="student_id" class="form-label">Upload Student ID (Optional)</label>
                        <input type="file" class="form-control" id="student_id" name="student_id">
                    </div>
                    <div class="col-12">
                        <label for="motivation" class="form-label">Why do you want to be an ambassador?</label>
                        <textarea class="form-control" id="motivation" name="motivation" rows="4" placeholder="What motivates you to represent us as an Ambassador?"></textarea>
                        <span class="text-danger" id="motivation-error"></span>
                    </div>
                    <div class="col-12 mt-3 text-center">
                        <button type="submit" class="btn btn-primary" id="submitCampusForm">Submit Application</button>
                    </div>
                </form>
            </div>
            
            

            <div class="container-fluid shadow bg-white py-2">
                <p class="text-center text-muted mb-0">Copyright © 2020 - {{ now()->year }}. All Rights Reserved.</p>
            </div>
        </section>
    </div>

    <!-- Back to Top -->
    <a id="back-to-top" data-bs-toggle="tooltip" title="Back to Top" href="javascript:void(0)"><i
            class="fa fa-chevron-up"></i></a>

    <!-- Script -->
    <script src="{{ URL('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL('js/theme.js') }}"></script>
    <script>

        $(document).ready(function () {
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Show the registration form when the button is clicked
            $('#show-form').on('click', function () {
                $('#registration-form').toggle(); // Show or hide the form
                $(this).text($(this).text() === "I Want to Be a Tellar Campus Ambassador!" ? "Not Interested" : "I Want to Be a Tellar Campus Ambassador!"); // Toggle button text
            });

            $('#campusForm').on('submit', function (e) {
                e.preventDefault(); // Prevent the form from submitting normally

                let formData = new FormData(this); // Capture the form data including file uploads

                $.ajax({
                    type: 'POST',
                    url: '/campus', // Make sure the route matches your Laravel route
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        // Handle success (e.g., show a success message or redirect)
                        // alert('Form submitted successfully');
                        if (response.status === 'success') {
                            window.location.href = response.redirect_url;
                        }
                    },
                    error: function (response) {
                        // Clear previous error messages
                        $('.text-danger').text(''); // Clears all previous errors

                        // Display validation errors
                        let errors = response.responseJSON.errors;
                        if (errors.first_name) {
                            $('#first_name-error').text(errors.first_name[0]);
                            $('#first_name').addClass('is-invalid');
                        } else {
                            $('#first_name').removeClass('is-invalid');
                            $('#first_name-error').text('');
                        }
                        if (errors.last_name) {
                            $('#last_name-error').text(errors.last_name[0]);
                            $('#last_name').addClass('is-invalid');
                        } else {
                            $('#last_name').removeClass('is-invalid');
                            $('#last_name-error').text('');
                        }
                        if (errors.email) {
                            $('#email-error').text(errors.email[0]);
                            $('#email').addClass('is-invalid');
                        } else {
                            $('#email').removeClass('is-invalid');
                            $('#email-error').text('');
                        }
                        if (errors.phone) {
                            $('#phone-error').text(errors.phone[0]);
                            $('#phone').addClass('is-invalid');
                        } else {
                            $('#phone').removeClass('is-invalid');
                            $('#phone-error').text('');
                        }
                        if (errors.university) {
                            $('#university-error').text(errors.university[0]);
                            $('#university').addClass('is-invalid');
                        } else {
                            $('#university').removeClass('is-invalid');
                            $('#university-error').text('');
                        }
                        if (errors.year_of_study) {
                            $('#year_of_study-error').text(errors.year_of_study[0]);
                            $('#year_of_study').addClass('is-invalid');
                        } else {
                            $('#year_of_study').removeClass('is-invalid');
                            $('#year_of_study-error').text('');
                        }
                        if (errors.matriculation_number) {
                            $('#matriculation_number-error').text(errors.matriculation_number[0]);
                            $('#matriculation_number').addClass('is-invalid');
                        } else {
                            $('#matriculation_number').removeClass('is-invalid');
                            $('#matriculation_number-error').text('');
                        }
                        if (errors.motivation) {
                            $('#motivation-error').text(errors.motivation[0]);
                            $('#motivation').addClass('is-invalid');
                        } else {
                            $('#motivation').removeClass('is-invalid');
                            $('#motivation-error').text('');
                        }
                    }
                });
            });
        });

    </script>
</body>

</html>
