<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rohan Kushwaha | Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #0a0a0a;
            --secondary: #1a1a1a;
            --accent: #ff6b6b;
            --text: #f5f5f5;
            --highlight: #4dfff3;
        }

        body {
            background-color: var(--primary);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(50, 50, 50, 0.1) 5%, transparent 15%),
                radial-gradient(circle at 75% 75%, rgba(50, 50, 50, 0.1) 5%, transparent 15%);
            background-size: 50px 50px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header & Navigation */
        header {
            background-color: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(10px);
            position: fixed;
            width: 100%;
            z-index: 1000;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(45deg, var(--accent), var(--highlight));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(45deg, var(--accent), var(--highlight));
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 800px;
            z-index: 1;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 20px;
            background: linear-gradient(45deg, var(--accent), var(--highlight));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero h2 {
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: #ccc;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 40px;
            max-width: 600px;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(45deg, var(--accent), var(--highlight));
            color: var(--primary);
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Floating elements */
        .floating-element {
            position: absolute;
            border-radius: 50%;
            opacity: 0.5;
            z-index: 0;
        }

        .float-1 {
            width: 300px;
            height: 300px;
            background: linear-gradient(45deg, var(--accent), var(--highlight));
            top: 10%;
            right: 10%;
            filter: blur(50px);
            animation: float 8s ease-in-out infinite;
        }

        .float-2 {
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg, #6b83ff, #4dfff3);
            bottom: 20%;
            left: 5%;
            filter: blur(40px);
            animation: float 10s ease-in-out infinite 1s;
        }

        .float-3 {
            width: 150px;
            height: 150px;
            background: linear-gradient(45deg, #ff6b6b, #ff4df9);
            top: 50%;
            left: 20%;
            filter: blur(30px);
            animation: float 7s ease-in-out infinite 0.5s;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }
            50% {
                transform: translate(20px, 20px) rotate(180deg);
            }
            100% {
                transform: translate(0, 0) rotate(360deg);
            }
        }

        /* Sections */
        section {
            padding: 100px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
            font-size: 2.5rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(45deg, var(--accent), var(--highlight));
            border-radius: 2px;
        }

        /* About Section */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-text h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: var(--accent);
        }

        .about-text p {
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .education-item {
            margin-bottom: 30px;
            padding-left: 20px;
            border-left: 3px solid var(--accent);
        }

        .education-item h4 {
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .education-item p {
            color: #ccc;
        }

        /* Skills Section */
        .skills-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        .skill-category {
            background-color: var(--secondary);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s;
        }

        .skill-category:hover {
            transform: translateY(-10px);
        }

        .skill-category h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--highlight);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .skill-category h3 i {
            color: var(--accent);
        }

        .skill-list {
            list-style: none;
        }

        .skill-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .skill-list li::before {
            content: '▹';
            color: var(--accent);
        }

        /* Contact Section */
        .contact-content {
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }

        .contact-content p {
            margin-bottom: 40px;
            font-size: 1.1rem;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--accent), var(--highlight));
            color: var(--primary);
            text-decoration: none;
            font-size: 1.5rem;
            transition: transform 0.3s;
        }

        .social-links a:hover {
            transform: translateY(-5px);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 30px 0;
            background-color: var(--secondary);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 3rem;
            }
            
            .about-content {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">RK</div>
                <div class="nav-links">
                    <a href="#home">Home</a>
                    <a href="#about">About</a>
                    <a href="#skills">Skills</a>
                    <a href="#contact">Contact</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Rohan Kushwaha</h1>
                <h2>BCA Student & Programmer</h2>
                <p>I'm a passionate developer specializing in various programming languages and technologies. Currently pursuing my Bachelor's degree in Computer Applications.</p>
                <a href="#contact" class="btn">Get In Touch</a>
            </div>
        </div>
        
        <!-- Floating background elements -->
        <div class="floating-element float-1"></div>
        <div class="floating-element float-2"></div>
        <div class="floating-element float-3"></div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <h2 class="section-title">About Me</h2>
            <div class="about-content">
                <div class="about-text">
                    <h3>Hello! I'm Rohan Kushwaha</h3>
                    <p>I'm a third-year BCA student at Ewing Christian College, Prayagraj, with a passion for programming and software development. I enjoy solving complex problems and creating efficient solutions through code.</p>
                    <p>My journey in computer science started with curiosity about how software works, and it has evolved into a passion for developing applications and systems.</p>
                </div>
                <div class="about-education">
                    <div class="education-item">
                        <h4>Bachelor of Computer Applications (BCA)</h4>
                        <p>Ewing Christian College, Prayagraj</p>
                        <p>2023 - Present (3rd Year)</p>
                    </div>
                    <div class="education-item">
                        <h4>Intermediate Education</h4>
                        <p>UP Board, 2022</p>
                    </div>
                    <div class="education-item">
                        <h4>High School Education</h4>
                        <p>UP Board, 2020</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
        <div class="container">
            <h2 class="section-title">My Skills</h2>
            <div class="skills-container">
                <div class="skill-category">
                    <h3><i class="fas fa-code"></i> Programming Languages</h3>
                    <ul class="skill-list">
                        <li>C</li>
                        <li>C++</li>
                        <li>Java</li>
                        <li>C#</li>
                    </ul>
                </div>
                
                <div class="skill-category">
                    <h3><i class="fas fa-terminal"></i> Technologies & Tools</h3>
                    <ul class="skill-list">
                        <li>Linux</li>
                        <li>Git & GitHub</li>
                        <li>VS Code</li>
                        <li>MS Word</li>
                        <li>MS Excel</li>
                        <li>Data Communication</li>

                    </ul>
                </div>
                
                <div class="skill-category">
                    <h3><i class="fas fa-database"></i> Web Technologies</h3>
                    <ul class="skill-list">
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>JavaScript</li>
                        <li>PHP</li>
                        <li>DBMS</li>
                        <li>MySQL</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="container">
            <h3 class="section-title"> mail to: rohankushwaha60475@gmail.com </h3>
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-content">
                <p>I'm currently looking for opportunities to apply my skills and grow as a developer. Whether you have a question or just want to say hi, feel free to send me a message!</p>
                <a href="mailto:rohankushwaha60475@gmail.com" class="btn">Send Email</a>
                
                <div class="social-links">
                   <a href="https://www.facebook.com/profile.php?id=61575413405695" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="https://github.com/Rohan79912" target="_blank"><i class="fab fa-github"></i></a>
                    <a href="https://www.linkedin.com/in/rohan-kushwaha-860197324?lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base_contact_details%3BCAI%2BBgZzRKytM7s8vvbF1g%3D%3D" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://x.com/Rohanku37493995/communities/explore" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/rohan_kushwaha791/" target="_blank"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Rohan Kushwaha. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>