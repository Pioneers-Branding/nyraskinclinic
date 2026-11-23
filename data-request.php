<?php require_once 'privacy-config.php'; ?>
<?php
// Request types. The slug can be pre-selected with ?type=..., e.g. data-request.php?type=withdraw-marketing
$requestTypes = [
    'access'             => 'Get a summary of my data',
    'correct'            => 'Correct or update my data',
    'delete'             => 'Delete my data',
    'export'             => 'Export my data (machine-readable copy)',
    'remove-review'      => 'Remove my review from the website',
    'withdraw-marketing' => 'Stop updates and messages (withdraw consent for updates)',
    'withdraw-all'       => 'Withdraw all consent',
    'nominate'           => 'Nominate someone to exercise my rights',
    'complaint'          => 'Complaint or other request',
];
?>
<?php include('header.php');?>
        <style>
            .policy-content { max-width: 800px; margin: 0 auto; font-size: 16px; line-height: 1.7; color: #444; }
            .policy-content a { text-decoration: underline; }
            .policy-box { background: #fff2f4; border-left: 4px solid #e88b9b; padding: 18px 22px; margin: 20px 0 30px; }
            .policy-box p { margin-bottom: 4px; }
            .data-request-form label { font-weight: 600; margin-bottom: 6px; display: block; }
            .data-request-form .form-group { margin-bottom: 18px; }
            .data-request-form fieldset { border: 1px solid #eee; padding: 18px; margin-bottom: 18px; }
            .data-request-form legend { font-size: 18px; width: auto; padding: 0 6px; }
            .data-request-form .consent-check { display: flex; align-items: flex-start; gap: 10px; font-weight: 400; cursor: pointer; }
            .data-request-form .consent-check input[type=checkbox] { position: static; clip: auto; opacity: 1; visibility: visible; display: inline-block; appearance: auto; -webkit-appearance: checkbox; width: 18px; height: 18px; flex: 0 0 18px; margin: 3px 0 0; }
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
                            <h2>Your Data Rights</h2>
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><span>Your Data Rights</span></li>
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
                    <p>Under India's Digital Personal Data Protection Act, 2023, you can ask us to show, correct, delete or export the personal data you have shared with us, remove a review, stop updates, withdraw your consent, or nominate someone to act for you. Parents and guardians can make requests for their children. Use this form, or contact our Grievance Officer (details in our <a href="privacy-policy.php">Privacy Policy</a>).</p>

                    <div class="policy-box">
                        <p><strong>What happens next</strong></p>
                        <p>1. We acknowledge your request within 2 business days.</p>
                        <p>2. Before we delete, export or change any data, we verify your identity by sending a one-time password (OTP) to the email or phone number you gave us, or by calling you back on it.</p>
                        <p>3. We aim to complete your request within 15 business days and will tell you once it is done.</p>
                    </div>

                    <form action="<?php echo h($formEndpoint); ?>" method="post" class="data-request-form" id="data-request-form">
                        <input type="hidden" name="form_type" value="Data rights request">
                        <input type="hidden" name="subject" id="dr-subject" value="Data rights request">

                        <div class="form-group">
                            <label for="dr-type">What would you like us to do? *</label>
                            <select id="dr-type" name="request_type" class="form-control" required>
                                <option value="" disabled selected>Choose a request</option>
                                <?php foreach ($requestTypes as $slug => $label): ?>
                                    <option value="<?php echo h($label); ?>" data-slug="<?php echo h($slug); ?>"><?php echo h($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="dr-name">Your full name *</label>
                            <input id="dr-name" type="text" name="name" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="dr-email">Email you gave us *</label>
                                <input id="dr-email" type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="dr-phone">Phone number (optional)</label>
                                <input id="dr-phone" type="tel" name="phone" class="form-control" pattern="[0-9+\- ]{10,15}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="dr-message">Describe what you need *</label>
                            <textarea id="dr-message" name="message" rows="4" class="form-control" required placeholder="For example: which details to correct, or which review to remove."></textarea>
                        </div>

                        <fieldset id="dr-nominee">
                            <legend>Nominee details</legend>
                            <p style="font-size:14px">Your nominee can exercise your data rights (access, correction, deletion) on your behalf if you pass away or become unable to manage them. We will ask for ID proof for you and your nominee when we verify this request.</p>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="dr-nominee-name">Nominee's full name *</label>
                                    <input id="dr-nominee-name" type="text" name="nominee_name" class="form-control">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="dr-nominee-relation">Relationship to you *</label>
                                    <input id="dr-nominee-relation" type="text" name="nominee_relationship" class="form-control">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="dr-nominee-phone">Nominee's phone number *</label>
                                    <input id="dr-nominee-phone" type="tel" name="nominee_phone" class="form-control">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="dr-nominee-email">Nominee's email</label>
                                    <input id="dr-nominee-email" type="email" name="nominee_email" class="form-control">
                                </div>
                            </div>
                        </fieldset>

                        <div class="form-group">
                            <label class="consent-check">
                                <input type="checkbox" name="identity_confirmation" value="yes" required>
                                <span>I confirm I am the person named above (or the parent or guardian of the child concerned), or legally authorised to act for them. I understand <?php echo h($org['brand']); ?> will verify my identity before acting on this request, and will use these details only to handle it. *</span>
                            </label>
                        </div>
                        <input type="hidden" name="consent_version" value="<?php echo h($consentVersion); ?>">

                        <div class="text-center">
                            <button type="submit" name="submit" class="btn common-btn two">Submit request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            (function () {
                var form = document.getElementById('data-request-form');
                var select = document.getElementById('dr-type');
                var box = document.getElementById('dr-nominee');
                var required = ['dr-nominee-name', 'dr-nominee-relation', 'dr-nominee-phone'];
                // Pre-select the request type from ?type=...
                var wanted = new URLSearchParams(window.location.search).get('type');
                if (wanted) {
                    for (var i = 0; i < select.options.length; i++) {
                        if (select.options[i].getAttribute('data-slug') === wanted) { select.selectedIndex = i; break; }
                    }
                }
                // Show the nominee fields (and make them required) only for nomination requests.
                function update() {
                    var opt = select.options[select.selectedIndex];
                    var isNominate = opt && opt.getAttribute('data-slug') === 'nominate';
                    box.style.display = isNominate ? '' : 'none';
                    required.forEach(function (id) { document.getElementById(id).required = isNominate; });
                }
                select.addEventListener('change', update);
                update();
                // con.php may only forward the standard fields, so also put the request details
                // into the subject and message. Runs after the browser's own validation has passed.
                form.addEventListener('submit', function () {
                    var label = select.value;
                    var message = document.getElementById('dr-message');
                    document.getElementById('dr-subject').value = 'DPDP data rights request: ' + label;
                    var extra = '\n\n[Request type: ' + label + ']';
                    if (select.options[select.selectedIndex].getAttribute('data-slug') === 'nominate') {
                        extra += '\n[Nominee: ' + document.getElementById('dr-nominee-name').value +
                            ', ' + document.getElementById('dr-nominee-relation').value +
                            ', ' + document.getElementById('dr-nominee-phone').value +
                            ', ' + document.getElementById('dr-nominee-email').value + ']';
                    }
                    extra += '\n[Identity confirmed by requester; consent version <?php echo h($consentVersion); ?>]';
                    message.value += extra;
                });
            })();
        </script>

        <!-- Footer -->
        <?php include('footer.php');?>
