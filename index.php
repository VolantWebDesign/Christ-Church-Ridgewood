<?php
// Let SiteGround's Dynamic Cache keep this page for 5 minutes instead of its
// default 12 hours, so deploys and date-based changes show within minutes.
// Must stay above all HTML.
header('Cache-Control: max-age=300');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Christ Episcopal Church, Ridgewood NJ, is a joy-filled community of disciples making disciples for Jesus Christ. Check out our children's service at 9:15 Sundays!">
	<meta name="author" content="">

	<title>Christ Church, Ridgewood New Jersey 07450</title>

	<!-- CSS -->
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/modern-business.css" rel="stylesheet">
	<link href="css/custom.css" rel="stylesheet">

	<!-- Icons -->
	<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
	<link rel="manifest" href="/site.webmanifest">
	<meta name="theme-color" content="#3b74fb">

	<!-- JS -->


	<!-- Custom Fonts -->
	<link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<script src='https://www.google.com/recaptcha/api.js' async defer></script>
	<link href="https://fonts.googleapis.com/css?family=Spectral+SC:400,500,600,700" rel="stylesheet">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-X0BC8NT7TZ"></script>
	<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());

	gtag('config', 'G-X0BC8NT7TZ');
	</script>


	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
	<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>
<body>
	<?php
	$thekeys=time();
	// One combined service on Sunday, December 27, 2026. The regular
	// schedule comes back by itself at midnight, New York time.
	$lessonsAndCarols = new DateTime('now', new DateTimeZone('America/New_York')) < new DateTime('2026-12-28', new DateTimeZone('America/New_York'));
	include "navigation.php";
	?>

	<!-- Page Content -->
	<div class="container">



		<!-- Welcome carousel -->
		<!-- <div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h4>You are welcome here</h4>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-7">

								<div id="carouselWelcome" class="carousel slide" data-ride="carousel">
									<div class="carousel-inner">
										<div class="carousel-item active">
											<img class="d-block w-100" src="images/congregation8AMedit.jpg" alt="Christ Church 8AM congregation">
											<div class="carousel-caption d-none d-md-block">
												<h5>Please Join Us at 8:00AM</h5>
												<p>An intimate service for early risers</p>
											</div>
										</div>
										<div class="carousel-item">
											<img class="d-block w-100" src="images/congregation9AM.JPG" alt="Christ Church 9AM congregation">
											<div class="carousel-caption d-none d-md-block">
												<h5>Please Join Us at 9:15AM</h5>
												<p>A 30-minute service for children and young families</p>
											</div>
										</div>
										<div class="carousel-item">
											<img class="d-block w-100" src="images/congregation10AM.JPG" alt="Christ Church 10AM congregation">
											<div class="carousel-caption d-none d-md-block">
												<h5>Please Join Us at 10:00AM</h5>
												<p>Our largest service, with organ and full choir</p>
											</div>
										</div>
									</div>
								</div>

							</div>
							<div class="col-lg-5">
								<div class="card-body">
									<p>Christ Church, Ridgewood NJ, is a welcoming community of Christians of all ages from across Bergen County.</p>
									<p>Here you will find vibrant youth ministries, inspiring music, meaningful community outreach, and much more, grounded in the Episcopal tradition: the right blend of “reason, scripture and tradition” at our core.</p>
									<p>Come and see what God is doing here at Christ Church! And show us what God is doing in you!</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> -->	
			
		<!-- Above Fold -->
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row">
							<div class="col-md-6">
									<div  align="center" >
										<br>
										<h2 class="invitation">Join us on Sunday, and throughout the week!
										<br/>(<a href="#worship-schedule">full schedule below</a>)
										</h2>

										<p>
										To speak to a member of Christ Church's clergy or staff,<br/>call the church office (<a href="tel:+201-652-2350">201-652-2350</a>).
										</p>

										<img src="images/church-front-wreaths.jpg" alt="Christ Church front doors with Christmas wreaths" title="Christ Church front doors with Christmas wreaths" class="img-fluid">
										<h3>
											Christ Church: Growing. Together.
										</h3>		
										
										<h2 class="invitation" style="margin-top: 4rem">Welcome, from Father&nbsp;Tom</h2>
										<a href="documents/Stewardship/2025/rector-letter-summer-2025.pdf" target="_blank" class="btn btn-outline-primary" >Read Fr. Tom's Letter</a>
									</div>
								</div>

								<div class="col-md-6" align="center">
									<br>
									<!-- <img src="images/Church Franklin ave.jpeg" alt="Church Exterior Altar" title="Church Exterior Altar" class="img-fluid"> -->
									 				<!-- Welcome carousel -->
								<div id="carouselWelcome" class="carousel slide" data-ride="carousel">
									<div class="carousel-inner">
										<div class="carousel-item active">
											<img class="d-block w-100" src="images/congregation_930_2025.jpg" alt="Christ Church 9AM congregation">
											<div class="carousel-caption d-none d-md-block">
												<?php if ($lessonsAndCarols): ?>
												<h5>Join Us December 27 at 10:00AM</h5>
												<p>One combined service: Christmas Lessons &amp; Carols</p>
												<?php else: ?>
												<h5>Join Us at 9:30AM</h5>
												<p>A 30-minute service for children and young families</p>
												<?php endif; ?>
											</div>
										</div>
										<div class="carousel-item">
											<img class="d-block w-100" src="images/congregation_1030_2025.jpg" alt="Christ Church 10AM congregation">
											<div class="carousel-caption d-none d-md-block">
												<?php if ($lessonsAndCarols): ?>
												<h5>Join Us December 27 at 10:00AM</h5>
												<p>One combined service: Christmas Lessons &amp; Carols</p>
												<?php else: ?>
												<h5>Join Us at 10:30AM</h5>
												<p>Our largest service, with organ and full choir</p>
												<?php endif; ?>
											</div>
										</div>
										<div class="carousel-item">
											<img class="d-block w-100" src="images/congregation_830_2025.JPG" alt="Christ Church 8AM congregation">
											<div class="carousel-caption d-none d-md-block">
												<?php if ($lessonsAndCarols): ?>
												<h5>Join Us December 27 at 10:00AM</h5>
												<p>One combined service: Christmas Lessons &amp; Carols</p>
												<?php else: ?>
												<h5>Join Us at 8:00AM</h5>
												<p>An intimate service for early risers</p>
												<?php endif; ?>
											</div>
										</div>
									</div>
								</div>

									<h2 class="invitation">Worship and News on our YouTube Channel</h2>
									<p>
									View, subscribe, and check back often for new posts, including worship services, stories, music, and more.</p>
									<a href="https://www.youtube.com/@lizesqe/streams" target="_blank" class="btn btn-primary" >Christ Church on YouTube</a>
									</br></br>
									<h2 class="invitation">Christ Church Online</h2>
									<iframe width="100%" height="300px" src="https://www.youtube.com/embed/videoseries?list=PLgFu021IRVKOsKPypmNyUSYD8PEfritZB" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen title="Christ Church Ridgewood Online Service" alt="Christ Church Ridgewood Online Service, video"></iframe>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- end above-fold -->
			
			<!-- Worship Schedule -->
			<div class="row" >
				<div class="col-md-12" id="worship-schedule">
				<div class="card">
					<div class="card-header">
						<h3>Worship Schedule</h3>
						<h4>
							Join us Sunday, and throughout the week! 
							<br/>
							(Sunday services are also live-streamed on our <a href="https://www.youtube.com/@lizesqe/streams" target="_blank">YouTube</a> channel.)
						</h4>
					</div>
					<div class="card-body">
						<div class="row">
		
							<div class="col-md-6">
								<!-- Sunday worship schedule -->
								<?php
								if ($lessonsAndCarols) {
									require_once 'components/worship-schedules/special/lessons-and-carols.php';
									$schedule = new LessonsAndCarolsSchedule();
								} else {
									require_once 'components/worship-schedules/regular.php';
									$schedule = new RegularSchedule();
								}
                                $schedule->render();
								?>
							</div>

							<div class="col-md-6">
								<h3>Weekday Offerings</h3>
								<div class="row">
									<div class="col" style="padding-top: 20px;"><strong>Monday 7:00 PM</strong><br>Bible Study, via Zoom</div>
								</div>
								<hr/>
								<div class="row">
									<div class="col" ><strong>Tuesday 6:00 PM</strong><br>Evening Prayer, via YouTube</div>
								</div>
								<hr/>
								<div class="row">
									<div class="col" ><strong>Wednesday 8:00 AM</strong><br>Morning Prayer, via Zoom, links emailed weekly</div>
								</div>
								<hr/>
								<div class="row">
									<div class="col" ><strong>Thursday</strong><br>Book Group, via Zoom. On hiatus.</div>
								</div>

								<!-- <div class="row">
									<div class="col" align="center">
										<a href="documents/insert.pdf?k=<?php echo $thekeys; ?>" target="_blank" class="btn btn-outline-primary">Announcements</a>
									</div>
									<div class="col" align="center">
										<a href="documents/Youth-Registration-Form-2019.pdf?k=<?php echo $thekeys; ?>" target="_blank" class="btn btn-outline-primary">Youth Programs Registration Form</a>
									</div>
								</div> -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	
		<!-- Christmas 2026 (off since December 26) -->
		<?php // include "components/christmas_schedule.php"; ?>

		<!-- Stewardship Component -->
		<?php include "components/stewardship.php"; ?>

		<!-- upcoming events and sermon audio cards -->
		<div class="row">

			<!-- column left -->
			<div class="col-md-6">

			<!-- Weekly Music Article -->
				<!-- <div class="card">
					<div class="card-body" align="center">
						<h2 class="cardtop">Music & Liturgy Notes</h2>
						<h3>March 8</h3>
						<h3>Second Sunday in Lent</h3>
						<img src="images/organist-choir1.jpg" alt="Organist and Choir" title="Organist and Choir" class="img-fluid">
						<p>
						In John's Gospel, appointed for today, we read of Jesus' well known discourse with Nicodemus including the words “God so loved the world that he gave his only Son…” Today, Christ Church Choir will sing a setting of these words by Bob Chilcott.
						</p>
 						<p>
						Chilcott, has been described as “a contemporary hero of British Choral Music”, and has become one of the most widely performed composers and arrangers of choral music in the world. He has a large catalogue of works published by Oxford University Press which reflects his broad range in musical styles and his skill to writing music that is both singable and communicative.
						</p>
						<p>
						He has been involved in choral music most of his life beginning as a chorister and then a choral scholar in the choir of King's College, Cambridge, and between 1985 and 1997 was a member of the British vocal group The King's Singers for whom he made a number of popular arrangements of well-known songs from all genres. He has been a full time composer since 1997. His very relaxed and accessible style has earned him the admiration of music listeners, not just in Britain and the US, but throughout the world.			
						</p>
					</div>
				</div> -->

			<!-- Adult Choir -->
			<div class="card">
				<div class="card-body" align="center">
					<h2 class="cardtop">Adult Choir</h2>
					<img src="images/choir_2023.jpeg" alt="Children's Service at Christ Church" title="Children's Service at Christ Church" class="img-fluid">
					<p>Do you love to sing? Please consider joining our choir and participating in a vital ministry. The choir musically leads our services each Sunday at 10:30AM. The choir's repertoire includes great masterpieces from our Anglican tradition as well as beloved classics along with spirituals and contemporary choral works. We have openings for all voice parts. The choir is currently alternating between in-person rehearsal and singing in Church one week, and remote rehearsal with a soloist in church on the other week.</p>
				</div>
				<!-- Footer buttons -->
				<!-- <div align="center" class="card-footer">
					<a href="mailto:organist@christchurchridgewood.org"><button type="button" class="btn btn-outline-primary">Contact William Trafka</button></a>
				</div> -->
			</div>

				<!-- Children's Choir -->
				<div class="card">
					<div class="card-body" align="center">
						<h2 class="cardtop">Choristers (Children's Choir)</h2>
						<img src="images/Ministries/choristers-kim.jpg" alt="Children's Choir" title="Children's Choir" class="img-fluid">
						<p></p>The Choristers (Children's Choir) is open to boys and girls 5th grade through high school. The choir performs on Youth Sundays and special services during the program year. 
						<br/>
						Coordinator: Kim Korzellius</p>
					</div>
					<!-- Footer buttons -->
					<!-- <div align="center" class="card-footer">
						<a href="mailto:mwhittemore@christchurchridgewood.org"><button type="button" class="btn btn-outline-primary">Contact Marlene Whittemore Pillow</button></a>
					</div> -->
				</div>

			</div>


			<!-- column right -->
			<div class="col-md-6">

				<!-- children's service -->
				<div class="card">
					<div class="card-body" align="center">
						<h2 class="cardtop">JOY Children's Service</h2>
						<img src="images/may4/joy_gathering.jpeg" alt="Children's Service at Christ Church" title="Children's Service at Christ Church" class="img-fluid">
						<p>JOY worship runs all year long! Sunday service and eucharist perfect for children ages infant-5yrs. Come be part of the fun from 9:30-10:00AM, followed by coffee/snacks.</p>
					</div>
				</div>

			<!-- Youth African Drumming -->
			<div class="card">
				<div class="card-body" align="center">
					<h2 class="cardtop">Youth Group</h2>
					<img src="images/Ministries/youth-group/christmasparty.jpg" alt="Youth Group" title="Youth Group" class="img-fluid">
					<p>Youth group is fun, social fellowship for youth in grades 7-12. Social events are planned once or twice a month with an occasional service project or outreach opportunity thrown in.</p>
				</div>
			</div>

			</div>
			<br><br>
		</div>

		<!-- <div class="row">
			<div class="col-12" align="center">
				<iframe src="https://www.facebook.com/plugins/video.php?height=314&href=https%3A%2F%2Fwww.facebook.com%2FChristEpiscopalChurchRidgewood%2Fvideos%2F1620614938420603%2F&show_text=false&width=560&t=0" height="600px" width="100%" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowFullScreen="true"></iframe>
			</div>
		</div> -->

		<div class="row">
			<div class="col-12" align="center">
				<img src="images/may4/foundation_congregations.jpeg" alt="" class="img-fluid">
			</div>
		</div>

		<hr>

		<!-- Juicer -->
		<div class="row">
			<div class="container">
				<script type="text/javascript" src="https://www.juicer.io/embed/christridgewood/embed-code.js" async defer></script>
			</div>
		</div>

		<!-- Call to Action Section -->
		<?php include "donate.php"; ?>
	</div>
	<script src="js/jquery.js"></script>
	<script src="js/popper.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<!-- <script src="js/app.js"></script> -->

</body>
</html>
