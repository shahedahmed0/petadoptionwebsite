<?php
include 'connection.php'; // Include the database connection

// Fetch adopted animals for user_id = 3
$userId = 3; // Replace with the actual user_id
$animalsQuery = "
    SELECT a.id, a.name 
    FROM 
        Adopt adopt
    JOIN 
        Animal a ON adopt.animal_id = a.id
    JOIN 
        Adopter adopter ON adopt.adopter_id = adopter.id
    WHERE adopter.user_id = $userId
";
$animalsResult = $conn->query($animalsQuery);

// Fetch admin information
$adminsQuery = "
    SELECT ad.id, u.name 
    FROM Admin ad
    INNER JOIN User u ON ad.user_id = u.id
";
$adminsResult = $conn->query($adminsQuery);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>POOKIE PETS - Your First Choice For Buying and Adopting Pets</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Roboto:wght@700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow-sm py-3 py-lg-0 px-3 px-lg-0">
        <a href="index.html" class="navbar-brand ms-lg-5">
            <h1 class="m-0 text-uppercase text-dark"><i class="bi bi-shop fs-1 text-primary me-3"></i>Pookie Pets</h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="index.html" class="nav-item nav-link active">Home</a>
                <a href="about.html" class="nav-item nav-link">About</a>
                <a href="adoption_portal.html" class="nav-item nav-link">Adoption Portal</a>
                <a href="#" class="nav-item nav-link">Product</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu m-0">
                        <a href="price.html" class="dropdown-item">Pricing Plan</a>
                        <a href="team.html" class="dropdown-item">The Team</a>
                    </div>
                </div>
                <a href="index2.html" class="nav-item nav-link nav-contact bg-primary text-white px-5 ms-lg-5">Login <i
                        class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <div class="container-fluid mt-5 py-5">
        <div class="container pt-5">
            <div class="row g-5">
                <div class="col-lg-12">
                    <div class="border-start border-5 border-primary ps-5 mb-5" style="max-width: 600px;">
                        <h6 class="text-primary text-uppercase">Book a Visit</h6>
                        <h1 class="display-5 text-uppercase mb-0">Schedule a Visit to Our Pet Shelter</h1>
                    </div>
                    <form method="POST" action="process-visit.php">
                        <div class="form-group">
                            <label for="inputAnimal">Animal</label>
                            <select id="inputAnimal" name="animal_id" class="form-control" required>
                                <option value="" disabled selected>Select an animal</option>
                                <?php
                                if ($animalsResult && $animalsResult->num_rows > 0) {
                                    while ($animal = $animalsResult->fetch_assoc()) {
                                        echo "<option value=\"{$animal['id']}\">{$animal['name']}</option>";
                                    }
                                } else {
                                    echo "<option value=\"\" disabled>No adopted animals found</option>";
                                }
                                ?>
                            </select>
                          </div>
                          <div class="form-group mt-4">
                            <label for="inputConsultant">Consultant</label>
                            <select id="inputConsultant" name="admin_id" class="form-control" required>
                                <option value="" disabled selected>Select an consultant</option>
                                <?php
                                if ($adminsResult && $adminsResult->num_rows > 0) {
                                    while ($admin = $adminsResult->fetch_assoc()) {
                                        echo "<option value=\"{$admin['id']}\">{$admin['name']}</option>";
                                    }
                                } else {
                                    echo "<option value=\"\" disabled>No consultants found</option>";
                                }
                                ?>
                            </select>
                          </div>
                        <div class="form-group mt-4">
                <label for="reasons" class="form-label">Reasons</label>
                <input type="text" class="form-control" id="reasons" name="reasons" required>
            </div>
                        <div class="form-group mt-4">
                            <label for="visitDate">Preferred Visit Date</label>
                            <input type="date" class="form-control" name="visit_date" id="visitDate" required>
                        </div>
                       
                        <button type="submit" class="btn btn-primary mt-4">Book Visit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <div class="container-fluid bg-light mt-5 py-5">
        <div class="container pt-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase border-start border-5 border-primary ps-3 mb-4">Get In Touch</h5>
                    <p class="mb-4">No dolore ipsum accusam no lorem. Invidunt sed clita kasd clita et et dolor sed dolor</p>
                    <p class="mb-2"><i class="bi bi-geo-alt text-primary me-2"></i>123 Street, New York, USA</p>
                    <p class="mb-2"><i class="bi bi-envelope-open text-primary me-2"></i>info@example.com</p>
                    <p class="mb-0"><i class="bi bi-telephone text-primary me-2"></i>+012 345 67890</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase border-start border-5 border-primary ps-3 mb-4">Quick Links</h5>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-body mb-2" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Home</a>
                        <a class="text-body mb-2" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>About Us</a>
                        <a class="text-body mb-2" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Our Services</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase border-start border-5 border-primary ps-3 mb-4">Popular Links</h5>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-body mb-2" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Home</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase border-start border-5 border-primary ps-3 mb-4">Newsletter</h5>
                    <form action="">
                        <div class="input-group">
                            <input type="text" class="form-control p-3" placeholder="Your Email">
                            <button class="btn btn-primary">Sign Up</button>
                        </div>
                    </form>
                    <h6 class="text-uppercase mt-4 mb-3">Follow Us</h6>
                    <div class="d-flex">
                        <a class="btn btn-outline-primary btn-square me-2" href="#"><i class="bi bi-twitter"></i></a>
                    </div>
                </div>
                <div class="col-12 text-center text-body">
                    <a class="text-body" href="">Terms & Conditions</a>
                    <span class="mx-1">|</span>
                    <a class="text-body" href="">Privacy Policy</a>
                    <span class="mx-1">|</span>
                    <a class="text-body" href="">Customer Support</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary py-3 fs-4 back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
