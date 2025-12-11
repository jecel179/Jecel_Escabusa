<?php
// PHP file for Jecel Escabusa Portfolio
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jecel Escabusa - Portfolio</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#photos">My Photos</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero active">
        <div class="container">
            <div class="hero-content">
                <div class="hero-image">
                    <div class="image-wrapper">
                        <img src="https://scontent.fceb1-1.fna.fbcdn.net/v/t39.30808-6/561340871_1893365778033504_3620612268406484065_n.jpg?_nc_cat=101&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeGqt7Aphy1zLWebede5zcCXqgtJWxU_HeWqC0lbFT8d5dOVyH-azE55jUI7OAZgOXBtrNdQgCNqnE_0Yuce30gC&_nc_ohc=xOa2kdUT574Q7kNvwGHmnXa&_nc_oc=Adn40FSIqiuxX3uhqGa4oRgKGkE9a7GRqqWclD4jswaOMVgeDBBznqvkUMWHjA7veYs&_nc_zt=23&_nc_ht=scontent.fceb1-1.fna&_nc_gid=VbEm1zs6ps8os0E2U03CvA&oh=00_AflrrXEIlEvhzzszttXE1rgcEWmCHtaMKvHndlJEZtafJA&oe=693FDF67" alt="Jecel Escabusa" class="profile-image">
                    </div>
                    <div class="typing-text">
                        <span id="typing"></span><span class="cursor">|</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">About</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>
I believe in growth, kindness, and doing things with purpose. I always try to show up as my best self—whether I’m learning, working, or trying something new.
                    </p>
                    <p>
I’m still growing, but each day I strive to become a better version of myself.
                    </p>
                    <p>
I also love  listening to music, and I love singing, watching movies or series, exploring new things online, and taking photos.
                    </p>
                    <p>
 I also enjoy relaxing, and spending time with friends and family.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- My Photos Section -->
    <section id="photos" class="projects">
        <div class="container">
            <h2 class="section-title">My Photos</h2>
            <div class="projects-grid">
                <div class="project-card photo-card">
                    <div class="project-image">
                        <img src="https://scontent.fceb1-2.fna.fbcdn.net/v/t39.30808-6/588031183_1924203488283066_7758481280075968092_n.jpg?_nc_cat=111&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeF66CbL2heh26VvgsiYO194ymH3UDlADI3KYfdQOUAMjeSEIEDV4OYA7jUrQXhn4daYp0m3mO0HrMxvay5V8cLK&_nc_ohc=oI5UiOexWCMQ7kNvwF7tx9z&_nc_oc=AdmpyVuNytHdgt-gDQNJ_-F1pT9sTjVydXLdCiU7qhG9gpyIRGPh9lxbOVxzRX49cT8&_nc_zt=23&_nc_ht=scontent.fceb1-2.fna&_nc_gid=RboOLwWq518jwYPrc528yw&oh=00_Afn5l430C_4fv_nQJUM_mDvz-aw-Ue4PsegT8k4XnvP64g&oe=693FED2E" alt="Photo 1" class="photo-img">
                        <div class="project-overlay">
                            <button class="project-link copy-image-btn" data-image="https://scontent.fceb1-2.fna.fbcdn.net/v/t39.30808-6/588031183_1924203488283066_7758481280075968092_n.jpg?_nc_cat=111&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeF66CbL2heh26VvgsiYO194ymH3UDlADI3KYfdQOUAMjeSEIEDV4OYA7jUrQXhn4daYp0m3mO0HrMxvay5V8cLK&_nc_ohc=oI5UiOexWCMQ7kNvwF7tx9z&_nc_oc=AdmpyVuNytHdgt-gDQNJ_-F1pT9sTjVydXLdCiU7qhG9gpyIRGPh9lxbOVxzRX49cT8&_nc_zt=23&_nc_ht=scontent.fceb1-2.fna&_nc_gid=RboOLwWq518jwYPrc528yw&oh=00_Afn5l430C_4fv_nQJUM_mDvz-aw-Ue4PsegT8k4XnvP64g&oe=693FED2E" title="Copy Image Address">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="project-card photo-card">
                    <div class="project-image">
                        <img src="https://scontent.fceb1-2.fna.fbcdn.net/v/t39.30808-6/558895193_1887853761918039_3693144273258544187_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeFGLzgvq6MO-a3Pm2P94OR8_oOkw69LVCj-g6TDr0tUKKnlqGmE_f7Vt0v2t_7pnxtF1Vg3kZDgxTmC7cQGbAQF&_nc_ohc=tdWSdWHvuoQQ7kNvwF00wPV&_nc_oc=AdmhcFHXZsE0FIH0JHhh6V5EAdir-plAkp7PMRbW3AiS2PcJSt3U-EMIDlCr67L1_Hw&_nc_zt=23&_nc_ht=scontent.fceb1-2.fna&_nc_gid=RlGFlNbvEowpqXJUy15_6w&oh=00_AfnzEcT9durEHPfpFhDmKYbhC1lsiT5mEnBy2VcqWKzd3A&oe=693FEA9F" alt="Photo 2" class="photo-img">
                        <div class="project-overlay">
                            <button class="project-link copy-image-btn" data-image="https://scontent.fceb1-2.fna.fbcdn.net/v/t39.30808-6/558895193_1887853761918039_3693144273258544187_n.jpg?_nc_cat=100&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeFGLzgvq6MO-a3Pm2P94OR8_oOkw69LVCj-g6TDr0tUKKnlqGmE_f7Vt0v2t_7pnxtF1Vg3kZDgxTmC7cQGbAQF&_nc_ohc=tdWSdWHvuoQQ7kNvwF00wPV&_nc_oc=AdmhcFHXZsE0FIH0JHhh6V5EAdir-plAkp7PMRbW3AiS2PcJSt3U-EMIDlCr67L1_Hw&_nc_zt=23&_nc_ht=scontent.fceb1-2.fna&_nc_gid=RlGFlNbvEowpqXJUy15_6w&oh=00_AfnzEcT9durEHPfpFhDmKYbhC1lsiT5mEnBy2VcqWKzd3A&oe=693FEA9F" title="Copy Image Address">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="project-card photo-card">
                    <div class="project-image">
                        <img src="https://scontent.fceb1-1.fna.fbcdn.net/v/t39.30808-6/557934704_1887841125252636_4331080099001923930_n.jpg?_nc_cat=101&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeE168AZRhTUHD7X9mBAw4z7MhXBPpyU6JoyFcE-nJTomuF8NC8gB48W2uwAIGWxyy-EcyOnmGlOxo8cPJ7pjoFZ&_nc_ohc=8hwt-kS_jX4Q7kNvwGaJNht&_nc_oc=AdnkTjwcxSkz1vkG2jQdbjMwpdKoOASste9XcRiySrzbwMFRYnLy3WGsQ-lhYQkfEp0&_nc_zt=23&_nc_ht=scontent.fceb1-1.fna&_nc_gid=G87pZqEnJb3PezRwwDwmlQ&oh=00_AflvWvpjh4Smqq6_D63jqXcuo0QTYe2pD2E2J1oLlpH21w&oe=693FC963" alt="Photo 3" class="photo-img">
                        <div class="project-overlay">
                            <button class="project-link copy-image-btn" data-image="https://scontent.fceb1-1.fna.fbcdn.net/v/t39.30808-6/557934704_1887841125252636_4331080099001923930_n.jpg?_nc_cat=101&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeE168AZRhTUHD7X9mBAw4z7MhXBPpyU6JoyFcE-nJTomuF8NC8gB48W2uwAIGWxyy-EcyOnmGlOxo8cPJ7pjoFZ&_nc_ohc=8hwt-kS_jX4Q7kNvwGaJNht&_nc_oc=AdnkTjwcxSkz1vkG2jQdbjMwpdKoOASste9XcRiySrzbwMFRYnLy3WGsQ-lhYQkfEp0&_nc_zt=23&_nc_ht=scontent.fceb1-1.fna&_nc_gid=G87pZqEnJb3PezRwwDwmlQ&oh=00_AflvWvpjh4Smqq6_D63jqXcuo0QTYe2pD2E2J1oLlpH21w&oe=693FC963" title="Copy Image Address">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="project-card photo-card">
                    <div class="project-image">
                        <img src="https://scontent.fceb1-5.fna.fbcdn.net/v/t51.82787-15/541917881_17892800766302349_799227476608376801_n.jpg?_nc_cat=110&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeFsKKSNkLngJwT0V2sSYbWQORQPCAx-T1Q5FA8IDH5PVC6994JP5-lH4OAj9FJyD02evr6zGnnq4IreE2vFLRh9&_nc_ohc=asK6h9GzvCsQ7kNvwHtB6Xm&_nc_oc=AdmBvQLOAuoWYHLWcwRvmCvLQC2fALXxxLvhvoC1h8dCzsrDMUu-dlMzTDDWxwp_zZ4&_nc_zt=23&_nc_ht=scontent.fceb1-5.fna&_nc_gid=4zCwovluUR4Cz-D9eANYbw&oh=00_AfnaVioZLZvtKuoBMFFqKZQ5ieRYuLF6RnsT36PrIKQb7Q&oe=693FE7D1" alt="Photo 4" class="photo-img">
                        <div class="project-overlay">
                            <button class="project-link copy-image-btn" data-image="https://scontent.fceb1-5.fna.fbcdn.net/v/t51.82787-15/541917881_17892800766302349_799227476608376801_n.jpg?_nc_cat=110&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeFsKKSNkLngJwT0V2sSYbWQORQPCAx-T1Q5FA8IDH5PVC6994JP5-lH4OAj9FJyD02evr6zGnnq4IreE2vFLRh9&_nc_ohc=asK6h9GzvCsQ7kNvwHtB6Xm&_nc_oc=AdmBvQLOAuoWYHLWcwRvmCvLQC2fALXxxLvhvoC1h8dCzsrDMUu-dlMzTDDWxwp_zZ4&_nc_zt=23&_nc_ht=scontent.fceb1-5.fna&_nc_gid=4zCwovluUR4Cz-D9eANYbw&oh=00_AfnaVioZLZvtKuoBMFFqKZQ5ieRYuLF6RnsT36PrIKQb7Q&oe=693FE7D1" title="Copy Image Address">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Contact</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <p>
                        Feel free to reach out to me through email or connect with me on Facebook!
                    </p>
                    <div class="contact-details">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:jecel.escabusa@example.com">jecel.escabusa@example.com</a>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-facebook"></i>
                            <a href="https://facebook.com" target="_blank">Facebook Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Jecel Escabusa. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>


