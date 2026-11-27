
<?php include 'includes/header.php'; ?>

<style>

/* General Styling */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f7fc;
}

/* Hero Section */
.hero {
    min-height: 480px;
    background:
        linear-gradient(rgba(15, 35, 65, 0.55), rgba(15, 35, 65, 0.55)),
        url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c')
        center/cover no-repeat;

    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 30px 20px;
    color: white;
}

.hero-content {
    max-width: 750px;
}

.hero-content h1 {
    font-size: 45px;
    margin-bottom: 20px;
    line-height: 1.2;
}

.hero-content p {
    font-size: 19px;
    line-height: 1.7;
    margin-bottom: 30px;
}

/* Common Buttons */
.btn {
    display: inline-block;
    background: #ff8c42;
    color: white;
    padding: 15px 32px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    margin: 8px;
    transition: 0.3s;
}

.btn:hover {
    background: #e66b20;
    transform: translateY(-3px);
}

/* User Login Button */
.login-btn {
    background: #5142c9;
}

.login-btn:hover {
    background: #382ba5;
}

/* Admin Login Button */
.admin-btn {
    background: #16865d;
}

.admin-btn:hover {
    background: #106b49;
}

/* Section Common Styling */
section h2 {
    text-align: center;
    font-size: 30px;
    color: #263b68;
    margin-bottom: 30px;
}

/* Featured Houses */
.featured {
    padding: 55px 25px;
    text-align: center;
}

.house-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    max-width: 1100px;
    margin: auto;
}

.house-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    transition: 0.3s;
}

.house-card:hover {
    transform: translateY(-7px);
}

.house-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.house-card h3 {
    color: #5142c9;
    padding: 10px;
}

.house-card p {
    padding: 0 15px 15px;
    color: #555;
}

/* About Section */
.about {
    background: #e8f1ff;
    padding: 55px 25px;
    text-align: center;
}

.about p {
    max-width: 800px;
    margin: auto;
    font-size: 17px;
    line-height: 1.8;
    color: #444;
}

/* Features Section */
.features {
    padding: 55px 25px;
    text-align: center;
}

.feature-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    max-width: 1100px;
    margin: auto;
}

.feature-box {
    background: white;
    padding: 25px 15px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    border-bottom: 4px solid #5142c9;
}

.feature-box h3 {
    color: #5142c9;
}

.feature-box p {
    color: #555;
    line-height: 1.6;
}

.feature-icon {
    font-size: 38px;
}

/* Contact Section */
.contact {
    background: #263b68;
    color: white;
    text-align: center;
    padding: 45px 20px;
}

.contact h2 {
    color: white;
}

.contact p {
    font-size: 17px;
}

/* Responsive Design */
@media(max-width: 800px) {
    .house-container {
        grid-template-columns: repeat(2, 1fr);
    }

    .feature-container {
        grid-template-columns: repeat(2, 1fr);
    }

    .hero-content h1 {
        font-size: 34px;
    }
}

@media(max-width: 550px) {
    .house-container,
    .feature-container {
        grid-template-columns: 1fr;
    }

    .hero-content h1 {
        font-size: 29px;
    }

    .hero-content p {
        font-size: 16px;
    }

    .btn {
        padding: 12px 23px;
        font-size: 14px;
    }
}

</style>


<!-- Hero Section -->
<section class="hero">

    <div class="hero-content">

        <h1>Find Your Perfect Rental Home</h1>

        <p>
            Discover beautiful, comfortable and affordable
            rental houses in your favourite city.
            Your dream home is just a few clicks away!
        </p>

        <!-- User Registration -->
        <a href="user/register.php" class="btn">
            Get Started
        </a>

        <!-- User Login -->
        <a href="user/login.php" class="btn login-btn">
            Login
        </a>

        <!-- Admin Login -->
        <a href="admin/login.php" class="btn admin-btn">
            Admin Login
        </a>

    </div>

</section>


<!-- Featured Houses Section -->
<section class="featured">

    <h2>Explore Beautiful Homes</h2>

    <div class="house-container">

        <div class="house-card">

            <img
                src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                alt="Beautiful modern house">

            <h3>Modern Family House</h3>

            <p>
                Beautiful and spacious home
                for comfortable family living.
            </p>

        </div>


        <div class="house-card">

            <img
                src="https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde"
                alt="Beautiful independent house">

            <h3>Independent House</h3>

            <p>
                Enjoy peaceful surroundings
                and a comfortable lifestyle.
            </p>

        </div>


        <div class="house-card">

            <img
                src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c"
                alt="Modern residential home">

            <h3>Luxury Residential Home</h3>

            <p>
                Find a stylish and welcoming
                place to call your home.
            </p>

        </div>

    </div>

</section>


<!-- About Section -->
<section class="about">

    <h2>About City Rental House Finder</h2>

    <p>
        City Rental House Finder is a platform that helps
        people find rental houses easily in different cities.

        Users can search for houses based on city, location,
        monthly rent, bedrooms and property status.

        Our goal is to make finding a suitable rental home
        simple, convenient and comfortable.
    </p>

</section>


<!-- Features Section -->
<section class="features">

    <h2>Why Choose Us?</h2>

    <div class="feature-container">

        <div class="feature-box">

            <div class="feature-icon">🔍</div>

            <h3>Easy Search</h3>

            <p>
                Find rental houses according to your city
                and preferred location.
            </p>

        </div>


        <div class="feature-box">

            <div class="feature-icon">🏠</div>

            <h3>Affordable Rent</h3>

            <p>
                Search houses according to
                your monthly rental budget.
            </p>

        </div>


        <div class="feature-box">

            <div class="feature-icon">📋</div>

            <h3>House Details</h3>

            <p>
                View house images, descriptions,
                rent and other details.
            </p>

        </div>


        <div class="feature-box">

            <div class="feature-icon">📞</div>

            <h3>Owner Contact</h3>

            <p>
                Find property owner contact
                information for enquiries.
            </p>

        </div>

    </div>

</section>


<!-- Contact Section -->
<section class="contact">

    <h2>Contact Us</h2>

    <p>
        Email: cityrental@example.com
    </p>

    <p>
        City Rental House Finder
    </p>

</section>


<?php include 'includes/footer.php'; ?>
