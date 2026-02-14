<?php /* Template Name: Home */ get_header(); ?>
<main class="home">


    <section class="hero">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper swiper-hero"></div>
        </div>
    </section>


    <!-- About -->

    <section class="about dark:bg-black">
        <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl lg:grid lg:grid-cols-2 lg:py-16 lg:px-6">
            <div class="font-light text-black sm:text-lg dark:text-black">
                <span class="text-primary-600 font-semibold">— Feel the freedom of the ride</span>
                <h1 class="mb-4 text-4xl tracking-tight font-extrabold text-black dark:text-white">
                    Horse Taghazout
                </h1>

                <p class="mt-5">
                    We offer unforgettable horse riding, camel adventures across the beautiful beaches, montains and dunes of Taghazout.
                    Safe, authentic and guided by local experts, our experiences are crafted for families, friends and explorers of all levels.
                </p>


                <div class="max-w-screen-xl px-4 mx-auto text-center lg:py-4 lg:px-6">
                    <dl class="grid max-w-screen-md gap-8 mx-auto text-black sm:grid-cols-3 dark:text-white">

                        <div class="flex flex-col items-center justify-center">
                            <dt class="mb-2 text-3xl md:text-4xl font-extrabold">2000+</dt>
                            <dd class="font-light text-black dark:text-black">happy riders</dd>
                        </div>

                        <div class="flex flex-col items-center justify-center">
                            <dt class="mb-2 text-3xl md:text-4xl font-extrabold">10+</dt>
                            <dd class="font-light text-black dark:text-black">unique places</dd>
                        </div>


                        <div class="flex flex-col items-center justify-center">
                            <dt class="mb-2 text-3xl md:text-4xl font-extrabold">16+</dt>
                            <dd class="font-light text-black dark:text-black">years of experience</dd>
                        </div>

                    </dl>
                </div>



            </div>
            <div class="grid grid-cols-3 gap-4 mt-8">
                <img class="fade-pop w-full rounded-full border-2 border-black p-2 animate-img1"
                    src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-5.jpeg" alt="img 1">

                <img class="fade-pop w-full lg:mt-[200px] rounded-full border-2 border-black p-2 animate-img2"
                    src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-2.jpeg" alt="img 2">

                <img class="fade-pop w-full lg:mt-[100px] rounded-full border-2 border-black p-2 animate-img3"
                    src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-3.jpeg" alt="img 3">
            </div>

        </div>
    </section>

    <!-- PRODUCTS -->
    <div class="container-products">

        <div class="section-top container">
            <span>Most Popular</span>
            <h1>Local Beach & Mountain Rides in Taghazout</h1>
        </div>
        <div class="products-container">
            <div class="products-bg"></div>
            <div class="products container">
                <div class="swiper mySwiper-products">
                    <div class="swiper-wrapper swiper-products">
                    </div>
                </div>
            </div>
        </div>
    </div>



    <section class="horses-section">
        <div class="horses-container">

            <div class="horses-header">
                <span>Meet Our Amazing Horses</span>
                <h2>Our heart and soul behind every unforgettable ride</h2>
            </div>

            <div class="horses-grid">

                <div class="horse-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/bella.avif" alt="Bella horse">
                    <h3>Bella</h3>
                    <p>
                        Bella is a calm and sensitive mare who offers trust and gentle
                        companionship. She is perfect for relaxed rides and meaningful moments.
                    </p>
                </div>

                <div class="horse-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/janat.avif" alt="Janat horse">
                    <h3>Janat</h3>
                    <p>
                        Janat is attentive, eager to learn, and full of energy. A reliable
                        partner for riders who enjoy being active and engaged.
                    </p>
                </div>

                <div class="horse-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/warda.avif" alt="Warda horse">
                    <h3>Warda</h3>
                    <p>
                        Warda is an excellent partner for all levels. Calm and reassuring for
                        beginners, yet responsive and reliable for advanced riders.
                    </p>
                </div>

                <div class="horse-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/aya.avif" alt="Aya horse">
                    <h3>Aya</h3>
                    <p>
                        Aya is a young mare with plenty of temperament and a very distinctive
                        character. She requires an experienced rider who can work confidently
                        with her energy.
                    </p>
                </div>

                <div class="horse-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/dino.avif" alt="Dinosaur horse">
                    <h3>Dinosaur</h3>
                    <p>
                        Dinosaur has a strong and independent character. Beautiful and powerful,
                        she needs a rider who knows exactly what they want.
                    </p>
                </div>

                <div class="horse-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/princess.avif" alt="Princess horse">
                    <h3>Princess</h3>
                    <p>
                        Princess is a truly sweet mare who also loves to gallop. She is a
                        wonderful partner for riders of all levels.
                    </p>
                </div>

                <div class="horse-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/luna.avif" alt="Luna horse">
                    <h3>Luna</h3>
                    <p>
                        Luna is the fastest horse in the stable and loves to gallop, sometimes
                        showing unstoppable energy. She needs an experienced rider, but with
                        the right guidance she is an excellent partner.
                    </p>
                </div>

                <div class="horse-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/mona.avif" alt="Mona horse">
                    <h3>Mona</h3>
                    <p>
                        Mona is calmness itself and does wonderfully with every rider. She is
                        ideal for beginners or nervous riders, radiating confidence and peace.
                    </p>
                </div>


            </div>
        </div>
    </section>

    <style>
        :root {
            --cl-navy: #000f05;
            --cl-white: #ffffff;
            --cl-gold: #d39845;
        }

        .horses-section {
            background: var(--cl-white);
            padding: 30px 20px;
        }

        .horses-container {
            max-width: 1200px;
            margin: auto;
        }

        .horses-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .horses-header span {
            color: var(--cl-gold);
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 14px;
        }

        .horses-header h2 {
            font-size: 38px;
            color: var(--cl-navy);
            margin-top: 15px;
        }

        /* Grid */
        .horses-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        /* Card */
        .horse-card {
            background: var(--cl-navy);
            color: var(--cl-white);
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .horse-card:hover {
            transform: translateY(-6px);
        }

        .horse-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-left: .5rem solid var(--cl-gold);
        }

        .horse-card h3 {
            color: var(--cl-gold);
            font-size: 22px;
            margin: 20px 20px 10px;
        }

        .horse-card p {
            font-size: 14px;
            line-height: 1.6;
            margin: 0 20px 25px;
            opacity: 0.9;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .horses-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .horses-grid {
                grid-template-columns: 1fr;
            }

            .horses-header h2 {
                font-size: 28px;
            }
        }
    </style>

    <!-- INSTA -->
    <div class="insta">
        <div class="section-top container mb-3">
            <span>Shooting </span>
            <h1>Discover More on Instagram</h1>
        </div>
        <div class="insta-ticker-wrap">
            <a href="https://instagram.com/ranch_paradise" target="_blank" rel="noopener"
                class="insta-badge absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-50 flex items-center gap-2 px-4 py-2 rounded-full backdrop-blur-xl shadow-md border-white">

                <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm10 2c1.654 0 3 1.346 3 3v10c0 1.654-1.346 3-3 3H7c-1.654 0-3-1.346-3-3V7c0-1.654 1.346-3 3-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-3a1.5 1.5 0 11-.001 3.001A1.5 1.5 0 0116.5 6z" />
                </svg>

                <li class="font-semibold text-white">@ranch_paradise</li>
            </a>

            <div class="insta-line line-left">
                <div class="insta-track">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-1.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-2.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-3.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-4.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-5.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-6.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-7.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-8.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-9.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-10.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-11.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-12.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-13.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-14.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-15.jpeg" alt="">
                </div>


            </div>

            <div class="insta-line line-right">
                <div class="insta-track">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-16.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-2.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-3.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-4.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-5.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-6.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-7.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-8.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-9.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-10.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-11.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-12.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-13.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-14.jpeg" alt="">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/img-15.jpeg" alt="">
                </div>

            </div>

        </div>
    </div>

    <!-- TEAM -->
    <section class="team-section">
        <div class="team-header text-center w-full">
            <span>Meet the Team</span>
            <h2>The people behind every unforgettable ride</h2>
            <p>
                Behind every unforgettable ride is a passionate team who lives and breathes horses.
                Meet the people who make these adventures a truly special experience.
            </p>
        </div>
        <div class="team-container">


            <div class="team-list">

                <!-- Abdessamad -->
                <div class="team-member">
                    <div class="team-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/samad.avif" alt="Abdessamad Bouzenni">
                    </div>
                    <div class="team-info">
                        <h3>Abdessamad Bouzenni</h3>
                        <p>
                            With over 15 years of experience in the equestrian world, Abdessamad has spent most
                            of his life in the saddle. Horses are not just his passion — they are his partners.
                            Their well-being is his top priority, ensuring calm, safe, and unforgettable rides.
                            <br><br>
                            As a guide and photographer, he combines adventure with authentic moments, capturing
                            the beauty of each ride.
                        </p>
                        <a href="#" class="team-social">Instagram</a>
                    </div>
                </div>

                <!-- Sophia -->
                <div class="team-member reverse">
                    <div class="team-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/sophia.avif" alt="Sophia Aeschlimann">
                    </div>
                    <div class="team-info">
                        <h3>Sophia Aeschlimann</h3>
                        <p>
                            Sophia has been fascinated by horses from a very young age and has spent countless
                            hours in the saddle. With 7 years of experience in vaulting, she has developed a deep
                            connection to horses and a keen understanding of their needs.
                            <br><br>
                            She also fell in love with Morocco, its culture, and stunning landscapes, which she
                            now shares with every ride and adventure.
                        </p>
                        <a href="#" class="team-social">Instagram</a>
                    </div>
                </div>

                <!-- Illyas -->
                <div class="team-member">
                    <div class="team-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/ilyas.avif" alt="Illyas Arouf">
                    </div>
                    <div class="team-info">
                        <h3>Illyas Arouf</h3>
                        <p>
                            Illyas is a calm and experienced horseman who makes every ride truly special.
                            His quiet presence and gentle touch are reflected in the horses he works with.
                            <br><br>
                            He enjoys every moment spent with them, creating a peaceful and unforgettable
                            experience for both rider and horse.
                        </p>
                        <a href="#" class="team-social">Instagram</a>
                    </div>
                </div>

                <!-- Abdelatif -->
                <div class="team-member reverse">
                    <div class="team-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/public/imgs/abdo.avif" alt="Abdelatif Laasri">
                    </div>
                    <div class="team-info">
                        <h3>Abdelatif Laasri</h3>
                        <p>
                            Horses have been part of Abdelatif’s life for as long as he can remember.
                            He helps people enjoy riding while capturing the best moments of every adventure.
                            <br><br>
                            For him, riding is about freedom, connection, and fun — whether it’s a first ride
                            or improving skills. He also loves filming and photographing the energy and beauty
                            of equestrian life.
                        </p>
                        <a href="#" class="team-social">Instagram</a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <style>
        :root {
            --cl-navy: #000f05;
            --cl-white: #ffffff;
            --cl-gold: #d4a45f;
        }

        .team-section {
            background: var(--cl-navy);
            padding: 100px 20px;
            color: var(--cl-white);
        }

        .team-container {
            max-width: 1200px;
            margin: auto;
        }

        /* Header */
        .team-header {
            max-width: 100%;
            margin-bottom: 80px;
        }

        .team-header span {
            color: var(--cl-gold);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 14px;
        }

        .team-header h2 {
            font-size: 40px;
            margin: 15px 0;
        }

        .team-header p {
            opacity: 0.85;
            line-height: 1.7;
        }

        /* Members */
        .team-list {
            display: flex;
            flex-direction: column;
            gap: 80px;
        }

        .team-member {
            display: grid;
            grid-template-columns: .5fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .team-member.reverse {
            grid-template-columns: 1fr .5fr;
        }

        .team-member.reverse .team-image {
            order: 2;
        }

        /* Image */

        .team-image img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 6px;
        }

        /* Info */
        
        .team-info {

            border-left: .5rem solid var(--cl-gold);
            padding: 0 2rem;
        }

        .team-info h3 {
            font-size: 28px;
            color: var(--cl-gold);
            margin-bottom: 15px;
        }

        .team-info p {
            line-height: 1.8;
            font-size: 15px;
            opacity: 0.9;
        }

        /* Instagram button */
        .team-social {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 22px;
            border: 1px solid var(--cl-gold);
            border-radius: 30px;
            color: var(--cl-gold);
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .team-social:hover {
            background: var(--cl-gold);
            color: var(--cl-navy);
        }

        /* Responsive */
        @media (max-width: 900px) {

            .team-member,
            .team-member.reverse {
                grid-template-columns: 1fr;
            }

            .team-member.reverse .team-image {
                order: 0;
            }

            .team-image img {
                height: 320px;
            }

            .team-header h2 {
                font-size: 30px;
            }
        }
    </style>
    <!-- CONTACT -->
    <section class="contact-section">
        <div class="contact-wrapper">

            <!-- Images -->
            <div class="contact-images">
                <img
                    src="<?php echo get_template_directory_uri(); ?>/public/bgs/bg-4.jpeg" alt="Horse riding Morocco">
            </div>

            <!-- Contact Details -->
            <div class="contact-box">
                <span class="contact-tag">Get in touch</span>
                <h2>Have any questions or want to book a ride?</h2>

                <p>
                    Use this section to send us a booking request or ask any questions
                    about our rides and multi-day tours.
                </p>

                <div class="contact-note">
                    <p>
                        <strong>Please note:</strong> sending a request is not a confirmed booking.
                        We will contact you personally to check availability and confirm details.
                    </p>
                    <p>
                        Some tours require a minimum number of participants. If you are the first
                        to register, we will inform you once the group is complete.
                    </p>
                </div>

                <ul class="contact-info">
                    <li>
                        <a href="https://wa.me/41795661388">+41 79 566 13 88</a>
                    </li>

                    <li>
                        <a href="https://wa.me/212660733165">+212 6 60 73 31 65</a>
                    </li>

                    <li>
                        <a href="mailto:info@soulridesmorocco.com">
                            info@soulridesmorocco.com
                        </a>
                    </li>

                    <li>Aourir, Tamraght, Taghazout – Agadir</li>
                </ul>
            </div>

        </div>
    </section>


    <style>
        .contact-section {
            background: var(--cl-navy);
            padding: 90px 20px;
        }

        .contact-wrapper {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: stretch;
        }

        /* Images */
        /* .contact-images {
            display: grid;
            grid-template-columns: 1fr 1fr;
        } */

        .contact-images img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Gold box */
        .contact-box {
            background: var(--cl-gold);
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--cl-navy);
        }

        .contact-tag {
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .contact-box h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .contact-box p {
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .contact-note {
            border-left: 3px solid var(--cl-navy);
            padding-left: 15px;
            margin: 25px 0;
            font-size: 14px;
        }

        .contact-info {
            list-style: none;
            padding: 0;
            margin-top: 20px;
            background-color: #000f05;
            color: var(--cl-gold);
            padding: 1rem;
            text-align: center;
        }

        .contact-info li {
            font-size: 15px;
            margin-bottom: 10px;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .contact-wrapper {
                grid-template-columns: 1fr;
            }

            .contact-images {
                height: 300px;
            }

            .contact-images img {
                height: 300px;
            }

            .contact-box {
                padding: 40px 25px;
            }

            .contact-box h2 {
                font-size: 28px;
            }
        }
    </style>

</main>


<?php get_footer(); ?>