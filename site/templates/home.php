    <!-- Header -->
    <header>
        <div class="container nav-container">
            <a href="#" class="logo">{{site_logo}}</a>
            <button class="hamburger" id="hamburger">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu-icon lucide-menu"><path d="M4 12h16"/><path d="M4 18h16"/><path d="M4 6h16"/></svg>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="#about">About</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h1>{{hero_title}}</h1>
            <p>{{hero_subtitle}}</p>
            <a href="#contact" class="btn">{{hero_cta_text}}</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <h2 class="section-title">{{about_title}}</h2>
            <div class="about-content">
                <div class="about-text">
                    <h2>{{about_header}}</h2>
                    <p>{{about_paragraph1}}</p>
                    <p>{{about_paragraph2}}</p>
                    <ul class="about-features">
                        <li>{{about_feature1}}</li>
                        <li>{{about_feature2}}</li>
                        <li>{{about_feature3}}</li>
                        <li>{{about_feature4}}</li>
                        <li>{{about_feature5}}</li>
                    </ul>
                </div>
                <div class="about-img">
                    <img src="{{about_image}}" alt="{{about_image_alt}}" />
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="section portfolio">
        <div class="container">
            <h2 class="section-title">{{portfolio_title}}</h2>
            <div class="portfolio-grid">
                {{portfolio_items}}
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal" id="imageModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <img class="modal-img" id="modalImage" src="" alt="">
            <div class="modal-text">
                <h3 class="modal-title" id="modalTitle"></h3>
                <p class="modal-desc" id="modalDesc"></p>
                <p class="modal-full-desc" id="modalFullDesc"></p>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section testimonials">
        <div class="container">
            <h2 class="section-title">{{testimonials_title}}</h2>
            <div class="testimonial-grid">
                {{testimonials_html}}
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section contact">
        <div class="container">
            <h2 class="section-title">{{contact_title}}</h2>
            <form id="estimateForm" class="contact-form">
                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" class="form-input" placeholder="{{contact_name_placeholder}}" required>
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" class="form-input" placeholder="{{contact_email_placeholder}}" required>
                </div>
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number (Optional)</label>
                    <input type="tel" id="phone" class="form-input" placeholder="{{contact_phone_placeholder}}">
                </div>
                <div class="form-group">
                    <label for="project" class="form-label">Project Description</label>
                    <textarea id="project" class="form-input" placeholder="{{contact_project_placeholder}}" required></textarea>
                </div>
                <!-- Honeypot field for spam detection -->
                <div class="form-group" style="display: none;">
                    <label for="website">Website</label>
                    <input type="text" id="website" class="form-input" placeholder="How many r's are in strawberry.">
                </div>
                <button type="submit" class="submit-btn" disabled>{{contact_submit_text}}</button>
            </form>
        </div>
    </section>