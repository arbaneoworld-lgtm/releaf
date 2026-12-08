<?php
/**
 * Andhra Pradesh bioseptic landing page markup.
 * Copy follows the approved master prompt exactly. Single H1.
 *
 * Available: $o (settings), $choices (form choices), $img (asset URL base),
 * $preview (bool: static review build, form not connected).
 *
 * @package ReleafAP
 */

defined( 'ABSPATH' ) || exit;

$tel      = 'tel:' . $o['phone'];
$wa       = 'https://wa.me/' . $o['whatsapp'] . '?text=' . rawurlencode( $o['whatsapp_text'] );
$has_tel  = '' !== $o['phone'];
$has_wa   = '' !== $o['whatsapp'];
$hero_alt = 'Concept illustration of a landscaped development with a generic underground sanitation unit';
?>
<div class="releaf-ap alignfull" id="releaf-ap">

	<nav class="rl-crumbs rl-wrap" aria-label="Breadcrumb">
		<ol>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
			<li><?php if ( $o['product_url'] ) : ?><a href="<?php echo esc_url( $o['product_url'] ); ?>">Bio Septic Tanks</a><?php else : ?><span>Bio Septic Tanks</span><?php endif; ?></li>
			<li><span aria-current="page">Andhra Pradesh</span></li>
		</ol>
	</nav>

	<!-- BLOCK 1 — HERO + PROJECT ENQUIRY -->
	<section class="rl-hero rl-wrap" aria-labelledby="rl-h1">
		<div class="rl-hero__main">
			<p class="rl-eyebrow">Andhra Pradesh / Project enquiries</p>
			<h1 id="rl-h1">Bioseptic tank solutions for Andhra Pradesh’s next big project.</h1>
			<p class="rl-lead">From residential developments to hospitality and institutional sites, discuss the right on-site bioseptic tank solution with Re-Leaf. Tell us your location, project type and required capacity to begin a technical quotation.</p>
			<div class="rl-ctas">
				<a class="rl-btn rl-btn--primary" href="#quote" data-rl-anchor>Request project quote</a>
				<?php if ( $has_wa ) : ?>
					<a class="rl-btn rl-btn--ghost" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener" data-rl-event="whatsapp_click">
						<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.2-.2-.4-.3Z"/></svg>
						WhatsApp Re-Leaf<span class="rl-sr"> (opens WhatsApp)</span>
					</a>
				<?php endif; ?>
			</div>
			<?php if ( $has_tel ) : ?>
				<p class="rl-call">or call <a href="<?php echo esc_url( $tel ); ?>" data-rl-event="click_to_call"><?php echo esc_html( $o['phone_display'] ); ?></a></p>
			<?php endif; ?>
			<ul class="rl-trust" aria-label="Who this page is for">
				<li><span class="rl-trust__k">For</span> Builders</li>
				<li>Architects</li>
				<li>Project owners</li>
			</ul>
			<figure class="rl-hero__art">
				<img src="<?php echo esc_url( $img . 'releaf-andhra-pradesh-project-hero.svg' ); ?>" width="720" height="440" alt="<?php echo esc_attr( $hero_alt ); ?>" fetchpriority="high" decoding="async">
			</figure>
		</div>

		<!-- BLOCK 2 — QUOTATION FORM -->
		<aside class="rl-hero__form" id="quote" aria-labelledby="rl-form-title" tabindex="-1">
			<div class="rl-card rl-form-card">
				<p class="rl-eyebrow">Project enquiry / No obligation</p>
				<h2 id="rl-form-title">Request a project quote</h2>
				<p class="rl-muted">Tell us about the site. No fixed price or capacity is promised before review.</p>

				<?php if ( $preview ) : ?>
					<p class="rl-notice rl-notice--info" role="note"><strong>Review preview.</strong> This form is not connected here and will not send anything. On WordPress it submits to the site’s own secure endpoint.</p>
				<?php endif; ?>

				<form class="rl-form" novalidate data-rl-form data-mode="<?php echo $preview ? 'preview' : 'live'; ?>">
					<div class="rl-status" role="status" aria-live="polite" tabindex="-1" data-rl-status hidden></div>

					<div class="rl-field">
						<label for="rl-name">Your name <span aria-hidden="true">*</span></label>
						<input id="rl-name" name="name" type="text" autocomplete="name" required maxlength="120" aria-describedby="rl-name-err">
						<p class="rl-err" id="rl-name-err" data-err-for="name"></p>
					</div>

					<div class="rl-field">
						<label for="rl-mobile">Mobile number <span aria-hidden="true">*</span></label>
						<input id="rl-mobile" name="mobile" type="tel" inputmode="tel" autocomplete="tel" required maxlength="20" aria-describedby="rl-mobile-hint rl-mobile-err">
						<p class="rl-hint" id="rl-mobile-hint">Indian mobile or international number with country code.</p>
						<p class="rl-err" id="rl-mobile-err" data-err-for="mobile"></p>
					</div>

					<div class="rl-field">
						<label for="rl-company">Company / organisation</label>
						<input id="rl-company" name="company" type="text" autocomplete="organization" maxlength="160">
					</div>

					<div class="rl-field">
						<label for="rl-location">Project city / pin code <span aria-hidden="true">*</span></label>
						<input id="rl-location" name="location" type="text" required maxlength="160" aria-describedby="rl-location-err">
						<p class="rl-err" id="rl-location-err" data-err-for="location"></p>
					</div>

					<div class="rl-row">
						<div class="rl-field">
							<label for="rl-type">Project type <span aria-hidden="true">*</span></label>
							<select id="rl-type" name="project_type" required aria-describedby="rl-type-err">
								<option value="">Select…</option>
								<?php foreach ( $choices['project_type'] as $k => $label ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="rl-err" id="rl-type-err" data-err-for="project_type"></p>
						</div>

						<div class="rl-field">
							<label for="rl-capacity">Required capacity <span aria-hidden="true">*</span></label>
							<select id="rl-capacity" name="capacity" required aria-describedby="rl-capacity-note rl-capacity-err">
								<option value="">Select…</option>
								<?php foreach ( $choices['capacity'] as $k => $label ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="rl-err" id="rl-capacity-err" data-err-for="capacity"></p>
						</div>
					</div>
					<p class="rl-fine" id="rl-capacity-note">The listed litre bands capture your requirement; they do not confirm available Re-Leaf bioseptic tank models. A technical review is required.</p>

					<div class="rl-field">
						<label for="rl-timeline">Purchase / project timeline</label>
						<select id="rl-timeline" name="timeline">
							<option value="">Select…</option>
							<?php foreach ( $choices['timeline'] as $k => $label ) : ?>
								<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="rl-field">
						<label for="rl-notes">Any drawings, usage or requirements?</label>
						<textarea id="rl-notes" name="notes" rows="3" maxlength="2000" aria-describedby="rl-notes-hint"></textarea>
						<p class="rl-hint" id="rl-notes-hint">For example: number of users, available space, required installation support, etc.</p>
					</div>

					<div class="rl-field rl-check">
						<input id="rl-consent" name="consent" type="checkbox" value="1" required aria-describedby="rl-consent-err">
						<label for="rl-consent">I agree to be contacted by Re-Leaf about this quotation.<?php if ( $o['privacy_url'] ) : ?> <a href="<?php echo esc_url( $o['privacy_url'] ); ?>" target="_blank" rel="noopener">Privacy policy</a><?php endif; ?></label>
						<p class="rl-err" id="rl-consent-err" data-err-for="consent"></p>
					</div>

					<!-- Honeypot: hidden from people and assistive tech. -->
					<div class="rl-hp" aria-hidden="true">
						<label for="rl-website">Website</label>
						<input id="rl-website" name="website" type="text" tabindex="-1" autocomplete="off">
					</div>

					<!-- Attribution (fixed values are re-applied server-side). -->
					<input type="hidden" name="target_state" value="Andhra Pradesh">
					<input type="hidden" name="landing_page" value="bioseptic-tanks-andhra-pradesh">
					<input type="hidden" name="product_interest" value="Bioseptic Tank">
					<?php foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid', 'landing_url', 'referrer' ) as $hk ) : ?>
						<input type="hidden" name="<?php echo esc_attr( $hk ); ?>" value="" data-rl-attr>
					<?php endforeach; ?>

					<button class="rl-btn rl-btn--primary rl-btn--block" type="submit" data-rl-submit>
						<span class="rl-btn__label">Send project enquiry</span>
						<span class="rl-spinner" aria-hidden="true"></span>
					</button>
				</form>
			</div>
		</aside>
	</section>

	<!-- BLOCK 3 — APPLICATION CARDS -->
	<section class="rl-section rl-wrap" aria-labelledby="rl-apps">
		<header class="rl-head">
			<p class="rl-eyebrow">Project applications</p>
			<h2 id="rl-apps">Different projects. Different wastewater needs.</h2>
			<p class="rl-intro">The first step is not choosing the largest tank. It is understanding the property, expected usage, site conditions and applicable wastewater requirements.</p>
		</header>
		<div class="rl-apps">
			<?php
			$apps = array(
				array( 'ap-residential-projects.svg', 'Residential developments', 'Discuss requirements for apartment blocks, gated housing or multi-building developments, including occupancy estimates and space for installation.', 'Concept illustration of apartment blocks with landscaping' ),
				array( 'ap-hospitality-projects.svg', 'Hotels & resorts', 'Explore the sanitation needs of hospitality properties where peak occupancy and phased operations may change the design brief.', 'Concept illustration of a resort building among palms' ),
				array( 'ap-institutional-projects.svg', 'Hospitals & institutions', 'Share the number of users, operation schedule and required approvals so the technical team can determine the relevant solution category.', 'Concept illustration of an institutional campus building' ),
				array( 'ap-commercial-projects.svg', 'Commercial & industrial sites', 'Request a review for staff facilities and suitable commercial sites; separate process effluents must be assessed by qualified specialists.', 'Concept illustration of an office and staff facility building' ),
			);
			foreach ( $apps as $a ) :
				?>
				<article class="rl-card rl-app">
					<img src="<?php echo esc_url( $img . $a[0] ); ?>" width="480" height="260" alt="<?php echo esc_attr( $a[3] ); ?>" loading="lazy" decoding="async">
					<div class="rl-app__body">
						<h3><?php echo esc_html( $a[1] ); ?></h3>
						<p><?php echo esc_html( $a[2] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- BLOCK 4 — TECHNICAL CONTEXT -->
	<section class="rl-section rl-section--tint" aria-labelledby="rl-tech">
		<div class="rl-wrap rl-tech">
			<div class="rl-tech__main">
				<p class="rl-eyebrow">Technical context</p>
				<h2 id="rl-tech">A practical choice for projects that need careful sanitation planning</h2>
				<p>In Andhra Pradesh, a new apartment block, a hospital campus and a resort may have very different sewage-management needs. Re-Leaf invites project owners and design teams to share the site basics so the appropriate bioseptic tank configuration can be discussed.</p>
				<p>Whether your brief is for Vijayawada, Guntur, Amaravati, Visakhapatnam or Tirupati, we can review your enquiry and confirm product suitability, delivery coverage and the next technical steps. Availability and installation arrangements are confirmed for each project.</p>
				<p class="rl-notice rl-notice--important"><strong>Important:</strong> A bioseptic tank is not automatically a substitute for an STP required by the relevant project design or approvals.</p>
				<?php if ( $o['product_url'] || $o['stp_url'] ) : ?>
					<ul class="rl-links">
						<?php if ( $o['product_url'] ) : ?><li><a href="<?php echo esc_url( $o['product_url'] ); ?>">Explore Re-Leaf Bio Septic Tank product range</a></li><?php endif; ?>
						<?php if ( $o['stp_url'] ) : ?><li><a href="<?php echo esc_url( $o['stp_url'] ); ?>">View Bio STP options</a></li><?php endif; ?>
					</ul>
				<?php endif; ?>
				<?php if ( ! $preview && $o['proof_image_id'] ) : ?>
					<figure class="rl-proof">
						<?php echo wp_get_attachment_image( (int) $o['proof_image_id'], 'large', false, array( 'loading' => 'lazy', 'sizes' => '(min-width: 900px) 640px, 100vw' ) ); ?>
						<?php if ( $o['proof_caption'] ) : ?><figcaption><?php echo esc_html( $o['proof_caption'] ); ?></figcaption><?php endif; ?>
					</figure>
				<?php endif; ?>
			</div>
			<aside class="rl-card rl-tech__side" aria-labelledby="rl-needs">
				<img src="<?php echo esc_url( $img . 'ap-site-plan.svg' ); ?>" width="400" height="220" alt="" loading="lazy" decoding="async">
				<h3 id="rl-needs">What the technical team needs</h3>
				<ul class="rl-ticks">
					<li>Project location and site access</li>
					<li>Project type and expected users</li>
					<li>Estimated daily wastewater flow if available</li>
					<li>Preferred capacity or design brief</li>
					<li>Available installation space</li>
					<li>Compliance/project approval requirements</li>
					<li>Commissioning timeline</li>
				</ul>
			</aside>
		</div>
	</section>

	<!-- BLOCK 5 — REGIONAL CONTEXT -->
	<section class="rl-section rl-wrap rl-region" aria-labelledby="rl-region">
		<div>
			<p class="rl-eyebrow">Regional enquiries</p>
			<h2 id="rl-region">Project enquiries across Andhra Pradesh</h2>
			<p class="rl-intro">Mention your exact project town or pin code. These are initial campaign focus areas, not a claim that Re-Leaf maintains a branch or ready stock in each city.</p>
		</div>
		<div class="rl-region__side">
			<ul class="rl-cities" aria-label="Focus areas">
				<li>Vijayawada</li><li>Guntur</li><li>Amaravati</li><li>Visakhapatnam</li><li>Tirupati</li>
			</ul>
			<a class="rl-btn rl-btn--ghost" href="#quote" data-rl-anchor>Enquire from your location</a>
		</div>
	</section>

	<!-- BLOCK 6 — PROCESS -->
	<section class="rl-section rl-wrap" aria-labelledby="rl-process">
		<header class="rl-head">
			<p class="rl-eyebrow">How it works</p>
			<h2 id="rl-process">How a project enquiry becomes a meaningful quote</h2>
		</header>
		<ol class="rl-steps">
			<li><span class="rl-steps__n" aria-hidden="true">01</span><h3>Share your site</h3><p>Tell us your location, project stage and intended use.</p></li>
			<li><span class="rl-steps__n" aria-hidden="true">02</span><h3>Describe the requirement</h3><p>Provide expected users, preferred capacity and available site details.</p></li>
			<li><span class="rl-steps__n" aria-hidden="true">03</span><h3>Technical review</h3><p>Re-Leaf checks product suitability and whether an STP or additional treatment must be considered.</p></li>
			<li><span class="rl-steps__n" aria-hidden="true">04</span><h3>Receive next steps</h3><p>The team responds with clarification questions or a project-specific quotation.</p></li>
		</ol>
	</section>

	<!-- BLOCK 7 — FAQs (all answers in crawlable HTML) -->
	<section class="rl-section rl-wrap rl-faq" aria-labelledby="rl-faq">
		<header class="rl-head">
			<p class="rl-eyebrow">Technical FAQs</p>
			<h2 id="rl-faq">Questions worth asking early.</h2>
			<p class="rl-intro">Transparent answers before a project-specific commercial commitment.</p>
		</header>
		<div class="rl-faq__list">
			<?php
			$faqs = array(
				array( 'Where can I enquire about Re-Leaf bioseptic tanks in Andhra Pradesh?', 'Start by sharing your project location, including Vijayawada, Guntur, Amaravati, Visakhapatnam or Tirupati. Coverage, transport and installation support are confirmed for the specific site.' ),
				array( 'Can builders ask for a large-capacity bioseptic tank?', 'Yes. Share the capacity you need and estimated usage. Re-Leaf must confirm the suitable model and actual availability before any size is quoted as supplied.' ),
				array( 'Is a bioseptic tank the same as an STP?', 'No. A bioseptic tank and a sewage treatment plant serve different technical and regulatory requirements. Projects that require an STP must be assessed accordingly; one product must not be presented as an automatic substitute for the other.' ),
				array( 'What details help Re-Leaf prepare a quotation?', 'Project location, type, expected users, preferred capacity, installation space, project stage and approximate purchase timeline.' ),
				array( 'Can hospitals, hostels and hotels submit enquiries?', 'Yes. Re-Leaf can review suitable commercial or institutional project enquiries. Technical suitability and compliance depend on the actual project design.' ),
				array( 'Can I ask for installation support?', 'Include installation support in the enquiry. The team should confirm site access, scope, logistics and service availability before committing.' ),
			);
			foreach ( $faqs as $f ) :
				?>
				<details class="rl-faq__item">
					<summary><h3><?php echo esc_html( $f[0] ); ?></h3></summary>
					<p><?php echo esc_html( $f[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- BLOCK 8 — FINAL CTA -->
	<section class="rl-wrap rl-final" aria-labelledby="rl-final">
		<div class="rl-final__panel">
			<img class="rl-final__motif" src="<?php echo esc_url( $img . 'eco-line-motif.svg' ); ?>" width="600" height="160" alt="" loading="lazy" decoding="async">
			<h2 id="rl-final">Planning a project in Andhra Pradesh?</h2>
			<p>Share your requirements for a Re-Leaf bioseptic tank quotation. We’ll help identify the next technical and commercial discussion.</p>
			<a class="rl-btn rl-btn--primary" href="#quote" data-rl-anchor>Get a quote</a>
		</div>
	</section>

	<?php if ( $o['sticky_bar'] ) : ?>
		<nav class="rl-sticky" aria-label="Quick contact" data-rl-sticky>
			<a href="#quote" data-rl-anchor>Get quote</a>
			<?php if ( $has_tel ) : ?><a href="<?php echo esc_url( $tel ); ?>" data-rl-event="click_to_call">Call</a><?php endif; ?>
			<?php if ( $has_wa ) : ?><a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener" data-rl-event="whatsapp_click">WhatsApp</a><?php endif; ?>
		</nav>
	<?php endif; ?>
</div>
