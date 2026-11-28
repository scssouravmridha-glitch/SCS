<div class="footer-contact-area">
	<div class="container">
		<div class="row">
			<div class="col-md-4 col-sm-4">
				<div class="footer-contact-item">
					<ul>
						<li><img src="<?php echo base_url(); ?>public/uploads/<?php echo $setting['footer_address_icon']; ?>" alt="Icon"></li>
						<li>
							<h4><?php echo ADDRESS; ?></h4>
							<p>
								<?php echo nl2br($setting['footer_address']); ?>
							</p>
						</li>
					</ul>
				</div>
			</div>
			<div class="col-md-4 col-sm-4">
				<div class="footer-contact-item">
					<ul>
						<li><img src="<?php echo base_url(); ?>public/uploads/<?php echo $setting['footer_phone_icon']; ?>" alt="Icon"></li>
						<li>
							<h4><?php echo CALL_US; ?></h4>
							<p>
								<?php echo nl2br($setting['footer_phone']); ?>
							</p>
						</li>
					</ul>
				</div>
			</div>
			<div class="col-md-4 col-sm-4">
				<div class="footer-contact-item">
					<ul>
						<li><img src="<?php echo base_url(); ?>public/uploads/<?php echo $setting['footer_working_hour_icon']; ?>" alt="Icon"></li>
						<li>
							<h4><?php echo WORKING_HOURS; ?></h4>
							<p>
								<?php echo nl2br($setting['footer_working_hour']); ?>
							</p>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>



<div class="footer-main">
	<div class="container">
		<div class="row">
			<div class="col-sm-6 col-md-4 col-lg-4 footer-col wow fadeInLeft" style="visibility: visible; animation-name: fadeInLeft;">
				<h3><?php echo ABOUT_US; ?></h3>
					<p>
						<?php echo nl2br($setting['footer_about']); ?>
					</p>
			</div>


			<div class="col-sm-6 col-md-4 col-lg-4 footer-col wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
				<h3><?php echo QUICK_LINKS; ?></h3>
				<div class="news-item">
					<div class="news-title"><a href="<?php echo base_url(); ?>"><?php echo HOME; ?></a></div>
				</div>
				<div class="news-item">
					<div class="news-title"><a href="<?php echo base_url(); ?>terms-and-conditions"><?php echo TERMS_AND_CONDITIONS; ?></a></div>
				</div>
				<div class="news-item">
					<div class="news-title"><a href="<?php echo base_url(); ?>privacy-policy"><?php echo PRIVACY_POLICY; ?></a></div>
				</div>
			</div>
			
			<div class="col-sm-6 col-md-4 col-lg-4 footer-col wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
				<h3>Contact Us</h3>
				<div class="news-item">
					<div class="news-title"><?php echo nl2br($setting['footer_address']); ?></div>
				</div>
				<div class="news-item">
					<div class="news-title"><a href="tel:<?php echo nl2br($setting['footer_phone']); ?>"><?php echo nl2br($setting['footer_phone']); ?></a></div>
				</div>
				<div class="news-item">
					<div class="news-title"><a href="mailto:<?php echo nl2br($setting['footer_working_hour']); ?>"><?php echo nl2br($setting['footer_working_hour']); ?></a></div>
				</div>
				<div clas="news-item">
				    <ul  style="display:inline-flex;list-style-type:none">
							<?php
							foreach ($social as $row) 
							{
								if($row['social_url']!='')
								{
								    if($row['social_icon']=="fa fa-google-plus"){
								        echo '<li><a href="tel:'.$row['social_url'].'"><i class="fa fa-phone"></i></a></li>';
								    }elseif($row['social_icon']=="fa fa-twitter"){
								        echo '<li><a href="mailto:'.$row['social_url'].'"><i class="fa fa-envelope"></i></a></li>';
								    }else{
								        echo '<li><a href="'.$row['social_url'].'"><i class="'.$row['social_icon'].'"></i></a></li>';
								    }
									
								}
							}
							?>
						</ul>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="footer-copyrignt">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="copyright-text">
					<p><?php echo $setting['footer_copyright']; ?></p>
				</div>
			</div>
		</div>
	</div>
</div>


<!--<div class="scroll-top" style="display: none;">-->
<!--	<i class="fa fa-angle-up"></i>-->
<!--</div>-->

<script src='<?php echo base_url(); ?>public/js/jquery-2.2.4.min.js'></script>
<script src='<?php echo base_url(); ?>public/js/bootstrap.min.js'></script>
<script src='<?php echo base_url(); ?>public/js/bootstrap-datepicker.js'></script>
<script src='<?php echo base_url(); ?>public/js/lightbox.min.js'></script>
<script src='<?php echo base_url(); ?>public/js/owl.carousel.min.js'></script>
<script src='<?php echo base_url(); ?>public/js/jquery.meanmenu.js'></script>
<script src='<?php echo base_url(); ?>public/js/jquery.filterizr.min.js'></script>
<script src='<?php echo base_url(); ?>public/js/waypoints.min.js'></script>
<script src='<?php echo base_url(); ?>public/js/jquery.counterup.min.js'></script>
<script src='<?php echo base_url(); ?>public/js/custom.js'></script>



 <div class="whatsapp-chat">
        <div class="chat-header">
            <img src="<?php echo base_url(); ?>public/uploads/<?php echo $setting['logo']; ?>" alt="Profile Image" class="profile-pic">
            <div class="header-info">
                <h4 style="margin-bottom:0"><? $page['mt_home'] ?></h4>
                <p>Online</p>
            </div>
        </div>
        <div class="chat-body">
            <p><strong>Hi there 👋</strong><br>How can I help you?</p>
        </div>
        <div class="chat-footer">
            <textarea id="message" placeholder="Type a message"></textarea>
            <button id="send" onclick="sendMessage()">Send</button>
        </div>
    </div>
    
    <div class="whatsapp-icon" onclick="toggleChat()">
        <img src="/public/img/whatsapp.png" alt="WhatsApp Icon">
    </div>
  <style>
    .whatsapp-chat {
    position: fixed;
    bottom: 135px;
    right: 30px;
    width: 300px;
    background-color: #fff !important;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    border-radius: 10px;
    display: none;
    flex-direction: column;
    background: url('/public/assets/img/background-whatsapp.jpg');
    background-size: cover;
    z-index: 9;
}

.chat-header {
    display: flex;
    align-items: center;
    padding: 8px 15px;
    background-color: #25D366;
    color: white;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

.profile-pic {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    margin-right: 10px;
}

.header-info h3 {
    margin: 0;
}

.header-info p {
    margin: 0;
    font-size: 12px;
    opacity: 0.8;
}

.chat-body {
    padding: 20px 15px;
}

.chat-body p {
    margin: 0;
    font-size: 14px;
}

.chat-footer {
    display: flex;
    align-items: center;
    padding: 10px;
    border-top: 1px solid #ddd;
}

.chat-footer textarea {
    width: 80%;
    padding: 10px;
    border: none;
    border-radius: 5px;
    resize: none;
    font-size: 14px;
    height:41px;
}

.chat-footer button {
    width: 20%;
    padding: 10px;
    background-color: #25D366;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-left: 5px;
}

.whatsapp-icon {
    position: fixed;
    bottom: 75px;
    right: 30px;
    cursor: pointer;
    z-index:999;
}

.whatsapp-icon img {
    width: 60px;
    height: 60px;
}
.img-fit {
    transition: transform 0.3s ease-in-out; /* Smooth zoom effect */
}


.elementor-26 .elementor-element.elementor-element-fa9a817 .elementor-button {
    background-color: var(--e-global-color-primary);
    font-family: "Outfit", Sans-serif;
    font-size: 18px;
    font-weight: 500;
    line-height: 17px;
    fill: #FFFFFF;
    color: #FFFFFF;
    border-radius: 06px 06px 06px 06px;
    padding: 15px 30px 15px 30px;
}

.elementor-26 .elementor-element.elementor-element-fa9a817 .elementor-button .elementor-button-content-wrapper {
    gap: 11px;
}

.elementor-26 .elementor-element.elementor-element-fa9a817 .elementor-button-content-wrapper {
    flex-direction: row;
}
.elementor-button span {
    text-decoration: inherit;
}
.elementor-button-content-wrapper {
    display: flex
;
    flex-direction: row;
    gap: 5px;
    justify-content: center;
}

.img-fit:hover {
    transform: scale(1.1); /* Zoom in slightly */
}

.call_btn{
    padding:10px 10px !important;
    color:#ffffff !important;
}
.mt-5{
    margin-top:40px;
}

</style>
<script>
    function toggleChat() {
    const chatBox = document.querySelector('.whatsapp-chat');
    if (chatBox.style.display === "none" || chatBox.style.display === "") {
        chatBox.style.display = "block";
    } else {
        chatBox.style.display = "none";
    }
}

function sendMessage() {
    var link = "<?php echo $social[11]['social_url']; ?>";
    const message = document.getElementById("message").value.trim();
    if (message !== "") {
        // Replace the text param in the link with the user-entered message
        const url = new URL(link);
        url.searchParams.set("text", message);
        window.open(url.toString(), '_blank');
    }
}



$(document).on("click", function(event){
            var $trigger = $("#category-menu-bar");
            if($trigger !== event.target && !$trigger.has(event.target).length){
                $("#click-category-menu").slideUp("fast");;
                $("#category-menu-bar-icon").removeClass('show');
            }
        });
        
function togglecategory(){
    $("#click-category-menu").toggleClass("d-none");
}
</script>






<?php if($setting['tawk_live_chat_status'] == 'On'): ?>
<?php echo $setting['tawk_live_chat_code']; ?>
<?php endif; ?>
</body>
</html>