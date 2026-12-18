<?php
/**
 * The written case studies behind /work/<project>/: the problem, what was built, how a day runs
 * and the numbers. Kept here, not in the theme, because it is business content. A project is
 * matched by its live domain, so the text follows the project even if its slug changes.
 *
 * Only facts that can be shown go in. A number is something countable in the system itself; a
 * client result is added only once the client has confirmed it.
 *
 * Shape of one study:
 *   lede     One sentence under the name.
 *   numbers  [ [ value, suffix, label ], ... ] (value counts up).
 *   problem  [ heading, intro, [ [ title, text ], ... ] ].
 *   build    [ heading, intro, [ [ title, text, visual, [ rows ] ], ... ] ].
 *            visual: receipt (rows are label/value), tracker or stepper (rows are step names).
 *   day      [ heading, [ [ time, title, text ], ... ] ].
 *   stack    [ label, ... ].
 *   theme    [ background, accent ]: the client's own colours, used on that case study's hero only.
 *   role     What we did, as short labels.
 *   marquee  Words that run across the page.
 *   gallery  [ [ file, title, caption ], ... ]: the live site captured scene by scene (uploads/work/cases/<folder>/).
 *   phones   [ file, file, file ]: three phone captures.
 *   folder   Folder of captures under uploads/work/cases/.
 *   close    [ heading, text ].
 *   scene    The moment before: a short, human paragraph that opens the story.
 *   turn     One line where the story turns from the problem to what we built.
 *   after    What the client can do now, as short lines.
 *   ask      The closing question to the reader.
 *
 * @package Banks_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The written study for a project, or null when there is none yet.
 *
 * @param string $domain The project's live domain, without www.
 * @return array|null
 */
function banks_core_case_study( $domain ) {
	$all = banks_core_case_studies();
	return isset( $all[ $domain ] ) ? $all[ $domain ] : null;
}

/**
 * Address of a capture of the live site, kept in the uploads folder.
 *
 * @param string $folder Study folder.
 * @param string $file   File name.
 * @return string
 */
function banks_core_case_media( $folder, $file ) {
	$up = wp_upload_dir();
	return trailingslashit( $up['baseurl'] ) . 'work/cases/' . $folder . '/' . $file;
}

/** Every written study, keyed by domain. */
function banks_core_case_studies() {
	return array(
		'1904solutions.com' => array(
			'scene'   => 'Iju Road, early morning. The first car rolls in before the gate is fully open. By evening there are plates to remember, washers to pay, cash to count and a cafe about to open next door. All of it held together by memory and a notebook.',
			'turn'    => 'So we built one system for all of it.',
			'after'   => array( 'See every wash, every naira and every order from one screen.', 'Know who came to work, and when, without asking anyone.', 'Approve spending with the receipt already attached.', 'Open a cafe without doubling the chaos.' ),
			'ask'     => 'Somewhere in your business, there is a notebook too.',
			'folder'  => '1904solutions',
			'theme'   => array( '#0A1236', '#FFC72C' ),
			'role'    => array( 'Business system', 'Customer apps', 'Staff apps', 'Website', 'Payments' ),
			'marquee' => array( 'Car wash', 'Cafe', 'Kids book', 'Farms', 'Wallet', 'Clock-in', 'Requisitions', 'Receipts' ),
			'gallery' => array(
				array( 'd1.webp', 'One house, four expressions', 'The front door to four businesses, each with its own colour and its own way in.' ),
				array( 'd2.webp', 'The car wash', 'Live price list, vehicle types and three ways to pay, shown before anyone arrives.' ),
				array( 'd3.webp', '1904 Kids', 'A children’s Bible quiz and colouring book, sold in print and on Amazon.' ),
				array( 'd4.webp', '1904 Farms', 'Sesame and catfish for export, opening soon.' ),
				array( 'd5.webp', 'How the wash works', 'Three steps and honest numbers, so a new customer knows what to expect.' ),
				array( 'd6.webp', 'Book a wash', 'Directions, a phone number and one big yellow button.' ),
			),
			'phones'  => array( 'p1.webp', 'p2.webp', 'p3.webp' ),
			'lede'    => 'A car wash on Iju Road that became a cafe, a children’s book and a farm on the way, all running on one system we built around how the business really works.',
			'numbers' => array(
				array( 3, '', 'businesses live on one account' ),
				array( 4, '', 'sites in one connected network' ),
				array( 39, '', 'feature modules in the system' ),
				array( 3, '', 'ways to pay: cash, POS, wallet' ),
			),
			'problem' => array(
				'It started with a notebook.',
				'A busy Lagos car wash runs on small moments: a plate number, a price, a washer, a customer who pays in cash and leaves. When those moments live on paper, the owner finds out what happened a week later, if at all.',
				array(
					array( 'Money you can’t trace', 'Cash in, cash out, no trail. Who washed which car, and who was paid for it, lived in memory.' ),
					array( 'Staff you can’t see', 'Attendance was a signature. Anyone could sign for anyone, from anywhere.' ),
					array( 'Spending without a paper trail', 'Needs were raised by word of mouth. Approval, payment and proof of purchase were three separate conversations.' ),
					array( 'A cafe about to open', 'Orders, a kitchen, riders and desks for co-working would have doubled the confusion on day one.' ),
				),
			),
			'build'   => array(
				'One system. Every counter, screen and phone.',
				'We did not install an off-the-shelf tool and bend the business around it. We wrote the system from how the wash, the cafe and the office actually run, then kept extending it as the business grew.',
				array(
					array(
						'The wash, recorded in seconds',
						'The clerk logs the plate, the vehicle type (sedan, SUV, bus or truck) and the services. The price is worked out, the washer’s share is set, and a wash already logged today for the same plate is flagged before it is charged twice.',
						'receipt',
						array( array( 'Plate', 'LND 204 KJ' ), array( 'Vehicle', 'SUV' ), array( 'Normal wash', '₦2,000' ), array( 'Paid with', 'Wallet' ), array( 'Status', 'Recorded' ) ),
					),
					array(
						'A wallet customers actually use',
						'Customers top up once through Paystack and pay for washes and coffee in seconds. If a charge fails, no wash is marked paid, so the books never say something that did not happen.',
						'receipt',
						array( array( 'Top up', '₦25,000' ), array( 'Wash · SUV', '− ₦2,000' ), array( 'Latte', '− ₦1,800' ), array( 'Balance', '₦21,200' ) ),
					),
					array(
						'The cafe, ordered from the phone',
						'1904 Cafe is its own installable app. Customers pick from a live menu, see how long each item takes, pay from the wallet, and watch the order move from received to ready. The kitchen sees the same order on its own screen.',
						'tracker',
						array( 'Received', 'Preparing', 'Ready to collect' ), 'Your order',
					),
					array(
						'Clock-in that cannot be faked',
						'Workers clock in from their own installable app. They go to the spot they are given, take a live selfie showing the spot sign and a gesture, and the server stamps the time. HR reviews every entry.',
						'tracker',
						array( 'Go to the spot', 'Live selfie', 'Time stamped', 'HR review' ), 'Clock-in',
					),
					array(
						'Spending with a chain of custody',
						'A department asks, HR vets and raises the requisition, the accountant checks it, the CEO approves, the accountant releases the money, HR buys and sends proof, the accountant closes it. Every step is logged with a name and a time.',
						'stepper',
						array( 'Asked', 'Vetted by HR', 'Checked by accountant', 'Approved by CEO', 'Money released', 'Proof sent and closed' ), 'Requisition',
					),
					array(
						'The owner’s view, every day',
						'Sales across the wash and the cafe, expenses, payroll, tax rates and daily totals sit in one finance hub, with edits and refunds flagged for review. It also keeps working when the network drops, then catches up.',
						'receipt',
						array( array( 'Wash sales', 'Live' ), array( 'Cafe sales', 'Live' ), array( 'Expenses', 'Approved only' ), array( 'Edits and refunds', 'Flagged' ), array( 'Offline orders', 'Queued, then synced' ) ),
					),
				),
			),
			'day'     => array(
				'A day on the system',
				array(
					array( 'Morning', 'Staff arrive', 'Each person clocks in at their spot with a live selfie. The HR desk sees who is in before the first car arrives.' ),
					array( 'Midday', 'A car pulls in', 'The clerk logs the plate and services. The customer pays by wallet, POS or cash, and the washer’s share is recorded.' ),
					array( 'Next door', 'A coffee is ordered from the car', 'The order lands on the kitchen screen with a time to make it. The customer is told the moment it is ready.' ),
					array( 'Afternoon', 'The shelf runs low', 'A requisition goes through vetting, approval and payment, and the proof comes back before it is closed.' ),
					array( 'Night', 'The owner checks the day', 'One screen shows what came in, what went out and what needs a second look.' ),
				),
			),
			'stack'   => array( 'WordPress network', 'Custom plugin', 'Paystack payments', 'Installable web apps (PWA)', 'Offline queue', 'Role-based access', 'Receipt printers', 'Chowdeck link' ),
			'close'   => array(
				'A business that can finally see itself.',
				'1904 Solutions is not a website with a booking form. It is the working system of a real business, built by us and extended every few weeks as the business asks for more. That is the kind of partner we are: we stay, and we keep building with you.',
			),
		),
		'bimbomesele.com'   => array(
			'scene'   => 'Somewhere, someone types her name into a search bar late at night. A pastor who is tired. A founder who is stuck. A woman standing at the edge of a new chapter. They have one question: is this for me? The site has a few seconds to answer.',
			'turn'    => 'So we gave the site a guide.',
			'after'   => array( 'Every visitor is welcomed, even at midnight.', 'Every pathway has its own door.', 'An enquiry is one tap from any page.', 'The message is felt before it is read.' ),
			'ask'     => 'Your message deserves a home this good.',
			'folder'  => 'bimbomesele',
			'theme'   => array( '#0F2347', '#C9A55B' ),
			'role'    => array( 'Website', 'AI guide', 'Brand system', 'Content structure', 'Motion' ),
			'marquee' => array( 'Presence', 'Power', 'Purpose', 'Ministry', 'Leadership', 'Coaching', 'Life in the Spirit', 'Books' ),
			'lede'    => 'A minister, leader and author with four pathways, two decades of work and a global audience, who needed one site that makes every visitor feel seen and shows them their next step.',
			'numbers' => array(
				array( 4, '', 'pathways, one calling' ),
				array( 15, '', 'pages in the main menu' ),
				array( 400, '+', 'ministry leaders equipped*' ),
				array( 4, '', 'continents reached*' ),
			),
			'problem' => array(
				'So much to offer. Where does a stranger begin?',
				'Dr. Bimbo Mesele ministers, trains leaders, coaches founders and women in transition, speaks, writes and runs a global app. Each work is real and each deserves its own room, but a visitor arriving cold sees none of that on the first day.',
				array(
					array( 'Four audiences, one front door', 'A pastor, a founder, a woman at a crossroads and a conference host all land on the same page and need different things.' ),
					array( 'A message that must be felt', 'Presence, Power, Purpose is a message, not a slogan. A template would flatten it into three icons.' ),
					array( 'Enquiries that go cold', 'A visitor moved by a page and left with no easy next step is a conversation that never happens.' ),
					array( 'Trust at first glance', 'Invitations to speak and lead come from people deciding in seconds whether this is a serious ministry.' ),
				),
			),
			'build'   => array(
				'A site with a guide in it.',
				'We designed the site the way a good host welcomes a guest: warmly, with an invitation at every turn and someone to walk with you.',
				array(
					array(
						'The Journey Guide',
						'An AI guide that meets every visitor on the page. It welcomes them, asks where they are in life, ministry or leadership, and points them to the right next step: send an enquiry, book a consultation or learn what is offered. They can type or speak, and the guide can talk back.',
						'tracker',
						array( 'Welcome', 'Where are you?', 'Next step', 'Enquiry or booking' ), 'The Journey Guide',
					),
					array(
						'Four pathways, one calling',
						'Ministry, Leadership Development, Coaching and Life in the Spirit each get their own page, their own portrait and their own invitation, linked from a clear menu with sub-pages for the Ministers’ School, the Ministers’ Tribe, the Marketplace Mandate Academy and Community, and Women in Transition.',
						'stepper',
						array( 'Ministry', 'Leadership Development', 'Coaching', 'Life in the Spirit' ), 'Pathways',
					),
					array(
						'The journey, in five words',
						'Discover. Embrace. Grow. Influence. Multiply. The home page walks a visitor through the journey as they scroll, so the idea is felt before it is read.',
						'tracker',
						array( 'Discover', 'Embrace', 'Grow', 'Influence', 'Multiply' ), 'The journey',
					),
					array(
						'Books, resources and the road ahead',
						'A shelf for books and devotionals such as A Life in Prayer and 90 Days of Presence, Power, Purpose, an itinerary of where Dr. Bimbo is speaking, and an inbox signup for teaching and news from Life in the Spirit.',
						'receipt',
						array( array( 'A Life in Prayer', 'Book' ), array( '90 Days of Presence', 'Devotional' ), array( 'Itinerary', 'Live' ), array( 'Newsletter', 'Subscribed' ) ),
					),
				),
			),
			'day'     => array(
				'How a visitor travels the site',
				array(
					array( 'Arrive', 'A name, a promise, a face', 'The first screen says who she is and what she does, and the four pathways float around her portrait like invitations.' ),
					array( 'Wonder', 'Questions answered before they are asked', 'The Journey Guide offers three clear next moves, with no form to hunt for.' ),
					array( 'Choose', 'A pathway that fits', 'Ministry, leadership, coaching or the Life in the Spirit app, each with its own page and a single call to action.' ),
					array( 'Commit', 'An enquiry or a consultation', 'The request reaches Dr. Bimbo’s team with the context that makes the first reply personal.' ),
				),
			),
			'stack'   => array( 'WordPress', 'Custom theme', 'AI guide with voice', 'GSAP motion', 'Newsletter signup', 'Sub-menu structure', 'Reduced-motion support' ),
			'close'   => array(
				'A site that feels like being invited in.',
				'Dr. Bimbo Mesele’s work is about presence. The site is built to carry it: slow where it should be, warm everywhere, and always one clear step from a conversation. *Figures as published on bimbomesele.com.',
			),
			'gallery' => array(
				array( 'd1.webp', 'The first screen', 'Four pathways orbit a portrait, and The Journey Guide waits in the corner.' ),
				array( 'd2.webp', 'The journey', 'Discover, Embrace, Grow, Influence, Multiply, lit up one step at a time as you scroll.' ),
				array( 'd3.webp', 'Presence, Power, Purpose', 'The message at the heart of everything, held in a single calm panel.' ),
				array( 'd4.webp', 'Four pathways, one calling', 'Portrait-led doors to ministry, leadership, coaching and Life in the Spirit.' ),
				array( 'd5.webp', 'Books and resources', 'Her books and devotionals, ready to open.' ),
				array( 'd6.webp', 'There is more inside you', 'A closing invitation to start the next season.' ),
			),
			'phones'  => array( 'p1.webp', 'p2.webp', 'p3.webp' ),
		),
		'peakstonelaw.ca'   => array(
			'scene'   => 'Nobody looks for a lawyer on a good day. A deal has gone wrong, a loved one has passed, an accident has changed everything. They open a website with a knot in their stomach, and in a few seconds they decide whether to pick up the phone.',
			'turn'    => 'So we built a site that feels like a steady hand.',
			'after'   => array( 'A firm that looks as serious as its work.', 'Every practice area one tap away.', 'A free evaluation that feels safe to ask for.', 'Hours, phone and email on every page.' ),
			'ask'     => 'Your clients decide in seconds. Make those seconds count.',
			'folder'  => 'peakstonelaw',
			'theme'   => array( '#06100E', '#E4183B' ),
			'role'    => array( 'Website', 'Brand look', 'Enquiry form', 'Local search' ),
			'marquee' => array( 'Real estate law', 'Wills and estate', 'Civil litigation', 'Business and corporate', 'Personal injury', 'Calgary' ),
			'lede'    => 'A Calgary law firm that wanted to look as serious as the work it does, and to turn a visitor who is worried into a visitor who books a consultation.',
			'numbers' => array(
				array( 5, '', 'practice areas, each easy to find' ),
				array( 4, '', 'hero slides open the site' ),
				array( 1, '', 'tap from any page to book' ),
				array( 5, '', 'days a week the firm answers' ),
			),
			'problem' => array(
				'People find a lawyer on their worst day.',
				'Someone searching for a lawyer is often frightened, hurt or facing a decision they have never made. They decide quickly, on trust, and a website with the look of a template tells them nothing.',
				array(
					array( 'Five areas, one firm', 'Real estate, wills and estates, civil litigation, business law and personal injury all had to be clear without feeling like a directory.' ),
					array( 'Trust is a look', 'Heavy type, dark library tones and a confident red say that these people take your case seriously.' ),
					array( 'A phone, not a maze', 'The firm’s hours, number and email stay at the top of every page, because the first question is always: can I talk to someone?' ),
					array( 'Free is a promise', 'A free case evaluation had to feel safe to ask for, with the form right where the worry is.' ),
				),
			),
			'build'   => array(
				'Calm, firm and quick to answer.',
				'The site opens like a good first meeting: a clear statement, a strong face, a plain next step.',
				array(
					array(
						'A hero that says it plainly',
						'“Strong legal defense starts with effective representation.” Four statements rotate over library photography, each with one button: book a consultation.',
						'tracker',
						array( 'Statement', 'Proof', 'Consultation' ), 'The first screen',
					),
					array(
						'Every service, one tap away',
						'Personal injury, real estate law, wills and estate, civil litigation and business and corporate law each sit in the footer and the Services page, so a visitor never has to guess if the firm covers their problem.',
						'stepper',
						array( 'Personal Injury', 'Real Estate Law', 'Wills and Estate', 'Civil Litigation', 'Business and Corporate' ), 'Services',
					),
					array(
						'A free case evaluation',
						'The enquiry form sits beside the firm’s promise: tell us how we can assist, leave your name and number, and a named point of contact takes it from there.',
						'receipt',
						array( array( 'How can we assist?', 'Real estate' ), array( 'Name', 'Your name' ), array( 'Phone', '+1 403…' ), array( 'Request', 'Submitted' ) ),
					),
				),
			),
			'day'     => array(
				'How a client arrives',
				array(
					array( 'Search', 'A name they trust in a result', 'The firm’s address, hours and phone number are one glance away, so the first visit already feels local and real.' ),
					array( 'Read', 'A page that sounds like a person', 'A named point of contact, a cost-aware approach and plain language about what the firm does.' ),
					array( 'Ask', 'A form with no friction', 'One short form, one button, free case evaluation.' ),
					array( 'Meet', 'A consultation booked', 'The firm calls back, and the relationship starts.' ),
				),
			),
			'stack'   => array( 'WordPress', 'Custom design', 'Enquiry form', 'Mobile first' ),
			'close'   => array(
				'Authority, without the stiffness.',
				'Peakstone Law wanted to look like the firm you call when it matters. This is that site: strong, readable, easy to act on.',
			),
			'gallery' => array(
				array( 'd1.webp', 'The statement', 'Large type, library photography and one red button.' ),
				array( 'd2.webp', 'Who Peakstone is', 'Practice areas and the promise of a named point of contact.' ),
				array( 'd3.webp', 'The approach', 'Energetic, cost-aware and committed, in plain language.' ),
				array( 'd4.webp', 'Free case evaluation', 'A short form that is easy to start.' ),
				array( 'd5.webp', 'Always reachable', 'Services, address, phone and email in the footer of every page.' ),
			),
			'phones'  => array( 'p1.webp', 'p2.webp', 'p3.webp' ),
		),
		'kuupsy.com'        => array(
			'scene'   => 'She has a wedding coming, or a dinner on Friday, or simply a feeling she wants to wear. She is not looking for a shop. She is looking for someone who understands the woman she is becoming.',
			'turn'    => 'So we built her a house, not a shop.',
			'after'   => array( 'A house you can walk through, not a catalogue.', 'Brides feel the work before they book.', 'An AI stylist answers questions at any hour.', 'Shop and story, side by side.' ),
			'ask'     => 'Your work is beautiful. Your website should be too.',
			'folder'  => 'kuupsy',
			'theme'   => array( '#101010', '#C8714F' ),
			'role'    => array( 'Website', 'Online shop', 'AI stylist', 'Booking', 'Editorial design' ),
			'marquee' => array( 'Ready-to-wear', 'Bespoke atelier', 'Haute bridal', 'Lookbook', 'Fashion training', 'Journal' ),
			'lede'    => 'A fashion house for women who are becoming. We built the whole house: three divisions, a shop, a lookbook and an AI stylist, wrapped in quiet luxury.',
			'numbers' => array(
				array( 3, '', 'divisions: ready-to-wear, bespoke, bridal' ),
				array( 6, '', 'story slides in the opening reel' ),
				array( 3, '', 'AI helpers: stylist, concierge, measurements' ),
				array( 10, '', 'places to explore from the menu' ),
			),
			'problem' => array(
				'One designer, three kinds of customer.',
				'A woman buying a ready-to-wear dress, a bride planning her wedding and a client commissioning a bespoke piece want completely different things. A shop template would make Kuupsy look like every other shop.',
				array(
					array( 'Luxury needs quiet', 'Undistracting, slow, spacious layouts. Fashion this considered cannot sit in a crowded grid.' ),
					array( 'Bridal is emotional', 'A wedding gown is not added to a basket. It needs film, detail and a path to a private fitting.' ),
					array( 'Bespoke needs a conversation', 'Measurements, fabric and silhouette need help before the first fitting, not after.' ),
					array( 'Selling and storytelling', 'The house needs a shop that sells and a brand that tells its story, without one spoiling the other.' ),
				),
			),
			'build'   => array(
				'A fashion house you can walk through.',
				'We designed every page as a room: editorial, spacious and warm, with the right call to action quietly waiting.',
				array(
					array(
						'An opening reel with a point of view',
						'The home page opens on a full-bleed portrait with six story slides, each leading to a division: ready-to-wear, bespoke atelier, haute bridal, traditional, the studio and wedding day.',
						'tracker',
						array( 'Ready-to-wear', 'Bespoke atelier', 'Haute bridal', 'Traditional', 'The studio', 'Wedding day' ), 'Opening reel',
					),
					array(
						'Bridal, in motion',
						'A film strip of gowns, beadwork and the moments in between, with sound on, so a bride feels the house before she books a consultation.',
						'stepper',
						array( 'Watch', 'Explore bridal', 'Book bridal consultation' ), 'Bridal',
					),
					array(
						'A product page that behaves like a fitting',
						'Fabric composition, silhouette, colourways, sizing and a custom-atelier option, with two clear actions: book a private fitting or ask the AI stylist.',
						'receipt',
						array( array( 'Draped Terracotta Column', 'Bespoke' ), array( 'Fabric', 'Double-Georgette Silk' ), array( 'Silhouette', 'Asymmetric floor-length' ), array( 'Sizes', 'Standard or custom' ), array( 'Next', 'Book private fitting' ) ),
					),
					array(
						'AI stylist, concierge and measurement help',
						'Visitors can ask an AI stylist for recommendations, use a fashion concierge, and get guidance with measurements before a fitting.',
						'tracker',
						array( 'Ask the stylist', 'Concierge', 'Measurements', 'Atelier fitting' ), 'AI stylist',
					),
				),
			),
			'day'     => array(
				'How a customer moves through the house',
				array(
					array( 'Discover', 'A portrait and a feeling', 'The opening reel says who the house is for before it sells anything.' ),
					array( 'Dream', 'Collections with a story', 'Ready-to-wear, bespoke or bridal, each with its own editorial page.' ),
					array( 'Decide', 'Details that earn trust', 'Fabric, fit, sizing, colourways and an AI stylist to answer the awkward questions.' ),
					array( 'Begin', 'A fitting booked, a piece ordered', 'The shop takes the order or the atelier takes the booking.' ),
				),
			),
			'stack'   => array( 'WordPress', 'Online shop', 'Custom theme', 'AI stylist', 'Video and sound', 'GSAP motion', 'Journal', 'Booking' ),
			'close'   => array(
				'Quiet luxury, on screen.',
				'Kuupsy’s site does not shout. It holds the customer’s attention the way a good atelier does: with taste, detail and a person who is glad she came.',
			),
			'gallery' => array(
				array( 'd1.webp', 'Become more of who you are', 'The opening reel and its six collection stories.' ),
				array( 'd2.webp', 'A note on identity', 'A single paragraph, set like a poem.' ),
				array( 'd3.webp', 'Collections as rooms', 'Ready-to-wear, bespoke and bridal, each with its own image and invitation.' ),
				array( 'd4.webp', 'Bridal, in motion', 'Film and stills of the house’s bridal work.' ),
				array( 'd5.webp', 'The product page', 'Fabric, fit, sizes and a private fitting, in one calm panel.' ),
				array( 'd6.webp', 'It begins with an idea', 'A closing invitation to start a bespoke piece or book a bridal consultation.' ),
			),
			'phones'  => array( 'p1.webp', 'p2.webp', 'p3.webp' ),
		),
	);
}
