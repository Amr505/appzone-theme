var $=jQuery, $document = jQuery(document);
$('.asform input').on('focus focusout', function(){
	var el = $(this).parent().find('.actions');
	if($(this).val())
	{
		el.addClass('focus');
	}else{
		el.toggleClass('focus');
	}
});

//isMobile
var isMobile={Android:function(){return navigator.userAgent.match(/(?=.*\bAndroid\b)(?=.*\bMobile\b)/i)},BlackBerry:function(){return navigator.userAgent.match(/BlackBerry/i)},iOS:function(){return navigator.userAgent.match(/iPhone|iPod/i)},Opera:function(){return navigator.userAgent.match(/Opera Mini/i)},Windows:function(){return navigator.userAgent.match(/IEMobile/i)},any:function(){return isMobile.Android()||isMobile.BlackBerry()||isMobile.iOS()||isMobile.Opera()||isMobile.Windows()}};


/*Rating system*/
var $document = jQuery(document);
$document.ready(function() {
    "use strict";
	var submitted = false;
    $document.on("mousemove", ".user-rate-active", function(t) {
        var e = jQuery(this);
        if (e.hasClass("rated-done")) return !1;
        t.offsetX || (t.offsetX = t.clientX - jQuery(t.target).offset().left);
        var a = t.offsetX + 10;
        if(a <= 20){
            a = 20;
        }
        else if(a <= 40){
            a = 40;
        }
        else if(a <= 60){
            a = 60;
        }
        else if(a <= 80){
            a = 80;
        }
        else if(a <= 100 || a > 100){
            a = 100;
        }
        e.find(".icon-medium-rate span").css("width", a + "%");
        var n = Math.floor(a / 10 * 5) / 10;
        n > 5 && (n = 5)
    }), $document.on("click", ".user-rate-active", function() {
        var t = jQuery(this);
    	if(submitted === true || t.hasClass("rated-done")) return false;
        var p = t.attr("data-id");
        var n = t.find(".icon-medium-rate span").width() + 10;
        t.find(".icon-medium-rate").hide(), 
        t.append('<span class="load icon-spin2"></span>'), 
        n >= 95 && (n = 100);
        var r = 5 * n / 100;
        return jQuery.post(rating.ajaxurl, {
            action: "soft_rating",
            post: p,
            value: r
        }, function(e) {
            jQuery(".box-rating").replaceWith(e), t.find(".icon-medium-rate").fadeIn();
            submitted = true;
            $(".review-final .load").remove()
        }, "html"), !1
    }), $document.on("mouseleave", ".user-rate-active", function() {
        var t = jQuery(this);
        if (t.hasClass("rated-done")) return !1;
        var e = t.attr("data-percent");
        t.find(".icon-medium-rate span").css("width", e + "%")
    })
});
$('.tab a').click(function(e){
	e.preventDefault();
	if($(this).parent().hasClass('active')) return;
	var content = $(this).attr('href');
	$('.tab').removeClass('active');
	$(this).parent().addClass('active');
	$('.tabs-wrap').removeClass('active').slideUp();
	$(content).addClass('active').slideDown();
});
$('.toggle-title').click(function(e){
	$(this).remove();
	$('.toggle').toggleClass('toggle-closed');
	$('.toggle').toggleClass('toggle-opened');
})

function trans(key, replace){
    if(typeof soft_trans !== 'undefined' && soft_trans.hasOwnProperty(key)){
        var line = soft_trans[key];
        if (typeof replace === 'object' && replace !== null) {
            var replaceKey = '';
            var i = 0;
            for(var key in replace){
                if(i == 0){
                    replaceKey = key;
                    i++;
                }
            }
            line = line.replace(':'+replaceKey, replace[key]);
        }
        return line;
    }
    return key;
}
/*Download counter*/
var timer = typeof download_timer !== 'undefined' ? download_timer : 5;
var isTimer = typeof enable_timer !== 'undefined' ? enable_timer : true;
var target = typeof download_target !== 'undefined' ? download_target : 'redirect-link';
var circle = document.querySelector('#circle');
var statusID = document.getElementById('status');
if(isTimer && circle && (typeof started == 'undefined')){
    // Get the device pixel ratio, falling back to 1.
    var dpr = window.devicePixelRatio || 1;
    // Get the size of the canvas in CSS pixels.
    var rect = circle.getBoundingClientRect();
    // Give the canvas pixel dimensions of their CSS
    // size * the device pixel ratio.
    circle.width = rect.width * dpr;
    circle.height = rect.height * dpr;
    var counter = circle.getContext('2d');
    // Scale all drawing operations by the dpr, so you
    // don't have to worry about the difference.
    counter.scale(dpr, dpr);
    var no = 0; // Starting Point
    var pointToFill = 4.72;  //Point from where you want to fill the circle
    var cw = counter.canvas.width;  //Return canvas width
    var ch = counter.canvas.height; //Return canvas height
    var diff;   // find the different between current value (no) and trageted value (100)
    var counterID = document.getElementById('counter');
    var downpage = document.getElementsByClassName('down-page')[0];
    function fillCounter(){
        diff = ((no/100) * Math.PI*2*10);
        counter.clearRect(0,0,cw,ch);
        counter.lineWidth = 6;
        counter.strokeStyle = '#1873ff'; 
        counter.beginPath();
        counter.arc(40,40,37,pointToFill,diff/10+pointToFill);
        counter.stroke(); 
        if(no >= 100)
        {
            counterID.className = 'loaded';
            clearTimeout(fill); 
            if (typeof download_link != "undefined") {
                if(target === 'redirect-link'){
                    statusID.innerHTML = trans('download-started');
                    window.location.href = download_link;
                }else{
                    var target = typeof link_target != "undefined" && link_target == true ? ' target="_blank" ': '';
                    var link = '<a href="'+download_link+'"' + target + 'rel="nofollow noopener noreferrer">'+trans('click-here')+'</a>';
                    statusID.innerHTML = trans('file-is-ready', {link:link});
                }
                downpage.classList.add('is-ready');
            }
        }
        no++;
    }
    var fill = setInterval(fillCounter,10 * timer);
}
else if(!isTimer && target === 'redirect-link'){
    statusID.innerHTML = trans('download-started');
    window.location.href = download_link;
}
/*Showing links in download page*/
$(".more-links").on('click', function(e){
	$("#more-links").addClass('show').slideDown();
	$(".app-down").addClass('hide').slideUp();
	$(this).slideUp();
	$(this).parent().addClass('hide');
});
/* Search bar*/
$(".search-button, .e-search-button").on('click', function(e){
    e.preventDefault();
    $("#search").addClass('is-open');
    $('body').css('overflow', 'hidden');
    $('.search-input').focus();
});
$(".close-button").on('click', function(e){
    $("#search").removeClass('is-open');
    var over = 'visible';
    if($(".mobile").hasClass("menu-opened") || $("#search").hasClass("is-open")){
        over = 'hidden';
    }
    $('body').css('overflow', over);
});

var defIcon = soft.search.icon.default;
var focIcon = soft.search.icon.focus;

$(".search-input").on('focus', function(e){
    if(defIcon != focIcon){
       $("#submitsearch").removeClass('icon-'+defIcon)
       $("#submitsearch").addClass('icon-'+focIcon)
    }
    $(this).parent().addClass('searching')
})
$(".search-input").on('blur', function(e){
    if(defIcon != focIcon){
       $("#submitsearch").removeClass('icon-'+focIcon)
       $("#submitsearch").addClass('icon-'+defIcon)
    }
    $(this).parent().removeClass('searching')
})
$(".search-input").on('input', function(e){
    if(isMobile.any() && !soft.search.mobile){
        return
    }
    if(!isMobile.any() && !soft.search.desktop){
        return
    }
    var q = $(this).val();
    if(q !== '' && q.length > 2){
        
        setTimeout(function() {
            return $.post({
                type:'post',
                url: soft.ajaxurl,
                data:{
                    action: 'soft_ajax_search',
                    query: q
                },
                beforeSend: function(){
                    $('.searchform').addClass('fetching');
                    $('#load-results').addClass('load');
                },
                success: function(res){
                    $('.searchform').removeClass('fetching');
                    $('#load-results').removeClass('load');
                    if(res.includes('category-page')){
                        $('#search-results').removeClass('no-result');
                        $('#search-results').addClass('has-result');
                    }
                    else{
                        $('#search-results').addClass('no-result');
                        $('#search-results').removeClass('has-result');
                    }
                    $('#search-results').html(res);
                }
            });
        }, 1500);
    }
});
$(".gn-icon").on('click', function(e){
    $(".mobile").toggleClass("menu-opened");
    var over = 'visible';
    if($(".mobile").hasClass("menu-opened")){
        over = 'hidden';
    }
   $("body").css('overflow', over);
   $(".opener").toggleClass("opened");
});
/*Slide Down*/
$('.icon-down').on('click', function(e){
    if($(this).hasClass('opened')){
        $(this).removeClass('opened');
        $(this).next().removeClass('active');
    }else{
        $(this).addClass('opened');
        $(this).next().addClass('active');
    }
});
/**
 * Minified by jsDelivr using UglifyJS v3.4.4.
 * Original file: /npm/intersection-observer@0.5.1/intersection-observer.js
 * 
 * Do NOT use SRI with dynamically generated files! More information: https://www.jsdelivr.com/using-sri-with-dynamic-files
 */
!function(d,_){"use strict";if("IntersectionObserver"in d&&"IntersectionObserverEntry"in d&&"intersectionRatio"in d.IntersectionObserverEntry.prototype)"isIntersecting"in d.IntersectionObserverEntry.prototype||Object.defineProperty(d.IntersectionObserverEntry.prototype,"isIntersecting",{get:function(){return 0<this.intersectionRatio}});else{var e=[];t.prototype.THROTTLE_TIMEOUT=100,t.prototype.POLL_INTERVAL=null,t.prototype.USE_MUTATION_OBSERVER=!0,t.prototype.observe=function(e){if(!this._observationTargets.some(function(t){return t.element==e})){if(!e||1!=e.nodeType)throw new Error("target must be an Element");this._registerInstance(),this._observationTargets.push({element:e,entry:null}),this._monitorIntersections(),this._checkForIntersections()}},t.prototype.unobserve=function(e){this._observationTargets=this._observationTargets.filter(function(t){return t.element!=e}),this._observationTargets.length||(this._unmonitorIntersections(),this._unregisterInstance())},t.prototype.disconnect=function(){this._observationTargets=[],this._unmonitorIntersections(),this._unregisterInstance()},t.prototype.takeRecords=function(){var t=this._queuedEntries.slice();return this._queuedEntries=[],t},t.prototype._initThresholds=function(t){var e=t||[0];return Array.isArray(e)||(e=[e]),e.sort().filter(function(t,e,n){if("number"!=typeof t||isNaN(t)||t<0||1<t)throw new Error("threshold must be a number between 0 and 1 inclusively");return t!==n[e-1]})},t.prototype._parseRootMargin=function(t){var e=(t||"0px").split(/\s+/).map(function(t){var e=/^(-?\d*\.?\d+)(px|%)$/.exec(t);if(!e)throw new Error("rootMargin must be specified in pixels or percent");return{value:parseFloat(e[1]),unit:e[2]}});return e[1]=e[1]||e[0],e[2]=e[2]||e[0],e[3]=e[3]||e[1],e},t.prototype._monitorIntersections=function(){this._monitoringIntersections||(this._monitoringIntersections=!0,this.POLL_INTERVAL?this._monitoringInterval=setInterval(this._checkForIntersections,this.POLL_INTERVAL):(n(d,"resize",this._checkForIntersections,!0),n(_,"scroll",this._checkForIntersections,!0),this.USE_MUTATION_OBSERVER&&"MutationObserver"in d&&(this._domObserver=new MutationObserver(this._checkForIntersections),this._domObserver.observe(_,{attributes:!0,childList:!0,characterData:!0,subtree:!0}))))},t.prototype._unmonitorIntersections=function(){this._monitoringIntersections&&(this._monitoringIntersections=!1,clearInterval(this._monitoringInterval),this._monitoringInterval=null,o(d,"resize",this._checkForIntersections,!0),o(_,"scroll",this._checkForIntersections,!0),this._domObserver&&(this._domObserver.disconnect(),this._domObserver=null))},t.prototype._checkForIntersections=function(){var h=this._rootIsInDom(),c=h?this._getRootRect():{top:0,bottom:0,left:0,right:0,width:0,height:0};this._observationTargets.forEach(function(t){var e=t.element,n=m(e),o=this._rootContainsTarget(e),i=t.entry,r=h&&o&&this._computeTargetAndRootIntersection(e,c),s=t.entry=new a({time:d.performance&&performance.now&&performance.now(),target:e,boundingClientRect:n,rootBounds:c,intersectionRect:r});i?h&&o?this._hasCrossedThreshold(i,s)&&this._queuedEntries.push(s):i&&i.isIntersecting&&this._queuedEntries.push(s):this._queuedEntries.push(s)},this),this._queuedEntries.length&&this._callback(this.takeRecords(),this)},t.prototype._computeTargetAndRootIntersection=function(t,e){if("none"!=d.getComputedStyle(t).display){for(var n,o,i,r,s,h,c,a,u=m(t),l=v(t),p=!1;!p;){var f=null,g=1==l.nodeType?d.getComputedStyle(l):{};if("none"==g.display)return;if(l==this.root||l==_?(p=!0,f=e):l!=_.body&&l!=_.documentElement&&"visible"!=g.overflow&&(f=m(l)),f&&(n=f,o=u,void 0,i=Math.max(n.top,o.top),r=Math.min(n.bottom,o.bottom),s=Math.max(n.left,o.left),h=Math.min(n.right,o.right),a=r-i,!(u=0<=(c=h-s)&&0<=a&&{top:i,bottom:r,left:s,right:h,width:c,height:a})))break;l=v(l)}return u}},t.prototype._getRootRect=function(){var t;if(this.root)t=m(this.root);else{var e=_.documentElement,n=_.body;t={top:0,left:0,right:e.clientWidth||n.clientWidth,width:e.clientWidth||n.clientWidth,bottom:e.clientHeight||n.clientHeight,height:e.clientHeight||n.clientHeight}}return this._expandRectByRootMargin(t)},t.prototype._expandRectByRootMargin=function(n){var t=this._rootMarginValues.map(function(t,e){return"px"==t.unit?t.value:t.value*(e%2?n.width:n.height)/100}),e={top:n.top-t[0],right:n.right+t[1],bottom:n.bottom+t[2],left:n.left-t[3]};return e.width=e.right-e.left,e.height=e.bottom-e.top,e},t.prototype._hasCrossedThreshold=function(t,e){var n=t&&t.isIntersecting?t.intersectionRatio||0:-1,o=e.isIntersecting?e.intersectionRatio||0:-1;if(n!==o)for(var i=0;i<this.thresholds.length;i++){var r=this.thresholds[i];if(r==n||r==o||r<n!=r<o)return!0}},t.prototype._rootIsInDom=function(){return!this.root||i(_,this.root)},t.prototype._rootContainsTarget=function(t){return i(this.root||_,t)},t.prototype._registerInstance=function(){e.indexOf(this)<0&&e.push(this)},t.prototype._unregisterInstance=function(){var t=e.indexOf(this);-1!=t&&e.splice(t,1)},d.IntersectionObserver=t,d.IntersectionObserverEntry=a}function a(t){this.time=t.time,this.target=t.target,this.rootBounds=t.rootBounds,this.boundingClientRect=t.boundingClientRect,this.intersectionRect=t.intersectionRect||{top:0,bottom:0,left:0,right:0,width:0,height:0},this.isIntersecting=!!t.intersectionRect;var e=this.boundingClientRect,n=e.width*e.height,o=this.intersectionRect,i=o.width*o.height;this.intersectionRatio=n?Number((i/n).toFixed(4)):this.isIntersecting?1:0}function t(t,e){var n,o,i,r=e||{};if("function"!=typeof t)throw new Error("callback must be a function");if(r.root&&1!=r.root.nodeType)throw new Error("root must be an Element");this._checkForIntersections=(n=this._checkForIntersections.bind(this),o=this.THROTTLE_TIMEOUT,i=null,function(){i||(i=setTimeout(function(){n(),i=null},o))}),this._callback=t,this._observationTargets=[],this._queuedEntries=[],this._rootMarginValues=this._parseRootMargin(r.rootMargin),this.thresholds=this._initThresholds(r.threshold),this.root=r.root||null,this.rootMargin=this._rootMarginValues.map(function(t){return t.value+t.unit}).join(" ")}function n(t,e,n,o){"function"==typeof t.addEventListener?t.addEventListener(e,n,o||!1):"function"==typeof t.attachEvent&&t.attachEvent("on"+e,n)}function o(t,e,n,o){"function"==typeof t.removeEventListener?t.removeEventListener(e,n,o||!1):"function"==typeof t.detatchEvent&&t.detatchEvent("on"+e,n)}function m(t){var e;try{e=t.getBoundingClientRect()}catch(t){}return e?(e.width&&e.height||(e={top:e.top,right:e.right,bottom:e.bottom,left:e.left,width:e.right-e.left,height:e.bottom-e.top}),e):{top:0,bottom:0,left:0,right:0,width:0,height:0}}function i(t,e){for(var n=e;n;){if(n==t)return!0;n=v(n)}return!1}function v(t){var e=t.parentNode;return e&&11==e.nodeType&&e.host?e.host:e}}(window,document);

/*Lazy load images*/
var d = document;
init_lazy();
 function init_lazy() {
    var options = {
        root: null,
        rootMargin: '0px',
        threshold: 0
    }
    var observer = new IntersectionObserver(loadImage, options);
    var imgDefer = d.getElementsByClassName('lazyload');
    for (var i=0; i<imgDefer.length; i++) {
        if(imgDefer[i].getAttribute('data-original')) {
            observer.observe(imgDefer[i]);
        } 
    }
    function loadImage(entries, observer){
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                var elem = entry.target;
                if(elem.getAttribute('data-original')) {
                    if(!elem.classList.contains('cover')){
                        elem.src = elem.getAttribute('data-original');
                    }else{
                        elem.style.backgroundImage = "url("+elem.getAttribute('data-original')+")";
                    }
                }
                observer.unobserve(elem);
            }
        });
    }
}
/*!
 * float-sidebar - Lightweight (2kb gzipped), zero-dependency vanilla javascript library for making float sidebars
 * @version v1.2.0
 * @link https://github.com/vursen/FloatSidebar.js
 * @author Sergey Vinogradov
 * @license The MIT License (MIT)
 */
!function(t,n){"object"==typeof exports&&"object"==typeof module?module.exports=n():"function"==typeof define&&define.amd?define([],n):"object"==typeof exports?exports.FloatSidebar=n():t.FloatSidebar=n()}(window,function(){return function(t){var n={};function e(i){if(n[i])return n[i].exports;var o=n[i]={i:i,l:!1,exports:{}};return t[i].call(o.exports,o,o.exports,e),o.l=!0,o.exports}return e.m=t,e.c=n,e.d=function(t,n,i){e.o(t,n)||Object.defineProperty(t,n,{configurable:!1,enumerable:!0,get:i})},e.r=function(t){Object.defineProperty(t,"__esModule",{value:!0})},e.n=function(t){var n=t&&t.__esModule?function(){return t.default}:function(){return t};return e.d(n,"a",n),n},e.o=function(t,n){return Object.prototype.hasOwnProperty.call(t,n)},e.p="",e(e.s=0)}([function(t,n,e){"use strict";e.r(n);var i,o="START";function r(t,n,e){return n in t?Object.defineProperty(t,n,{value:e,enumerable:!0,configurable:!0,writable:!0}):t[n]=e,t}var s,u=(r(i={},o,[{to:"FINISH",when:function(t){return[!0===t.isSideInnerFitsPath,t.viewportTop+t.sideInnerHeight>=t.finishPoint]}},{to:"BOTTOM_FIXED",when:function(t){return[!0===t.isSideInnerFitsPath,!1===t.isSideInnerFitsViewport,t.viewportBottom>=t.sideInnerBottom+t.bottomSpacing]}},{to:"TOP_FIXED",when:function(t){return[!0===t.isSideInnerFitsPath,!0===t.isSideInnerFitsViewport,t.viewportTop>=t.startPoint-t.topSpacing]}}]),r(i,"TOP_FIXED",[{to:o,when:function(t){return[!1===t.isSideInnerFitsPath]}},{to:o,when:function(t){return[t.viewportTop<=t.startPoint-t.topSpacing]}},{to:"FINISH",when:function(t){return[t.sideInnerBottom>=t.finishPoint]}},{to:"UNFIXED",when:function(t){return["down"===t.scrollDirection,!1===t.isSideInnerFitsViewport]}}]),r(i,"UNFIXED",[{to:o,when:function(t){return[!1===t.isSideInnerFitsPath]}},{to:"TOP_FIXED",when:function(t){return[t.viewportTop<=t.sideInnerTop-t.topSpacing]}},{to:"TOP_FIXED",when:function(t){return[!0===t.isSideInnerFitsViewport,t.viewportBottom>=t.sideInnerBottom+t.bottomSpacing]}},{to:"BOTTOM_FIXED",when:function(t){return[!1===t.isSideInnerFitsViewport,t.viewportBottom>=t.sideInnerBottom+t.bottomSpacing]}}]),r(i,"BOTTOM_FIXED",[{to:o,when:function(t){return[!1===t.isSideInnerFitsPath]}},{to:"UNFIXED",when:function(t){return["up"===t.scrollDirection]}},{to:"TOP_FIXED",when:function(t){return[!0===t.isSideInnerFitsViewport]}},{to:"FINISH",when:function(t){return[t.sideInnerBottom>=t.finishPoint]}}]),r(i,"FINISH",[{to:o,when:function(t){return[!1===t.isSideInnerFitsPath]}},{to:"BOTTOM_FIXED",when:function(t){return[t.sideInnerBottom+t.bottomSpacing<=t.finishPoint,t.viewportBottom<=t.finishPoint]}},{to:"TOP_FIXED",when:function(t){return[t.viewportTop<=t.sideInnerTop-t.topSpacing]}}]),i);function a(t,n,e){return n in t?Object.defineProperty(t,n,{value:e,enumerable:!0,configurable:!0,writable:!0}):t[n]=e,t}var p=(a(s={},o,function(t,n){var e=n.$sideInner;e.style.position="absolute",e.style.top="0",e.style.bottom="auto"}),a(s,"TOP_FIXED",function(t,n){var e=n.$sideInner;e.style.position="fixed",e.style.top=t.topSpacing+"px",e.style.bottom="auto"}),a(s,"UNFIXED",function(t,n){var e=n.$sideInner;e.style.position="absolute",e.style.top=t.sideInnerTop-t.startPoint+"px",e.style.bottom="auto"}),a(s,"BOTTOM_FIXED",function(t,n){var e=n.$sideInner;e.style.position="fixed",e.style.top="auto",e.style.bottom=t.bottomSpacing+"px"}),a(s,"FINISH",function(t,n){var e=n.$sideInner;e.style.position="absolute",e.style.top="auto",e.style.bottom="0"}),s);var c=function(t){var n=t.actions,e=t.transitions,i=t.initialState;return{findTransitionFor:function(){for(var t=arguments.length,n=Array(t),o=0;o<t;o++)n[o]=arguments[o];return e[i].find(function(t){return t.when.apply(void 0,n).every(function(t){return t})})},performTransition:function(t){var e=t.to;return function(){i=e,n[e].apply(n,arguments)}}}};var f=function(t){var n=void 0;return function(){n||(n=requestAnimationFrame(function(){n=null,t()}))}},d=function(t){var n=t.clientHeight||t.innerHeight,e=t.scrollTop||t.pageYOffset;return{top:e,bottom:e+n,height:n}},l=function(t,n){var e=t.getBoundingClientRect();return{top:e.top+n,bottom:e.bottom+n,height:e.height}};var h=function(t,n){var e=n.$viewport,i=n.$relative,o=n.$sideInner,r=n.$sideOuter,s=n.topSpacing,u=n.bottomSpacing,a={},p=function(){var t=d(e),n=l(o,t.top),p=l(r,t.top),c=l(i,t.top),f=function(t){return a.viewportTop<t?"down":a.viewportTop>t?"up":"notChanged"}(t.top),h=p.top,I=c.bottom,v=I-h,w=n.height+s+u<t.height,m=n.height<v,g=Math.max(n.height,v);return{startPoint:h,finishPoint:I,topSpacing:s,bottomSpacing:u,scrollDirection:f,isSideInnerFitsPath:m,isSideInnerFitsViewport:w,sideOuterHeight:g,viewportTop:t.top,viewportBottom:t.bottom,sideInnerTop:n.top,sideInnerBottom:n.bottom,sideInnerHeight:n.height}},c=f(function(){var n=p();t(a,n),a=n});return{start:function(){e.addEventListener("scroll",c),e.addEventListener("resize",c),c()},stop:function(){e.removeEventListener("scroll",c),e.removeEventListener("resize",c)},tick:c}};n.default=function(t){var n=t.viewport||window,e=t.sidebar,i=t.sidebarInner||e.firstElementChild,r=t.relative,s=t.topSpacing||0,a=t.bottomSpacing||0,f=c({actions:p,transitions:u,initialState:o}),d=h(function(t,n){var o=f.findTransitionFor(n);o&&f.performTransition(o)(n,{$sideInner:i,$sideOuter:e,$relative:r}),l(t,n)},{$viewport:n,$sideOuter:e,$sideInner:i,$relative:r,topSpacing:s,bottomSpacing:a}),l=function(t,n){Math.abs((t.sideOuterHeight||0)-n.sideOuterHeight)>=1&&(e.style.height=n.sideOuterHeight+"px")};return requestAnimationFrame(function(){e.style.willChange="height",i.style.width="inherit",i.style.transform="translateZ(0)",i.style.willChange="transform",d.start()}),{forceUpdate:function(){d.tick()},destroy:function(){d.stop()}}}}]).default});
//Sticky Sidebar
if( !isMobile.any()){
    var sidebar = document.querySelector('.sidebar');
    var content = document.querySelector('.sticky_content');
    if(sidebar && content){
        var floatSidebar = FloatSidebar({
          sidebar: sidebar,
          relative: content,
          topSpacing: 0,
          bottomSpacing: 0
        });
    } ;
}
/*Comments*/
var addComment={moveForm:function(a,b,c,d){var e,f,g,h,i=this,j=i.I(a),k=i.I(c),l=i.I("cancel-comment-reply-link"),m=i.I("comment_parent"),n=i.I("comment_post_ID"),o=k.getElementsByTagName("form")[0];if(j&&k&&l&&m&&o){i.respondId=c,d=d||!1,i.I("wp-temp-form-div")||(e=document.createElement("div"),e.id="wp-temp-form-div",e.style.display="none",k.parentNode.insertBefore(e,k)),j.parentNode.insertBefore(k,j.nextSibling),n&&d&&(n.value=d),m.value=b,l.style.display="",l.onclick=function(){var a=addComment,b=a.I("wp-temp-form-div"),c=a.I(a.respondId);if(b&&c)return a.I("comment_parent").value="0",b.parentNode.insertBefore(c,b),b.parentNode.removeChild(b),this.style.display="none",this.onclick=null,!1};try{for(var p=0;p<o.elements.length;p++)if(f=o.elements[p],h=!1,"getComputedStyle"in window?g=window.getComputedStyle(f):document.documentElement.currentStyle&&(g=f.currentStyle),(f.offsetWidth<=0&&f.offsetHeight<=0||"hidden"===g.visibility)&&(h=!0),"hidden"!==f.type&&!f.disabled&&!h){f.focus();break}}catch(q){}return!1}},I:function(a){return document.getElementById(a)}};
$('form input, form textarea').on('input', function(e){
    if($(this).val() !== ''){
        $(this).addClass('not-empty');
    }else{
        $(this).removeClass('not-empty');
    }
});

/**
 * Scroll to top
 */
$(window).scroll(function() {
    if ($(this).scrollTop() > 500) {
        $('.totop').addClass('active');
    } else {
        $('.totop').removeClass('active');
    }
});
$('.totop').on('click', function(){
    $('html, body').stop().animate({
        scrollTop: 0
    }, 500, 'linear');
    return false;
});

function sideScroll(element,direction,speed,distance,step){
    var scrollAmount = 0;
    var slideTimer = setInterval(function(){
        if(direction == 'left'){
            element.scrollLeft -= step;
        } else {
            element.scrollLeft += step;
        }
        scrollAmount += step;
        if(scrollAmount >= distance){
            window.clearInterval(slideTimer);
        }
    }, speed);
}

var srcs = [];
var current_index = 0;
var screenshots = $('.screenshots li img');
if(!srcs.length){
    screenshots.each(function(){
        if($(this).attr('data-original')){
            srcs.push($(this).attr('data-original'));
        }else{
            srcs.push($(this).attr('src'));
        }
    })
}
function handleClose(e){
    $('#screenshot-viewer').toggleClass('active');
}
function handleSwitch(){
    var left_switch = $('.switch-control.switch-left');
    var right_switch = $('.switch-control.switch-right');
    if(current_index + 1 >= srcs.length){
        left_switch.removeClass('active');
    }else{
        left_switch.addClass('active');
    }
    if(current_index == 0){
        right_switch.removeClass('active');
    }else{
        right_switch.addClass('active');
    }
}
$('.soft-slider').on('click', function(e){
    var target = $(e.target);
    if(target.hasClass('scroll-left') || target.hasClass('scroll-right')){
        var dir = target.hasClass('scroll-left') ? 'left' : 'right';
        let scrollable = $("#"+target.attr("data-target"));
        var scroll_distance = scrollable.width();
        if(scrollable.hasClass('scrollable')){
            sideScroll(scrollable.get(0), dir,10,scroll_distance,25);
        }
    }
    if(target.prop("tagName") === 'IMG' && target.parent().hasClass('screenshot')){
        e.preventDefault();
        var active_image = target.attr('src');
        current_index = srcs.indexOf(active_image);
        if(!$('#screenshot-viewer').length){
            var html;
            var modal_mask = document.createElement("div");
            modal_mask.id = 'screenshot-viewer';
            modal_mask.className = 'modal-mask';
            $("body").append(modal_mask);
            var modal_container = document.createElement("div");
            modal_container.className = 'modal-container';
            html = modal_container;
            // Controls
            var left_control = document.createElement("div");
            left_control.className = "icon-angle-left switch-left switch-control active";
            var right_control = document.createElement("div");
            var dynamic_class = current_index > 0 ? ' active' : '';
            right_control.className = "icon-angle-right switch-right switch-control"+dynamic_class;
            var icon_close = document.createElement("div");
            icon_close.className = "icon-cancel icon-cviewer";
            icon_close.onclick = handleClose();
            // Img holder
            var img = document.createElement("img");
            img.id = 'screenshot-holder';
            img.src = active_image;
            modal_container.appendChild(icon_close);
            modal_container.appendChild(left_control);
            modal_container.appendChild(right_control);
            modal_container.appendChild(img);
            $("#screenshot-viewer").append(modal_container);
        }else{
            $('#screenshot-viewer').toggleClass('active');
            $('#screenshot-holder').attr('src', active_image);
            handleSwitch();
        }
    }
})
$(document).on('click', '.icon-cviewer', function(e){
    handleClose();
});
$(document).on('click', '.switch-control', function(e){
    if($(this).hasClass('switch-left')){
        if(current_index + 1 < srcs.length){
            current_index++;
        }
        handleSwitch();
        $('.switch-control.switch-right').addClass('active');
    }
    if($(this).hasClass('switch-right')){
        if($(this).hasClass('switch-right') && (current_index > 0)){
            current_index--;
        }
        handleSwitch();
        $('.switch-control.switch-left').addClass('active');
    }
    $('#screenshot-holder').attr('src', srcs[current_index]);
});
// FAQ

// $(".faq").on("click", function(e){
//     e.preventDefault();
//     $(this).toggleClass("active");
// });

jQuery(document).ready(function() {
    var $faq = $('.soft-faq-block');
    var $questions = $faq.find('.faq-question');
    var $answers = $faq.find('.faq-answer');
    $questions.each(function(index) {
        var answerId = 'faq-answer-' + (index + 1);
        var question = jQuery(this).text();
        jQuery(this).next('.faq-answer').attr('id', answerId).attr('aria-hidden', 'true').attr('aria-labelledby', 'faq-question-' + (index + 1));
        jQuery(this).replaceWith('<a class="faq-question" href="#" aria-expanded="false" tabindex="0" id="faq-question-' + (index + 1) + '" aria-controls="' + answerId + '">' + question + '</a>');
    });

    $questions = $faq.find('.faq-question'); // reassign $questions variable to include new anchor tags
    $questions.on('click keydown', function(event) {
        event.preventDefault()
        if (event.type === 'click' || event.keyCode === 13 || event.keyCode === 32) {
            var $this = jQuery(this);
            var $thisAnswer = $this.siblings('.faq-answer');
            
            $questions.not(this).removeClass('faq-q-open').attr('aria-expanded', 'false');
            $answers.not($thisAnswer).removeClass('faq-a-open').slideUp().attr('aria-hidden', 'true');
            
            if ($thisAnswer.is(':visible')) {
                $this.removeClass('faq-q-open').attr('aria-expanded', 'false');
                $thisAnswer.removeClass('faq-a-open').slideUp().attr('aria-hidden', 'true');
            } else {
                $this.addClass('faq-q-open').attr('aria-expanded', 'true');
                $thisAnswer.addClass('faq-a-open').slideDown().attr('aria-hidden', 'false');
            }
            event.preventDefault();
        }
    });
});
// Pagination

var currentPage = 1;
var options = typeof pagination !== 'undefined' ? pagination : {};

var args = options.args ? options.args : null;

if(args && args.type == "scroll"){
    var observer = new IntersectionObserver(handelObserver, {
        root: null,
        rootMargin: '0px',
        threshold: 0
    });
    observer.observe(d.getElementById('load-on-scroll'));
    function handelObserver(entries){
        entries.forEach(entry => {
            var elem = entry.target;
            if (entry.isIntersecting && !$(elem).hasClass("hidden")) {
                paginate("scroll", elem);
            }
            if($(elem).hasClass("hidden")){
                observer.unobserve(elem);
            }
        });
    }
}

$("#soft-more").on("click", function(e){
    paginate("load", e.target)
});
$(".paginate").on("click", function(e){
    paginate("next-prev", e.target)
});

function paginate(type, target){
    if(!args){
        return;
    }
    if(type !== "next-prev"){
        currentPage++;
    }
    else{
        if($(target).hasClass("next")){
            currentPage++;
        }
        else if(currentPage > 1){
            currentPage--;
        }
    }
    args.paged = currentPage;
    $.ajax({
        type:'post',
        url: soft.ajaxurl,
        dataType: 'json',
        data:{
            action: 'soft_ajax_pagination',
            args
        },
        beforeSend: function(){
            if(type == "load"){
                $("#soft-more").addClass('fetching');
                $("#soft-more .icon").addClass('animate-spin');
                if(options.title){
                    $("#soft-more span").text(options.title.fetching)
                }
            }
            if(type == "scroll"){
                $("#load-on-scroll").addClass("fetching");
            }
            if(type == "next-prev"){
                $("#next-prev").addClass("fetching");
            }
        },
        success: function(res){
            if(currentPage >= args.max) {
                if(type == "load"){
                    $("#soft-more").parent().addClass("hidden");
                }
                if(type == "scroll"){
                    $("#load-on-scroll").addClass("hidden");
                    $("#load-on-scroll").removeClass("fetching");
                }
                if(type == "next-prev"){
                    $(target).addClass("disabled");
                }
            }else{
                if(type == "load"){
                    $("#soft-more").removeClass('fetching');
                    $("#soft-more .icon").removeClass('animate-spin');
                    if(options.title){
                        $("#soft-more span").text(options.title.default)
                    }
                }
                if(type == "scroll"){
                    $("#load-on-scroll").removeClass("fetching");
                }
            }
            if(type == "load" || type == "scroll"){
                $('.append-list').append(res.html);
            }
            if(type == "next-prev"){
                $('.current-page').text(currentPage);
                var scrollTo = args.post_type == "comment" ? "#list-container" : "html, body";
                $("html, body").animate({
                    scrollTop: $(scrollTo).offset().top - 80
                }, 1000, 'linear');
                $(".append-list").replaceWith((args.post_type == "comment" ? '<ul class="commentlist append-list" id="list-container">' : '<ul class="block-content append-list">')+res.html+'</ul>');
                $("#next-prev").removeClass("fetching");
                if(args.max > 1 && currentPage > 1){
                    $("#next-prev .previous").removeClass("disabled"); 
                }else{
                    $("#next-prev .previous").addClass("disabled");
                }
                if(args.max > currentPage){
                    $("#next-prev .next").removeClass("disabled"); 
                }
            }
        }
    });
}