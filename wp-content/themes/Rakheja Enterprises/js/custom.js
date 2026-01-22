jQuery(document).ready(function($) {
	if($('.rbs_gallery_button:nth(0)').length>0){
		var robo_top=$('.rbs_gallery_button:nth(0)').offset().top;
		var robo_width=$('.rbs_gallery_button:nth(0)').width();
		window.onscroll=function(){
			var pad_l='0px'
			if(window.pageYOffset>=(robo_top+$('#header').height())){
				$('.rbs_gallery_button:nth(0)').addClass('robo-fixed');
				pad_l=(($(window).width()-robo_width)/2);
			}else{
				$('.rbs_gallery_button:nth(0)').removeClass('robo-fixed');
				$('.rbs_gallery_button:nth(0)').css({
				});
				robo_width=$('.rbs_gallery_button:nth(0)').width();
				robo_top=$('.rbs_gallery_button:nth(0)').offset().top;
			}
			$('.rbs_gallery_button:nth(0)').css({
				'top':$('#header').height()+'px',
				'padding-left':pad_l,
				'padding-right':pad_l
			});
		}
	}

	if($('#oc-clients').length>0){
		var ocClients = $("#oc-clients");

		ocClients.owlCarousel({
			items: 5,
			margin: 20,
			nav: false,
			navText: ['<i class="icon-angle-left"></i>','<i class="icon-angle-right"></i>'],
			dots: true,
			navRewind: false,
			responsive:{
				0:{ items:2 },
				480:{ items:3 },
				768:{ items:4 },
				1000:{ items:5 },
				1200:{ items:6 }
			}
		});
	}
	if($('#oc-clients-full').length>0){
		var ocClientsFull = $("#oc-clients-full");

		ocClientsFull.owlCarousel({
			items: 5,
			margin: 30,
			loop: true,
			nav: true,
			navText: ['<i class="icon-angle-left"></i>','<i class="icon-angle-right"></i>'],
			autoplay: true,
			autoplayHoverPause: false,
			dots: false,
			navRewind: false,
			responsive:{
				0:{ items:2 },
				480:{ items:3 },
				768:{ items:4 },
				992:{ items:5 },
				1200:{ items:7 },
				1400:{ items:8 }
			}
		});
	}
	if($("#oc-clients").length>0){
	var ocClients = $("#oc-clients");

	ocClients.owlCarousel({
		margin: 60,
		loop: true,
		nav: false,
		autoplay: true,
		dots: false,
		autoplayHoverPause: true,
		responsive:{
			0:{ items:2 },
			480:{ items:3 },
			768:{ items:4 },
			992:{ items:5 },
			1200:{ items:6 }
		}
	});
	}

	if($('.swiper-parent').length>0){
		var swiperSlider = new Swiper('.swiper-parent',{
						paginationClickable: false,
						slidesPerView: 1,
						grabCursor: true,
						loop: true,
						speed:500,
						autoplay:5000,
						onSwiperCreated: function(swiper){
							$('[data-caption-animate]').each(function(){
								var $toAnimateElement = $(this);
								var toAnimateDelay = $(this).attr('data-caption-delay');
								var toAnimateDelayTime = 0;
								if( toAnimateDelay ) { toAnimateDelayTime = Number( toAnimateDelay ) + 750; } else { toAnimateDelayTime = 750; }
								if( !$toAnimateElement.hasClass('animated') ) {
									$toAnimateElement.addClass('not-animated');
									var elementAnimation = $toAnimateElement.attr('data-caption-animate');
									setTimeout(function() {
										$toAnimateElement.removeClass('not-animated').addClass( elementAnimation + ' animated');
									}, toAnimateDelayTime);
								}
							});
							SEMICOLON.slider.swiperSliderMenu();
						},
						onSlideChangeStart: function(swiper){
							$('[data-caption-animate]').each(function(){
								var $toAnimateElement = $(this);
								var elementAnimation = $toAnimateElement.attr('data-caption-animate');
								$toAnimateElement.removeClass('animated').removeClass(elementAnimation).addClass('not-animated');
							});
							SEMICOLON.slider.swiperSliderMenu();
						},
						onSlideChangeEnd: function(swiper){
							$('#slider').find('.swiper-slide').each(function(){
								if($(this).find('video').length > 0) { $(this).find('video').get(0).pause(); }
								if($(this).find('.yt-bg-player').length > 0) { $(this).find('.yt-bg-player').pauseYTP(); }
							});
							$('#slider').find('.swiper-slide:not(".swiper-slide-active")').each(function(){
								if($(this).find('video').length > 0) {
									if($(this).find('video').get(0).currentTime != 0 ) $(this).find('video').get(0).currentTime = 0;
								}
								if($(this).find('.yt-bg-player').length > 0) {
									$(this).find('.yt-bg-player').getPlayer().seekTo( $(this).find('.yt-bg-player').attr('data-start') );
								}
							});
							if( $('#slider').find('.swiper-slide.swiper-slide-active').find('video').length > 0 ) { $('#slider').find('.swiper-slide.swiper-slide-active').find('video').get(0).play(); }
							if( $('#slider').find('.swiper-slide.swiper-slide-active').find('.yt-bg-player').length > 0 ) { $('#slider').find('.swiper-slide.swiper-slide-active').find('.yt-bg-player').playYTP(); }

							$('#slider .swiper-slide.swiper-slide-active [data-caption-animate]').each(function(){
								var $toAnimateElement = $(this);
								var toAnimateDelay = $(this).attr('data-caption-delay');
								var toAnimateDelayTime = 0;
								if( toAnimateDelay ) { toAnimateDelayTime = Number( toAnimateDelay ) + 300; } else { toAnimateDelayTime = 300; }
								if( !$toAnimateElement.hasClass('animated') ) {
									$toAnimateElement.addClass('not-animated');
									var elementAnimation = $toAnimateElement.attr('data-caption-animate');
									setTimeout(function() {
										$toAnimateElement.removeClass('not-animated').addClass( elementAnimation + ' animated');
									}, toAnimateDelayTime);
								}
							});
						}
					});

					$('#slider-arrow-left').on('click', function(e){
						e.preventDefault();
						swiperSlider.swipePrev();
					});

					$('#slider-arrow-right').on('click', function(e){
						e.preventDefault();
						swiperSlider.swipeNext();
					});
	}
});

jQuery(window).load( function(){

		if($('#portfolio').length>0){
		var $container = $('#portfolio');

		$container.isotope({
			transitionDuration: '0.65s',
			masonry: {
				columnWidth: $container.find('.portfolio-item:not(.wide)')[0]
			}
		});

		$('#page-menu a').click(function(){
			$('#page-menu li').removeClass('current');
			$(this).parent('li').addClass('current');
			var selector = $(this).attr('data-filter');
			$container.isotope({ filter: selector });
			return false;
		});

		$(window).resize(function() {
			$container.isotope('layout');
		});
		}

		var radarChartData = {
			labels : ["A","B","C","D","E","F","G"],
			datasets : [
				{
					fillColor : "rgba(220,220,220,0.5)",
					strokeColor : "rgba(220,220,220,1)",
					pointColor : "rgba(220,220,220,1)",
					pointStrokeColor : "#fff",
					data : [65,59,90,81,56,55,40]
				},
				{
					fillColor : "rgba(151,187,205,0.5)",
					strokeColor : "rgba(151,187,205,1)",
					pointColor : "rgba(151,187,205,1)",
					pointStrokeColor : "#fff",
					data : [28,48,40,19,96,27,100]
				}
			]
	
		};
	
		var doughnutChartData = [
			{
				value: 30,
				color:"#F7464A"
			},
			{
				value : 50,
				color : "#46BFBD"
			},
			{
				value : 100,
				color : "#FDB45C"
			},
			{
				value : 40,
				color : "#949FB1"
			},
			{
				value : 120,
				color : "#4D5360"
			}
		];
	
		var globalGraphSettings = {animation : Modernizr.canvas};
	
		function showRadarChart(){
			if($("#radarChartCanvas").length>0){
				var ctx = document.getElementById("radarChartCanvas").getContext("2d");
				new Chart(ctx).Radar(radarChartData,globalGraphSettings);
			}
		}
	
		function showDoughnutChart(){
			if($("#doughnutChartCanvas").length>0){
				var ctx = document.getElementById("doughnutChartCanvas").getContext("2d");
				new Chart(ctx).Doughnut(doughnutChartData,globalGraphSettings);
			}
		}
	
		$('#radarChart').appear( function(){ $(this).css({ opacity: 1 }); setTimeout(showRadarChart,300); },{accX: 0, accY: -155},'easeInCubic');
	
		$('#doughnutChart').appear( function(){ $(this).css({ opacity: 1 }); setTimeout(showDoughnutChart,300); },{accX: 0, accY: -155},'easeInCubic');


if($("#template-contactform").length>0){
	$("#template-contactform").validate({
								submitHandler: function(form) {
									$('.form-process').fadeIn();
									$(form).ajaxSubmit({
										target: '#contact-form-result',
										success: function() {
											$('.form-process').fadeOut();
											$(form).find('.sm-form-control').val('');
											$('#contact-form-result').attr('data-notify-msg', $('#contact-form-result').html()).html('');
											SEMICOLON.widget.notifications($('#contact-form-result'));
										}
									});
								}
							});
}

if($('#google-map').length>0){
	
	(function($) {
  	'use strict';
	var map_map_5b05af6a6b94d = null;
	var coordinate_map_5b05af6a6b94d;
	var isDraggable = $(document).width() > 641 ? true : true;
	try
	{
	var map_map_5b05af6a6b94d = null;
	var coordinate_map_5b05af6a6b94d;
	coordinate_map_5b05af6a6b94d=new google.maps.LatLng(28.4333156,76.9838834);
	var mapOptions=
	{
		zoom: 11,
		center: coordinate_map_5b05af6a6b94d,
		scaleControl: true,
		streetViewControl: false,
		mapTypeControl: false,
		panControl: false,
		zoomControl: true,
		scrollwheel: true,
		draggable: isDraggable,
		zoomControlOptions: {
		  style: google.maps.ZoomControlStyle.SMALL
		}, mapTypeControlOptions: {
				// HYBRID , ROADMAP, SATELLITE, TERRAIN
		  		mapTypeIds: [google.maps.MapTypeId.SATELLITE, 'map_style']
		}};
	var styles = [
		{
			"featureType": "administrative",
			"elementType": "labels.text.fill",
			"stylers": [
				{
					"color": "#444444"
				}
			]
		},
		{
			"featureType": "landscape",
			"elementType": "all",
			"stylers": [
				{
					"color": "#f2f2f2"
				}
			]
		},
		{
			"featureType": "poi",
			"elementType": "all",
			"stylers": [
				{
					"visibility": "off"
				}
			]
		},
		{
			"featureType": "road",
			"elementType": "all",
			"stylers": [
				{
					"saturation": -100
				},
				{
					"lightness": 45
				}
			]
		},
		{
			"featureType": "road.highway",
			"elementType": "all",
			"stylers": [
				{
					"visibility": "simplified"
				}
			]
		},
		{
			"featureType": "road.arterial",
			"elementType": "labels.icon",
			"stylers": [
				{
					"visibility": "off"
				}
			]
		},
		{
			"featureType": "transit",
			"elementType": "all",
			"stylers": [
				{
					"visibility": "off"
				}
			]
		},
		{
			"featureType": "water",
			"elementType": "all",
			"stylers": [
				{
					"color": "#46bcec"
				},
				{
					"visibility": "on"
				}
			]
		}
	];
		var styledMap = new google.maps.StyledMapType(styles,
	    	{name: "Styled Map"});var map_map_5b05af6a6b94d = new google.maps.Map(document.getElementById('google-map'),mapOptions);map_map_5b05af6a6b94d.mapTypes.set('map_style', styledMap);
			// roadmap , satellite , hybrid , terrain
 			 map_map_5b05af6a6b94d.setMapTypeId('terrain');
			var x = 'infowindow_open_value';
			var marker_map_5b05af6a6b94d = new google.maps.Marker({
			position: new google.maps.LatLng(28.4946992,77.0812848),
			// DROP , BOUNCE
			animation:  google.maps.Animation.BOUNCE,
			map: map_map_5b05af6a6b94d,
			icon: ''
		});
		google.maps.event.addListener(marker_map_5b05af6a6b94d, 'click', toggleBounce);var infowindow = new google.maps.InfoWindow();
		infowindow.setContent('<div class="map_info_text" style=\'color:#000;\'>Plot no. 74, Udyog Vihar, Phase-IV, Gurgaon</div>');
		google.maps.event.addListener(marker_map_5b05af6a6b94d, 'click', function() {
			infowindow.open(map_map_5b05af6a6b94d,marker_map_5b05af6a6b94d);
		});
		var marker_map_5b05af6a6b94d1 = new google.maps.Marker({
			position: new google.maps.LatLng(28.5125003,77.0793921),
			// DROP , BOUNCE
			animation:  google.maps.Animation.BOUNCE,
			map: map_map_5b05af6a6b94d,
			icon: ''
		});
		google.maps.event.addListener(marker_map_5b05af6a6b94d1, 'click', toggleBounce);var infowindow1 = new google.maps.InfoWindow();
		infowindow1.setContent('<div class="map_info_text" style=\'color:#000;\'>Plot no. 120, Udyog Vihar, Phase-I, Gurgaon</div>');
		google.maps.event.addListener(marker_map_5b05af6a6b94d1, 'click', function() {
			infowindow1.open(map_map_5b05af6a6b94d,marker_map_5b05af6a6b94d1);
		});
		var marker_map_5b05af6a6b94d2 = new google.maps.Marker({
			position: new google.maps.LatLng(28.3671017,76.9223428),
			// DROP , BOUNCE
			animation:  google.maps.Animation.BOUNCE,
			map: map_map_5b05af6a6b94d,
			icon: ''
		});
		google.maps.event.addListener(marker_map_5b05af6a6b94d2, 'click', toggleBounce);var infowindow2 = new google.maps.InfoWindow();
		infowindow2.setContent('<div class="map_info_text" style=\'color:#000;\'>Plot no. 16, Sec-5, IMT Manesar</div>');
		google.maps.event.addListener(marker_map_5b05af6a6b94d2, 'click', function() {
			infowindow2.open(map_map_5b05af6a6b94d,marker_map_5b05af6a6b94d2);
		});
	}
	catch(e){};
	jQuery(document).ready(function($){
		google.maps.event.trigger(map_map_5b05af6a6b94d, 'resize');
		$(window).resize(function(){
			google.maps.event.trigger(map_map_5b05af6a6b94d, 'resize');
			if(map_map_5b05af6a6b94d!=null)
				map_map_5b05af6a6b94d.setCenter(coordinate_map_5b05af6a6b94d);
		});
		$('.ui-tabs').bind('tabsactivate', function(event, ui) {
		if($(this).find('.ultimate-map-wrapper').length > 0)
			{
				setTimeout(function(){
					$(window).trigger('resize');
				},200);
			}
		});
		$('.ui-accordion').bind('accordionactivate', function(event, ui) {
		if($(this).find('.ultimate-map-wrapper').length > 0)
			{
				setTimeout(function(){
					$(window).trigger('resize');
				},200);
			}
		});
		$(window).load(function(){
			setTimeout(function(){
				$(window).trigger('resize');
			},200);
		});
		$('.ult_exp_section').select(function(){
			if($(map_map_5b05af6a6b94d).parents('.ult_exp_section'))
			{
				setTimeout(function(){
					$(window).trigger('resize');
				},200);
			}
		});
		$(document).on('onUVCModalPopupOpen', function(){
			if($(map_map_5b05af6a6b94d).parents('.ult_modal-content'))
			{
				setTimeout(function(){
					$(window).trigger('resize');
				},200);
			}
		});
		$(document).on('click','.ult_tab_li',function(){
			$(window).trigger('resize');
			setTimeout(function(){
				$(window).trigger('resize');
			},200);
		});
	});
	function toggleBounce() {
	if (marker_map_5b05af6a6b94d.getAnimation() != null) {
		marker_map_5b05af6a6b94d.setAnimation(null);
	} else {
		marker_map_5b05af6a6b94d.setAnimation(google.maps.Animation.BOUNCE);
	}
	}
})(jQuery);
}
});