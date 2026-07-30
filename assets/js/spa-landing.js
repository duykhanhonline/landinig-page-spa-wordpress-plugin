( function () {
	var AUTO_ROTATE_MS = 6000;

	document.querySelectorAll( '[data-spa-testimonials-swiper]' ).forEach( function ( el ) {
		if ( typeof Swiper === 'undefined' ) {
			return;
		}

		var prevBtn = document.querySelector( '[data-spa-testimonials-prev]' );
		var nextBtn = document.querySelector( '[data-spa-testimonials-next]' );
		var autorotate = '1' === el.getAttribute( 'data-spa-autorotate' );

		var swiper = new Swiper( el, {
			loop: true,
			speed: 600,
			autoplay: autorotate ? {
				delay: AUTO_ROTATE_MS,
				disableOnInteraction: false,
			} : false,
			pagination: {
				el: el.querySelector( '.swiper-pagination' ),
				clickable: true,
			},
		} );

		if ( prevBtn ) {
			prevBtn.addEventListener( 'click', function () {
				swiper.slidePrev();
			} );
		}

		if ( nextBtn ) {
			nextBtn.addEventListener( 'click', function () {
				swiper.slideNext();
			} );
		}
	} );

	var videoModal = document.querySelector( '[data-spa-video-modal]' );
	var videoEmbed = videoModal ? videoModal.querySelector( '[data-spa-video-embed]' ) : null;

	function openVideoModal( vimeoId ) {
		if ( ! videoModal || ! videoEmbed || ! vimeoId ) {
			return;
		}
		var iframe = document.createElement( 'iframe' );
		iframe.src = 'https://player.vimeo.com/video/' + encodeURIComponent( vimeoId ) + '?autoplay=1';
		iframe.allow = 'autoplay; fullscreen; picture-in-picture';
		iframe.allowFullscreen = true;
		videoEmbed.innerHTML = '';
		videoEmbed.appendChild( iframe );
		videoModal.hidden = false;
	}

	function closeVideoModal() {
		if ( ! videoModal || ! videoEmbed ) {
			return;
		}
		videoModal.hidden = true;
		videoEmbed.innerHTML = '';
	}

	document.querySelectorAll( '[data-spa-video-trigger]' ).forEach( function ( trigger ) {
		trigger.addEventListener( 'click', function () {
			openVideoModal( trigger.getAttribute( 'data-spa-video-id' ) );
		} );
	} );

	if ( videoModal ) {
		videoModal.querySelectorAll( '[data-spa-video-close]' ).forEach( function ( closeEl ) {
			closeEl.addEventListener( 'click', closeVideoModal );
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && ! videoModal.hidden ) {
				closeVideoModal();
			}
		} );
	}

	var newsletterForm = document.querySelector( '[data-spa-newsletter-form]' );
	if ( newsletterForm ) {
		newsletterForm.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var message = document.querySelector( '[data-spa-newsletter-message]' );
			newsletterForm.reset();
			newsletterForm.hidden = true;
			if ( message ) {
				message.hidden = false;
			}
		} );
	}
} )();
