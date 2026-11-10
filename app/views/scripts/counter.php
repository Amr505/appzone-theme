<?php 

/*Download counter*/
echo "var timer = typeof download_timer !== 'undefined' ? download_timer : 5;
var target = typeof download_target !== 'undefined' ? download_target : 'redirect-link';
var circle = document.querySelector('#circle');
if(circle){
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
var statusID = document.getElementById('status');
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
        if (typeof download_link != \"undefined\") {
            if(download_target === 'redirect-link'){
                statusID.innerHTML = trans('download-started');
                window.location.href = download_link;
            }else{
                var target = typeof link_target != \"undefined\" && link_target == true ? ' target=\"_blank\" ': '';
                var link = '<a href=\"'+download_link+'\"' + target + 'rel=\"nofollow noopener noreferrer\">'+trans('click-here')+'</a>';
                statusID.innerHTML = trans('file-is-ready', {link:link});
                downpage.classList.add('is-ready');
            }
        }
    }
    no++;
}
var fill = setInterval(fillCounter,10 * timer);
}";