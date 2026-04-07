<!DOCTYPE html>
<html lang="en"> 

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Airforce Jalahalli</title>
    <meta content="" name="description"> 
    <meta content="" name="keywords">

    <!-- Favicons -->
    <!-- <link href="assets/img/favicon.png" rel="icon"> -->
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Sailor
  * Updated: Mar 10 2023 with Bootstrap v5.2.3
  * Template URL: https://bootstrapmade.com/sailor-free-bootstrap-theme/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>


<?php include 'header.php'; ?>

<body>
    <div class="container my-5">
        <div class="row">
            <h3 class="mb-4">Application Form - AIR FORCE SCHOOL JALAHALLI</h3>

            <form method="post" action="" enctype="multipart/form-data">
                <!-- Post Applied For -->
                <div class="mb-3">
                    <label for="post" class="form-label">Name of the Post Applied For</label>
                    <input type="text" class="form-control" id="post" name="post" required>
                </div>

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Name of the Applicant</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label for="Gender" class="form-label">Gender</label>
                    <select class="form-select" id="Gender" name="Gender" required>
                        <option value="" disabled selected>Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <!-- Date of Birth -->
                <div class="mb-3">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" required>
                </div>

                <!-- Nationality -->
                <div class="mb-3">
                    <label for="nationality" class="form-label">Nationality</label>
                    <input type="text" class="form-control" id="nationality" name="nationality" required>
                </div>

                <!-- Husband/Father Details -->
                <div class="mb-3">
                    <label for="relative" class="form-label">Name of Husband / Father</label>
                    <input type="text" class="form-control" id="relative" name="relative" required>
                </div>

                <!-- Posting Details -->
                <div class="mb-3">
                    <label for="posting" class="form-label">Date of Posting (in case of Defence Personnel)</label>
                    <input type="date" class="form-control" id="posting" name="posting">
                </div>

                <!-- Present Address -->
                <div class="mb-3">
                    <label for="present_address" class="form-label">Present Address</label>
                    <textarea class="form-control" id="present_address" name="present_address" rows="2" required></textarea>
                </div>

                <!-- Permanent Address -->
                <div class="mb-3">
                    <label for="permanent_address" class="form-label">Permanent Address</label>
                    <textarea class="form-control" id="permanent_address" name="permanent_address" rows="2" required></textarea>
                </div>

                <!-- Academic/Professional Qualifications -->
                <div class="mb-3">
                    <label for="qualifications" class="form-label">Academic/Professional Qualification</label>
                    <textarea class="form-control" id="qualifications" name="qualifications" rows="5" placeholder="E.g., Exam Passed, Board/University, Year of Passing, Subjects, Marks in %" required></textarea>
                </div>

                <!-- Experience -->
                <div class="mb-3">
                    <label for="experience" class="form-label">Experience (Total No. of Years)</label>
                    <textarea class="form-control" id="experience" name="experience" rows="3" required></textarea>
                </div>

                <!-- Last Working Profile -->
                <div class="mb-3">
                    <label for="last_work" class="form-label">Last Working Profile</label>
                    <input type="text" class="form-control" id="last_work" name="last_work" required>
                </div>

                <!-- Extra-curricular Activities -->
                <div class="mb-3">
                    <label for="activities" class="form-label">Extra-curricular Activities</label>
                    <textarea class="form-control" id="activities" name="activities" rows="2"></textarea>
                </div>

                <!-- Hobbies -->
                <div class="mb-3">
                    <label for="hobbies" class="form-label">Hobbies</label>
                    <textarea class="form-control" id="hobbies" name="hobbies" rows="2"></textarea>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Valid Email ID</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <!-- Contact No -->
                <div class="mb-3">
                    <label for="contact" class="form-label">Contact Number</label>
                    <input type="tel" class="form-control" id="contact" name="contact" required>
                </div>

                <!-- Photo Upload -->
                <div class="mb-3">
                    <label for="photo" class="form-label">Upload Photo</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Submit Application</button>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>