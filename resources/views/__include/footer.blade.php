<footer class="footer-area custom-primary-dark text-white py-5">
    <div class="container">
        <div class="row">
            <!-- About Us Column -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="single-footer-widget">
                    <h6 class="text-uppercase mb-3">About Us</h6>
                    <p class="text-muted">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod 
                        tempor incididunt ut labore dolore magna aliqua.
                    </p>
                </div>
            </div>

            <!-- Newsletter Column -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="single-footer-widget">
                    <h6 class="text-uppercase mb-3">Newsletter</h6>
                    <p class="text-muted">Stay updated with our latest</p>
                    <form class="needs-validation" novalidate>
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Enter Email" required>
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fa fa-long-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Instagram Feed Column -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="single-footer-widget">
                    <h6 class="text-uppercase mb-3">Instagram Feed</h6>
                    <div class="row no-gutters">
                        <div class="col-4 p-1">
                            <img src="img/i1.jpg" class="img-fluid rounded" alt="Instagram Image 1">
                        </div>
                        <div class="col-4 p-1">
                            <img src="img/i2.jpg" class="img-fluid rounded" alt="Instagram Image 2">
                        </div>
                        <div class="col-4 p-1">
                            <img src="img/i3.jpg" class="img-fluid rounded" alt="Instagram Image 3">
                        </div>
                        <!-- Répéter pour les autres images -->
                    </div>
                </div>
            </div>

            <!-- Social Media Column -->
            <div class="col-lg-2 col-md-6 col-sm-12 mb-4">
                <div class="single-footer-widget">
                    <h6 class="text-uppercase mb-3">Follow Us</h6>
                    <p class="text-muted">Let us be social</p>
                    <div class="d-flex justify-content-start">
                        <a href="#" class="mr-3 text-secondary"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="mr-3 text-secondary"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="mr-3 text-secondary"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="text-secondary"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom border-top pt-3 mt-4 text-center">
            <p class="mb-0 text-muted">
                Copyright &copy;<script>document.write(new Date().getFullYear());</script> 
                All rights reserved | This template is made with 
                <i class="fas fa-heart-o text-danger"></i> by 
                <a href="https://colorlib.com" class="text-primary">Colorlib</a>
            </p>
        </div>
    </div>
</footer>

@section('styles')
<style>
    /* Custom Footer Styling */
.footer-area {
    background-color: var(--bs-primary);
    padding: 3rem 0;
    color: #333;
}

.single-footer-widget {
    margin-bottom: 2rem;
}

.single-footer-widget h6 {
    font-weight: 700;
    margin-bottom: 1rem;
    color: #2c3e50;
    text-transform: uppercase;
    letter-spacing: 0.05rem;
}

.single-footer-widget p {
    color: #6c757d;
    line-height: 1.6;
}

/* Newsletter Form Styling */
.form-inline .form-control {
    width: 100%;
    padding: 0.5rem 1rem;
    border: 1px solid #ced4da;
    border-radius: 0.25rem 0 0 0.25rem;
}

.form-inline .click-btn {
    background-color: #007bff;
    color: white;
    border: 1px solid #007bff;
    padding: 0.5rem 1rem;
    border-radius: 0 0.25rem 0.25rem 0;
    transition: background-color 0.3s ease;
}

.form-inline .click-btn:hover {
    background-color: #0056b3;
}

/* Instagram Feed Styling */
.instafeed {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.5rem;
}

.instafeed li {
    list-style: none;
    overflow: hidden;
    border-radius: 0.25rem;
}

.instafeed li img {
    width: 100%;
    height: auto;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.instafeed li img:hover {
    transform: scale(1.1);
}

/* Social Icons Styling */
.footer-social a {
    color: #6c757d;
    margin-right: 1rem;
    font-size: 1.25rem;
    transition: color 0.3s ease;
}

.footer-social a:hover {
    color: #007bff;
}

.footer-bottom {
    border-top: 1px solid #e9ecef;
    padding-top: 1.5rem;
    margin-top: 2rem;
}

.footer-text {
    color: #6c757d;
    font-size: 0.875rem;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .single-footer-widget {
        text-align: center;
    }
    
    .footer-social {
        justify-content: center;
    }
    
    .instafeed {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 576px) {
    .instafeed {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style> 
@endsection

