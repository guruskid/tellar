<div class="campus-form-card">
    <div class="mb-4">
        <span class="small text-uppercase text-primary fw-bold">Application</span>
        <h2 class="text-7 mb-2">Tell us about yourself</h2>
        <p class="text-muted mb-0">Complete the details below to apply. Fields marked required must be filled in.</p>
    </div>
    <div class="alert alert-danger form-alert" id="campus-form-alert" role="alert" aria-live="polite"></div>
    <form action="{{ route('ambassador') }}" method="POST" class="row g-3" enctype="multipart/form-data" id="campusForm">
        @csrf
        <div class="col-md-6">
            <label for="first_name" class="form-label">First name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First name" autocomplete="given-name" required>
            <span class="text-danger field-error" id="first_name-error"></span>
        </div>
        <div class="col-md-6">
            <label for="last_name" class="form-label">Last name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last name" autocomplete="family-name" required>
            <span class="text-danger field-error" id="last_name-error"></span>
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email address" autocomplete="email" required>
            <span class="text-danger field-error" id="email-error"></span>
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label">WhatsApp number <span class="text-danger">*</span></label>
            <input type="tel" class="form-control" id="phone" name="phone" placeholder="11-digit phone number" autocomplete="tel" inputmode="numeric" required>
            <span class="text-danger field-error" id="phone-error"></span>
        </div>
        <div class="col-md-6">
            <label for="university" class="form-label">Institution <span class="text-danger">*</span></label>
            <select class="form-select" id="university" name="university" required>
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
            <span class="text-danger field-error" id="university-error"></span>
        </div>
        <div class="col-md-6">
            <label for="year_of_study" class="form-label">Year of study <span class="text-danger">*</span></label>
            <select class="form-select" id="year_of_study" name="year_of_study" required>
                <option value="">Select your year of study</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
                <option value="5th Year">5th Year</option>
                <option value="6th Year">6th Year</option>
            </select>
            <span class="text-danger field-error" id="year_of_study-error"></span>
        </div>
        <div class="col-md-6">
            <label for="matriculation_number" class="form-label">Matriculation number <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="matriculation_number" name="matriculation_number" placeholder="Matriculation number" required>
            <span class="text-danger field-error" id="matriculation_number-error"></span>
        </div>
        <div class="col-md-6">
            <label for="student_id" class="form-label">Student ID <span class="text-muted">(optional)</span></label>
            <input type="file" class="form-control" id="student_id" name="student_id" aria-describedby="student-id-help">
            <small class="form-text text-muted" id="student-id-help">You may attach proof of student status.</small>
        </div>
        <div class="col-12">
            <label for="motivation" class="form-label">Why do you want to be an ambassador? <span class="text-danger">*</span></label>
            <textarea class="form-control" id="motivation" name="motivation" rows="4" placeholder="Tell us what motivates you to represent Tellar." required></textarea>
            <span class="text-danger field-error" id="motivation-error"></span>
        </div>
        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary campus-apply-button" id="submitCampusForm">Submit application</button>
        </div>
    </form>
</div>
