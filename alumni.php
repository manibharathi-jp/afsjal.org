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

<style>
    h3 {
        text-align: center;
        padding-bottom: 20px;
        color: #00509f;
    }

    p {
        text-align: justify;
    }

    form div {
        width: 80%;
        display: flex;
    }

    label{
        color: #00509f;
    }
</style>

<?php include 'header.php'; ?>

<body>
    <div class="container my-5">
        <div class="row">
            <div class="col">
            <h3 class="mb-4">Alumni Form 2021</h3>


            <div class="container" style="width: 80%; margin-left:18%;">
                <form>
                    <div class="form-group row mb-3">
                        <label for="inputname" class="col-sm-2 col-form-label">Name:</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="inputname" placeholder="Name">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="inputEmail3" class="col-sm-2 col-form-label">Email:</label>
                        <div class="col-sm-10">
                            <input type="email" class="form-control" id="inputEmail3" placeholder="Email">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="inputPassword3" class="col-sm-2 col-form-label">Mobile No.:</label>
                        <div class="col-sm-10">
                            <input type="password" class="form-control" id="inputPassword3" placeholder="Mobile No">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="inputGender" class="col-sm-2 col-form-label">Gender:</label>
                        <div class="col-sm-10">
                            <select id="inputGender" class="form-control" placeholder="Gender">
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="inputDate" class="col-sm-2 col-form-label">Passing out of year</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="inputDate1">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="inputDate" class="col-sm-2 col-form-label">Passing out of class</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="inputDate2">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="inputAddress" class="col-sm-2 col-form-label">Address 1:</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="inputAddress2" class="col-sm-2 col-form-label">Address 2:</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="inputAddress2"
                                placeholder="Apartment, studio, or floor">
                        </div>
                    </div>

                    <div class="form-group row mt-4"">
                        <div class=" col-sm-10 d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
            </div>
            </form>

        </div>


    </div>
    </div>
</div>
    <div>.</div>
    <?php include 'footer.php'; ?>
</body>

</html>