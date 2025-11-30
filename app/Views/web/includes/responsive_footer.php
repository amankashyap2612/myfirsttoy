<div class="app-footer">

<ul class="foo-social-links">
<li><a href="#"><i class="fab fa-facebook-square"></i></a></li>
<li><a href="#"><i class="fab fa-youtube-square"></i></a></li>
<li><a href="#"><i class="fab fa-twitter-square"></i></a></li>
</ul>

<ul class="foo-main-links">
<li><a href="#">About Us</a></li>
<li><a href="#">Terms of uses</a></li>
<li><a href="#">Stores</a></li>
<li><a href="#">Contact Us</a></li>
</ul>

<div class="creditlink">© 2022 www.myfirstoys.com, All rights reserved</div>
</div>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js"></script>     

<script>
jQuery('.testimonial_owlCarousel').owlCarousel({
    loop:true,
    margin:10,
    dots:false,
    nav:true,
    autoplay:true,  
    autoplayHoverPause:true, 
    //smartSpeed: 1000, 
    //autoplayTimeout:7000,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:1
        }
    }
});

</script>

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
		<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
		<script>
			$(function() {
				$("#keyword").autocomplete({
					source: "<?= base_url('demo/search') ?>",
					select: function(event, ui) {
						 var keyword = ui.item.value;
						const kebab = keyword.replace("&", 'and');
                        const key = kebab.replace(/\W+/g, '-').toLowerCase();
						location.href = '<?= base_url('products') ?>/' + key;
					}
				});
			});
		</script>



</body>
</html>