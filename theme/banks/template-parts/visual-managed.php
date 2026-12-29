<?php
/*
 * Managed websites hero drawing: one page of a made-up tailor's site, finished a little more each
 * working day. .mw-vis[data-day] says how far along it is (managed.css); managed.js moves it on, and
 * puts the visitor's own name and colour (--mine) on it, in which case a shop front takes the place of
 * the jacket. Drawn complete, so it reads without JavaScript. Decorative.
 */
?>
<div class="mw-site" aria-hidden="true">
	<div class="mw-site__bar"><i></i><i></i><i></i><span class="mw-site__url"><span>preview, only you can see it</span><span data-mine="url">yourbusiness.com.ng</span></span><b class="mw-site__live">Live</b></div>
	<div class="mw-site__page">
		<div class="mw-site__nav"><span class="mw-w" data-mine="name">Your Tailor</span><span class="mw-w">Call us</span></div>
		<div class="mw-site__main">
			<div class="mw-site__copy">
				<span class="mw-w mw-w--h" data-mine="hi">Clothes cut for</span>
				<span class="mw-w mw-w--h" data-mine="who">you, in Surulere</span>
				<span class="mw-w mw-w--p" data-mine="line">Measured on Monday, ready in ten days.</span>
				<span class="mw-w mw-w--btn"><span>Contact</span><span data-mine="act">Book a fitting</span></span>
			</div>
			<span class="mw-site__pic">
				<svg class="mw-pic--suit" viewBox="0 0 300 300" preserveAspectRatio="xMidYMid slice"><g transform="translate(0 30)"><path class="i" d="M150 52c0-14 18-12 18-24a16 16 0 0 0-32-2M150 52 70 96h160z"/><path class="a" d="M118 76 66 98c-12 5-18 14-20 27L28 262h48l8-70v108h132V192l8 70h48l-18-137c-2-13-8-22-20-27l-52-22-32 20z"/><path class="p" d="M118 76l32 92 32-92-32 18z"/><path class="k" d="M150 104l-9 10 6 40 3 14 3-14 6-40z"/><path class="b" d="M118 76 96 118l18 8-8 12 44 72V168zM182 76l22 42-18 8 8 12-44 72V168z"/><circle class="p" cx="150" cy="232" r="5"/><circle class="p" cx="150" cy="258" r="5"/><circle class="d" cx="196" cy="176" r="12"/></g></svg>
				<svg class="mw-pic--shop" viewBox="0 0 300 300" preserveAspectRatio="xMidYMax slice"><circle class="d" cx="246" cy="42" r="22"/><path class="p" d="M34 96h232v204H34z"/><path class="k" d="M22 62h256v50H22z"/><path class="a" d="M22 112h36.600v34a18.300 18.300 0 0 1-36.600 0zM95.200 112h36.600v34a18.300 18.300 0 0 1-36.600 0zM168.400 112H205v34a18.300 18.300 0 0 1-36.600 0zM241.600 112H278v34a18.300 18.300 0 0 1-36.400 0z"/><path class="b" d="M58.600 112h36.600v34a18.300 18.300 0 0 1-36.600 0zM131.800 112h36.600v34a18.300 18.300 0 0 1-36.600 0zM205 112h36.600v34a18.300 18.300 0 0 1-36.600 0z"/><path class="g" d="M52 186h112v78H52z"/><path class="a" d="M184 186h62v114h-62z"/><circle class="d" cx="196" cy="246" r="5"/><text class="t" x="150" y="96" text-anchor="middle" data-mine="sign"></text></svg>
			</span>
		</div>
		<div class="mw-site__row"><span class="mw-w" data-mine="c1">Agbada</span><span class="mw-w" data-mine="c2">Suits</span><span class="mw-w" data-mine="c3">Alterations</span></div>
	</div>
	<span class="mw-ask"><b>You</b>Can the button say “<span data-mine="ask">Book a fitting</span>”?</span>
</div>
