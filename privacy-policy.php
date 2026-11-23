<?php require_once 'privacy-config.php'; ?>
<?php include('header.php');?>
        <style>
            .policy-content { max-width: 900px; margin: 0 auto; font-size: 16px; line-height: 1.7; color: #444; }
            .policy-content h2 { font-size: 24px; margin: 35px 0 12px; }
            .policy-content h3 { font-size: 19px; margin: 22px 0 8px; }
            .policy-content ul { padding-left: 22px; margin-bottom: 15px; }
            .policy-content li { list-style: disc; margin-bottom: 6px; }
            .policy-content a { text-decoration: underline; }
            .policy-content table td, .policy-content table th { vertical-align: top; }
            .policy-box { background: #fff2f4; border-left: 4px solid #e88b9b; padding: 18px 22px; margin: 20px 0; }
            .policy-box p { margin-bottom: 4px; }
        </style>

        <!-- Page Title -->
        <div class="page-title-wrap">
            <div class="page-title-area title-img-five">
                <div class="title-shape">
                    <img src="assets/images/title/title-shape1.png" alt="Shape">
                </div>
                <div class="d-table">
                    <div class="d-table-cell">
                        <div class="title-content">
                            <h2>Privacy Policy</h2>
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><span>Privacy Policy</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Title -->

        <div class="pt-100 pb-70">
            <div class="container">
                <div class="policy-content">
                    <p><em>Last updated: <?php echo h($policyUpdated); ?></em> &nbsp;|&nbsp; Read in: <strong>English</strong> | <a href="privacy-policy-hi.php" lang="hi">हिन्दी</a></p>

                    <h2>1. Who we are</h2>
                    <p>This Privacy Policy explains how <?php echo h($org['brand']); ?>, the clinic of <?php echo h($org['doctor']); ?> in Hyderabad ("we", "us"), collects, uses and protects personal data through this website. It follows India's Digital Personal Data Protection Act, 2023 (the "DPDP Act") and the rules made under it.</p>
                    <p>This policy covers information you share through this website. Records created during your consultation or treatment at our clinics are handled under our patient confidentiality practices and applicable medical laws.</p>

                    <h2>2. What personal data we collect</h2>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead><tr><th>Information</th><th>Where we collect it</th><th>Required?</th></tr></thead>
                            <tbody>
                                <tr><td>Name and email address</td><td>Appointment and enquiry forms</td><td>Yes</td></tr>
                                <tr><td>Phone number, subject, and your preferred appointment date and time</td><td>Appointment and enquiry forms</td><td>Optional</td></tr>
                                <tr><td>Your message</td><td>Appointment and enquiry forms</td><td>Optional. Please don't include detailed medical history; the doctor will discuss it with you during your consultation.</td></tr>
                                <tr><td>Your consent choices, and which version of this notice you saw</td><td>Every form</td><td>Recorded automatically when you submit</td></tr>
                                <tr><td>Details in a data rights request, including any nominee's name and contact details</td><td><a href="data-request.php">Your Data Rights</a> page</td><td>Only what is needed to handle your request</td></tr>
                                <tr><td>Technical data such as IP address and browser type</td><td>Collected automatically by our hosting provider and by the third-party services listed in section 5</td><td>Automatic</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p>We do not use advertising or analytics trackers (such as the Meta Pixel or Google Analytics) on this website, and we do not set cookies ourselves. Some third-party services listed in section 5 may set their own cookies.</p>

                    <h2>3. Why we use it</h2>
                    <ul>
                        <li>To respond to your enquiry and arrange your appointment. We do this with your consent, which you give by ticking the required box on our forms.</li>
                        <li>To send you updates and skin-care information by WhatsApp, SMS or email, <strong>only</strong> if you tick the optional updates box.</li>
                        <li>To handle your data rights requests and complaints.</li>
                        <li>To keep this website secure and to meet our legal obligations.</li>
                    </ul>
                    <p>We do not sell your personal data. We will not use it for any other purpose without asking you first.</p>

                    <h2>4. Your consent and how to withdraw it</h2>
                    <p>Our forms have two separate checkboxes. The first lets us use your details to respond to your enquiry. The second, for updates, is optional and unticked by default. You can withdraw either consent at any time, as easily as you gave it:</p>
                    <ul>
                        <li>Use the <a href="data-request.php?type=withdraw-marketing">Your Data Rights</a> page;</li>
                        <li>Reply "STOP" to any WhatsApp or SMS message from us;</li>
                        <li>Click "Unsubscribe" in any email update from us; or</li>
                        <li>Contact our Grievance Officer (details in section 11).</li>
                    </ul>
                    <p>Withdrawing consent does not affect anything we did with your data before you withdrew it.</p>

                    <h2>5. Who we share it with</h2>
                    <p>We share personal data only with service providers that help us run this website and respond to you. They may use it only on our instructions.</p>
                    <ul>
                        <li><strong>Our website hosting provider</strong>: hosts this website, delivers form submissions to the clinic's email inbox, and keeps server logs.</li>
                        <li><strong>Email and messaging providers</strong> our team uses to reply to you, such as email and WhatsApp.</li>
                        <li><strong>WhatsApp (Meta)</strong>: if you use the WhatsApp buttons on this website, your chat is handled by WhatsApp under its own privacy policy.</li>
                        <li><strong>Google</strong>: the maps on our Contact page and some fonts load from Google, which receives your IP address and browser details and may set cookies, under <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google's Privacy Policy</a>.</li>
                        <li><strong>Content delivery networks</strong> (Cloudflare cdnjs and jsDelivr): some of the website's code loads from these services, which receive your IP address and browser details.</li>
                    </ul>
                    <p>We may also disclose personal data when the law requires it. We do not share your data with advertisers.</p>

                    <h2>6. How long we keep it</h2>
                    <ul>
                        <li><strong>Enquiries and appointment requests:</strong> up to 12 months after our last contact with you, unless you become a patient, in which case medical-record retention rules apply.</li>
                        <li><strong>Consent for updates:</strong> until you withdraw it. We keep a record of the withdrawal so we can show we respected it.</li>
                        <li><strong>Data rights requests and complaints:</strong> 2 years after the request is closed.</li>
                        <li><strong>Server logs:</strong> up to 1 year, for security.</li>
                    </ul>
                    <p>After these periods, we delete the data or make it anonymous.</p>

                    <h2>7. How we protect it</h2>
                    <p>The whole website uses HTTPS encryption, and our forms only send data over secure connections. Access to form submissions is limited to staff who need it to respond to you. We use service providers that offer appropriate security safeguards. If a personal data breach occurs, we will inform the people affected and the Data Protection Board of India as the law requires.</p>

                    <h2>8. Your rights</h2>
                    <p>Under the DPDP Act, you have the right to:</p>
                    <ul>
                        <li><strong>Access:</strong> get a summary of the personal data we hold about you, how we use it, and who we have shared it with;</li>
                        <li><strong>Correction and erasure:</strong> ask us to correct, complete, update or delete your personal data;</li>
                        <li><strong>Withdraw consent</strong> at any time (see section 4);</li>
                        <li><strong>Grievance redressal:</strong> complain to us and get a response (see section 11); and</li>
                        <li><strong>Nominate</strong> another person to exercise these rights on your behalf if you die or become unable to manage them.</li>
                    </ul>
                    <p>You can also ask for a copy of your data in a machine-readable format. Parents and legal guardians can exercise these rights on behalf of their children.</p>
                    <h3>How to make a request</h3>
                    <p>Use the <a href="data-request.php">Your Data Rights</a> page, or contact our Grievance Officer. Before we delete, export or change any data, we will verify your identity by sending a one-time password (OTP) to the email or phone number you gave us, or by calling you back on it. We will acknowledge your request within 2 business days and aim to complete it within 15 business days.</p>

                    <h2>9. Children</h2>
                    <p>We offer paediatric skin care, but this website is intended for adults. Enquiries about a child must come from the child's parent or legal guardian, and our forms ask you to confirm this. Please don't share a child's medical details through this website; the doctor will collect what is needed at the consultation. If we learn that we have collected personal data from someone under 18 without verifiable consent from their parent or guardian, we will delete it.</p>

                    <h2>10. Patient reviews</h2>
                    <p>Our homepage shows reviews that patients posted on Google. If you wrote one of these reviews and would like it removed from this website, please use the <a href="data-request.php?type=remove-review">Your Data Rights</a> page and we will remove it within 15 business days.</p>

                    <h2>11. Grievance Officer</h2>
                    <p>If you have any question or complaint about how we handle your personal data, please contact our Grievance Officer:</p>
                    <div class="policy-box">
                        <p><strong>Grievance Officer (Data Protection), <?php echo h($org['brand']); ?></strong></p>
                        <?php if ($grievance['name'] !== ''): ?><p>Name: <?php echo h($grievance['name']); ?></p><?php endif; ?>
                        <p>Email: <a href="mailto:<?php echo h($grievance['email']); ?>"><?php echo h($grievance['email']); ?></a></p>
                        <p>Phone: <a href="tel:<?php echo h(str_replace(' ', '', $grievance['phone'])); ?>"><?php echo h($grievance['phone']); ?></a></p>
                        <?php foreach ($org['addresses'] as $address): ?><p>Address: <?php echo h($address); ?></p><?php endforeach; ?>
                        <p>Hours: <?php echo h($grievance['hours']); ?></p>
                    </div>
                    <p>We will acknowledge your complaint within 2 business days and aim to resolve it within 15 business days. If we cannot resolve it in this time, we will tell you why and when to expect a resolution.</p>
                    <p>If you are not satisfied with our response, you may escalate your complaint to the Data Protection Board of India (DPBI) through its official portal: <a href="https://dpbi.gov.in" target="_blank" rel="noopener">https://dpbi.gov.in</a>. Please contact our Grievance Officer first, as the Board expects you to use our grievance process before approaching it.</p>

                    <h2>12. Changes to this policy</h2>
                    <p>We may update this policy from time to time. The "Last updated" date at the top shows when it last changed. If a change affects how we use data you have already given us, we will ask for your consent again where required.</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php include('footer.php');?>
