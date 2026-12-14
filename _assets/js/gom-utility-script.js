(function() {
	/* / / HELPER CLASSES / / */
	/* / / / / / / / / / / / / */
	// DEBOUNCE
	const debounce = function(func, delay){
		let timer;
		return function () {     //anonymous function
		const context = this; 
		const args = arguments;
		clearTimeout(timer); 
		timer = setTimeout(()=> {
			  func.apply(context, args)
			},delay);
		}
	}
	// THROTTLE
	const throttle = (func, limit) => {
		let lastFunc;
		let lastRan;
		return function() {
			const context = this;
			const args = arguments;
			if (!lastRan) {
			  func.apply(context, args)
			  lastRan = Date.now();
			} else {
			  clearTimeout(lastFunc);
			  lastFunc = setTimeout(function() {
			      if ((Date.now() - lastRan) >= limit) {
			        func.apply(context, args);
			        lastRan = Date.now();
			      }
			   }, limit - (Date.now() - lastRan));
			}
		}
	}
	/*
	// DEBOUNCE IN ACTION
	debounceBtn.addEventListener('click', debounce(function() {
		console.info('Hey! It is', new Date().toUTCString());
	}, 3000));
	// THROTTLE IN ACTION
	window.addEventListener('scroll', throttle(function() {
		console.log('Hey! Throttling: ' + new Date().toUTCString());
	}, 500));
	*/
	const wrapper = document.getElementById('wrapper-id');
	let forcePause,
		videos = document.querySelectorAll(".inline-video"),
		_bgVideo = document.getElementById('bgvidID'),
		_sT, _scrollDir, _lastScrollTop,
	    iOis_supp = false,
	    offsetY, 
	    _scrollT, _opacity, _scale, _translate, _fraction = 1,
	    observedItem = document.querySelectorAll(".scroll-trigger"),
	    _menuBTN = document.getElementById("menuBtnID"),
	    _headerIMG = document.getElementById("header_img_ID"),
	    viewportHeader = document.querySelector(".viewport-header"),
		_winH = window.innerHeight,
		$scrollDir = "down",
		lastScrollTop,
		_screenW;
	    // _len,
	    // _dir,
	    // _scroll_ID,
	    // idArray = new Array(),
	    // classArray = document.querySelectorAll(".section-content"),
	    // _logoBTN = document.querySelectorAll(".logoicon"),
	    // topY;
		
	
	//*/ / / / / / / / / / /
	// IOS and Android detection => ASUME MOBILE=TOUCH DEVICES
	let _isSafari = !!navigator.userAgent.match(/Version\/[\d\.]+.*Safari/);
	let _isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
	let ua = navigator.userAgent.toLowerCase();
	let _isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");

	// for (var a = 0; a < videos.length; ++a) {
	// 	videos[a].addEventListener("click", function (event) {
	// 		toggleVideoPlayback(event.target, false);
	// 		event.target.classList.toggle('playing');
	// 	});
	// }

	window.addEventListener('load', docLoaded);
	
	window.addEventListener('scroll', throttle(function() {
		toggleMenu(false);
	}, 400));

	function toggleMenu(slideUp) {
		_menuBTN.checked = slideUp;
	}

	function initHeaderImg() {
		if(!_headerIMG) return;
		setTimeout(
			function open(event) {
				_headerIMG.classList.add('initialized');
			}, 3000 )
	}

	function docLoaded() {
		window.removeEventListener('load', docLoaded);	
		if(wrapper.classList.contains('loading') ) {
			wrapper.classList.remove('loading');
			wrapper.classList.add('loaded');
		}
		addWindowListeners();
		loadVideoSrc();
		setUpLogoStrip();

		if (!!window.IntersectionObserver) {
	      setUpIObserver();
	      iOis_supp = true;
	      document.body.classList.add("io-supported");
	    }
	}

	function setUpIObserver() {
	    let observer = new IntersectionObserver(

	      function (entries, observer) {
	        entries.forEach(function (entry) {
				if (entry.intersectionRatio > 0) {
				// if (entry.intersectionRatio > 0.1) {
					// if (entry.intersectionRatio > 0.2) {
					animInViewPort(entry.target, true);
					entry.target.classList.add("inView");
					// markMenuItemOnScroll(entry.target.id);
				} else {
					animInViewPort(entry.target, false);
					// entry.target.classList.remove("inView");
				}
	        });
	      },
	      {
	      	rootMargin: "-50% 0px -15% 0px",
	        // rootMargin: "0px 0px -100px 0px",
	        // rootMargin: "0px 0px 0px 0px",
	        // rootMargin: "-10% 0px -10% 0px",
	        // rootMargin: "-50% 0px +10% 0px",
	        // rootMargin: "100px 0px 0px 0px",
	        // threshold: 0
	        threshold: [0, 0.25, 0.5, 0.75, 1]
	      }
	    );
	    observedItem.forEach(function (obs) {
	      observer.observe(obs);
	    });
	}

	function roundTo(n, digits) {
		if (digits === undefined) {
		digits = 0;
		}

		var multiplicator = Math.pow(10, digits);
		n = parseFloat((n * multiplicator).toFixed(11));
		var test =(Math.round(n) / multiplicator);
		return +(test.toFixed(digits));
	}

	function replaceSingleLetterSpaces(selector) {
	  // Get all elements matching the selector
	  const elements = document.querySelectorAll(selector);
	  
	  elements.forEach(element => {
	    // Get the inner HTML of the element
	    let html = element.innerHTML;
	    
	    // Use regex to find single-letter words with spaces before and after
	    // \b ensures word boundaries, \s matches any whitespace
	    // ([a-zA-Z]) captures a single letter
	    // \s+ matches one or more spaces after the letter
	    html = html.replace(/\b\s+([a-zA-Z])\s+/g, ' $1&nbsp;');
	    
	    // Update the element's inner HTML
	    element.innerHTML = html;
	  });
	}

	replaceSingleLetterSpaces('.perfume-caption--col p');


	function addWindowListeners() {
		window.addEventListener('scroll', 
			throttle(function () {
				
				// body.classList.remove("firsttime-load");

				_scrollT = document.scrollingElement.scrollTop;

				$scrollDir = _scrollT > lastScrollTop ? "down" : "up";
				
				if($scrollDir=="up") _scrollDist = lastScrollTop - _scrollT;
				lastScrollTop = _scrollT;

				if((_scrollT > (_winH * 1.15) && $scrollDir=="down")) {
					if(_bgVideo) {
						if(_bgVideo.playing) {
							_bgVideo.pause();
// console.log("pausing video");
						}
					}
				} else if((_scrollT < (_winH * 1.15) && $scrollDir=="up")) {
					if(_bgVideo) {
						if(!_bgVideo.playing) _bgVideo.play();
					}
				}
			}, 500)
		);

		window.addEventListener('resize', 
			debounce(function () {
				_screenW = window.innerWidth;
				_winH = window.innerHeight;
			}, 200)
		);
	}

	function animInViewPort(parentDiv, playParam) {
		
		// if(!parentDiv) return;

		_parent = parentDiv;

		// if(playParam && _parent.classList.contains('inView')) return;
		
		// if(!playParam && !_parent.classList.contains('inView')) return;

		_animType = _parent.dataset.anim;

		if(_animType === 'video') {

			videoARR = _parent.querySelectorAll('.inline-video');

			videoARR.forEach((videoItem)=> {
				// toggleVideoPlayback(videoItem, playParam);
				if(playParam) {
	// console.log("playing video: " + videoItem);
					videoItem.play();
				} else {
	// console.log("pausing video: " + videoItem);
					videoItem.pause();
				}
			})
		}
	}

	function loadVideoSrc() {
		if(!videos) return;
// console.log("video loading");
		videos.forEach((videoItem)=> {
			if(videoItem.dataset.videosrc_portrait) {
				addSourceToVideo(videoItem, videoItem.dataset.videosrc_portrait + '.mp4', 'video/mp4', true);
				addSourceToVideo(videoItem, videoItem.dataset.videosrc_portrait + '.webm', 'video/webm', true);
			}
			addSourceToVideo(videoItem, videoItem.dataset.videosrc + '.mp4', 'video/mp4', false);
			addSourceToVideo(videoItem, videoItem.dataset.videosrc + '.webm', 'video/webm', false);
		});
	}

	function addSourceToVideo(element, src, type, portrait) {
		var source = document.createElement('source');
		// LANDSCAPE & PORTRAIT
		source.src = src;
		source.type = type;
		// PORTRAIT ONLY
		if(portrait) {
			source.media = '(max-aspect-ratio: 1 / 1)';
		}
		element.appendChild(source);
	}

	Object.defineProperty(HTMLMediaElement.prototype, "playing", {
		get: function get() {
			return !!(
				this.currentTime > 0 &&
				!this.paused &&
				!this.ended &&
				this.readyState > 2
			);
		}
	});

	function setUpLogoStrip() {
		// if(!document.querySelectorAll('.newsrun--item')) return;
		const boxes = gsap.utils.toArray(".press-grid--item");
		if (!boxes.length) return;
		// Flex gap isn't included after the last item; measure it so the loop seam keeps the same spacing.
		const gap = boxes.length > 1
			? boxes[1].offsetLeft - boxes[0].offsetLeft - boxes[0].offsetWidth
			: parseFloat(getComputedStyle(boxes[0].parentElement).columnGap) || 0;
		const loop = horizontalLoop(boxes, {paused: false, repeat: -1, speed: .75, paddingRight: gap});
	}
	/*
	This helper function makes a group of elements animate along the x-axis in a seamless, responsive loop.

	Features:
	 - Uses xPercent so that even if the widths change (like if the window gets resized), it should still work in most cases.
	 - When each item animates to the left or right enough, it will loop back to the other side
	 - Optionally pass in a config object with values like "speed" (default: 1, which travels at roughly 100 pixels per second), paused (boolean),  repeat, reversed, and paddingRight.
	 - The returned timeline will have the following methods added to it:
	   - next() - animates to the next element using a timeline.tweenTo() which it returns. You can pass in a vars object to control duration, easing, etc.
	   - previous() - animates to the previous element using a timeline.tweenTo() which it returns. You can pass in a vars object to control duration, easing, etc.
	   - toIndex() - pass in a zero-based index value of the element that it should animate to, and optionally pass in a vars object to control duration, easing, etc. Always goes in the shortest direction
	   - current() - returns the current index (if an animation is in-progress, it reflects the final index)
	   - times - an Array of the times on the timeline where each element hits the "starting" spot. There's also a label added accordingly, so "label1" is when the 2nd element reaches the start.
	*/

	function horizontalLoop(items, config) {
		items = gsap.utils.toArray(items);
		if(!items[0]) return;
		config = config || {};
		let tl = gsap.timeline({repeat: config.repeat, paused: config.paused, defaults: {ease: "none"}, onReverseComplete: () => tl.totalTime(tl.rawTime() + tl.duration() * 100)}),
			length = items.length,
			startX = items[0].offsetLeft,
			times = [],
			widths = [],
			xPercents = [],
			curIndex = 0,
			pixelsPerSecond = (config.speed || 1) * 100,
			snap = config.snap === false ? v => v : gsap.utils.snap(config.snap || 1), // some browsers shift by a pixel to accommodate flex layouts, so for example if width is 20% the first element's width might be 242px, and the next 243px, alternating back and forth. So we snap to 5 percentage points to make things look more natural
			totalWidth, curX, distanceToStart, distanceToLoop, item, i;
		gsap.set(items, { // convert "x" to "xPercent" to make things responsive, and populate the widths/xPercents Arrays to make lookups faster.
			xPercent: (i, el) => {
				let w = widths[i] = parseFloat(gsap.getProperty(el, "width", "px"));
				xPercents[i] = snap(parseFloat(gsap.getProperty(el, "x", "px")) / w * 100 + gsap.getProperty(el, "xPercent"));
				return xPercents[i];
			}
		});
		gsap.set(items, {x: 0});
		totalWidth = items[length-1].offsetLeft + xPercents[length-1] / 100 * widths[length-1] - startX + items[length-1].offsetWidth * gsap.getProperty(items[length-1], "scaleX") + (parseFloat(config.paddingRight) || 0);
		for (i = 0; i < length; i++) {
			item = items[i];
			curX = xPercents[i] / 100 * widths[i];
			distanceToStart = item.offsetLeft + curX - startX;
			distanceToLoop = distanceToStart + widths[i] * gsap.getProperty(item, "scaleX");
			tl.to(item, {xPercent: snap((curX - distanceToLoop) / widths[i] * 100), duration: distanceToLoop / pixelsPerSecond}, 0)
			  .fromTo(item, {xPercent: snap((curX - distanceToLoop + totalWidth) / widths[i] * 100)}, {xPercent: xPercents[i], duration: (curX - distanceToLoop + totalWidth - curX) / pixelsPerSecond, immediateRender: false}, distanceToLoop / pixelsPerSecond)
			  .add("label" + i, distanceToStart / pixelsPerSecond);
			times[i] = distanceToStart / pixelsPerSecond;
		}
		function toIndex(index, vars) {
			vars = vars || {};
			(Math.abs(index - curIndex) > length / 2) && (index += index > curIndex ? -length : length); // always go in the shortest direction
			let newIndex = gsap.utils.wrap(0, length, index),
				time = times[newIndex];
			if (time > tl.time() !== index > curIndex) { // if we're wrapping the timeline's playhead, make the proper adjustments
				vars.modifiers = {time: gsap.utils.wrap(0, tl.duration())};
				time += tl.duration() * (index > curIndex ? 1 : -1);
			}
			curIndex = newIndex;
			vars.overwrite = true;
			return tl.tweenTo(time, vars);
		}
		tl.next = vars => toIndex(curIndex+1, vars);
		tl.previous = vars => toIndex(curIndex-1, vars);
		tl.current = () => curIndex;
		tl.toIndex = (index, vars) => toIndex(index, vars);
		tl.times = times;
	  tl.progress(1, true).progress(0, true); // pre-render for performance
	  if (config.reversed) {
	    tl.vars.onReverseComplete();
	    tl.reverse();
	  }
		return tl;
	}
	


})();