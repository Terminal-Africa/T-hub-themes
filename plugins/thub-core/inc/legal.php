<?php
/**
 * The full Privacy Policy and Terms of Use text, shared word-for-word by
 * every partner site — only company name, email, domain, country and data law
 * differ between sites, and those are filled in at render time.
 *
 * This is the one place this text lives. A partner's Privacy Policy and
 * Terms of Use pages (created in inc/activation.php) hold nothing but the
 * acf/privacy-policy and acf/terms-of-use blocks below — editing a site's
 * copy of either page in the block editor only changes that site's
 * Effective date field; the body text itself is edited here, once, for
 * every site at once.
 *
 * To change the actual legal text for every partner, edit the strings
 * below. To change it for one partner only, that partner needs its own
 * block (copy thub_privacy_policy_body() under a new name and
 * point that one site's page at a new block) — this file does not support
 * per-site overrides on its own.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The tokens every legal section is allowed to use, and what they resolve
 * to on this site. {{company_name}} comes from Site Identity (the one
 * place a client sets their company name already), {{email}} from the
 * "Site Settings" options page (falling back to a address at this site's
 * own domain if nothing's been filled in yet), and {{website}} from the
 * site's own domain.
 */
function thub_legal_tokens(): array {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );

	return [
		'{{company_name}}' => thub_site_setting( 'legal_name', get_bloginfo( 'name' ) ?: 'this company' ),
		'{{email}}'        => thub_site_setting( 'email', 'hello@' . $host ),
		'{{website}}'      => $host,
		'{{country}}'        => thub_site_setting( 'legal_country', 'Nigeria' ),
		'{{data_law}}'       => thub_site_setting( 'legal_data_law', 'Nigeria Data Protection Regulation' ),
		'{{data_law_short}}' => thub_site_setting( 'legal_data_law_short', 'NDPR' ),
	];
}

function thub_legal_render( string $body ): string {
	return strtr( $body, thub_legal_tokens() );
}

function thub_privacy_policy_body(): string {
	return <<<'HTML'
<div class="bole-legal__section">
<h2>1. Preamble</h2>
<p>{{company_name}} respects your privacy and is committed to protecting your data.</p>
</div>

<div class="bole-legal__section">
<h2>2. Introduction</h2>
<p>This Data Protection and Privacy Policy (the &quot;Privacy Policy&quot;) describes your privacy rights regarding {{company_name}}&rsquo;s (&quot;we&quot;, &quot;us&quot; or &quot;our&quot;) collection, use, storage, sharing and protection of your personal information. It applies to our website and all related sites, applications, services and tools (&quot;Services&quot;) regardless of how you access or use them.</p>
<p>This Privacy Policy applies to all forms of systems, operations and processes within our environment that involve the collection, storage, use, transmission and disposal of Personal Information (described below). It is provided to help you understand what information we collect from you, how it is used, how we protect it, and your rights to it.</p>
<p>This Privacy Policy is strictly restricted to our Services and therefore does not apply to services not owned or controlled by us, including third-party websites. We are committed to handling all Personal Information provided to us in compliance with applicable data protection and privacy laws.</p>
</div>

<div class="bole-legal__section">
<h2>3. Consent</h2>
<p>By using our Services in any manner, you confirm that you have read and accept this Privacy Policy and consent to the data practices described in it. If you do not accept this Privacy Policy, you may not use our Services.</p>
</div>

<div class="bole-legal__section">
<h2>4. The Information We Collect</h2>
<p><strong>4.1 Personal Information.</strong> As part of our operations, we collect and process certain types of information (such as full name, email address, telephone number, address, etc.) of individuals that make them identifiable. These include current, past and prospective customers, newsletter applicants, and any other persons who interact with our Services (&quot;Users&quot;).</p>
<p>We use your Personal Information to:</p>
<ul>
<li>provide you with the requested Services</li>
<li>respond to your questions or requests</li>
<li>improve our website content and develop our services</li>
<li>address inappropriate use of our Services</li>
<li>prevent, detect and manage risk against misinformation and illegal activities</li>
<li>send you marketing content, newsletters and service updates, with an option to unsubscribe</li>
<li>verify your identity and information in line with our statutory obligations</li>
<li>maintain up-to-date records and resolve disputes that may arise</li>
</ul>
<p>We will not share or disclose your Personal Information with a third party without your consent, except as required to provide you with our Services or under applicable legislation.</p>
<p><strong>4.2 Information from website visitors.</strong> As a visitor to our website, we do not collect your Personal Information. We may collect non-personally identifiable information to monitor and improve our website and Services.</p>
<p><strong>4.3 Purpose limitation.</strong> We collect Personal Information only for identified purposes for which consent has been obtained, and do not reuse it for an incompatible purpose without further consent.</p>
<p><strong>4.4 Data minimisation.</strong> We limit Personal Information collection and use to what is relevant, adequate and necessary for the purpose it is processed for.</p>
<p><strong>4.5 Cookies.</strong> We use cookies to identify you as a User, make your experience easier, and help ensure your account security is not compromised. If your browser permits, you may disable cookies, though this may affect your experience of our website.</p>
</div>

<div class="bole-legal__section">
<h2>5. How We Protect Your Information</h2>
<p>We maintain adequate controls to protect the integrity and confidentiality of your Personal Information, in both digital and physical format. We use physical, technical and administrative security measures, including data encryption, firewalls and access controls, and only grant access to employees who need it to fulfil their job responsibilities.</p>
</div>

<div class="bole-legal__section">
<h2>6. How We Share the Personal Information You Provide</h2>
<p>We do not sell, trade or rent Personal Information to anyone. To render our Services, we may share your information with trusted third parties, such as courier partners, sanctions screening and identity verification services, and any third party you have directly authorised. We may also disclose Personal Information where required by applicable law.</p>
</div>

<div class="bole-legal__section">
<h2>7. Transfer of Personal Information</h2>
<p><strong>Third party processors within {{country}}.</strong> We may engage third parties to process your Personal Information, governed by a written contract ensuring adequate protection in line with this Privacy Policy.</p>
<p><strong>Transfer to a foreign country.</strong> In providing international shipping services, we may rely on third-party servers or partners located in foreign jurisdictions, which may require transferring your Personal Information outside {{country}}. Where this happens, we put adequate measures in place in accordance with the {{data_law}} (&quot;{{data_law_short}}&quot;), and will only do so where your consent has been obtained, the transfer is necessary for performance of a contract with you, or another lawful basis under the {{data_law_short}} applies.</p>
</div>

<div class="bole-legal__section">
<h2>8. Data Retention</h2>
<p>We retain your Personal Information for as long as needed to provide our Services, comply with our legal and statutory obligations, or verify your information with required authorities. Personal Information is destroyed once the legal retention timeframe has been satisfied.</p>
</div>

<div class="bole-legal__section">
<h2>9. Choices and Rights</h2>
<p>Once your Personal Information is held by us, you are entitled to:</p>
<ul>
<li>request access to your Personal Information</li>
<li>request information on how it is collected and stored</li>
<li>object to or request restriction of its processing</li>
<li>request rectification or modification of your Personal Information</li>
<li>request deletion of your data</li>
<li>request the portability of your data to a third party</li>
</ul>
<p>Your request will be reviewed and carried out except as restricted by law or our statutory obligations. You may review and update your Personal Information by contacting us at <a href="mailto:{{email}}">{{email}}</a>.</p>
</div>

<div class="bole-legal__section">
<h2>10. Age Restriction</h2>
<p>Our Services are directed to people from the ages of 18 and above. If as a parent or guardian you become aware that your child or ward has provided us with information without your consent, please contact us at <a href="mailto:{{email}}">{{email}}</a>.</p>
</div>

<div class="bole-legal__section">
<h2>11. Updates, Modifications and Amendments</h2>
<p>We reserve the right to update, modify or revise this Privacy Policy from time to time. The most current version will always be on this page. We advise you check this page often, and we will try to notify you of material changes via email where applicable.</p>
</div>

<div class="bole-legal__section">
<h2>12. Contact Us</h2>
<p>You may contact us upon becoming aware of any breach of your Personal Information, or with any questions relating to this Privacy Policy or your data protection rights, at <a href="mailto:{{email}}">{{email}}</a>.</p>
</div>

<div class="bole-legal__section">
<h2>13. Effective Date</h2>
<p>This Data Protection and Privacy Policy is effective from {{effective_date}}. Website: {{website}}</p>
</div>
HTML;
}

function thub_terms_of_use_body(): string {
	return <<<'HTML'
<div class="bole-legal__section">
<h2>1. Introduction</h2>
<p>These terms and conditions of use and service (&quot;Terms&quot;) contained herein on this webpage is a legal agreement between you (&quot;you&quot;, &quot;User&quot;) and {{company_name}} (&quot;{{company_name}}&quot;, &quot;we&quot;, &quot;our&quot; or &quot;us&quot;). These Terms shall govern your access and use of our services, which include the use of our Platform, website ({{website}}). Note that these Terms apply to you whether you are only visiting the website or have registered to be a user of the Services.</p>
<p>These Terms apply in full force and effect to your use of the Services and by using any of the Services, you expressly accept all terms and conditions contained herein in full and without limitation or qualification, including our Data Protection and Privacy Policy. We oblige you therefore to thoroughly read these Terms carefully before agreeing to be bound by it. You must not use any of the Services if you have any objection to any of these Terms.</p>
</div>

<div class="bole-legal__section">
<h2>2. Eligibility</h2>
<p>By signing on to use our Services, you are warranting that you are not a person barred from receiving services under the laws of the applicable jurisdiction. You also undertake and agree to provide us with information which is accurate, and not to misrepresent your identity or your user information. You are only entitled to access and use the Services for lawful purposes.</p>
</div>

<div class="bole-legal__section">
<h2>3. International Users</h2>
<p>The Service is controlled, operated and administered by us from our office within {{country}}. If you access the Service from a location outside {{country}}, you are responsible for compliance with all local laws. You agree that you will not use our content accessed through our website in any country or in any manner prohibited by any applicable laws, restrictions, or regulations.</p>
</div>

<div class="bole-legal__section">
<h2>4. Age Restriction</h2>
<p>Our Services are directed to people from the ages of 18 and above. You are only permitted to use the Services if you are aged 18 or older. We do not knowingly engage people younger than the age of 18. If as a parent or guardian, you become aware that your child or ward has provided us with any information without your consent, please contact us through the details provided in these Terms.</p>
</div>

<div class="bole-legal__section">
<h2>5. Electronic Communications</h2>
<p>Visiting our website or sending emails to us constitutes electronic communications. You consent to receive electronic communications and you agree that all agreements, notices, disclosures and other communications that we provide to you electronically, via email and on the site, satisfy any legal requirement that such communications be in writing.</p>
</div>

<div class="bole-legal__section">
<h2>6. Provision of Services</h2>
<p><strong>6.1 The Service.</strong> {{company_name}} is a logistics company that helps businesses and individuals send packages locally, interstate and internationally in {{country}}. We provide value to our Users through the following services: Logistics &mdash; we help individuals and businesses send non-prohibited items locally, interstate and worldwide through recognised courier companies, and manage importation and customs clearance end to end.</p>
<p><strong>6.2 Access to the Services.</strong> In order to access and use the Services, you will need to use our website, where you will register and input the required details and create an account with us. We may launch, change, upgrade, impose conditions to, suspend, or stop any Services (or any features within the Services) to you or subject to other conditions that we may impose in our discretion, without prior notice, except that in the case of a fee-based Service, such changes will not substantially adversely affect paying Users in enjoying that Service.</p>
</div>

<div class="bole-legal__section">
<h2>7. License to Use Our Platform</h2>
<p>We grant you a non-assignable, non-exclusive and revocable license to use our website strictly in the manner permitted by these Terms. As a condition of your use of the website, you warrant to us that you will not use the website for any purpose that is unlawful or prohibited by these Terms. You may not use the website in any manner which could damage, disable, overburden, or impair it, or interfere with any other User&rsquo;s use and enjoyment of it.</p>
<p>The Services are protected by copyright, trademark, and other laws of both {{country}} and foreign countries. Nothing in these Terms gives you a right to use our name or any of our trademarks, logos, images, designs, domain names, and other distinctive brand features. All right, title and interest in and to the Services remain our and/or our licensors&rsquo; exclusive property. You agree not to alter, re-design, reproduce, adapt, display, distribute, translate, disassemble, reverse engineer, or otherwise attempt to create any source code derived from our Platform.</p>
</div>

<div class="bole-legal__section">
<h2>8. Payment Information</h2>
<p>You agree to make appropriate payment for the services received from us, in advance of the time period during which such services are provided.</p>
</div>

<div class="bole-legal__section">
<h2>9. Personal Security</h2>
<p>You agree to maintain the security of your details and promptly notify us if you discover or suspect that someone has accessed your account without your authorisation. Your sign-up details and password, where applicable, are personal to you and may not be shared with any third parties. You are responsible for all activities that occur under your account.</p>
</div>

<div class="bole-legal__section">
<h2>10. Intellectual Property</h2>
<p>Unless otherwise stated, we own the intellectual property rights and materials on our website and all our platforms. All text, formatting, graphics, animation, tools, images, video, articles, copy, trade names, logos, and other materials on the website are subject to our intellectual property rights. We do not grant you any right, license, title, or interest to any of our intellectual property.</p>
<p>This content may not be copied, reverse engineered, decompiled, disassembled, modified, or reposted to other websites without our written permission.</p>
</div>

<div class="bole-legal__section">
<h2>11. Warranty Disclaimer</h2>
<p class="bole-legal__caps">We try to keep our website and services available at all times, bug-free and safe, however, you use it at your own risk. We provide the website and the content &quot;as is&quot; with no warranty, express or implied, of any kind, including any implied warranty of merchantability, fitness for a particular purpose, availability, security, title, and non-infringement of intellectual property rights. We make no warranty that our website or services will be error free or uninterrupted. We warrant that we shall use our best endeavours to ensure that the service operates optimally at all times in accordance with best industry standard.</p>
</div>

<div class="bole-legal__section">
<h2>12. Limitation of Liability</h2>
<p class="bole-legal__caps">Under no circumstance shall we be liable for any direct, indirect, incidental, punitive, consequential, special or exemplary damages, including damages resulting from revenue loss, profit loss, use, data, goodwill, or business interruption, arising out of our website or services, whether such damages are based on warranty, tort, contract, statute or any other legal theory. Some jurisdictions do not allow exclusion of certain warranties or limitations, so the above disclaimers may not apply to you in their entirety but shall apply to the maximum extent permitted by applicable law.</p>
</div>

<div class="bole-legal__section">
<h2>13. Indemnification</h2>
<p>You hereby indemnify us and undertake to keep us, our staff and affiliates indemnified against any losses, damages, costs, liabilities and expenses (including reasonable legal fees) arising out of any breach by you of any provision of these Terms, or any claim that you have breached any provision of these Terms, including in relation to Intellectual Property or other rights of third parties.</p>
</div>

<div class="bole-legal__section">
<h2>14. Force Majeure</h2>
<p>Under no circumstances shall we be held liable for any delay, failure or disruption of the content or services delivered through our website resulting directly or indirectly from acts of nature, forces or causes beyond our reasonable control, including internet or telecommunications failures, power failures, strikes, riots, civil disturbances, fires, floods, storms, acts of God, war, governmental actions, or non-performance of third parties.</p>
</div>

<div class="bole-legal__section">
<h2>15. Breaches of These Terms</h2>
<p>Any breach of these Terms will warrant our institution of such measures that we deem appropriate to deal with the breach, which may include suspending or prohibiting your access to and/or use of our website, blocking access from your IP address, contacting your internet service provider, and/or bringing court proceedings against you.</p>
</div>

<div class="bole-legal__section">
<h2>16. Updates, Modifications and Amendments</h2>
<p>We reserve the sole right to update, modify, change or revise these Terms from time to time. Changes will not be retroactive, and the most current version will always be on this page. We advise that you check this page often. We will try to notify you of any material changes via email where applicable. By continuing to use our Services after changes become effective, you agree to be bound by the revised Terms.</p>
</div>

<div class="bole-legal__section">
<h2>17. Notices</h2>
<p>All legal notices or demands to or upon us shall be made in writing and sent to our registered address or our contact email in the &quot;Contact Us&quot; clause below. All legal notices or demands upon a User shall be effective if delivered personally, by courier, certified mail, or email to the last-known address provided by the User.</p>
</div>

<div class="bole-legal__section">
<h2>18. Governing Law and Dispute Resolution</h2>
<p>These Terms of Use shall be interpreted and governed by the laws currently in force in {{country}}. We shall try to settle all disputes amicably. Any dispute arising out of these Terms which cannot be settled by mutual agreement within one (1) month shall be referred to the exclusive jurisdiction of a Court of competent jurisdiction in {{country}}.</p>
</div>

<div class="bole-legal__section">
<h2>19. Contact Us</h2>
<p>If you have any complaints, feedback and/or questions about us, our Services and/or these Terms, you may contact us at <a href="mailto:{{email}}">{{email}}</a>.</p>
</div>

<div class="bole-legal__section">
<h2>20. Effective Date</h2>
<p>This Terms of Use and Service is effective from {{effective_date}}.</p>
</div>
HTML;
}
