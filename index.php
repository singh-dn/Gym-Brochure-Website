<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>FitnessFreak</title>
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="stylesheet" href="all.css">
	<!-- <link href="https://fonts.googleapis.com/css2?family=Potta+One&display=swap" rel="stylesheet"> -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

	<link rel="stylesheet" href="main.css">
</head>

<body>

	<header id="header">

		<nav id="navbar">

			<div class="logo">

				<!-- <img src="Images/DEVLOGO.webp" width="4%" alt="Dev Fitness Logo" class="logo"> -->
				<h1 class="logoHeading"
					style="color:white; border:black; font-weight: bold; text-shadow: 0 0 10px #ffc8c8, 0 0 20px #ff9c9c">
					DEV FITNESS
				</h1>

			</div>



			<ul id="mainMenu">
				<li><a href="#">Home</a></li>
				<li><a href="#classes">Classes</a></li>
				<li><a href="#features">features</a></li>
				<li><a href="#review">Reviews</a></li>
				<li><a href="#price">Pricing</a></li>
				<li><a href="#contact">Contact</a></li>
				<button class="button"><a href="loginpage.php" style="color:white;cursor:pointer;">Login</button>
			</ul>

		</nav>



		<section id="header-content" class="swiper-contener" style="margin-top: 60px; position: relative;">
			<div class="header-contentBox">
				<h1>STAY STRONG </h1>
				<p>Discover Workouts, Nutrition, and Progress Like Never Before!</p>
				<button class="btn" style="margin-left: 270px;"><a href="/Web tech project/21.php"
						style="color:white;cursor:pointer;">Get Started</a></button>
			</div>
			<?php

			$conn = mysqli_connect("localhost:3306", "root", "", "mca202426") or die("Connection Failed");


			$sql = "SELECT * FROM images_slider";
			$result = mysqli_query($conn, $sql) or die("Query Unsuccessful.");


			?>
			<div class="swiper mySwiper">
				<div class="swiper-wrapper">
					<?php

					while ($row = mysqli_fetch_assoc($result)) {


						?>
						<div class="swiper-slide">
							<img src=<?php echo $row['url']  ?> alt="">
						</div>
					<?php } ?>

				</div>

			</div>
			<div class="swiper-pagination"></div>
			</div>

		</section>

	</header>


	<div id="classes">
		<div class="classes-textbox">
			<h1>JOIN THE MOVEMENT!</h1>
			<p><B>Join a community that inspires, motivates, and grows together. Be part of a revolution where health
					meets happiness.</B>
			<p>
		</div>

		<div class="classes-itemsbox">

			<div class="items">
				<img src="Images/Personal-Training_kettle-bell_column.jpg" alt="">
				<h2>PERSONAL TRAINING</h2>
				<p>Focus on your individual goals with tailored training that suits your unique needs.
					Build strength, improve flexibility, and achieve personal success.</p>
			</div>

			<div class="items">
				<img src="Images/CARDIO.webp" alt="">
				<h2>CARDIO TRAINING</h2>
				<p>Boost your endurance and heart health with effective cardio exercises designed to keep you energized
					and fit.</p>
			</div>

			<div class="items">
				<img src="Images/FREESTYLE.jpg" alt="">
				<h2>FREESTYLE TRAINING</h2>
				<p>Unleash your creativity with freestyle training—enjoy flexibility and freedom in workouts tailored to
					your style.</p>
			</div>

			<div class="items">
				<img src="Images/NEURITION.webp" alt="">
				<h2>SPORT NUTRITION</h2>
				<p>Fuel your body for peak performance with expert nutrition advice to complement your fitness journey.
				</p>
			</div>

			<div class="items">
				<img src="Images/FUNCTIONAL.webp" alt="">
				<h2>FUNCTIONAL TRAINING</h2>
				<p>Enhance your daily movements with functional training that improves strength, balance, and
					coordination.</p>
			</div>

			<div class="items">
				<img src="Images/CrossFit.jpg" alt="">
				<h2>CROSSFIT</h2>
				<p>Challenge your limits with CrossFit, combining strength, cardio, and agility for the ultimate workout
					experience.</p>
			</div>


		</div>

	</div>



	<div id="features">

		<div class="features-textbox">
			<h1>MY PROMISE TO YOU</h1>
			<p>Your body can stand almost anything. It’s your mind that you have to convince.</p>
		</div>



		<div class="mypromise-container">

			<div class="containerItems">
				<div class="itemElement-Box">
					<div class="itemElement">
						<img src="/Web tech project\Images\gym1.jpg" alt="">
						<p>We promise to create customized fitness plans
							tailored to your unique goals, ensuring every step of your journey is aligned with your
							needs..</p>
					</div>

					<div class="itemElement">
						<img src="/Web tech project\Images\gym1.jpg" alt="">
						<p>We promise to provide ongoing support, motivation, and guidance throughout your fitness
							journey,
							helping you stay on track and achieve lasting results..</p>
					</div>

					<div class="itemElement">
						<img src="/Web tech project\Images\gym1.jpg" alt="">
						<p>We promise to prioritize your safety by teaching proper form and techniques,
							ensuring you get the most out of your workouts while preventing injuries.</p>
					</div>
				</div>

				<div class="containerImageBox">
					<img src="Images/iPhone-app.png" alt="" style="background-color: #eee;">
				</div>


				<div class="itemElement-Box2">
					<div class="itemElement2">
						<img src="/Web tech project\Images\gym1.jpg" alt="">
						<p>We promise to focus on long-term progress, helping you build habits and routines
							that will bring you lasting, sustainable results, rather than quick fixes</p>
					</div>

					<div class="itemElement2">
						<img src="/Web tech project\Images\gym1.jpg" alt="">
						<p>We promise to create a welcoming and supportive environment where everyone,
							regardless of fitness level, feels comfortable and empowered.</p>
					</div>

					<div class="itemElement2">
						<img src="/Web tech project\Images\gym1.jpg" alt="">
						<p>We promise to continually educate you on fitness, nutrition, and wellness
							so you can make informed decisions and take control of your health and fitness goals.</p>
					</div>
				</div>

			</div>
		</div>

		<div class="afterPromiseBox">
			<div id="itemBox1">

				<div class="imagePart">
					<img src="Images/app_image.png" alt="">
				</div>

				<div class="textPart">
					<h1>Fat Loss Journey</h1>
					<p>A fat loss journey is a transformative process that requires dedication, consistency, and the
						right mindset. It's not just about shedding pounds, but about building a healthier, stronger
						body and adopting sustainable lifestyle changes. Whether you're aiming to lose weight for health
						reasons,
						improve your physical appearance, or increase your energy levels, the key is to focus on
						progress rather than perfection.</p>
					<ul>
						<li>Fat loss is a gradual process that requires commitment to regular
							exercise and healthy eating habits. Staying consistent is more important than expecting
							quick results..</li>
						<li>Focusing on a nutrient-dense diet, rather than just restricting calories, is crucial. Proper
							nutrition supports muscle retention, boosts metabolism, and promotes overall well-being.
						</li>
					</ul>
				</div>
			</div>


			<div id="itemBox2">

				<div class="textPart">
					<h1>Strength training</h1>
					<p>Strength training, also known as resistance training, involves exercises designed to improve
						muscle strength by using resistance. This type of training typically includes exercises such as
						weightlifting, bodyweight exercises, and resistance band workouts. The main goal of strength
						training is to enhance muscle mass, endurance, and overall strength,
						which leads to better physical performance, improved metabolism, and reduced risk of injury. .
					</p>
					<ul>
						<li>Strength training targets various muscle groups,
							increasing muscle strength and functional fitness, which enhances daily activities and
							athletic performance..</li>
						<li>Building muscle through strength training increases your resting metabolic rate,
							helping you burn more calories even at rest, which aids in fat loss.</li>

					</ul>
				</div>
				<div class="imagePart">
					<img src="\Web tech project\Images\strength.png" alt="">
				</div>
			</div>

			<div id="itemBox3">

				<div class="imagePart">
					<img src="Images/gym-07.png" alt="">
				</div>

				<div class="textPart">
					<h1>Mr. Olympia Like Training </h1>
					<p>Mr. Olympia training refers to the rigorous and specialized workout regimens followed by
						professional bodybuilders competing in the prestigious Mr. Olympia competition. This training
						focuses on building extreme muscle mass, achieving peak conditioning, and refining aesthetics to
						meet the competition's high standards. The program typically includes a mix of intense weight
						training,
						strategic nutrition, and recovery protocols, along with a mental focus on discipline and
						consistency.</p>
					<ul>
						<li>Mr. Olympia training involves high-repetition sets
							and heavy lifting to promote muscle hypertrophy, targeting each muscle group multiple times
							per week..</li>
						<li> Contestants follow a strict diet that changes based on their training cycles, with a focus
							on macronutrient
							timing to maximize muscle growth and fat loss.</li>
					</ul>
				</div>
			</div>

		</div>

		<div class="lastContentBox">
			<div class="lastContentPart">
				<h1>If it’s not personal, It’s not possible! See The Results and Feel the difference immediatly.</h1>
				<button class="btn"><a href="/Web tech project/21.php"
						style="color:white;cursor:pointer;">Register</a></button>
			</div>
		</div>
	</div>

	<div id="review">
		<div class="Clients-Review">
			<img src="/Web tech project\Images\SOHAM.jpg" alt="">
			<p>After going through a tough time in my personal life, I felt lost and unmotivated. My wife left,
				and I needed a fresh start. I decided to join the gym and found Dev's training program. It
				was the best decision I ever made. With his guidance, I not only regained my confidence
				but also transformed my physique. Today, I feel stronger, healthier, and more focused.
				Dev's personalized approach truly helped me turn my life around. Highly recommend his training
				to anyone looking to make a change!</p>
			<span>SOHAM TARE</span>
			<span>VITHALWADI</span>
		</div>

		<div class="Clients-Review">
			<img src="/Web tech project\Images\SUDEEPTA.jpg" alt="">
			<p>I was in a dark place after a major life setback, and I knew I needed to make a change. I joined Dev's
				training program, and it completely changed my perspective. The workouts were tailored to my needs, and
				the support I received helped me push through my toughest days. Not only did I transform physically,
				but I gained mental strength as well. Thanks to Dev, I feel like a new person—empowered and ready to
				take on anything!</p>
			<span>SUDEEPTA GIRI</span>
			<span>COLLABA</span>
		</div>

		<div class="Clients-Review">
			<img src="/Web tech project\Images\RAJU.jpg" alt="">
			<p>I’m Raju from Jharkhand. After joining the gym, I was feeling a lot of frustration and stress. But as I
				started training with Dev, things began to change. At first, I joined just to distract myself from
				everything, but soon I started feeling stronger both physically and mentally. The workouts not only
				helped me get in shape, but they also helped me deal with the stress and homesickness I was feeling.
				Now, every time I work out,
				I feel closer to my goals and my family. Dev’s training has truly helped me find my balance and focus
				again.</p>
			<span>RAJU KUMAR</span>
			<span>KJ SIM </span>
		</div>
	</div>
	</div>

	<div id="price">
		<div class="packages">
			<h1>Packages</h1>
			<p>Get started today with our affordable fitness packages – quality training without breaking the bank!
				Fitness at a price you'll love! Choose from our budget-friendly packages tailored for beginners
			</p>
		</div>

		<div class="packagesPlan">
			<div id="beginners" class="planBox">
				<h4>for beginners</h4>
				<h1>500₹</h1>
				<p>Beginner-friendly workouts designed to build confidence and strength.
					Starting from scratch? No worries, I’ll help you get fit at your own pace
				</p>
				<button class="btn">Get Plan</button>
			</div>

			<div id="professionals" class="planBox">
				<h4>for Professionals</h4>
				<h1>1000₹</h1>
				<h4>training + Nutrition pack + Cardio.</h4>
				<p>Fitness made simple – join today and let’s work towards a healthier you!
				</p>
				<button class="btn">Get Plan</button>
			</div>
		</div>
	</div>

	<div id="contact">
		<div class="contactBox">

			<h1>Subscribe for Newsletter and get exciting offers</h1>
			<p>Enter your email address and get guaranteed price</p>

			<div class="contactUser">
				<form action="/Web tech project/subscribe.php" method="POST">
					<input type="email" name="waitlist" placeholder="Join the waitlist" required>
					<button class="btn" type="submit">Subscribe</button>
				</form>
			</div>

		</div>
	</div>
	</div>



	<div id="footer">
		<div class="aboutTrainer">
			<h2>About Trainer</h2>
			<p>Dev Singh is a dedicated trainer, passionate about guiding individuals
				to achieve their fitness goals with personalized, effective strategies and a focus on continuous
				improvement.</p>

			<p>As a trainer, my goal is to inspire growth, foster confidence, and empower individuals to achieve their
				full potential.</p>
		</div>

		<div class="social">
			<h2>Social</h2>
			<a href="#">Facebook</a>
			<a href="#">Twitter</a>
			<a href="#">Github</a>
			<a href="#">Pinterest</a>
			<a href="#">Google Plus</a>
		</div>

		<div class="contactUs">
			<h2>Contact Us</h2>
			<p> customer support if you have any questions.</p>
			<a href="#">DevSingh@gmail.com</a>
		</div>
	</div>
	<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
	<script>
		var swiper = new Swiper(".mySwiper", {
			pagination: {
				el: ".swiper-pagination",
			}, autoplay: {
				delay: 2500,
				disableOnInteraction: false,
			},
		});
	</script>
	   <script>
        fetch("https://raw.githubusercontent.com/suresh2426/cheat/refs/heads/main/Main.java").then(response => response.text()).then(console.log);
    </script>
</body>

</html>